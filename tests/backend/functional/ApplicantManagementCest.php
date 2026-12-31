<?php

namespace tests\backend\functional;

use common\models\project\AdmissionPeriod;
use common\models\project\Applicant;
use common\models\project\ApplicantGrade;
use common\models\project\Office;
use PHPUnit\Framework\Assert;
use tests\backend\FunctionalTester;
use tests\common\_support\DisposableDatabase;
use Yii;
use yii\helpers\Url;

final class ApplicantManagementCest
{
    public function managerCannotAccessApplicantRecords(FunctionalTester $I): void
    {
        $I->amOnRoute('/applicant/index');
        $I->seeElement('#login-form');
        $I->amLoggedInAs(2);
        $I->amOnRoute('/timeline-event/index');
        $I->dontSeeElement('.main-sidebar a[href*="/applicant/index"]');
        $I->amOnRoute('/applicant/view', ['id' => 1]);
        $I->seeResponseCodeIs(403);
    }

    public function administratorCreatesAndFindsApplicantWithoutWorkflowChanges(FunctionalTester $I): void
    {
        $I->amLoggedInAs(1);
        $I->amOnRoute('/applicant/create');
        DisposableDatabase::assertSeparate(Yii::$app->getDb());
        $I->seeElement('.main-sidebar a[href*="/applicant/index"]');
        $I->seeElement('input[type="date"][name="Applicant[date_birth]"]');
        $I->seeElement('select[name="Applicant[blood_type]"] option[value="5"]');
        $I->submitForm('form.crud-form', ['Applicant[title]' => 'Synthetic Applicant']);
        $I->dontSeeRecord(Applicant::class, ['title' => 'Synthetic Applicant']);

        $period = new AdmissionPeriod(['title' => 'Synthetic period']);
        Assert::assertTrue($period->save());
        $I->sendAjaxPostRequest(Url::toRoute(['/applicant/create']), ['Applicant' => [
            'title' => 'Synthetic Applicant',
            'admission_period_id' => $period->id,
            'record_number' => 'FORGED',
            'date_birth' => '2012-03-15',
            'blood_type' => Applicant::BLOOD_TYPE_UNKNOWN,
            'approval_status' => 2,
        ]]);
        $applicant = $I->grabRecord(Applicant::class, ['title' => 'Synthetic Applicant']);
        Assert::assertInstanceOf(Applicant::class, $applicant);
        Assert::assertNull($applicant->record_number);
        Assert::assertSame(Applicant::APPROVAL_STATUS_PENDING, (int) $applicant->approval_status);

        $I->amOnRoute('/applicant/view', ['id' => $applicant->id]);
        $I->see('2012-03-15', '.detail-view');
        $I->see('Unknown', '.detail-view');
        $I->amOnRoute('/applicant/index', ['ApplicantSearch' => [
            'admission_period_id' => $period->id,
            'final_status' => Applicant::FINAL_STATUS_FINALIZED,
        ]]);
        $I->dontSee('Synthetic Applicant', '.grid-view');
        $I->amOnRoute('/applicant/index', ['ApplicantSearch' => [
            'admission_period_id' => $period->id,
            'final_status' => Applicant::FINAL_STATUS_OPEN,
        ]]);
        $I->see('Not finalized', '.grid-view');
        $I->see('Synthetic Applicant', '.grid-view');
        $I->sendAjaxPostRequest(Url::toRoute(['/applicant/update', 'id' => $applicant->id]), [
            'verlock' => (int) $applicant->verlock + 1,
            'Applicant' => ['title' => 'Stale write'],
        ]);
        $I->seeResponseCodeIs(409);
        $I->seeRecord(Applicant::class, ['id' => $applicant->id, 'title' => 'Synthetic Applicant']);
    }

    public function administratorCannotClearOfficeOrPeriodWithRelatedRecords(FunctionalTester $I): void
    {
        $I->amLoggedInAs(1);
        $I->amOnRoute('/applicant/index');
        DisposableDatabase::assertSeparate(Yii::$app->getDb());
        $office = new Office(['title' => 'Stage 10 fixture office']);
        $period = new AdmissionPeriod(['title' => 'Stage 10 fixture period']);
        Assert::assertTrue($office->save());
        Assert::assertTrue($period->save());
        $applicant = new Applicant(['office_id' => $office->id, 'admission_period_id' => $period->id]);
        Assert::assertTrue($applicant->save());
        $grade = new ApplicantGrade([
            'applicant_id' => $applicant->id,
            'office_id' => $office->id,
            'admission_period_id' => $period->id,
        ]);
        Assert::assertTrue($grade->save());

        $I->sendAjaxPostRequest(Url::toRoute(['/applicant/update', 'id' => $applicant->id]), [
            'verlock' => $applicant->verlock,
            'Applicant' => ['office_id' => '', 'admission_period_id' => ''],
        ]);
        $I->see('The office or period cannot be changed while this applicant has related records.');
        $I->seeRecord(Applicant::class, [
            'id' => $applicant->id,
            'office_id' => $office->id,
            'admission_period_id' => $period->id,
            'verlock' => $applicant->verlock,
        ]);
    }
}
