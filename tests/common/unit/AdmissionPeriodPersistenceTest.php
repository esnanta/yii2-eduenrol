<?php

declare(strict_types=1);

namespace tests\common\unit;

use Codeception\Test\Unit;
use DateTimeImmutable;
use DateTimeZone;
use tests\common\_support\DisposableDatabase;
use tests\common\fixtures\AdmissionPeriodRecord;
use Yii;
use yii\db\StaleObjectException;

final class AdmissionPeriodPersistenceTest extends Unit
{
    public function testMaintainsAuditAndLockStateAcrossUpdateDeleteAndRestore(): void
    {
        $db = Yii::$app->getDb();
        DisposableDatabase::assertSeparate($db);
        $transaction = $db->beginTransaction();
        try {
            $record = new AdmissionPeriodRecord();
            $record->setAttributes(['title' => 'Synthetic admission period', 'verlock' => 50]);
            self::assertFalse($record->isAttributeSafe('verlock'));
            self::assertTrue($record->save());

            $id = $record->getPrimaryKey();
            self::assertSame(0, (int) $record->verlock);
            self::assertNull($record->created_by);
            self::assertNotNull($record->created_at);
            $createdAt = new DateTimeImmutable($record->created_at, new DateTimeZone('UTC'));
            self::assertLessThan(60, abs(time() - $createdAt->getTimestamp()));
            self::assertMatchesRegularExpression(
                '/^[0-9a-f]{8}-[0-9a-f]{4}-4[0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}$/D',
                $record->uuid
            );

            $stale = AdmissionPeriodRecord::findOne($id);
            self::assertNotNull($stale);
            $record->title = 'Updated admission period';
            self::assertSame(1, $record->update(true, ['title']));
            self::assertSame(1, (int) $record->verlock);
            self::assertNotNull($record->updated_at);
            self::assertNull($record->updated_by);

            $stale->title = 'Stale admission period';
            try {
                $stale->update();
                self::fail('A stale update was accepted.');
            } catch (StaleObjectException) {
                $persisted = AdmissionPeriodRecord::findOne($id);
                self::assertNotNull($persisted);
                self::assertSame('Updated admission period', $persisted->title);
                self::assertSame(1, (int) $persisted->verlock);
            }

            self::assertSame(1, $record->delete());
            self::assertNotNull($record->deleted_at);
            self::assertSame(2, (int) $record->verlock);
            self::assertNull(AdmissionPeriodRecord::findOne($id));
            self::assertTrue(AdmissionPeriodRecord::find()->deleted()->byId($id)->exists());

            self::assertTrue($record->restore());
            self::assertSame(3, (int) $record->verlock);
            self::assertNull($record->deleted_at);
            self::assertNull($record->deleted_by);
            self::assertTrue(AdmissionPeriodRecord::find()->byId($id)->exists());
        } finally {
            $transaction->rollBack();
        }
    }
}
