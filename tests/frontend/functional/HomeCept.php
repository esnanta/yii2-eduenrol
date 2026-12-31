<?php

use tests\frontend\FunctionalTester;

/* @var $scenario Codeception\Scenario */

$I = new FunctionalTester($scenario);
$I->wantTo('ensure that home page works');
$I->amOnRoute('/site/index');
$I->see('PPDB SMAN MODAL BANGSA ARUN', 'h1');
$I->see('Registration Status');
$I->seeLink('Login');
$I->amOnRoute('/site/about');
$I->see('About', 'h1');
$I->see('Lorem ipsum');
$I->amOnRoute('/page/view', ['slug' => 'about']);
$I->see('Lorem ipsum');
