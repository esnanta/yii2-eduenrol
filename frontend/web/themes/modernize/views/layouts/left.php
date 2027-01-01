<?php

use yii\helpers\Html;
use common\models\project\ApplicantFamily;

/** @var string $assetBaseUrl */

$user = Yii::$app->user;
$currentRoute = '/' . Yii::$app->controller->getRoute();
$currentRoute = match ($currentRoute) {
    '/applicant/update' => '/applicant/view',
    '/applicant/almamater-update' => '/applicant/almamater',
    '/applicant/family-update' => '/applicant/family',
    default => $currentRoute,
};
$request = Yii::$app->request;
$isActive = static function ($route) use ($currentRoute, $request): bool {
    if (!is_array($route) || ($route[0] ?? null) !== $currentRoute) {
        return false;
    }
    foreach ($route as $key => $value) {
        if (is_string($key) && (string) $request->get($key) !== (string) $value) {
            return false;
        }
    }

    return true;
};
$sections = [
    [
        $user->isGuest ? Yii::t('frontend', 'Guest') : $user->identity->username,
        [
            [Yii::t('frontend', 'Home'), ['/site/index'], 'ti-home', []],
            [Yii::t('frontend', 'Registration guide'), ['/site/registration-guide'], 'ti-book', []],
        ],
    ],
    [
        Yii::t('frontend', 'Auth'),
        $user->isGuest
            ? [[Yii::t('frontend', 'Login'), Yii::$app->user->loginUrl, 'ti-login', []]]
            : [[Yii::t('frontend', 'Logout'), '#confirm-logout', 'ti-logout', [
                'data-bs-toggle' => 'modal',
            ]]],
    ],
];
if ($this->params['showAdmissionRegister'] ?? false) {
    $sections[1][1][] = [Yii::t('frontend', 'Register'), ['/user/sign-in/signup'], 'ti-user-plus', []];
}
if ($this->params['showApplicantNavigation'] ?? false) {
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
            [Yii::t('frontend', 'Elementary School'), ['/applicant/almamater', 'edu' => 3]],
            [Yii::t('frontend', 'Junior High School'), ['/applicant/almamater', 'edu' => 4]],
        ]],
        [Yii::t('frontend', 'Family'), null, 'ti-users', $family],
        [Yii::t('frontend', 'Grade'), $grades === [] ? ['/applicant/grades'] : null, 'ti-file-text', $grades],
        [Yii::t('frontend', 'Documents'), ['/applicant/documents'], 'ti-files', []],
        [Yii::t('frontend', 'Summary'), ['/applicant/summary'], 'ti-checklist', []],
    ]];
    $sections[] = $auth;
} elseif ($this->params['showAdmissionPsb'] ?? false) {
    $sections[0][1][] = [Yii::t('frontend', 'Admission registration'), ['/site/index', '#' => 'psb'], 'ti-file-text', []];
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
            <ul id="sidebarnav" data-server-navigation="true">
                <?php foreach ($sections as [$heading, $links]): ?>
                    <li class="nav-small-cap">
                        <i class="ti ti-dots nav-small-cap-icon fs-4" aria-hidden="true"></i>
                        <span class="hide-menu"><?= Html::encode($heading) ?></span>
                    </li>
                    <?php foreach ($links as [$label, $route, $icon, $options]): ?>
                        <?php
                        $active = $route === null
                            ? in_array(true, array_map(static fn ($child) => $isActive($child[1]), $options), true)
                            : $isActive($route);
                        ?>
                        <li class="sidebar-item<?= $active ? ' selected' : '' ?>">
                            <?php $linkContent =
                                Html::tag('span', Html::tag('i', '', ['class' => 'ti ' . $icon, 'aria-hidden' => 'true']))
                                . Html::tag('span', Html::encode($label), ['class' => 'hide-menu']);
                            ?>
                            <?php if ($route === null): ?>
                                <?php $groupId = 'sidebar-group-' . $icon; ?>
                                <?= Html::button($linkContent . '<span class="ms-auto" aria-hidden="true">&#9662;</span>', [
                                    'class' => 'sidebar-link btn w-100 text-start',
                                    'data-bs-toggle' => 'collapse',
                                    'data-bs-target' => '#' . $groupId,
                                    'aria-controls' => $groupId,
                                    'aria-expanded' => $active ? 'true' : 'false',
                                ]) ?>
                                <ul id="<?= Html::encode($groupId) ?>" class="list-unstyled ms-3 collapse<?= $active ? ' show' : '' ?>">
                                    <?php foreach ($options as [$childLabel, $childRoute]): ?>
                                        <?php $childActive = $isActive($childRoute); ?>
                                        <li><?= Html::a(Html::encode($childLabel), $childRoute, [
                                            'class' => 'sidebar-link' . ($childActive ? ' active' : ''),
                                            'aria-current' => $childActive ? 'page' : null,
                                        ]) ?></li>
                                    <?php endforeach ?>
                                </ul>
                            <?php else: ?>
                                <?= Html::a($linkContent, $route, [
                                    'class' => 'sidebar-link' . ($active ? ' active' : ''),
                                    'aria-current' => $active ? 'page' : null,
                                ] + $options) ?>
                            <?php endif ?>
                        </li>
                    <?php endforeach ?>
                <?php endforeach ?>
            </ul>
        </nav>
    </div>
</aside>
