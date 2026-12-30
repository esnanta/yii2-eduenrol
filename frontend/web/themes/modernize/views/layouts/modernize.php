<?php

/** @var yii\web\View $this */
/** @var string $content */

$user = Yii::$app->user;
$navigation = [
    [Yii::t('frontend', 'Home'), ['/site/index'], 'ti-home'],
    [Yii::t('frontend', 'About'), ['/page/view', 'slug' => 'about'], 'ti-info-circle'],
    [Yii::t('frontend', 'Articles'), ['/article/index'], 'ti-file-text'],
    [Yii::t('frontend', 'Contact'), ['/site/contact'], 'ti-mail'],
];
if ($user->isGuest) {
    $navigation[] = [Yii::t('frontend', 'Signup'), ['/user/sign-in/signup'], 'ti-user-plus'];
}
foreach (Yii::$app->params['availableLocales'] ?? [] as $code => $label) {
    $navigation[] = [$label, ['/site/set-locale', 'locale' => $code], 'ti-world'];
}
$items = [[Yii::t('frontend', 'Settings'), ['/user/default/index'], []]];
if ($user->can('manager')) {
    $items[] = [Yii::t('frontend', 'Backend'), Yii::getAlias('@backendUrl'), []];
}
$items[] = [Yii::t('frontend', 'Logout'), ['/user/sign-in/logout'], ['data-method' => 'post']];

echo $this->render('@common/views/modernize/layout.php', [
    'content' => $content,
    'category' => 'frontend',
    'navigation' => $navigation,
    'account' => ['login' => [Yii::t('frontend', 'Login'), ['/user/sign-in/login']], 'items' => $items],
]);
