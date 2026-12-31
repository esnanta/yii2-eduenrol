<?php

namespace tests\frontend\functional;

use common\models\project\AdmissionPeriod;
use common\models\project\Applicant;
use common\models\project\Office;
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
        $I->see('PPDB Enrollment test office', 'h1');
        $I->seeLink('Register');
        $I->dontSeeElement('#admission-enrollment-form');
        $I->haveHttpHeader('Accept', 'application/json');
        $I->sendAjaxPostRequest($url);
        $I->seeResponseCodeIs(403);
        $I->deleteHeader('Accept');
        Assert::assertFalse(Applicant::find()->where(['user_id' => $user->id])->exists());

        $I->amLoggedInAs((int) $user->id);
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
        $I->seeLink('PSB');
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
            $I->amOnRoute('/site/index');
            $I->dontSeeElement('#admission-enrollment-form');
            $I->sendAjaxPostRequest($url);
            $I->seeResponseCodeIs(403);
            Assert::assertFalse(Applicant::find()->where(['user_id' => $user->id])->exists());
        }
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

    private function createUser(): User
    {
        $user = new User([
            'username' => 'enrollment-test',
            'email' => 'enrollment-test@example.test',
            'status' => User::STATUS_ACTIVE,
        ]);
        $user->setPassword('test-enrollment-password');
        Assert::assertTrue($user->save(), json_encode($user->getErrors()));
        $profile = new UserProfile(['user_id' => $user->id, 'locale' => 'en-US']);
        Assert::assertTrue($profile->save(), json_encode($profile->getErrors()));

        return $user;
    }
}
