<?php

use tests\frontend\FunctionalTester;

/* @var $scenario Codeception\Scenario */

$I = new FunctionalTester($scenario);
$I->wantTo('ensure that home page works');
$I->amOnRoute('/site/index');
$I->see('Yii2 Starter Kit');
$I->seeLink('About');
$I->click('About');
$I->see('Lorem ipsum');
