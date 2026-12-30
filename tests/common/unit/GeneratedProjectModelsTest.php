<?php

// The generator templates intentionally mirror the runtime foundation class names.
/** @noinspection PhpMultipleClassDeclarationsInspection */

declare(strict_types=1);

namespace tests\common\unit;

use Codeception\Test\Unit;
use common\base\BaseActiveRecord;
use common\base\BaseQuery;
use common\models\project\AdmissionPeriod;
use common\models\project\Applicant;
use common\models\project\DigitalAsset;
use common\models\project\DigitalAssetCategory;
use common\models\project\Staff;
use common\models\User;
use tests\common\_support\DisposableDatabase;
use Yii;
use yii\base\InvalidConfigException;
use yii\base\NotSupportedException;
use yii\db\Exception as DbException;
use yii\helpers\Inflector;

final class GeneratedProjectModelsTest extends Unit
{
    private const array TABLES = [
        'office', 'employment', 'staff', 'course', 'document', 'educational_stage',
        'income', 'occupation', 'religion', 'residence', 'semester', 'transportation',
        'digital_asset_category', 'admission_period', 'applicant', 'applicant_almamater',
        'applicant_document', 'applicant_family', 'applicant_grade', 'digital_asset',
    ];

    /**
     * @throws InvalidConfigException
     * @throws NotSupportedException
     */
    public function testApprovedModelsUsePrefixAwareTablesAndProjectPersistence(): void
    {
        $db = Yii::$app->getDb();
        DisposableDatabase::assertSeparate($db);
        $namespace = 'common\\models\\project\\';
        $classNames = [];
        foreach (self::TABLES as $table) {
            $className = Inflector::id2camel($table, '_');
            $classNames[] = $className;
            $modelClass = $namespace . $className;
            $baseClass = $namespace . 'base\\' . $className;
            $queryClass = $namespace . 'query\\' . $className . 'Query';

            self::assertTrue(is_subclass_of($baseClass, BaseActiveRecord::class), $baseClass);
            self::assertSame($baseClass, get_parent_class($modelClass));
            self::assertTrue(is_subclass_of($queryClass, BaseQuery::class), $queryClass);
            /** @var class-string<BaseActiveRecord> $modelClass */
            self::assertInstanceOf($queryClass, $modelClass::find());
            $tableName = $modelClass::tableName();
            self::assertSame('{{%' . $table . '}}', $tableName);
            self::assertSame($db->getSchema()->getRawTableName($tableName), $modelClass::getTableSchema()?->name);
            self::assertSame(['id'], $modelClass::primaryKey());
            $model = new $modelClass();
            self::assertSame([], array_intersect(
                BaseActiveRecord::INTERNAL_ATTRIBUTES,
                $model->safeAttributes()
            ), $modelClass);
        }

        $baseFiles = glob(Yii::getAlias('@common/models/project/base') . '/*.php');
        self::assertIsArray($baseFiles);
        self::assertEqualsCanonicalizing(
            $classNames,
            array_map(static fn (string $path): string => basename($path, '.php'), $baseFiles)
        );
    }

    public function testGeneratedRelationsUseTheRenamedKeysAndStarterKitUser(): void
    {
        DisposableDatabase::assertSeparate(Yii::$app->getDb());
        foreach ([
            [new Applicant()->getAdmissionPeriod(), AdmissionPeriod::class, ['id' => 'admission_period_id']],
            [new AdmissionPeriod()->getApplicants(), Applicant::class, ['admission_period_id' => 'id']],
            [new DigitalAsset()->getDigitalAssetCategory(), DigitalAssetCategory::class, ['id' => 'digital_asset_category_id']],
            [new Staff()->getUser(), User::class, ['id' => 'user_id']],
        ] as [$relation, $target, $link]) {
            self::assertSame($target, $relation->modelClass);
            self::assertSame($link, $relation->link);
        }
    }

    /** @throws DbException */
    public function testGeneratedAssetPersistsAndLoadsItsCategory(): void
    {
        $db = Yii::$app->getDb();
        DisposableDatabase::assertSeparate($db);
        $transaction = $db->beginTransaction();
        try {
            $category = new DigitalAssetCategory(['title' => 'Synthetic category']);
            self::assertTrue($category->save(), implode(', ', $category->getFirstErrors()));

            $asset = new DigitalAsset([
                'title' => 'Synthetic asset',
                'digital_asset_category_id' => $category->getPrimaryKey(),
            ]);
            self::assertTrue($asset->save(), implode(', ', $asset->getFirstErrors()));
            $persisted = DigitalAsset::findOne($asset->getPrimaryKey());
            self::assertNotNull($persisted);
            self::assertSame($category->getPrimaryKey(), $persisted->digitalAssetCategory?->getPrimaryKey());
            self::assertSame('Synthetic asset', $persisted->title);
        } finally {
            $transaction->rollBack();
        }
    }
}
