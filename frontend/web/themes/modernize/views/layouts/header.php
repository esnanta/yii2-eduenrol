<?php

use yii\helpers\Html;

/** @var string $assetBaseUrl */

$user = Yii::$app->user;
$defaultAvatar = $assetBaseUrl . '/assets/images/profile/user-1.jpg';
$avatar = $user->identity?->userProfile?->getAvatar($defaultAvatar) ?? $defaultAvatar;
?>
<header class="app-header d-print-none">
    <nav class="navbar navbar-expand-lg navbar-light">
        <ul class="navbar-nav">
            <li class="nav-item d-block d-xl-none">
                <?= Html::button('<i class="ti ti-menu-2" aria-hidden="true"></i>', [
                    'class' => 'btn nav-link sidebartoggler nav-icon-hover',
                    'id' => 'headerCollapse',
                    'aria-label' => Yii::t('frontend', 'Toggle navigation'),
                ]) ?>
            </li>
        </ul>
        <div class="navbar-collapse justify-content-end px-0" id="navbarNav">
            <ul class="navbar-nav flex-row ms-auto align-items-center justify-content-end">
                <?php if ($user->isGuest): ?>
                    <li class="nav-item">
                        <?= Html::a(Html::img($defaultAvatar, [
                            'alt' => Yii::t('frontend', 'Login'),
                            'width' => 35, 'height' => 35, 'class' => 'rounded-circle',
                        ]), ['/user/sign-in/login'], ['class' => 'nav-link nav-icon-hover']) ?>
                    </li>
                <?php else: ?>
                    <li class="nav-item dropdown">
                        <?= Html::button(Html::img($avatar, [
                            'class' => 'rounded-circle', 'alt' => '', 'width' => 35, 'height' => 35,
                        ]), [
                            'class' => 'btn nav-link nav-icon-hover', 'id' => 'drop2',
                            'data-bs-toggle' => 'dropdown', 'aria-expanded' => 'false',
                            'aria-label' => $user->identity->getPublicIdentity(),
                        ]) ?>
                        <div class="dropdown-menu dropdown-menu-end dropdown-menu-animate-up" aria-labelledby="drop2">
                            <div class="message-body">
                                <?php if ($this->params['showApplicantNavigation'] ?? false): ?>
                                    <?= Html::a(Html::encode(Yii::t('frontend', 'My Profile')), ['/applicant/view'], [
                                        'class' => 'd-flex align-items-center gap-2 dropdown-item',
                                    ]) ?>
                                <?php endif ?>
                                <?= Html::a(Html::encode(Yii::t('frontend', 'Settings')), ['/user/default/index'], [
                                    'class' => 'd-flex align-items-center gap-2 dropdown-item',
                                ]) ?>
                                <?= Html::a(Html::encode(Yii::t('frontend', 'Logout')), ['/user/sign-in/logout'], [
                                    'class' => 'btn btn-outline-primary mx-3 mt-2 d-block', 'data-method' => 'post',
                                ]) ?>
                            </div>
                        </div>
                    </li>
                <?php endif ?>
            </ul>
        </div>
    </nav>
</header>
