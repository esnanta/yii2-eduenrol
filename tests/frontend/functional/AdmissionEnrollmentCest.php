<?php

namespace tests\frontend\functional;

use common\models\project\AdmissionPeriod;
use common\models\project\Applicant;
use common\models\project\ApplicantDocument;
use common\models\project\Course;
use common\models\project\Document;
use common\models\project\Office;
use common\models\project\Semester;
use common\models\User;
use common\models\UserProfile;
use DateTimeImmutable;
use DateTimeZone;
use PHPUnit\Framework\Assert;
use tests\common\_support\DisposableDatabase;
use tests\frontend\FunctionalTester;
use Yii;
use yii\helpers\Url;

final class AdmissionEnrollmentCest
{
    public function openPeriodRequiresAnAuthenticatedPostAndAllowsOneEnrollmentPerAccount(
        FunctionalTester $I
    ): void {
        DisposableDatabase::assertSeparate(Yii::$app->getDb());
        $office = Office::findOne(1) ?? new Office(['id' => 1]);
        $office->title = 'Enrollment test office';
        Assert::assertTrue($office->save(), json_encode($office->getErrors()));
        $period = $this->createPeriod('-1 day', '+1 day');
        $user = $this->createUser();
        $url = Url::toRoute(['/applicant/enroll']);

        $I->amOnRoute('/site/index');
        $I->see($period->title, 'h1');
        $I->seeLink('Register');
        $I->dontSeeElement('#admission-enrollment-form');
        $I->haveHttpHeader('Accept', 'application/json');
        $I->sendAjaxPostRequest($url);
        $I->seeResponseCodeIs(403);
        $I->deleteHeader('Accept');
        Assert::assertFalse(Applicant::find()->where(['user_id' => $user->id])->exists());

        $I->amLoggedInAs((int) $user->id);
        $I->amOnRoute('/user/default/index');
        $I->seeLink('Admission registration');
        $I->dontSeeLink('Register');
        $I->click('Admission registration', '#sidebarnav');
        $I->seeElement('#admission-enrollment-form');
        $I->amOnRoute('/applicant/enroll');
        $I->seeResponseCodeIs(405);
        $I->amOnRoute('/site/index');
        $I->seeElement('#admission-enrollment-form');
        $I->stopFollowingRedirects();
        $I->submitForm('#admission-enrollment-form', []);
        $I->seeResponseCodeIs(303);
        $I->startFollowingRedirects();

        $query = Applicant::find()->where(['user_id' => $user->id]);
        $applicant = $query->one();
        Assert::assertInstanceOf(Applicant::class, $applicant);
        Assert::assertSame((int) $period->id, (int) $applicant->admission_period_id);
        Assert::assertSame(1, (int) $applicant->office_id);
        Assert::assertMatchesRegularExpression('/^MBA\d{7,}$/', $applicant->record_number);
        Assert::assertSame(2, (int) $applicant->getApplicantAlmamaters()->count());
        Assert::assertSame(3, (int) $applicant->getApplicantFamilies()->count());

        $I->amOnRoute('/site/index');
        $I->seeLink('Summary');
        $I->dontSeeLink('Admission registration');
        $I->see($applicant->record_number, '#psb');
        $I->dontSeeElement('#admission-enrollment-form');
        $this->createPeriod('-2 hours', '+2 hours');
        $I->sendAjaxPostRequest($url);
        $I->seeResponseCodeIs(409);
        Assert::assertSame(1, (int) $query->count());
    }

    public function enrollmentIsRejectedBeforeAndAfterTheRegistrationWindow(FunctionalTester $I): void
    {
        DisposableDatabase::assertSeparate(Yii::$app->getDb());
        $user = $this->createUser();
        $I->amLoggedInAs((int) $user->id);
        $url = Url::toRoute(['/applicant/enroll']);

        foreach ([['+1 day', '+2 days'], ['-2 days', '-1 day']] as [$start, $end]) {
            $this->createPeriod($start, $end);
            $I->amOnRoute('/user/default/index');
            $I->dontSeeLink('Admission registration');
            $I->amOnRoute('/site/index');
            $I->dontSeeElement('#admission-enrollment-form');
            $I->sendAjaxPostRequest($url);
            $I->seeResponseCodeIs(403);
            Assert::assertFalse(Applicant::find()->where(['user_id' => $user->id])->exists());
        }
    }

    public function applicantCanEditOnlyOwnDataUntilFinalization(FunctionalTester $I): void
    {
        DisposableDatabase::assertSeparate(Yii::$app->getDb());
        foreach ([Semester::class, Course::class] as $referenceClass) {
            if (!$referenceClass::find()->exists()) {
                Assert::assertTrue((new $referenceClass(['title' => 'PSB test reference', 'sequence' => 1]))->save());
            }
        }
        $period = $this->createPeriod('-1 day', '+1 day');
        $user = $this->createUser();
        $other = $this->createUser('other-enrollment-test');
        $applicant = $this->createApplicant($user, $period);
        $otherApplicant = $this->createApplicant($other, $period);
        $school = $applicant->getApplicantAlmamaters()->andWhere(['educational_stage_id' => 3])->one();
        $family = $applicant->getApplicantFamilies()->andWhere(['family_type' => 1])->one();
        $grade = $applicant->getApplicantGrades()->one();
        $otherGrade = $otherApplicant->getApplicantGrades()->one();
        Assert::assertNotNull($grade);
        Assert::assertNotNull($otherGrade);

        $I->amOnRoute('/applicant/summary');
        $I->seeElement('#login-form');
        $I->amLoggedInAs((int) $user->id);
        $I->amOnRoute('/applicant/summary', ['id' => $otherApplicant->id]);
        $I->see($applicant->record_number);
        $I->dontSee($otherApplicant->record_number);
        $I->amOnRoute('/applicant/view');
        $I->seeElement('a#edit-applicant');
        $I->seeElement('#applicant-photo-modal #applicant-photo-form');
        $I->seeElement('#change-applicant-photo[data-bs-target="#applicant-photo-modal"]');
        $I->seeNumberOfElements('#applicant-detail table', 6);
        $I->seeNumberOfElements('#applicant-detail table tr', 33);
        $I->dontSeeElement('#applicant-edit-form');
        $I->amOnRoute('/applicant/update');
        $I->seeElement('#applicant-edit-form');
        foreach ([3, 4] as $edu) {
            $I->amOnRoute('/applicant/almamater', ['edu' => $edu]);
            $I->seeResponseCodeIs(200);
            $I->seeElement('a#edit-almamater');
            $I->seeNumberOfElements('#almamater-detail table', 5);
            $I->seeNumberOfElements('#almamater-detail table tr', 17);
            $I->dontSeeElement('#applicant-edit-form');
            $I->amOnRoute('/applicant/almamater-update', ['edu' => $edu]);
            $I->seeElement('#applicant-edit-form');
        }
        foreach ([1, 2, 3] as $type) {
            $I->amOnRoute('/applicant/family', ['type' => $type]);
            $I->seeResponseCodeIs(200);
            $I->seeElement('a#edit-family');
            $I->seeNumberOfElements('#family-detail table', 3);
            $I->seeNumberOfElements('#family-detail table tr', 15);
            $I->dontSeeElement('#applicant-edit-form');
            $I->amOnRoute('/applicant/family-update', ['type' => $type]);
            $I->seeResponseCodeIs(200);
            $I->seeElement('#applicant-edit-form');
            $I->seeElement('#sidebarnav a.active[aria-current="page"][href*="type=' . $type . '"]');
        }
        $I->amOnRoute('/applicant/summary');
        $printRoutes = ['print-card', 'print-card-achievement', 'print-document'];
        foreach ($printRoutes as $route) {
            $I->seeElement('button#' . $route . '[disabled]');
        }
        foreach ($printRoutes as $route) {
            $I->amOnRoute('/applicant/' . $route);
            $I->seeResponseCodeIs(403);
        }
        $I->amOnRoute('/applicant/grade', ['id' => $otherGrade->id]);
        $I->seeResponseCodeIs(404);

        $updates = [
            [['/applicant/view'], $applicant, ['title' => 'Synthetic profile', 'user_id' => $other->id, 'final_status' => 2]],
            [['/applicant/almamater', 'edu' => 3], $school, ['title' => 'Synthetic school', 'educational_stage_id' => 4]],
            [['/applicant/family', 'type' => 1], $family, ['title' => 'Synthetic relative', 'family_type' => 2]],
            [['/applicant/grade', 'id' => $grade->id], $grade, ['grade' => '87.50', 'applicant_id' => $otherApplicant->id]],
        ];
        foreach ($updates as [$route, $model, $data]) {
            $I->sendAjaxPostRequest(Url::toRoute($route), [
                $model->formName() => $data,
                'verlock' => $model->verlock,
            ]);
            Assert::assertTrue($model->refresh());
        }
        Assert::assertSame('Synthetic profile', $applicant->title);
        Assert::assertSame((int) $user->id, (int) $applicant->user_id);
        Assert::assertSame(Applicant::FINAL_STATUS_OPEN, (int) $applicant->final_status);
        Assert::assertSame('Synthetic school', $school->title);
        Assert::assertSame(3, (int) $school->educational_stage_id);
        Assert::assertSame('Synthetic relative', $family->title);
        Assert::assertSame(1, (int) $family->family_type);
        Assert::assertSame(87.5, (float) $grade->grade);
        Assert::assertSame((int) $applicant->id, (int) $grade->applicant_id);
        Assert::assertSame(2, (int) $applicant->getApplicantAlmamaters()->count());
        Assert::assertSame(3, (int) $applicant->getApplicantFamilies()->count());

        $I->sendAjaxPostRequest(Url::toRoute(['/applicant/view']), [
            'Applicant' => ['title' => 'Stale edit'], 'verlock' => (int) $applicant->verlock - 1,
        ]);
        $I->seeResponseCodeIs(409);
        $I->amOnRoute('/applicant/final');
        $I->seeResponseCodeIs(405);
        $version = $applicant->verlock;
        $I->sendAjaxPostRequest(Url::toRoute(['/applicant/final']), ['verlock' => $version]);
        Assert::assertTrue($applicant->refresh());
        Assert::assertSame(Applicant::FINAL_STATUS_FINALIZED, (int) $applicant->final_status);
        $I->amOnRoute('/applicant/summary');
        foreach ($printRoutes as $route) {
            $I->seeElement('a#' . $route . '[href]');
        }
        $I->seeElement('#sidebarnav a.active[aria-current="page"]');
        $I->seeNumberOfElements('#sidebarnav ul.collapse', 3);
        $I->dontSeeElement('#sidebarnav ul.collapse.show');
        $I->seeNumberOfElements('#sidebarnav button[data-bs-toggle="collapse"][aria-expanded="false"]', 3);
        $I->see('Finalized', '#applicant-finalization-status');
        $I->see(Yii::$app->formatter->asDatetime($applicant->date_final), '#applicant-finalization-status');
        $I->dontSee('Completion progress');
        $I->dontSee('Use the completion indicators as a guide before finalizing.');
        $I->amOnRoute('/applicant/almamater', ['edu' => 3]);
        $I->see('Synthetic school');
        $I->seeElement('button#edit-almamater[disabled]');
        $I->dontSeeElement('#applicant-edit-form');
        $I->amOnRoute('/applicant/almamater-update', ['edu' => 3]);
        $I->seeResponseCodeIs(409);
        $I->amOnRoute('/applicant/family', ['type' => 1]);
        $I->see('Synthetic relative');
        $I->seeElement('button#edit-family[disabled]');
        $I->dontSeeElement('#applicant-edit-form');
        $I->amOnRoute('/applicant/family-update', ['type' => 1]);
        $I->seeResponseCodeIs(409);
        $I->amOnRoute('/applicant/family', ['type' => 2]);
        $I->seeElement('#sidebarnav a.active[aria-current="page"][href*="type=2"]');
        $I->dontSeeElement('#sidebarnav a.active[href*="type=1"]');
        $I->seeNumberOfElements('#sidebarnav ul.collapse.show', 1);
        $I->seeElement('#sidebar-group-ti-users.show');
        $I->seeElement('button[aria-controls="sidebar-group-ti-users"][aria-expanded="true"]');
        foreach ($printRoutes as $route) {
            $I->amOnRoute('/applicant/' . $route, ['id' => $otherApplicant->id, 'edit' => 't']);
            $I->seeResponseCodeIs(200);
            $I->see($applicant->record_number);
            $I->dontSee($otherApplicant->record_number);
            $I->dontSeeElement('.left-sidebar');
            $I->dontSeeElement('form');
        }
        $I->amOnRoute('/applicant/view');
        $I->seeElement('button#edit-applicant[disabled]');
        $I->dontSeeElement('#applicant-photo-form');
        $I->dontSeeElement('#applicant-photo-modal');
        $I->seeElement('button#change-applicant-photo[disabled]');
        $I->amOnRoute('/applicant/update');
        $I->seeResponseCodeIs(409);
        $I->sendAjaxPostRequest(Url::toRoute(['/applicant/photo-save']), ['verlock' => $applicant->verlock]);
        $I->seeResponseCodeIs(409);
        $I->amOnRoute('/user/default/index');
        $I->seeResponseCodeIs(200);
        $I->seeLink('Summary');
        $I->dontSeeLink('Admission registration');
        foreach ([Applicant::APPROVAL_STATUS_APPROVED, Applicant::APPROVAL_STATUS_REJECTED] as $status) {
            Assert::assertTrue($applicant->changeApprovalStatus($status, (int) $other->id));
            $I->amOnRoute('/user/default/index');
            $I->seeLink('Summary');
            $I->dontSeeLink('Admission registration');
            Assert::assertTrue($applicant->changeApprovalStatus(Applicant::APPROVAL_STATUS_PENDING, (int) $other->id));
        }
        $I->sendAjaxPostRequest(Url::toRoute(['/applicant/final']), ['verlock' => $applicant->verlock]);
        $I->seeResponseCodeIs(409);
        $I->amOnRoute('/applicant/document-create');
        $I->seeResponseCodeIs(409);
        foreach ($updates as [$route, $model, $data]) {
            $I->sendAjaxPostRequest(Url::toRoute($route), [
                $model->formName() => $data, 'verlock' => $model->verlock,
            ]);
            $I->seeResponseCodeIs(409);
        }
    }

    public function documentsArePrivateAndOnlyPendingDocumentsCanChange(FunctionalTester $I): void
    {
        DisposableDatabase::assertSeparate(Yii::$app->getDb());
        $period = $this->createPeriod('-1 day', '+1 day');
        $user = $this->createUser();
        $other = $this->createUser('other-document-test');
        $applicant = $this->createApplicant($user, $period);
        $this->createApplicant($other, $period);
        $type = new Document(['title' => 'Synthetic applicant PDF']);
        Assert::assertTrue($type->save());
        $I->amLoggedInAs((int) $user->id);
        $url = Url::toRoute(['/applicant/document-create']);
        $data = ['ApplicantDocument' => [
            'document_id' => $type->id, 'title' => 'Synthetic upload',
            'document_status' => ApplicantDocument::DOCUMENT_STATUS_APPROVED, 'file_name' => 'forged.pdf',
        ]];
        try {
            $I->sendMultipartPost($url, $data, ['ApplicantDocument' => [
                'file' => $I->makeUploadFile('fake.pdf', 'Not a PDF', 'application/pdf'),
            ]]);
            Assert::assertFalse($applicant->getApplicantDocuments()->exists());

            for ($submission = 0; $submission < 2; ++$submission) {
                $I->sendMultipartPost($url, $data, ['ApplicantDocument' => [
                    'file' => $I->makeUploadFile('synthetic.pdf', "%PDF-1.4\n%%EOF\n", 'application/pdf'),
                ]]);
            }
            $I->see('This PDF has already been uploaded for this document type.');
            Assert::assertSame(1, (int) $applicant->getApplicantDocuments()->count());
            $document = $applicant->getApplicantDocuments()->one();
            Assert::assertInstanceOf(ApplicantDocument::class, $document);
            Assert::assertSame(ApplicantDocument::DOCUMENT_STATUS_PENDING, (int) $document->document_status);
            Assert::assertMatchesRegularExpression('/\A[a-f0-9]{32}\.pdf\z/', $document->file_name);

            $I->amLoggedInAs((int) $other->id);
            $I->amOnRoute('/applicant/document-file', ['id' => $document->id]);
            $I->seeResponseCodeIs(404);
            $I->amOnRoute('/applicant/document', ['id' => $document->id]);
            $I->seeResponseCodeIs(404);
            $I->amLoggedInAs((int) $user->id);
            $I->amOnRoute('/applicant/document-file', ['id' => $document->id]);
            $I->seeResponseCodeIs(200);
            Assert::assertSame('private, no-store', Yii::$app->response->headers->get('Cache-Control'));

            foreach ([ApplicantDocument::DOCUMENT_STATUS_APPROVED, ApplicantDocument::DOCUMENT_STATUS_REJECTED] as $status) {
                $document->document_status = $status;
                Assert::assertNotFalse($document->update(false, ['document_status']));
                $I->sendAjaxPostRequest(Url::toRoute(['/applicant/document', 'id' => $document->id]), [
                    'ApplicantDocument' => ['title' => 'Tampered title'], 'verlock' => $document->verlock,
                ]);
                $I->seeResponseCodeIs(409);
                $I->sendAjaxPostRequest(Url::toRoute(['/applicant/document-delete', 'id' => $document->id]), [
                    'verlock' => $document->verlock,
                ]);
                $I->seeResponseCodeIs(409);
            }
            Assert::assertTrue($document->refresh());
            Assert::assertSame('Synthetic upload', $document->title);
        } finally {
            foreach ($applicant->getApplicantDocuments()->withDeleted()->select('file_name')->column() as $name) {
                if ($name !== null && preg_match('/\A[a-f0-9]{32}\.pdf\z/', $name)) {
                    ApplicantDocument::storage()->delete($name);
                }
            }
        }
    }

    public function applicantPhotoIsPrivateAndLockedAfterFinalization(FunctionalTester $I): void
    {
        DisposableDatabase::assertSeparate(Yii::$app->getDb());
        $period = $this->createPeriod('-1 day', '+1 day');
        $user = $this->createUser();
        $other = $this->createUser('other-photo-test');
        $applicant = $this->createApplicant($user, $period);
        $otherApplicant = $this->createApplicant($other, $period);
        $I->amLoggedInAs((int) $user->id);
        $url = Url::toRoute(['/applicant/photo-upload']);
        $saveUrl = Url::toRoute(['/applicant/photo-save']);
        $name = null;
        try {
            $I->sendMultipartPost($url, [], [
                'file' => $I->makeUploadFile('fake.png', 'Not an image', 'image/png'),
            ]);
            $result = json_decode($I->grabPageSource(), true);
            Assert::assertTrue($result['files'][0]['error'] ?? false);
            Assert::assertTrue($applicant->refresh());
            Assert::assertEmpty($applicant->file_name);

            $image = imagecreatetruecolor(3, 4);
            ob_start();
            imagepng($image);
            $content = (string) ob_get_clean();
            $I->sendMultipartPost($url, [], [
                'file' => $I->makeUploadFile('portrait.png', $content, 'image/png'),
            ]);
            $result = json_decode($I->grabPageSource(), true);
            $name = $result['files'][0]['path'] ?? null;
            Assert::assertTrue(Applicant::isPhotoName($name));
            Assert::assertTrue($applicant->refresh());
            Assert::assertEmpty($applicant->file_name);

            $I->amOnRoute('/applicant/photo-preview', ['path' => $name]);
            $I->seeResponseCodeIs(200);
            $I->amLoggedInAs((int) $other->id);
            $I->amOnRoute('/applicant/photo-preview', ['path' => $name]);
            $I->seeResponseCodeIs(404);
            $I->sendAjaxPostRequest($saveUrl, [
                'Applicant' => ['photo' => ['path' => $name]], 'verlock' => $otherApplicant->verlock,
            ]);
            $I->seeResponseCodeIs(400);
            $I->amLoggedInAs((int) $user->id);
            $I->sendAjaxPostRequest($saveUrl, [
                'Applicant' => ['photo' => ['path' => $name]], 'verlock' => $applicant->verlock,
            ]);
            Assert::assertTrue($applicant->refresh());
            Assert::assertSame($name, $applicant->file_name);
            Assert::assertTrue($applicant->hasPhoto());

            $I->amOnRoute('/applicant/view');
            $I->seeElement('img[src*="applicant/photo"]');
            $I->amOnRoute('/applicant/photo');
            $I->seeResponseCodeIs(200);
            Assert::assertSame('private, no-store', Yii::$app->response->headers->get('Cache-Control'));
            $I->amOnRoute('/applicant/photo-preview', ['path' => $name]);
            $I->seeResponseCodeIs(404);
            $I->amLoggedInAs((int) $other->id);
            $I->amOnRoute('/applicant/photo', ['id' => $applicant->id]);
            $I->seeResponseCodeIs(404);
            $I->amLoggedInAs((int) $user->id);

            $I->sendAjaxPostRequest(Url::toRoute(['/applicant/final']), ['verlock' => $applicant->verlock]);
            Assert::assertTrue($applicant->refresh());
            Assert::assertSame(Applicant::FINAL_STATUS_FINALIZED, (int) $applicant->final_status);
            $I->sendMultipartPost($url, [], [
                'file' => $I->makeUploadFile('portrait.png', $content, 'image/png'),
            ]);
            $I->seeResponseCodeIs(409);
            Assert::assertTrue($applicant->refresh());
            Assert::assertSame($name, $applicant->file_name);
            $I->amOnRoute('/applicant/print-card');
            $I->seeResponseCodeIs(200);
            $I->seeElement('img[src*="applicant/photo"]');
        } finally {
            if (Applicant::isPhotoName($name)) {
                Applicant::photoStorage()->delete($name);
            }
        }
    }

    private function createApplicant(User $user, AdmissionPeriod $period): Applicant
    {
        $applicant = new Applicant(['user_id' => $user->id, 'admission_period_id' => $period->id]);
        Assert::assertTrue($applicant->save(), json_encode($applicant->getErrors()));
        return $applicant;
    }

    private function createPeriod(string $start, string $end): AdmissionPeriod
    {
        $now = new DateTimeImmutable('now', new DateTimeZone('Asia/Jakarta'));
        $period = new AdmissionPeriod([
            'title' => 'Enrollment test period',
            'date_start' => $now->modify($start)->format('Y-m-d H:i:s'),
            'date_end' => $now->modify($end)->format('Y-m-d H:i:s'),
            'is_active' => AdmissionPeriod::ENABLED,
            'is_open_registration' => AdmissionPeriod::DISABLED,
            'is_using_comingsoon' => AdmissionPeriod::ENABLED,
        ]);
        Assert::assertTrue($period->save(), json_encode($period->getErrors()));

        return $period;
    }

    private function createUser(string $username = 'enrollment-test'): User
    {
        $user = new User([
            'username' => $username,
            'email' => $username . '@example.test',
            'status' => User::STATUS_ACTIVE,
        ]);
        $user->setPassword('test-enrollment-password');
        Assert::assertTrue($user->save(), json_encode($user->getErrors()));
        $profile = new UserProfile(['user_id' => $user->id, 'locale' => 'en-US']);
        Assert::assertTrue($profile->save(), json_encode($profile->getErrors()));

        return $user;
    }
}
