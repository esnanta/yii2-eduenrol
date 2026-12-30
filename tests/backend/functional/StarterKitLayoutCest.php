<?php

namespace tests\backend\functional;

use tests\backend\FunctionalTester;
use yii\helpers\Url;

final class StarterKitLayoutCest
{
    public function loginUsesAdminLteAndRetainsValidation(FunctionalTester $I): void
    {
        $I->amOnRoute('/sign-in/login');
        $I->seeResponseCodeIs(200);
        $I->seeElement('.login-box #login-form');
        $this->seeStarterKitAssets($I);
        $I->submitForm('#login-form', ['LoginForm[username]' => '', 'LoginForm[password]' => '']);
        $I->see('Username cannot be blank.', '.alert.alert-danger');
    }

    public function managerKeepsTimelineNavigationAndAccountPages(FunctionalTester $I): void
    {
        $I->amLoggedInAs(2);
        $I->amOnRoute('/timeline-event/index');
        $I->seeResponseCodeIs(200);
        $I->seeElement('.main-sidebar .nav-sidebar');
        $I->seeElement('.main-sidebar a[href*="/timeline-event/index"]');
        $I->seeElement('.main-sidebar a[href*="/content/page/index"]');
        $I->dontSeeElement('.main-sidebar a[href*="rbac-auth-assignment"]');
        $this->seeStarterKitAssets($I);

        $I->amOnRoute('/sign-in/profile');
        $I->seeResponseCodeIs(200);
        $I->seeElement('input[name="UserProfile[firstname]"]');
        $I->amOnRoute('/sign-in/account');
        $I->seeResponseCodeIs(200);
        $I->seeElement('input[name="AccountForm[username]"]');
        $I->seeElement('a[href*="sign-in/logout"][data-method="post"]');
        $this->seeStarterKitAssets($I);
    }

    public function administratorKeepsRbacNavigationAndCanLogOut(FunctionalTester $I): void
    {
        $I->amLoggedInAs(1);
        $I->amOnRoute('/timeline-event/index');
        $I->seeElement('.main-sidebar a[href*="rbac-auth-assignment"]');
        $I->amOnRoute('/rbac/rbac-auth-assignment/index');
        $I->seeResponseCodeIs(200);
        $this->seeStarterKitAssets($I);

        $I->sendAjaxPostRequest(Url::toRoute(['/sign-in/logout']));
        $I->amOnRoute('/sign-in/login');
        $I->seeElement('#login-form');
        $I->dontSeeLink('Logout');
    }

    private function seeStarterKitAssets(FunctionalTester $I): void
    {
        $I->seeElement('link[href*="/adminlte.min.css"]');
        $I->seeNumberOfElements('link[href*="/bootstrap.css"]', 1);
        $I->seeNumberOfElements('script[src*="/bootstrap.bundle"]', 1);
        $I->dontSeeInSource('/themes/modernize/');
    }
}
