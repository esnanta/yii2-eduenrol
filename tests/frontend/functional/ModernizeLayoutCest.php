<?php

namespace tests\frontend\functional;

use common\models\WidgetCarouselItem;
use PHPUnit\Framework\Assert;
use tests\frontend\FunctionalTester;
use Yii;

final class ModernizeLayoutCest
{
    public function homeLoadsOneBootstrapSetAndKeepsPublicNavigation(FunctionalTester $I): void
    {
        $carouselItem = ['id' => 1];
        $assetUrl = $I->grabRecord(WidgetCarouselItem::class, $carouselItem)->asset_url;

        $I->amOnRoute('/site/index');
        $I->seeResponseCodeIs(200);
        $I->seeElement('#main-wrapper .left-sidebar');
        $I->seeLink('About');
        $I->seeLink('Articles');
        $I->seeLink('Contact');
        $I->seeLink('Login');
        $I->seeLink('Signup');
        $I->seeElement('.carousel .carousel-item.active img');
        Assert::assertSame($assetUrl, $I->grabRecord(WidgetCarouselItem::class, $carouselItem)->asset_url);
        $this->seeModernizeAssets($I);
    }

    public function loginAndSignupUseModernizeAndKeepStarterKitFields(FunctionalTester $I): void
    {
        $I->amOnRoute('/user/sign-in/login');
        $I->seeResponseCodeIs(200);
        $I->seeElement('#main-wrapper #login-form input[name="LoginForm[identity]"]');
        $I->seeElement('#login-form input[name="LoginForm[password]"][type="password"]');
        $I->seeElement('#login-form input[name="LoginForm[rememberMe]"][type="checkbox"]');
        $I->seeLink('Forgot your password?');
        $I->seeLink('Need an account? Sign up.');
        $this->seeModernizeAssets($I);

        $I->amOnRoute('/user/sign-in/signup');
        $I->seeResponseCodeIs(200);
        $I->seeElement('#main-wrapper #signup-form input[name="SignupForm[password_confirm]"]');
        $I->submitForm('#signup-form', [
            'SignupForm[username]' => '',
            'SignupForm[email]' => '',
            'SignupForm[password]' => '',
            'SignupForm[password_confirm]' => '',
        ]);
        $I->see('cannot be blank', '#signup-form .alert-danger');
        $this->seeModernizeAssets($I);
    }

    public function recoveryAndContactFormsUseModernize(FunctionalTester $I): void
    {
        $I->amOnRoute('/user/sign-in/request-password-reset');
        $I->seeResponseCodeIs(200);
        $I->seeElement('#main-wrapper #password-reset input[type="email"]');

        if (Yii::$app->getModule('user')->enableEmailActivation) {
            $I->amOnRoute('/user/sign-in/resend-email');
            $I->seeResponseCodeIs(200);
            $I->seeElement('#main-wrapper #resend-email input[type="email"]');
        }

        $I->amOnRoute('/site/contact');
        $I->seeResponseCodeIs(200);
        $I->seeElement('#main-wrapper #contact-form input[name="ContactForm[verifyCode]"]');
        $this->seeModernizeAssets($I);
    }

    public function authenticatedUserCanReachAccountSettingsWithoutApplicantNavigation(FunctionalTester $I): void
    {
        $I->amLoggedInAs(2);
        $I->amOnRoute('/site/index');
        $I->seeResponseCodeIs(200);
        $I->seeElement('.app-header [data-bs-toggle="dropdown"]');
        $I->seeElement('.app-header a[data-method="post"][href*="logout"]');
        $I->dontSeeLink('Login');
        $I->dontSeeLink('Signup');
        $I->dontSeeLink('Backend');
        $I->dontSeeElement('#sidebarnav a[href*="applicant"]');
        $I->click('Settings', '#sidebarnav');
        $I->seeResponseCodeIs(200);
        $I->seeElement('#main-wrapper .user-profile-form');
        $this->seeModernizeAssets($I);
    }

    public function errorPageUsesTheConfiguredModernizeTheme(FunctionalTester $I): void
    {
        $I->amOnRoute('/site/error');
        $I->seeResponseCodeIs(404);
        $I->seeElement('#main-wrapper .site-error .alert-danger');
        $this->seeModernizeAssets($I);

        $theme = Yii::$app->getView()->theme;
        $themeRoot = Yii::getAlias('@frontend/web/themes/modernize');
        Assert::assertSame($themeRoot, $theme->getBasePath());
        Assert::assertSame(
            $themeRoot . '/views/layouts/main.php',
            $theme->applyTo(Yii::getAlias('@frontend/views/layouts/main.php'))
        );
        Assert::assertSame(
            $themeRoot . '/views/user/sign-in/login.php',
            $theme->applyTo(Yii::getAlias('@frontend/modules/user/views/sign-in/login.php'))
        );
    }

    private function seeModernizeAssets(FunctionalTester $I): void
    {
        $I->seeNumberOfElements('link[href*="/themes/modernize/assets/css/styles.min.css"]', 1);
        $I->seeNumberOfElements('script[src*="/bootstrap.bundle.min.js"]', 1);
        $I->seeNumberOfElements('script[src*="/jquery.js"], script[src*="/jquery.min.js"]', 1);
        $I->dontSeeElement('link[href*="/bootstrap.css"], link[href*="/bootstrap.min.css"]');
        $I->dontSeeElement('script[src*="/bootstrap.js"], script[src*="/bootstrap.min.js"], script[src*="/bootstrap.bundle.js"]');
    }
}
