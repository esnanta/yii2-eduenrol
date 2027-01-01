<?php

use tests\frontend\FunctionalTester;

/* @var $scenario Codeception\Scenario */

$I = new FunctionalTester($scenario);
$I->wantTo('ensure that home page works');
$I->amOnRoute('/site/index');
$I->seeElement('h1');
$I->see('Registration Status');
$I->seeLink('Login');
$I->click('Registration guide', '#sidebarnav');
$I->see('Registration guide', 'h1');
$I->amOnRoute('/site/about');
$I->see('About', 'h1');
$I->see('Lorem ipsum');
$I->amOnRoute('/page/view', ['slug' => 'about']);
$I->see('Lorem ipsum');
