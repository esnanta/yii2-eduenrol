<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var bool $registrationAvailable */
/** @var \common\models\project\Applicant|null $applicant */

$user = Yii::$app->user;
if ($applicant !== null && !$applicant->is_deleted) {
    $this->params['showApplicantNavigation'] = true;
}
?>
<section id="psb" aria-label="<?= Html::encode(Yii::t('frontend', 'PSB')) ?>">
    <ul class="nav nav-tabs mb-3" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="admission-login-tab" data-bs-toggle="tab"
                    data-bs-target="#admission-login" type="button" role="tab"
                    aria-controls="admission-login" aria-selected="true">
                <?= Html::encode($user->isGuest
                    ? Yii::t('frontend', 'Login / Register')
                    : Yii::t('frontend', 'PSB')) ?>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="admission-guide-tab" data-bs-toggle="tab"
                    data-bs-target="#admission-guide" type="button" role="tab"
                    aria-controls="admission-guide" aria-selected="false">Baca Saya</button>
        </li>
    </ul>

    <div class="tab-content">
        <div class="tab-pane fade show active text-center my-4" id="admission-login" role="tabpanel"
             aria-labelledby="admission-login-tab">
            <?php if ($user->isGuest): ?>
                <p>Klik <strong>Login</strong> jika sudah punya akun.</p>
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
                    <?= Html::a('Buka ringkasan PSB', ['/applicant/summary'], ['class' => 'btn btn-primary']) ?>
                <?php endif ?>
            <?php elseif ($registrationAvailable): ?>
                <?= Html::beginForm(['/applicant/enroll'], 'post', ['id' => 'admission-enrollment-form']) ?>
                <?= Html::submitButton(Html::encode(Yii::t('frontend', 'Register for admission')), [
                    'class' => 'btn btn-primary rounded-pill px-4',
                ]) ?>
                <?= Html::endForm() ?>
            <?php endif ?>
        </div>
        <div class="tab-pane fade" id="admission-guide" role="tabpanel" aria-labelledby="admission-guide-tab">
            <h2>Langkah Pendaftaran</h2>
            <ol class="timeline">
                <li>
                    <h3>Buat Akun</h3>
                    <p>Siapkan alamat email aktif untuk pendaftaran.</p>
                </li>
                <?php if (Yii::$app->getModule('user')->enableEmailActivation): ?>
                    <li>
                        <h3>Verifikasi Email</h3>
                        <p>Buka email aktivasi dan klik tautan untuk mengaktifkan akun.</p>
                    </li>
                <?php endif ?>
                <li>
                    <h3>Login</h3>
                    <p>Setelah akun aktif, silakan login.</p>
                </li>
                <li>
                    <h3>Daftar PSB</h3>
                    <p>Setelah login, daftar PSB melalui tombol pendaftaran selama periode masih terbuka.</p>
                </li>
                <li>
                    <h3>Kendala</h3>
                    <p>Hubungi narahubung informasi untuk pertanyaan seputar PSB.</p>
                    <p>Hubungi narahubung web admin untuk kendala sistem pendaftaran.</p>
                </li>
            </ol>
        </div>
    </div>
</section>
