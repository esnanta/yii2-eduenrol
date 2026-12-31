<?php

namespace tests\backend\functional;

use common\models\project\AdmissionPeriod;
use common\models\project\Applicant;
use common\models\project\ApplicantGrade;
use common\models\project\ApplicantDocument;
use common\models\project\Document;
use common\models\project\Office;
use common\models\project\Course;
use common\models\project\Semester;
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
        $course = new Course(['title' => 'Stage 10 fixture course']);
        $semester = new Semester(['title' => 'Stage 10 fixture semester']);
        Assert::assertTrue($course->save());
        Assert::assertTrue($semester->save());
        $grade = new ApplicantGrade([
            'course_id' => $course->id,
            'semester_id' => $semester->id,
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

    public function relatedGradesRequireTheAuthorizedApplicantContext(FunctionalTester $I): void
    {
        $I->amLoggedInAs(1);
        $I->amOnRoute('/applicant/index');
        DisposableDatabase::assertSeparate(Yii::$app->getDb());
        $period = new AdmissionPeriod(['title' => 'Related grade period']);
        $course = new Course(['title' => 'Related grade course']);
        $semester = new Semester(['title' => 'Related grade semester']);
        Assert::assertTrue($period->save());
        Assert::assertTrue($course->save());
        Assert::assertTrue($semester->save());
        $parent = new Applicant(['admission_period_id' => $period->id]);
        $other = new Applicant(['admission_period_id' => $period->id]);
        Assert::assertTrue($parent->save());
        Assert::assertTrue($other->save());

        $I->amOnRoute('/applicant-grade/index', ['applicantId' => $parent->id]);
        $I->seeResponseCodeIs(200);
        $I->dontSeeRecord(ApplicantGrade::class, ['applicant_id' => $parent->id]);
        $url = Url::toRoute(['/applicant-grade/create', 'applicantId' => $parent->id]);
        $data = ['semester_id' => $semester->id, 'course_id' => $course->id, 'grade' => '83.5'];
        $I->sendAjaxPostRequest($url, ['ApplicantGrade' => $data + ['applicant_id' => $other->id]]);
        $I->seeResponseCodeIs(400);
        $I->sendAjaxPostRequest($url, ['ApplicantGrade' => $data + ['admission_period_id' => $period->id + 1]]);
        $I->seeResponseCodeIs(400);
        $I->sendAjaxPostRequest($url, ['ApplicantGrade' => $data]);
        $grade = $I->grabRecord(ApplicantGrade::class, ['applicant_id' => $parent->id]);
        Assert::assertInstanceOf(ApplicantGrade::class, $grade);
        Assert::assertSame((int) $period->id, (int) $grade->admission_period_id);
        Assert::assertSame(Yii::$app->formatter->asDecimal(83.5), $parent->sumAverage());

        $I->amOnRoute('/applicant-grade/view', ['applicantId' => $other->id, 'id' => $grade->id]);
        $I->seeResponseCodeIs(404);
    }

    public function documentUploadRequiresPdfAndCannotCrossApplicantContext(FunctionalTester $I): void
    {
        $I->amLoggedInAs(1);
        $I->amOnRoute('/applicant/index');
        DisposableDatabase::assertSeparate(Yii::$app->getDb());
        $period = new AdmissionPeriod(['title' => 'Related document period']);
        $document = new Document(['title' => 'Synthetic document type']);
        Assert::assertTrue($period->save());
        Assert::assertTrue($document->save());
        $parent = new Applicant(['admission_period_id' => $period->id]);
        $other = new Applicant(['admission_period_id' => $period->id]);
        Assert::assertTrue($parent->save());
        Assert::assertTrue($other->save());

        $url = Url::toRoute(['/applicant-document/create', 'applicantId' => $parent->id]);
        $data = ['ApplicantDocument' => ['document_id' => $document->id, 'document_status' => 2]];
        $I->sendAjaxPostRequest($url, $data);
        $I->dontSeeRecord(ApplicantDocument::class, ['applicant_id' => $parent->id]);
        $file = $I->makeUploadFile('synthetic.pdf', "%PDF-1.4\n%%EOF\n", 'application/pdf');
        $I->sendMultipartPost($url, $data, ['ApplicantDocument[file]' => $file]);
        $saved = $I->grabRecord(ApplicantDocument::class, ['applicant_id' => $parent->id]);
        Assert::assertInstanceOf(ApplicantDocument::class, $saved);
        Assert::assertMatchesRegularExpression('/\A[a-f0-9]{32}\.pdf\z/', $saved->file_name);
        $path = Yii::getAlias('@storage/runtime/applicant-documents') . '/' . $saved->file_name;
        try {
            Assert::assertFileExists($path);
            Assert::assertSame(ApplicantDocument::DOCUMENT_STATUS_PENDING, (int) $saved->document_status);
            $I->amOnRoute('/applicant-document/file', ['applicantId' => $other->id, 'id' => $saved->id]);
            $I->seeResponseCodeIs(404);
            $I->amOnRoute('/applicant-document/file', ['applicantId' => $parent->id, 'id' => $saved->id]);
            $I->seeResponseCodeIs(200);

            $invalid = $I->makeUploadFile('synthetic.txt', 'Invalid replacement', 'text/plain');
            $I->sendMultipartPost(Url::toRoute(['/applicant-document/update', 'applicantId' => $parent->id, 'id' => $saved->id]), [
                'ApplicantDocument' => ['document_id' => $document->id],
                'verlock' => $saved->verlock,
            ], ['ApplicantDocument[file]' => $invalid]);
            $I->seeRecord(ApplicantDocument::class, ['id' => $saved->id, 'file_name' => $saved->file_name]);
            Assert::assertFileExists($path);
        } finally {
            if (is_file($path)) {
                unlink($path);
            }
        }
    }
}
