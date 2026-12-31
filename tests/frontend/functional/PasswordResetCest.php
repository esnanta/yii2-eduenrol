<?php

namespace tests\frontend\functional;

use common\models\User;
use common\models\UserToken;
use PHPUnit\Framework\Assert;
use tests\common\_support\DisposableDatabase;
use tests\frontend\FunctionalTester;
use Yii;

final class PasswordResetCest
{
    public function resetChangesThePasswordAndConsumesTheToken(FunctionalTester $I): void
    {
        DisposableDatabase::assertSeparate(Yii::$app->getDb());
        $userId = 3;
        $password = 'fixture-reset-password';
        $token = UserToken::create($userId, UserToken::TYPE_PASSWORD_RESET, 300);
        $route = '/user/sign-in/reset-password';
        $params = ['token' => $token->token];

        $I->amOnRoute($route, $params);
        $I->seeResponseCodeIs(200);
        $I->submitForm('#password-reset', ['ResetPasswordForm[password]' => $password]);
        $I->see('New password was saved.', '.alert-success');

        $user = $I->grabRecord(User::class, ['id' => $userId]);
        Assert::assertInstanceOf(User::class, $user);
        Assert::assertTrue($user->validatePassword($password));
        $I->dontSeeRecord(UserToken::class, ['token' => $token->token]);

        $I->amOnRoute($route, $params);
        $I->seeResponseCodeIs(400);
    }
}
