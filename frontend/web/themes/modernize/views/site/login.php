<?php

use frontend\modules\user\models\LoginForm;
use yii\authclient\widgets\AuthChoice;
use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var LoginForm $model */

$this->title = Yii::t('frontend', 'Login');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="site-login">
    <div class="mt-5 offset-lg-3 col-lg-6">
        <h1><?= Html::encode($this->title) ?></h1>
        <p><?= Html::encode(Yii::t('frontend', 'Please fill out the following fields to login:')) ?></p>

        <?php $form = ActiveForm::begin(['id' => 'login-form']); ?>
        <?= $form->errorSummary($model, ['class' => 'alert alert-danger']) ?>
        <?= $form->field($model, 'identity')->textInput(['autofocus' => true, 'autocomplete' => 'username']) ?>
        <?= $form->field($model, 'password')->passwordInput(['autocomplete' => 'current-password']) ?>
        <?= $form->field($model, 'rememberMe')->checkbox() ?>
        <div class="mb-3">
            <?= Html::submitButton(Yii::t('frontend', 'Login'), ['class' => 'btn btn-primary w-100', 'name' => 'login-button']) ?>
        </div>
        <?php ActiveForm::end(); ?>

        <p><?= Html::a(Yii::t('frontend', 'Forgot your password?'), ['/user/sign-in/request-password-reset']) ?></p>
        <?php if (Yii::$app->getModule('user')->enableEmailActivation): ?>
            <p><?= Html::a(Yii::t('frontend', 'Resend my activation email'), ['/user/sign-in/resend-email']) ?></p>
        <?php endif ?>
        <p><?= Html::a(Yii::t('frontend', 'Need an account? Sign up.'), ['/user/sign-in/signup']) ?></p>
        <?php $authChoice = AuthChoice::begin(['baseAuthUrl' => ['/user/sign-in/oauth']]); ?>
        <ul class="list-inline d-flex gap-2">
            <?php foreach ($authChoice->getClients() as $client): ?>
                <li class="list-inline-item"><?= $authChoice->clientLink($client) ?></li>
            <?php endforeach ?>
        </ul>
        <?php AuthChoice::end(); ?>
    </div>
</div>
