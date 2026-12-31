<?php

use frontend\modules\user\models\LoginForm;
use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var LoginForm $model */

$this->title = Yii::t('frontend', 'Sign in');
$this->params['breadcrumbs'][] = $this->title;

$this->registerJs(<<<'JS'
const showPassword = document.getElementById('login-show-password');
const password = document.getElementById('login-password');
showPassword.addEventListener('change', () => {
    password.type = showPassword.checked ? 'text' : 'password';
});
JS);
?>
<section class="site-login card shadow mx-auto w-100 mb-4" style="max-width: 25rem;"
         aria-labelledby="login-heading">
    <header class="card-header bg-primary text-white text-center py-3">
        <h1 id="login-heading" class="fs-4 fw-normal text-white mb-0">
            <?= Html::encode(Yii::t('frontend', 'Authentication')) ?>
        </h1>
    </header>
    <div class="card-body">
        <?php $form = ActiveForm::begin(['id' => 'login-form']); ?>
        <?= $form->errorSummary($model, ['class' => 'alert alert-danger']) ?>
        <?= $form->field($model, 'identity')->textInput([
            'class' => 'form-control form-control-lg rounded-4',
            'autofocus' => true,
            'autocomplete' => 'username',
        ])->label(Yii::t('frontend', 'Login')) ?>
        <?= $form->field($model, 'password', ['inputOptions' => ['id' => 'login-password']])->passwordInput([
            'class' => 'form-control form-control-lg rounded-4',
            'autocomplete' => 'current-password',
            'value' => '',
        ]) ?>
        <div class="d-flex flex-wrap gap-3 align-items-start mb-3">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="login-show-password"
                       aria-controls="login-password" autocomplete="off">
                <label class="form-check-label" for="login-show-password">
                    <?= Html::encode(Yii::t('frontend', 'Show Password')) ?>
                </label>
            </div>
            <?= $form->field($model, 'rememberMe', ['options' => ['class' => 'mb-0']])->checkbox() ?>
        </div>
        <?= Html::submitButton(Yii::t('frontend', 'Sign in'), [
            'class' => 'btn btn-primary w-100',
            'name' => 'login-button',
        ]) ?>
        <?php ActiveForm::end(); ?>
    </div>
    <footer class="card-footer bg-light text-center">
        <ul class="list-unstyled d-grid gap-2 mb-0">
            <li><?= Html::a(Yii::t('frontend', 'Forgot your password?'), ['/user/sign-in/request-password-reset']) ?></li>
            <?php if (Yii::$app->getModule('user')->enableEmailActivation): ?>
                <li><?= Html::a(Yii::t('frontend', 'Resend my activation email'), ['/user/sign-in/resend-email']) ?></li>
            <?php endif ?>
            <li><?= Html::a(Yii::t('frontend', 'Need an account? Sign up.'), ['/user/sign-in/signup']) ?></li>
        </ul>
    </footer>
</section>
