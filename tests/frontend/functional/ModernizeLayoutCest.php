<?php

namespace tests\frontend\functional;

use tests\frontend\FunctionalTester;

final class ModernizeLayoutCest
{
    public function homeLoadsOneBootstrapSetAndKeepsPublicNavigation(FunctionalTester $I): void
    {
        $I->amOnRoute('/site/index');
        $I->seeResponseCodeIs(200);
        $I->seeElement('#main-wrapper .left-sidebar');
        $I->seeLink('About');
        $I->seeLink('Contact');
        $I->seeNumberOfElements('link[href*="/themes/modernize/assets/css/styles.min.css"]', 1);
        $I->seeNumberOfElements('script[src*="/bootstrap.bundle.min.js"]', 1);
        $I->dontSeeElement('link[href*="/bootstrap.css"], link[href*="/bootstrap.min.css"]');
    }

    public function loginUsesModernizeWhileSignupKeepsTheStarterKitLayout(FunctionalTester $I): void
    {
        $I->amOnRoute('/user/sign-in/login');
        $I->seeResponseCodeIs(200);
        $I->seeElement('#main-wrapper #login-form input[type="password"]');
        $I->seeElement('link[href*="/themes/modernize/assets/css/styles.min.css"]');
        $I->amOnRoute('/user/sign-in/signup');
        $I->seeResponseCodeIs(200);
        $I->dontSeeInSource('/themes/modernize/');
    }
}
