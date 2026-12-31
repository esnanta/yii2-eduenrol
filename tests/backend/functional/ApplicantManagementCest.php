<?php

namespace tests\backend\functional;

use common\models\project\AdmissionPeriod;
use common\models\project\Applicant;
use common\models\project\ApplicantGrade;
use common\models\project\ApplicantAlmamater;
use common\models\project\ApplicantFamily;
use yii\base\Event;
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
        $year = (new \DateTimeImmutable('now', new \DateTimeZone('Asia/Jakarta')))->format('y');
        Assert::assertMatchesRegularExpression('/^MBA' . $year . '[0-9]{5,10}$/D', $applicant->record_number);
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
        $I->sendAjaxPostRequest(Url::toRoute(['/applicant/update', 'id' => $applicant->id]), [
            'verlock' => $applicant->verlock,
            'Applicant' => ['title' => 'Edited Applicant', 'record_number' => 'FORGED'],
        ]);
        $I->seeRecord(Applicant::class, [
            'id' => $applicant->id,
            'title' => 'Edited Applicant',
            'record_number' => $applicant->record_number,
        ]);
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
        Assert::assertTrue($applicant->getApplicantGrades()->exists());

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
        Assert::assertTrue($semester->save());
        $parent = new Applicant(['admission_period_id' => $period->id]);
        $other = new Applicant(['admission_period_id' => $period->id]);
        Assert::assertTrue($parent->save());
        Assert::assertTrue($other->save());
        Assert::assertNotSame($parent->record_number, $other->record_number);

        Assert::assertTrue($course->save());
        $initialCount = (int) $parent->getApplicantGrades()->count();

        $I->amOnRoute('/applicant-grade/index', ['applicantId' => $parent->id]);
        $I->seeResponseCodeIs(200);
        $I->dontSeeRecord(ApplicantGrade::class, ['applicant_id' => $parent->id, 'course_id' => $course->id]);
        Assert::assertSame(Yii::$app->formatter->asDecimal(0), $parent->sumAverage());
        $url = Url::toRoute(['/applicant-grade/create', 'applicantId' => $parent->id]);
        $data = ['semester_id' => $semester->id, 'course_id' => $course->id, 'grade' => '83.5'];
        $I->sendAjaxPostRequest($url, ['ApplicantGrade' => $data + ['applicant_id' => $other->id]]);
        $I->seeResponseCodeIs(400);
        $I->sendAjaxPostRequest($url, ['ApplicantGrade' => $data + ['admission_period_id' => $period->id + 1]]);
        $I->seeResponseCodeIs(400);
        $I->sendAjaxPostRequest($url, ['ApplicantGrade' => $data]);
        $grade = $I->grabRecord(ApplicantGrade::class, ['applicant_id' => $parent->id, 'course_id' => $course->id]);
        Assert::assertInstanceOf(ApplicantGrade::class, $grade);
        Assert::assertSame((int) $period->id, (int) $grade->admission_period_id);
        Assert::assertSame(Yii::$app->formatter->asDecimal(round(83.5 / ($initialCount + 1), 2, PHP_ROUND_HALF_UP)), $parent->sumAverage());

        $I->sendAjaxPostRequest($url, ['ApplicantGrade' => $data]);
        Assert::assertSame($initialCount + 1, (int) $parent->getApplicantGrades()->count());
        $zeroCourse = new Course(['title' => 'Zero grade course']);
        Assert::assertTrue($zeroCourse->save());
        $I->sendAjaxPostRequest($url, ['ApplicantGrade' => [
            'semester_id' => $semester->id,
            'course_id' => $zeroCourse->id,
            'grade' => 0,
        ]]);
        Assert::assertSame(Yii::$app->formatter->asDecimal(round(83.5 / ($initialCount + 2), 2, PHP_ROUND_HALF_UP)), $parent->sumAverage());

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
        $I->sendMultipartPost($url, $data, ['ApplicantDocument' => ['file' => $file]]);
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
            ], ['ApplicantDocument' => ['file' => $invalid]]);
            $I->seeRecord(ApplicantDocument::class, ['id' => $saved->id, 'file_name' => $saved->file_name]);
            Assert::assertFileExists($path);

            $I->sendAjaxPostRequest(Url::toRoute(['/applicant/finalize', 'id' => $parent->id]), [
                'verlock' => $parent->verlock,
            ]);
            $I->seeRecord(Applicant::class, ['id' => $parent->id, 'final_status' => Applicant::FINAL_STATUS_FINALIZED]);
            $I->amOnRoute('/applicant-document/update', ['applicantId' => $parent->id, 'id' => $saved->id]);
            $I->seeResponseCodeIs(409);

            $route = '/applicant-document/review';
            $params = ['applicantId' => $parent->id, 'id' => $saved->id];
            $review = Url::toRoute([$route] + $params);
            $I->amOnRoute($route, $params);
            $I->seeResponseCodeIs(405);
            $I->sendAjaxPostRequest($review, ['verlock' => $saved->verlock, 'document_status' => 99]);
            $I->seeResponseCodeIs(400);
            $I->sendAjaxPostRequest($review, ['verlock' => $saved->verlock, 'document_status' => ApplicantDocument::DOCUMENT_STATUS_APPROVED]);
            $I->seeRecord(ApplicantDocument::class, ['id' => $saved->id, 'document_status' => ApplicantDocument::DOCUMENT_STATUS_APPROVED]);
            $I->sendAjaxPostRequest($review, ['verlock' => $saved->verlock, 'document_status' => ApplicantDocument::DOCUMENT_STATUS_REJECTED]);
            $I->seeResponseCodeIs(409);
            $nextVersion = (int) $saved->verlock + 1;
            $I->sendAjaxPostRequest($review, ['verlock' => $nextVersion, 'document_status' => ApplicantDocument::DOCUMENT_STATUS_REJECTED]);
            $I->seeRecord(ApplicantDocument::class, ['id' => $saved->id, 'document_status' => ApplicantDocument::DOCUMENT_STATUS_REJECTED]);

            $preview = ['applicantId' => $parent->id, 'id' => $saved->id, 'disposition' => 'inline'];
            $I->amOnRoute('/applicant-document/file', $preview);
            $I->seeResponseCodeIs(200);
            Assert::assertStringStartsWith('inline;', Yii::$app->getResponse()->headers->get('Content-Disposition') ?? '');

            $I->amLoggedInAs(2);
            $I->sendAjaxPostRequest($review, ['verlock' => $nextVersion + 1, 'document_status' => ApplicantDocument::DOCUMENT_STATUS_PENDING]);
            $I->seeResponseCodeIs(403);
            $I->amOnRoute('/applicant-document/file', $preview);
            $I->seeResponseCodeIs(403);

            $I->amLoggedInAs(1);
            $I->sendAjaxPostRequest(Url::toRoute(['/applicant/reopen', 'id' => $parent->id]), [
                'verlock' => (int) $parent->verlock + 1,
            ]);
            $I->sendAjaxPostRequest(Url::toRoute(['/applicant-document/delete'] + $params), [
                'verlock' => $nextVersion + 1,
            ]);
            $I->dontSeeRecord(ApplicantDocument::class, ['id' => $saved->id]);
            Assert::assertTrue(ApplicantDocument::find()->deleted()->andWhere(['id' => $saved->id])->exists());
            Assert::assertFileExists($path);
            $I->amOnRoute('/applicant-document/file', $preview);
            $I->seeResponseCodeIs(404);
        } finally {
            if (is_file($path)) {
                unlink($path);
            }
        }
    }

    public function initializationPreservesExistingRowsAndDoesNotRunOnUpdate(FunctionalTester $I): void
    {
        DisposableDatabase::assertSeparate(Yii::$app->getDb());
        $office = new Office(['title' => 'Applicant initialization office']);
        $period = new AdmissionPeriod(['title' => 'Applicant initialization period']);
        Assert::assertTrue($office->save());
        Assert::assertTrue($period->save());
        $applicant = new Applicant(['office_id' => $office->id, 'admission_period_id' => $period->id]);
        Assert::assertTrue($applicant->save());
        Assert::assertEqualsCanonicalizing([3, 4], $applicant->getApplicantAlmamaters()->select('educational_stage_id')->column());
        Assert::assertEqualsCanonicalizing([1, 2, 3], $applicant->getApplicantFamilies()->select('family_type')->column());
        Assert::assertFalse($applicant->getApplicantDocuments()->exists());

        $courses = Course::find()->indexBy('id')->all();
        $semesterIds = Semester::find()->select('id')->column();
        $grades = $applicant->getApplicantGrades()->all();
        Assert::assertCount(count($courses) * count($semesterIds), $grades);
        $keys = [];
        foreach ($grades as $grade) {
            Assert::assertContains($grade->semester_id, $semesterIds);
            Assert::assertArrayHasKey($grade->course_id, $courses);
            Assert::assertArrayNotHasKey("$grade->course_id:$grade->semester_id", $keys);
            $keys["$grade->course_id:$grade->semester_id"] = true;
            Assert::assertSame($courses[$grade->course_id]->title, $grade->title);
            Assert::assertSame(0.0, (float) $grade->grade);
        }
        foreach (array_merge($grades, $applicant->getApplicantFamilies()->all(), $applicant->getApplicantAlmamaters()->all()) as $child) {
            Assert::assertSame((int) $applicant->id, (int) $child->applicant_id);
            Assert::assertSame((int) $office->id, (int) $child->office_id);
            Assert::assertSame((int) $period->id, (int) $child->admission_period_id);
        }

        $family = $applicant->getApplicantFamilies()->andWhere(['family_type' => ApplicantFamily::FAMILY_TYPE_FATHER])->one();
        $family->title = 'Edited family member';
        Assert::assertTrue($family->save());
        $school = $applicant->getApplicantAlmamaters()->andWhere(['educational_stage_id' => 3])->one();
        Assert::assertSame(1, $school->delete());
        $applicant->addChildData();
        Assert::assertSame(2, (int) $applicant->getApplicantAlmamaters()->withDeleted()->count());
        Assert::assertSame(1, (int) $applicant->getApplicantAlmamaters()->count());
        Assert::assertSame(3, (int) $applicant->getApplicantFamilies()->count());
        Assert::assertSame(count($grades), (int) $applicant->getApplicantGrades()->count());
        Assert::assertSame('Edited family member', ApplicantFamily::findOne($family->id)->title);

        $newCourse = new Course(['title' => 'Added after applicant creation']);
        Assert::assertTrue($newCourse->save());
        $applicant->title = 'Updated applicant';
        Assert::assertTrue($applicant->save());
        Assert::assertFalse($applicant->getApplicantGrades()->andWhere(['course_id' => $newCourse->id])->exists());
    }

    public function creationRollsBackWhenAChildCannotBeSaved(FunctionalTester $I): void
    {
        DisposableDatabase::assertSeparate(Yii::$app->getDb());
        $period = new AdmissionPeriod(['title' => 'Rollback test period']);
        Assert::assertTrue($period->save());
        $schoolCount = (int) ApplicantAlmamater::find()->withDeleted()->count();
        $year = (new \DateTimeImmutable('now', new \DateTimeZone('Asia/Jakarta')))->format('y');
        $counter = (new \yii\db\Query())->select('counter')->from('{{%counter}}')->where(['id' => 'MBA' . $year]);
        $sequence = $counter->scalar(Yii::$app->getDb());
        $cancel = static function ($event): void {
            $event->isValid = false;
        };
        Event::on(ApplicantFamily::class, ApplicantFamily::EVENT_BEFORE_INSERT, $cancel);
        try {
            $this->expectInitializationFailure($period->id);
        } finally {
            Event::off(ApplicantFamily::class, ApplicantFamily::EVENT_BEFORE_INSERT, $cancel);
        }
        $I->dontSeeRecord(Applicant::class, ['title' => 'Applicant rolled back']);
        Assert::assertSame($schoolCount, (int) ApplicantAlmamater::find()->withDeleted()->count());
        Assert::assertSame($sequence, $counter->scalar(Yii::$app->getDb()));
    }

    private function expectInitializationFailure(int $periodId): void
    {
        try {
            (new Applicant(['title' => 'Applicant rolled back', 'admission_period_id' => $periodId]))->save();
        } catch (\RuntimeException $exception) {
            Assert::assertStringStartsWith('Unable to initialize ApplicantFamily:', $exception->getMessage());
            return;
        }
        Assert::fail('Expected the child insert cancellation to roll back applicant creation.');
    }

    public function administratorManagesPeriodsWithAnInclusiveRegistrationWindow(FunctionalTester $I): void
    {
        $I->amLoggedInAs(1);
        $I->amOnRoute('/admission-period/index');
        $I->seeResponseCodeIs(200);
        $I->seeElement('.main-sidebar a[href*="/admission-period/index"]');
        $I->see('Transactions', '.main-sidebar');
        $I->seeElement('.main-sidebar a[href*="/applicant/index"]');
        DisposableDatabase::assertSeparate(Yii::$app->getDb());

        $url = Url::toRoute(['/admission-period/create']);
        foreach (['Previously active period', 'Currently active period'] as $title) {
            $I->sendAjaxPostRequest($url, ['AdmissionPeriod' => [
                'title' => $title,
                'date_start' => '2027-01-01 01:00:00',
                'date_end' => '2027-01-01 09:00:00',
                'is_active' => AdmissionPeriod::ENABLED,
                'view_counter' => 99,
            ]]);
        }
        $I->seeRecord(AdmissionPeriod::class, ['title' => 'Previously active period', 'is_active' => AdmissionPeriod::DISABLED]);
        $active = $I->grabRecord(AdmissionPeriod::class, ['title' => 'Currently active period']);
        Assert::assertInstanceOf(AdmissionPeriod::class, $active);
        Assert::assertSame(0, (int) $active->view_counter);
        Assert::assertTrue($active->isWithinRegistrationWindow(new \DateTimeImmutable('2027-01-01T01:00:00+07:00')));
        Assert::assertTrue($active->isWithinRegistrationWindow(new \DateTimeImmutable('2027-01-01T09:00:00+07:00')));
        Assert::assertFalse($active->isWithinRegistrationWindow(new \DateTimeImmutable('2027-01-01T09:00:01+07:00')));
        $start = new \DateTimeImmutable('2027-01-01T01:00:00+07:00');
        $active->is_open_registration = AdmissionPeriod::DISABLED;
        $active->is_using_comingsoon = AdmissionPeriod::ENABLED;
        $active->days_for_comingsoon = 10;
        Assert::assertTrue($active->isPublicRegistrationAvailable($start, true));
        Assert::assertFalse($active->isPublicRegistrationAvailable($start, false));
        $I->amOnRoute('/admission-period/index', ['AdmissionPeriodSearch' => ['date_start_to' => '2026-12-31']]);
        $I->dontSee('Currently active period', '.grid-view');


        $I->amLoggedInAs(2);
        $I->amOnRoute('/admission-period/index');
        $I->seeResponseCodeIs(403);

        $auth = Yii::$app->getAuthManager();
        $auth->assign($auth->getPermission('admissionPeriod.index'), 2);
        $I->amLoggedInAs(2);
        $I->amOnRoute('/admission-period/index');
        $I->seeResponseCodeIs(200);
        $I->seeElement('.main-sidebar a[href*="/admission-period/index"]');
        $I->dontSeeElement('.main-sidebar a[href*="/applicant/index"]');
    }

    public function finalizationAndReopeningRequirePostAndTheCurrentVersion(FunctionalTester $I): void
    {
        $I->amLoggedInAs(1);
        $I->amOnRoute('/applicant/index');
        DisposableDatabase::assertSeparate(Yii::$app->getDb());
        $period = new AdmissionPeriod(['title' => 'Workflow fixture period']);
        Assert::assertTrue($period->save());
        $applicant = new Applicant(['admission_period_id' => $period->id]);
        Assert::assertTrue($applicant->save());

        $params = ['id' => $applicant->id];
        $finalize = Url::toRoute(['/applicant/finalize'] + $params);
        $reopen = Url::toRoute(['/applicant/reopen'] + $params);
        $I->amOnRoute('/applicant/finalize', $params);
        $I->seeResponseCodeIs(405);
        $I->sendAjaxPostRequest($finalize, ['verlock' => $applicant->verlock]);
        $finalized = $I->grabRecord(Applicant::class, $params);
        Assert::assertInstanceOf(Applicant::class, $finalized);
        Assert::assertSame(Applicant::FINAL_STATUS_FINALIZED, (int) $finalized->final_status);
        Assert::assertNotEmpty($finalized->date_final);
        $I->sendAjaxPostRequest($reopen, ['verlock' => $applicant->verlock]);
        $I->seeResponseCodeIs(409);
        $I->sendAjaxPostRequest($reopen, ['verlock' => $finalized->verlock]);
        $I->seeRecord(Applicant::class, $params + ['final_status' => Applicant::FINAL_STATUS_OPEN, 'date_final' => null]);

        $I->amLoggedInAs(2);
        $I->sendAjaxPostRequest($finalize, ['verlock' => (int) $finalized->verlock + 1]);
        $I->seeResponseCodeIs(403);
    }

    public function approvalRequiresFinalizationAndResetBeforeReopening(FunctionalTester $I): void
    {
        $I->amLoggedInAs(1);
        $I->amOnRoute('/applicant/index');
        DisposableDatabase::assertSeparate(Yii::$app->getDb());
        $period = new AdmissionPeriod(['title' => 'Approval fixture period']);
        Assert::assertTrue($period->save());
        $applicant = new Applicant(['admission_period_id' => $period->id]);
        Assert::assertTrue($applicant->save());
        $id = ['id' => $applicant->id];
        $post = static function (string $action, int $version) use ($I, $id): void {
            $I->sendAjaxPostRequest(Url::toRoute(['/applicant/' . $action] + $id), ['verlock' => $version]);
        };
        $version = (int) $applicant->verlock;
        $I->amOnRoute('/applicant/approve', $id);
        $I->seeResponseCodeIs(405);
        $post('approve', $version);
        $I->seeResponseCodeIs(409);
        $post('reject', $version);
        $I->seeResponseCodeIs(409);
        $post('finalize', $version++);

        $I->amOnRoute('/applicant/update', $id);
        $I->seeResponseCodeIs(409);
        $I->amOnRoute('/applicant-family/create', ['applicantId' => $applicant->id]);
        $I->seeResponseCodeIs(409);
        $family = $applicant->getApplicantFamilies()->one();
        Assert::assertInstanceOf(ApplicantFamily::class, $family);
        $I->sendAjaxPostRequest(Url::toRoute(['/applicant-family/update', 'applicantId' => $applicant->id, 'id' => $family->id]), [
            'verlock' => $family->verlock,
            'ApplicantFamily' => ['title' => 'Forged finalized update'],
        ]);
        $I->seeResponseCodeIs(409);
        $I->seeRecord(ApplicantFamily::class, ['id' => $family->id, 'title' => $family->title, 'verlock' => $family->verlock]);
        $post('approve', $version - 1);
        $I->seeResponseCodeIs(409);
        $start = time();
        $post('approve', $version++);
        $decision = $I->grabRecord(Applicant::class, $id);
        Assert::assertInstanceOf(Applicant::class, $decision);
        Assert::assertSame(Applicant::APPROVAL_STATUS_APPROVED, (int) $decision->approval_status);
        Assert::assertSame(1, (int) $decision->approved_by);
        Assert::assertGreaterThanOrEqual($start, (int) $decision->date_approval);
        Assert::assertLessThanOrEqual(time(), (int) $decision->date_approval);

        $I->amOnRoute('/applicant/view', $id);
        foreach (['Personal Information', 'Almamater', 'Family', 'Grades', 'Documents'] as $label) {
            $I->see($label, '.applicant-sections');
        }
        $I->click('Grades', '.applicant-sections');
        $I->seeResponseCodeIs(200);
        $I->see('Grades', '.applicant-sections .active');
        $I->seeInCurrentUrl('applicantId=' . $applicant->id);
        $I->click('Personal Information', '.applicant-sections');
        $I->seeResponseCodeIs(200);
        $I->see('Personal Information', '.applicant-sections .active');

        $post('reject', $version);
        $I->seeResponseCodeIs(409);
        $post('reopen', $version);
        $I->seeResponseCodeIs(409);
        $post('reset-approval', $version++);
        $I->seeRecord(Applicant::class, $id + [
            'approval_status' => Applicant::APPROVAL_STATUS_PENDING,
            'date_approval' => null,
            'approved_by' => null,
        ]);
        $rejectionStarted = time();
        $post('reject', $version++);
        $rejected = $I->grabRecord(Applicant::class, $id);
        Assert::assertInstanceOf(Applicant::class, $rejected);
        Assert::assertSame(Applicant::APPROVAL_STATUS_REJECTED, (int) $rejected->approval_status);
        Assert::assertSame(1, (int) $rejected->approved_by);
        Assert::assertGreaterThanOrEqual($rejectionStarted, (int) $rejected->date_approval);
        Assert::assertLessThanOrEqual(time(), (int) $rejected->date_approval);
        $post('approve', $version);
        $I->seeResponseCodeIs(409);
        $post('reset-approval', $version++);
        $post('reopen', $version++);
        $I->amOnRoute('/applicant/update', $id);
        $I->seeResponseCodeIs(200);
        $I->amLoggedInAs(2);
        $post('approve', $version);
        $I->seeResponseCodeIs(403);
    }

    public function allocatorSkipsNumbersAlreadyUsedByHistoricalApplicants(FunctionalTester $I): void
    {
        DisposableDatabase::assertSeparate(Yii::$app->getDb());
        $period = new AdmissionPeriod(['title' => 'Historical number fixture']);
        Assert::assertTrue($period->save());
        $historical = new Applicant(['admission_period_id' => $period->id]);
        Assert::assertTrue($historical->save());
        $prefix = substr($historical->record_number, 0, 5);
        $sequence = (int) substr($historical->record_number, 5);
        $collision = $prefix . str_pad((string) ($sequence + 1), 5, '0', STR_PAD_LEFT);
        Applicant::updateAll(['record_number' => $collision, 'is_deleted' => 1], ['id' => $historical->id]);

        $next = new Applicant(['admission_period_id' => $period->id]);
        Assert::assertTrue($next->save());
        Assert::assertSame($prefix, substr($next->record_number, 0, 5));
        Assert::assertGreaterThan($sequence + 1, (int) substr($next->record_number, 5));
        Assert::assertTrue(Applicant::find()->deleted()->andWhere(['id' => $historical->id, 'record_number' => $collision])->exists());
    }
}
