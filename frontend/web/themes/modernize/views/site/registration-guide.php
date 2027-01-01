<?php

use yii\helpers\Html;

/** @var yii\web\View $this */

$this->title = Yii::t('frontend', 'Registration guide');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="card">
    <div class="card-body">
        <h1 class="h4 mb-4"><?= Html::encode($this->title) ?></h1>
        <ol class="timeline">
            <li>
                <h3><?= Html::encode(Yii::t('frontend', 'Create an account')) ?></h3>
                <p><?= Html::encode(Yii::t('frontend', 'Use a working email address to register.')) ?></p>
            </li>
            <?php if (Yii::$app->getModule('user')->enableEmailActivation): ?>
                <li>
                    <h3><?= Html::encode(Yii::t('frontend', 'Verify your email')) ?></h3>
                    <p><?= Html::encode(Yii::t('frontend', 'Open the activation email and follow the link to activate your account.')) ?></p>
                </li>
            <?php endif ?>
            <li>
                <h3><?= Html::encode(Yii::t('frontend', 'Login')) ?></h3>
                <p><?= Html::encode(Yii::t('frontend', 'Sign in once your account is active.')) ?></p>
            </li>
            <li>
                <h3><?= Html::encode(Yii::t('frontend', 'Register for admission')) ?></h3>
                <p><?= Html::encode(Yii::t('frontend', 'After signing in, use the registration button while admissions are open.')) ?></p>
            </li>
            <li>
                <h3><?= Html::encode(Yii::t('frontend', 'Need help?')) ?></h3>
                <p><?= Html::encode(Yii::t('frontend', 'Contact admissions staff with questions about registration.')) ?></p>
                <p><?= Html::encode(Yii::t('frontend', 'Contact the website administrator if you have trouble with online registration.')) ?></p>
            </li>
        </ol>
    </div>
</div>
