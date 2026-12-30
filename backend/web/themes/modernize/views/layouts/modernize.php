<?php

/** @var yii\web\View $this */
/** @var string $content */

$user = Yii::$app->user;
$navigation = [];
if (!$user->isGuest) {
    $navigation = [
        [Yii::t('backend', 'Application timeline'), ['/timeline-event/index'], 'ti-dashboard'],
        [Yii::t('backend', 'Static pages'), ['/content/page/index'], 'ti-file-text'],
        [Yii::t('backend', 'Articles'), ['/content/article/index'], 'ti-news'],
        [Yii::t('backend', 'Categories'), ['/content/category/index'], 'ti-folders'],
        [Yii::t('backend', 'Text Blocks'), ['/widget/text/index'], 'ti-text-caption'],
        [Yii::t('backend', 'Menu'), ['/widget/menu/index'], 'ti-list'],
        [Yii::t('backend', 'Carousel'), ['/widget/carousel/index'], 'ti-photo'],
        [Yii::t('backend', 'Storage'), ['/file/storage/index'], 'ti-database'],
        [Yii::t('backend', 'Manager'), ['/file/manager/index'], 'ti-folder'],
        [Yii::t('backend', 'Key-Value Storage'), ['/system/key-storage/index'], 'ti-key'],
        [Yii::t('backend', 'Cache'), ['/system/cache/index'], 'ti-refresh'],
        [Yii::t('backend', 'System Information'), ['/system/information/index'], 'ti-info-circle'],
        [Yii::t('backend', 'Logs'), ['/system/log/index'], 'ti-file-text'],
    ];
    $translations = Yii::$app->components['i18n']['translations']['*'] ?? [];
    if (($translations['class'] ?? null) === \yii\i18n\DbMessageSource::class) {
        $navigation[] = [Yii::t('backend', 'Translation'), ['/translation/default/index'], 'ti-world'];
    }
    if ($user->can('administrator')) {
        $navigation[] = [Yii::t('backend', 'Users'), ['/user/index'], 'ti-users'];
        $navigation[] = [Yii::t('backend', 'Assignments'), ['/rbac/rbac-auth-assignment/index'], 'ti-lock'];
        $navigation[] = [Yii::t('backend', 'Items'), ['/rbac/rbac-auth-item/index'], 'ti-list'];
        $navigation[] = [Yii::t('backend', 'Child Items'), ['/rbac/rbac-auth-item-child/index'], 'ti-list'];
        $navigation[] = [Yii::t('backend', 'Rules'), ['/rbac/rbac-auth-rule/index'], 'ti-shield'];
    }
}

echo $this->render('@common/views/modernize/layout.php', [
    'content' => $content,
    'category' => 'backend',
    'navigation' => $navigation,
    'account' => [
        'login' => [Yii::t('backend', 'Sign In'), ['/sign-in/login']],
        'items' => [
            [Yii::t('backend', 'Profile'), ['/sign-in/profile'], []],
            [Yii::t('backend', 'Account'), ['/sign-in/account'], []],
            [Yii::t('backend', 'Logout'), ['/sign-in/logout'], ['data-method' => 'post']],
        ],
    ],
]);
