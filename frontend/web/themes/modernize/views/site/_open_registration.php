<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var bool $registrationAvailable */
/** @var \common\models\project\Applicant|null $applicant */

$user = Yii::$app->user;
?>
<section id="psb" class="text-center my-4" aria-label="<?= Html::encode(Yii::t('frontend', 'Admission registration')) ?>">
    <?php if ($user->isGuest): ?>
        <p><?= Html::encode(Yii::t('frontend', 'Sign in if you already have an account.')) ?></p>
        <?= Html::a(Html::encode(Yii::t('frontend', 'Login')), $user->loginUrl, [
            'class' => 'btn btn-success rounded-pill px-4',
        ]) ?>
        <?= Html::a(Html::encode(Yii::t('frontend', 'Register')), ['/user/sign-in/signup'], [
            'class' => 'btn btn-primary rounded-pill px-4',
        ]) ?>
    <?php elseif ($applicant !== null): ?>
        <p><?= Html::encode(Yii::t('frontend', 'This account is already registered for admission.')) ?></p>
        <?php if (!$applicant->is_deleted && $applicant->record_number): ?>
            <p><?= Html::encode(Yii::t('frontend', 'Registration number: {number}', [
                'number' => $applicant->record_number,
            ])) ?></p>
            <?= Html::a(Html::encode(Yii::t('frontend', 'Open admission summary')), ['/applicant/summary'], ['class' => 'btn btn-primary']) ?>
        <?php endif ?>
    <?php elseif ($registrationAvailable): ?>
        <?= Html::beginForm(['/applicant/enroll'], 'post', ['id' => 'admission-enrollment-form']) ?>
        <?= Html::submitButton(Html::encode(Yii::t('frontend', 'Register for admission')), [
            'class' => 'btn btn-primary rounded-pill px-4',
        ]) ?>
        <?= Html::endForm() ?>
    <?php endif ?>
</section>
