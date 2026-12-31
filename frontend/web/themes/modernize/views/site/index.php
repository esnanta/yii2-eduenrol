<?php

use common\widgets\DbMenu;
use frontend\widgets\ModernizeCarousel;
use yii\helpers\Html;

/** @var yii\web\View $this */

$this->title = Yii::$app->name;
?>
<div class="card border-default mb-3">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h1 class="badge text-bg-primary mb-0"><?= Html::encode($this->title) ?></h1>
    </div>
    <div class="card-body">
        <?= ModernizeCarousel::widget([
            'key' => 'index',
            'assetManager' => Yii::$app->getAssetManager(),
            'options' => ['class' => 'slide'],
        ]) ?>
        <?= DbMenu::widget(['key' => 'frontend-index', 'options' => ['tag' => 'p']]) ?>
    </div>
</div>
