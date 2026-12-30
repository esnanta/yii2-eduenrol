<?php

use common\assets\ModernizeAsset;
use yii\bootstrap5\Alert;
use yii\bootstrap5\Breadcrumbs;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var string $content */
/** @var array $navigation */
/** @var array $account */
/** @var string $category */

$asset = ModernizeAsset::register($this);
$user = Yii::$app->user;
$flash = Yii::$app->session->getFlash('alert');
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Html::encode(Yii::$app->language) ?>">
<head>
    <meta charset="<?= Html::encode(Yii::$app->charset) ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?= Html::csrfMetaTags() ?>
    <link rel="icon" href="<?= Html::encode($asset->baseUrl . '/assets/images/logos/favicon.png') ?>">
    <title><?= Html::encode($this->title ?: Yii::$app->name) ?></title>
    <?php $this->head() ?>
</head>
<body>
<?php $this->beginBody() ?>
<div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6"
     data-sidebartype="full" data-sidebar-position="fixed" data-header-position="fixed">
    <aside class="left-sidebar" aria-label="<?= Html::encode(Yii::t($category, 'Navigation')) ?>">
        <div class="brand-logo d-flex align-items-center justify-content-between">
            <?= Html::a(Html::img($asset->baseUrl . '/assets/images/logos/dark-logo.svg', [
                'width' => 180,
                'alt' => Yii::$app->name,
            ]), Yii::$app->homeUrl, ['class' => 'logo-img']) ?>
            <?= Html::button('<i class="ti ti-x" aria-hidden="true"></i>', [
                'class' => 'btn sidebartoggler d-xl-none',
                'aria-label' => Yii::t($category, 'Close navigation'),
            ]) ?>
        </div>
        <nav class="sidebar-nav scroll-sidebar" data-simplebar>
            <ul id="sidebarnav" class="list-unstyled">
                <?php foreach ($navigation as [$label, $url, $icon]): ?>
                    <li class="sidebar-item">
                        <?= Html::a(
                            Html::tag('span', Html::tag('i', '', ['class' => 'ti ' . $icon, 'aria-hidden' => 'true']))
                            . Html::tag('span', Html::encode($label), ['class' => 'hide-menu']),
                            $url,
                            ['class' => 'sidebar-link']
                        ) ?>
                    </li>
                <?php endforeach ?>
            </ul>
        </nav>
    </aside>
    <div class="body-wrapper">
        <header class="app-header">
            <nav class="navbar navbar-expand navbar-light">
                <?= Html::button('<i class="ti ti-menu-2" aria-hidden="true"></i>', [
                    'class' => 'btn sidebartoggler d-xl-none',
                    'aria-label' => Yii::t($category, 'Toggle navigation'),
                ]) ?>
                <ul class="navbar-nav ms-auto">
                    <?php if ($user->isGuest): ?>
                        <li class="nav-item"><?= Html::a(Html::encode($account['login'][0]), $account['login'][1], ['class' => 'nav-link']) ?></li>
                    <?php else: ?>
                        <li class="nav-item dropdown">
                            <?= Html::button(
                                Html::img($asset->baseUrl . '/assets/images/profile/user-1.jpg', [
                                    'class' => 'rounded-circle me-2', 'width' => 35, 'height' => 35, 'alt' => '',
                                ]) . Html::encode($user->identity->getPublicIdentity()),
                                ['class' => 'btn dropdown-toggle', 'data-bs-toggle' => 'dropdown', 'aria-expanded' => 'false']
                            ) ?>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <?php foreach ($account['items'] as [$label, $url, $options]): ?>
                                    <li><?= Html::a(Html::encode($label), $url, ['class' => 'dropdown-item'] + $options) ?></li>
                                <?php endforeach ?>
                            </ul>
                        </li>
                    <?php endif ?>
                </ul>
            </nav>
        </header>
        <main class="container-fluid" id="main-content">
            <?= Breadcrumbs::widget(['links' => $this->params['breadcrumbs'] ?? []]) ?>
            <?php if (is_array($flash) && isset($flash['body'])): ?>
                <?= Alert::widget(['body' => $flash['body'], 'options' => $flash['options'] ?? []]) ?>
            <?php endif ?>
            <?= $content ?>
            <footer class="mt-auto py-6 px-6 text-center">
                <small><?= Html::encode(Yii::$app->name) ?> · <?= Html::a('Modernize', 'https://github.com/adminmart/Modernize-bootstrap-free') ?></small>
            </footer>
        </main>
    </div>
</div>
<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
