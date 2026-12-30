<?php

namespace tests\backend\functional;

use tests\backend\FunctionalTester;

final class ModernizeLayoutCest
{
    public function loginUsesModernizeAndRetainsValidation(FunctionalTester $I): void
    {
        $I->amOnRoute('/sign-in/login');
        $I->seeResponseCodeIs(200);
        $I->seeElement('#main-wrapper .left-sidebar');
        $I->seeNumberOfElements('link[href*="/themes/modernize/assets/css/styles.min.css"]', 1);
        $I->seeNumberOfElements('script[src*="/bootstrap.bundle.min.js"]', 1);
        $I->dontSeeElement('link[href*="/bootstrap.css"], link[href*="/bootstrap.min.css"]');
        $I->submitForm('#login-form', ['LoginForm[username]' => '', 'LoginForm[password]' => '']);
        $I->see('Username cannot be blank.', '.alert.alert-danger');
    }

    public function timelineUsesModernizeWhileContentKeepsTheStarterKitLayout(FunctionalTester $I): void
    {
        $I->amLoggedInAs(2);
        $I->amOnRoute('/timeline-event/index');
        $I->seeResponseCodeIs(200);
        $I->seeElement('#main-wrapper a[data-method="post"]');
        $I->seeElement('link[href*="/themes/modernize/assets/css/styles.min.css"]');
        $I->amOnRoute('/content/page/create');
        $I->seeResponseCodeIs(200);
        $I->seeElement('form input[name="Page[title]"]');
        $I->dontSeeInSource('/themes/modernize/');
    }
}
