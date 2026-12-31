<?php

namespace tests\frontend\functional;

use common\models\User;
use common\models\UserToken;
use PHPUnit\Framework\Assert;
use tests\common\_support\DisposableDatabase;
use tests\frontend\_pages\SignupPage;
use tests\frontend\FunctionalTester;
use Yii;
use yii\helpers\Url;

class SignupCest
{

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
        Assert::assertSame([], $auth->getAssignments($user->id));

        $I->amOnRoute('/user/default/index');
        $I->seeElement('#login-form');
        $I->submitForm('#login-form', [
            'LoginForm[identity]' => $user->username,
            'LoginForm[password]' => 'tester_password',
        ]);
        $I->see('Incorrect username or password.', '#login-form .alert-danger');
        $I->dontSeeLink('Logout');

        $token = $I->grabRecord(UserToken::class, [
            'user_id' => $user->id,
            'type' => UserToken::TYPE_ACTIVATION,
        ]);
        if (!Yii::$app->getModule('user')->enableEmailActivation) {
            Assert::assertNull($token);
            $oldToken = UserToken::create($user->id, UserToken::TYPE_ACTIVATION, 300);
            $I->amOnRoute('/user/sign-in/activation', ['token' => $oldToken->token]);
            $I->seeResponseCodeIs(404);
            $I->amOnRoute('/user/sign-in/resend-email');
            $I->seeResponseCodeIs(404);
            $I->seeRecord(User::class, ['id' => $user->id, 'status' => User::STATUS_NOT_ACTIVE]);
            Assert::assertSame([], $auth->getAssignments($user->id));
            return;
        }

        Assert::assertInstanceOf(UserToken::class, $token);
        $I->amOnRoute('/user/sign-in/activation', ['token' => $token->token]);

        $I->seeRecord(User::class, ['id' => $user->id, 'status' => User::STATUS_ACTIVE]);
        $I->dontSeeRecord(UserToken::class, ['token' => $token->token]);
        Assert::assertSame([User::ROLE_USER], array_keys($auth->getAssignments($user->id)));
        Assert::assertFalse($auth->checkAccess($user->id, 'loginToBackend'));

        $I->amOnRoute('/user/default/index');
        $I->seeResponseCodeIs(200);
        $I->seeElement('.user-profile-form');
    }
}
