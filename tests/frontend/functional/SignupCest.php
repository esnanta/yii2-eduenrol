<?php

namespace tests\frontend\functional;

use common\models\User;
use common\models\UserToken;
use PHPUnit\Framework\Assert;
use Symfony\Component\Mailer\Exception\TransportException;
use tests\common\_support\DisposableDatabase;
use tests\frontend\_pages\SignupPage;
use tests\frontend\FunctionalTester;
use Yii;
use yii\helpers\Url;
use yii\mail\BaseMailer;
use yii\symfonymailer\Message;

class SignupCest
{
    public function signupCanRecoverWhenActivationEmailFails(FunctionalTester $I): void
    {
        DisposableDatabase::assertSeparate(Yii::$app->getDb());
        $mailer = Yii::$app->mailer;
        Assert::assertTrue($mailer->useFileTransport);
        $failDelivery = static function (): void {
            throw new TransportException('Simulated mail delivery failure');
        };
        $email = 'activation-recovery@example.test';

        try {
            $mailer->on(BaseMailer::EVENT_BEFORE_SEND, $failDelivery);
            $signupPage = SignupPage::openBy($I);
            $signupPage->submit([
                'username' => 'activation-recovery',
                'email' => $email,
                'password' => 'test-recovery-password',
                'password_confirm' => 'test-recovery-password',
            ]);
            $I->see('Your account was created, but the activation email could not be sent.', '.alert-warning');
            Assert::assertCount(0, $I->grabSentEmails());
            $account = User::findOne(['email' => $email]);
            Assert::assertInstanceOf(User::class, $account);
            Assert::assertSame(User::STATUS_NOT_ACTIVE, (int) $account->status);
            Assert::assertNotNull($account->userProfile);
            Assert::assertSame([User::ROLE_USER], array_keys(Yii::$app->authManager->getAssignments($account->id)));

            $mailer->off(BaseMailer::EVENT_BEFORE_SEND, $failDelivery);
            $I->amOnRoute('/user/sign-in/resend-email');
            $I->submitForm('#resend-email', ['ResendEmailForm[email]' => $email]);
            $I->see('Check your email for further instructions.', '.alert-success');
            $messages = $I->grabSentEmails();
            Assert::assertCount(1, $messages);
            $message = $messages[0];
            Assert::assertInstanceOf(Message::class, $message);
            Assert::assertArrayHasKey($email, $message->getTo());
            $token = UserToken::find()->where([
                'user_id' => $account->id, 'type' => UserToken::TYPE_ACTIVATION,
            ])->orderBy(['id' => SORT_DESC])->one();
            Assert::assertInstanceOf(UserToken::class, $token);
            Assert::assertStringContainsString($token->token, $message->getSymfonyEmail()->getHtmlBody());
        } finally {
            $mailer->off(BaseMailer::EVENT_BEFORE_SEND, $failDelivery);
        }
    }

    public function signupKeepsTheVisitorAGuestUntilActivation(FunctionalTester $I): void
    {
        DisposableDatabase::assertSeparate(Yii::$app->getDb());

        $signupPage = SignupPage::openBy($I);
        $I->see('Sign up', 'h1');

        $I->amGoingTo('submit signup form with no data');

        $signupPage->submit([]);

        $I->expectTo('see validation errors');
        $I->see('Username cannot be blank.', '.alert.alert-danger');
        $I->see('E-mail cannot be blank.', '.alert.alert-danger');
        $I->see('Password cannot be blank.', '.alert.alert-danger');
        $I->see('Confirm Password cannot be blank.', '.alert.alert-danger');

        $I->amGoingTo('submit signup form with not correct email');
        $signupPage->submit([
            'username' => 'tester',
            'email' => 'tester.email',
            'password' => 'tester_password',
            'password_confirm' => 'tester_password',
        ]);

        $I->expectTo('see that email address is wrong');
        $I->dontSee('Username cannot be blank.', '.alert.alert-danger');
        $I->dontSee('Password cannot be blank.', '.alert.alert-danger');
        $I->dontSee('Password Confirm cannot be blank.', '.alert.alert-danger');
        $I->see('E-mail is not a valid email address.', '.alert.alert-danger');


        $I->amGoingTo('submit signup form with correct email');
        $I->sendAjaxPostRequest(Url::toRoute(['/user/sign-in/signup']), [
            'SignupForm' => [
                'username' => 'tester',
                'email' => 'tester.email@example.com',
                'password' => 'tester_password',
                'password_confirm' => 'tester_password',
                'roles' => [User::ROLE_ADMINISTRATOR],
                'status' => User::STATUS_ACTIVE,
            ],
        ]);

        $user = $I->grabRecord(User::class, [
            'username' => 'tester',
            'email' => 'tester.email@example.com',
        ]);
        Assert::assertInstanceOf(User::class, $user);
        Assert::assertSame(User::STATUS_NOT_ACTIVE, (int) $user->status);
        Assert::assertNotNull($user->userProfile);
        $auth = Yii::$app->getAuthManager();
        $assignment = $auth->getAssignment(User::ROLE_USER, $user->id);
        Assert::assertNotNull($assignment);
        Assert::assertSame([User::ROLE_USER], array_keys($auth->getAssignments($user->id)));
        Assert::assertFalse($auth->checkAccess($user->id, 'loginToBackend'));

        $I->amOnRoute('/user/default/index');
        $I->seeElement('#login-form');
        foreach (['tester_password', 'wrong-password', ''] as $password) {
            $I->submitForm('#login-form', [
                'LoginForm[identity]' => $user->username,
                'LoginForm[password]' => $password,
            ]);
            $I->see('Your account is not active yet.', '#login-form .alert-danger');
            $I->dontSeeLink('Logout');
        }

        $token = $I->grabRecord(UserToken::class, [
            'user_id' => $user->id,
            'type' => UserToken::TYPE_ACTIVATION,
        ]);
        Assert::assertInstanceOf(UserToken::class, $token);
        $I->amOnRoute('/user/sign-in/activation', ['token' => $token->token]);

        $I->seeRecord(User::class, ['id' => $user->id, 'status' => User::STATUS_ACTIVE]);
        $I->dontSeeRecord(UserToken::class, ['token' => $token->token]);
        Assert::assertSame([User::ROLE_USER], array_keys($auth->getAssignments($user->id)));
        Assert::assertEquals($assignment, $auth->getAssignment(User::ROLE_USER, $user->id));
        Assert::assertFalse($auth->checkAccess($user->id, 'loginToBackend'));

        $I->amOnRoute('/user/default/index');
        $I->seeResponseCodeIs(200);
        $I->seeElement('.user-profile-form');
    }

    public function signupCreatesAnActiveAccountWhenEmailActivationIsDisabled(FunctionalTester $I): void
    {
        DisposableDatabase::assertSeparate(Yii::$app->getDb());
        $module = Yii::$app->getModule('user');
        $previous = $module->enableEmailActivation;
        $module->enableEmailActivation = false;
        $email = 'signup-without-activation@example.test';

        try {
            SignupPage::openBy($I)->submit([
                'username' => 'signup-without-activation',
                'email' => $email,
                'password' => 'test-signup-password',
                'password_confirm' => 'test-signup-password',
            ]);

            $account = User::findOne(['email' => $email]);
            Assert::assertInstanceOf(User::class, $account);
            Assert::assertSame(User::STATUS_ACTIVE, (int) $account->status);
            Assert::assertNotNull($account->userProfile);
            Assert::assertSame([User::ROLE_USER], array_keys(Yii::$app->authManager->getAssignments($account->id)));
            $I->dontSeeRecord(UserToken::class, [
                'user_id' => $account->id,
                'type' => UserToken::TYPE_ACTIVATION,
            ]);
            Assert::assertCount(0, $I->grabSentEmails());
            $I->amOnRoute('/user/default/index');
            $I->seeElement('.user-profile-form');
            $I->dontSeeElement('#login-form');
        } finally {
            $module->enableEmailActivation = $previous;
        }
    }
}
