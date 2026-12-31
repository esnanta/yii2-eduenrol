<?php

namespace tests\backend\functional;

use common\models\project\ApplicantDocument;
use common\models\project\ApplicantGrade;
use common\models\project\Course;
use common\models\project\DigitalAsset;
use common\models\project\DigitalAssetCategory;
use common\models\project\Document;
use common\models\project\Employment;
use common\models\project\Office;
use common\models\project\Staff;
use PHPUnit\Framework\Assert;
use tests\backend\FunctionalTester;
use tests\common\_support\DisposableDatabase;
use Yii;
use yii\helpers\Url;

final class MasterDataCest
{
    private const int ADMINISTRATOR_ID = 1;
    private const int MANAGER_ID = 2;
    private const array RESOURCES = [
        'office', 'employment', 'staff', 'course', 'document', 'digital-asset-category',
    ];

    public function guestIsAskedToLogInAndManagerCannotManageMasters(FunctionalTester $I): void
    {
        $I->amOnRoute('/office/index');
        $I->seeElement('#login-form');

        $I->amLoggedInAs(self::MANAGER_ID);
        $I->amOnRoute('/timeline-event/index');
        foreach (self::RESOURCES as $resource) {
            $I->dontSeeElement('.main-sidebar a[href*="/' . $resource . '/index"]');
            foreach (['index', 'create', 'view', 'update'] as $action) {
                $I->amOnRoute("/$resource/$action", ['id' => 1]);
                $I->seeResponseCodeIs(403);
            }
            $I->sendAjaxPostRequest(Url::toRoute(["/$resource/delete", 'id' => 1]), ['verlock' => 0]);
            $I->seeResponseCodeIs(403);
        }
    }

    public function administratorSeesTheSixMasterResourcesAndTheirForms(FunctionalTester $I): void
    {
        $I->amLoggedInAs(self::ADMINISTRATOR_ID);
        $I->amOnRoute('/timeline-event/index');
        foreach (self::RESOURCES as $resource) {
            $I->seeElement('.main-sidebar a[href*="/' . $resource . '/index"]');
        }
        foreach (['educational-stage', 'income', 'occupation', 'religion', 'residence', 'semester', 'transportation'] as $resource) {
            $I->dontSeeElement('.main-sidebar a[href*="/' . $resource . '/index"]');
        }

        foreach (self::RESOURCES as $resource) {
            $I->amOnRoute("/$resource/index");
            $I->seeResponseCodeIs(200);
            $I->amOnRoute("/$resource/create");
            $I->seeResponseCodeIs(200);
            $I->seeElement('form.crud-form');
        }
    }

    public function administratorCreatesFiltersUpdatesAndSoftDeletesAnOffice(FunctionalTester $I): void
    {
        $I->amLoggedInAs(self::ADMINISTRATOR_ID);
        $I->amOnRoute('/office/create');
        DisposableDatabase::assertSeparate(Yii::$app->getDb());

        $I->submitForm('form.crud-form', ['Office[title]' => 'Stage 08 Office']);
        $office = $I->grabRecord(Office::class, ['title' => 'Stage 08 Office']);
        Assert::assertInstanceOf(Office::class, $office);
        Assert::assertNotEmpty($office->unique_id);

        Office::updateAll(['created_at' => '2027-01-04 18:00:00'], ['id' => $office->id]);
        $I->amOnRoute('/office/index', ['OfficeSearch' => ['title' => $office->title, 'date_last' => '2027-01-04']]);
        $I->dontSee($office->title, '.grid-view tbody');
        $I->amOnRoute('/office/index', ['OfficeSearch' => ['title' => $office->title, 'date_first' => '2027-01-05']]);
        $I->see($office->title, '.grid-view tbody');

        $I->amOnRoute('/office/update', ['id' => $office->id]);
        $I->submitForm('form.crud-form', ['Office[title]' => 'Stage 08 Office updated']);
        $I->seeRecord(Office::class, [
            'id' => $office->id,
            'title' => 'Stage 08 Office updated',
            'unique_id' => $office->unique_id,
        ]);

        $delete = Url::toRoute(['/office/delete', 'id' => $office->id]);
        $I->sendAjaxPostRequest($delete, ['verlock' => $office->verlock]);
        $I->seeResponseCodeIs(409);
        $I->sendAjaxPostRequest($delete, ['verlock' => (int) $office->verlock + 1]);
        $I->dontSeeRecord(Office::class, ['id' => $office->id]);
        Assert::assertTrue(Office::find()->deleted()->andWhere(['id' => $office->id])->exists());
        $I->amOnRoute('/office/view', ['id' => $office->id]);
        $I->seeResponseCodeIs(404);
    }

    public function staffMustUseTheCorrectOfficeAndReferencedRecordsCannotBeDeleted(FunctionalTester $I): void
    {
        $I->amLoggedInAs(self::ADMINISTRATOR_ID);
        $I->amOnRoute('/staff/create');
        DisposableDatabase::assertSeparate(Yii::$app->getDb());

        $office = new Office(['title' => 'Stage 08 office A']);
        $other = new Office(['title' => 'Stage 08 office B']);
        Assert::assertTrue($office->save());
        Assert::assertTrue($other->save());
        $employment = new Employment(['title' => 'Stage 08 role', 'office_id' => $office->id]);
        Assert::assertTrue($employment->save());

        $staffData = [
            'Staff[initial]' => 'STG08',
            'Staff[office_id]' => $other->id,
            'Staff[employment_id]' => $employment->id,
            'Staff[user_id]' => self::MANAGER_ID,
        ];
        $I->submitForm('form.crud-form', $staffData);
        $I->seeResponseCodeIs(200);
        $I->see('Choose an employment record from the same office.');
        $I->dontSeeRecord(Staff::class, ['initial' => 'STG08']);

        $staffData['Staff[office_id]'] = $office->id;
        $I->submitForm('form.crud-form', $staffData);
        $I->seeRecord(Staff::class, [
            'initial' => 'STG08',
            'office_id' => $office->id,
            'employment_id' => $employment->id,
            'user_id' => self::MANAGER_ID,
            'active_status' => Staff::ACTIVE_STATUS_YES,
        ]);

        $I->sendAjaxPostRequest(Url::toRoute(['/employment/delete', 'id' => $employment->id]), ['verlock' => $employment->verlock]);
        $I->seeResponseCodeIs(409);
        $I->sendAjaxPostRequest(Url::toRoute(['/office/delete', 'id' => $office->id]), ['verlock' => $office->verlock]);
        $I->seeResponseCodeIs(409);
        $I->seeRecord(Employment::class, ['id' => $employment->id]);
        $I->seeRecord(Office::class, ['id' => $office->id]);
    }

    public function administratorCannotDeleteCatalogEntriesReferencedByHistoricalRows(FunctionalTester $I): void
    {
        $I->amLoggedInAs(self::ADMINISTRATOR_ID);
        $I->amOnRoute('/course/index');
        DisposableDatabase::assertSeparate(Yii::$app->getDb());

        foreach ([
            ['course', new Course(['title' => 'Stage 08 referenced course']), ApplicantGrade::class, 'course_id'],
            ['document', new Document(['title' => 'Stage 08 referenced document']), ApplicantDocument::class, 'document_id'],
            ['digital-asset-category', new DigitalAssetCategory(['title' => 'Stage 08 referenced category']), DigitalAsset::class, 'digital_asset_category_id'],
        ] as [$route, $master, $referenceClass, $foreignKey]) {
            Assert::assertTrue($master->save(), implode(', ', $master->getFirstErrors()));
            $reference = new $referenceClass([$foreignKey => $master->id]);
            Assert::assertTrue($reference->save(false), 'Insert a historical row that predates current form requirements.');
            Assert::assertSame(1, $reference->delete());

            $I->sendAjaxPostRequest(Url::toRoute(["/$route/delete", 'id' => $master->id]), [
                'verlock' => $master->verlock,
            ]);
            $I->seeResponseCodeIs(409);
            $I->seeRecord($master::class, ['id' => $master->id]);
        }
    }
}
