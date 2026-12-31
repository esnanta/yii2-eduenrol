<?php

use yii\helpers\Html;

/** @var string $assetBaseUrl */

$user = Yii::$app->user;
$publicLinks = [
    [Yii::t('frontend', 'Home'), ['/site/index'], 'ti-home'],
    [Yii::t('frontend', 'About'), ['/page/view', 'slug' => 'about'], 'ti-info-circle'],
    [Yii::t('frontend', 'Articles'), ['/article/index'], 'ti-file-text'],
    [Yii::t('frontend', 'Contact'), ['/site/contact'], 'ti-mail'],
];
$accountLinks = $user->isGuest ? [
    [Yii::t('frontend', 'Login'), ['/user/sign-in/login'], 'ti-login'],
    [Yii::t('frontend', 'Signup'), ['/user/sign-in/signup'], 'ti-user-plus'],
] : [
    [Yii::t('frontend', 'Settings'), ['/user/default/index'], 'ti-user'],
];
$languageLinks = [];
foreach (Yii::$app->params['availableLocales'] ?? [] as $code => $label) {
    $languageLinks[] = [$label, ['/site/set-locale', 'locale' => $code], 'ti-world'];
}
$sections = [
    [$user->isGuest ? Yii::t('frontend', 'Guest') : $user->identity->getPublicIdentity(), $publicLinks],
    [Yii::t('frontend', 'Account'), $accountLinks],
    [Yii::t('frontend', 'Language'), $languageLinks],
];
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
                    <?php if ($links === []) continue; ?>
                    <li class="nav-small-cap">
                        <i class="ti ti-dots nav-small-cap-icon fs-4" aria-hidden="true"></i>
                        <span class="hide-menu"><?= Html::encode($heading) ?></span>
                    </li>
                    <?php foreach ($links as [$label, $route, $icon]): ?>
                        <li class="sidebar-item">
                            <?= Html::a(
                                Html::tag('span', Html::tag('i', '', ['class' => 'ti ' . $icon, 'aria-hidden' => 'true']))
                                . Html::tag('span', Html::encode($label), ['class' => 'hide-menu']),
                                $route,
                                ['class' => 'sidebar-link']
                            ) ?>
                        </li>
                    <?php endforeach ?>
                <?php endforeach ?>
            </ul>
        </nav>
    </div>
</aside>
