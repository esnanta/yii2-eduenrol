<?php

use tests\frontend\AcceptanceTester;
use yii\helpers\Url;

/* @var $scenario Codeception\Scenario */

$I = new AcceptanceTester($scenario);
$I->wantTo('ensure that home page works');
$I->amOnPage(Yii::$app->homeUrl);
$I->see('PPDB SMAN MODAL BANGSA ARUN', 'h1');
$I->see('Registration Status');
$I->seeLink('Login');
$I->amOnPage(Url::toRoute(['/site/about']));
$I->see('About', 'h1');
$I->see('Lorem ipsum');
