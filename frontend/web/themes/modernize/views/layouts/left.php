<?php

use yii\helpers\Html;
use common\models\project\ApplicantFamily;

/** @var string $assetBaseUrl */

$user = Yii::$app->user;
$sections = [
    [
        $user->isGuest ? Yii::t('frontend', 'Guest') : $user->identity->username,
        [[Yii::t('frontend', 'Rumah'), ['/site/index'], 'ti-home', []]],
    ],
    [
        Yii::t('frontend', 'Auth'),
        $user->isGuest
            ? [[Yii::t('frontend', 'Login'), Yii::$app->user->loginUrl, 'ti-login', []]]
            : [[Yii::t('frontend', 'Logout'), ['/user/sign-in/logout'], 'ti-logout', [
                'data-method' => 'post',
                'data-confirm' => Yii::t('frontend', 'Logout?'),
            ]]],
    ],
];
if ($this->params['showAdmissionRegister'] ?? false) {
    $sections[1][1][] = [Yii::t('frontend', 'Register'), ['/user/sign-in/signup'], 'ti-user-plus', []];
}
if ($this->params['showApplicantNavigation'] ?? false) {
    $sections[0][1][] = [Yii::t('frontend', 'PSB'), ['/applicant/summary'], 'ti-file-text', []];
    $family = [];
    foreach (ApplicantFamily::options('family_type') as $type => $label) {
        $family[] = [$label, ['/applicant/family', 'type' => $type]];
    }
    $grades = [];
    foreach ($this->params['admissionSemesters'] ?? [] as $id => $label) {
        $grades[] = [$label, ['/applicant/grades', 'sem' => $id]];
    }
    $auth = array_pop($sections);
    $sections[] = [Yii::t('frontend', 'Data'), [
        [Yii::t('frontend', 'Profile'), ['/applicant/view'], 'ti-user', []],
        [Yii::t('frontend', 'Almamater'), null, 'ti-school', [
            ['Sekolah Dasar', ['/applicant/almamater', 'edu' => 3]],
            ['Sekolah Menengah Pertama', ['/applicant/almamater', 'edu' => 4]],
        ]],
        [Yii::t('frontend', 'Family'), null, 'ti-users', $family],
        [Yii::t('frontend', 'Grade'), $grades === [] ? ['/applicant/grades'] : null, 'ti-file-text', $grades],
        ['Dokumen', ['/applicant/documents'], 'ti-files', []],
        [Yii::t('frontend', 'Summary'), ['/applicant/summary'], 'ti-checklist', []],
    ]];
    $sections[] = $auth;
} elseif ($this->params['showAdmissionPsb'] ?? false) {
    $sections[0][1][] = [Yii::t('frontend', 'Pendaftaran PSB'), ['/site/index', '#' => 'psb'], 'ti-file-text', []];
}
?>
<aside class="left-sidebar">
    <div>
        <div class="brand-logo d-flex align-items-center justify-content-between">
            <?= Html::a(Html::img($assetBaseUrl . '/assets/images/logos/dark-logo.svg', [
                'width' => 180, 'alt' => Yii::$app->name,
            ]), Yii::$app->homeUrl, ['class' => 'text-nowrap logo-img']) ?>
            <?= Html::button('<i class="ti ti-x fs-8" aria-hidden="true"></i>', [
                'class' => 'btn close-btn d-xl-none d-block sidebartoggler cursor-pointer',
                'id' => 'sidebarCollapse', 'aria-label' => Yii::t('frontend', 'Close navigation'),
            ]) ?>
        </div>
        <nav class="sidebar-nav scroll-sidebar" data-simplebar>
            <ul id="sidebarnav">
                <?php foreach ($sections as [$heading, $links]): ?>
                    <li class="nav-small-cap">
                        <i class="ti ti-dots nav-small-cap-icon fs-4" aria-hidden="true"></i>
                        <span class="hide-menu"><?= Html::encode($heading) ?></span>
                    </li>
                    <?php foreach ($links as [$label, $route, $icon, $options]): ?>
                        <li class="sidebar-item">
                            <?php $linkContent =
                                Html::tag('span', Html::tag('i', '', ['class' => 'ti ' . $icon, 'aria-hidden' => 'true']))
                                . Html::tag('span', Html::encode($label), ['class' => 'hide-menu']);
                            ?>
                            <?php if ($route === null): ?>
                                <details>
                                    <summary class="sidebar-link"><?= $linkContent ?></summary>
                                    <ul class="list-unstyled ms-3">
                                        <?php foreach ($options as [$childLabel, $childRoute]): ?>
                                            <li><?= Html::a(Html::encode($childLabel), $childRoute, ['class' => 'sidebar-link']) ?></li>
                                        <?php endforeach ?>
                                    </ul>
                                </details>
                            <?php else: ?>
                                <?= Html::a($linkContent, $route, ['class' => 'sidebar-link'] + $options) ?>
                            <?php endif ?>
                        </li>
                    <?php endforeach ?>
                <?php endforeach ?>
            </ul>
        </nav>
    </div>
</aside>
