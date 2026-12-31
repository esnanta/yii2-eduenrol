<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/**
 * @var yii\web\View $this
 * @var common\models\project\DigitalAsset $model
 */

$this->title = $model->title ?? implode(', ', $model->getPrimaryKey(true));
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Digital Assets'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="digital-asset-view">
    <div class="card">
        <div class="card-header d-flex flex-wrap align-items-center">
            <?php if (Yii::$app->user->can('digitalAsset.index')): ?>
                <?= Html::a(Yii::t('yii', 'Back'), ['index'], ['class' => 'btn btn-secondary mr-2 my-1']) ?>
            <?php endif; ?>
            <?php if (Yii::$app->user->can('digitalAsset.update', ['model' => $model])): ?>
                <?= Html::a(Yii::t('backend', 'Update'), ['update', 'id' => $model->id], [
                    'class' => 'btn btn-primary mr-2 my-1 text-wrap',
                ]) ?>
            <?php endif; ?>
            <?php if (Yii::$app->user->can('digitalAsset.delete', ['model' => $model])): ?>
                <?= Html::beginForm(['delete', 'id' => $model->id], 'post', ['class' => 'd-inline-flex my-1']) ?>
                <?= Html::hiddenInput('verlock', (string) $model->getAttribute('verlock')) ?>
                <?= Html::submitButton(Yii::t('backend', 'Delete'), [
                    'class' => 'btn btn-danger text-wrap',
                    'data-confirm' => Yii::t('backend', 'Are you sure you want to delete this item?'),
                ]) ?>
                <?= Html::endForm() ?>
            <?php endif; ?>
        </div>
        <div class="card-body">
            <?= DetailView::widget([
                'model' => $model,
                'options' => [
                    'class' => ['table', 'table-striped', 'table-bordered', 'detail-view', 'mb-0', 'w-100', 'text-wrap', 'text-break'],
                    'style' => 'width: 100%; table-layout: fixed; white-space: normal; overflow-wrap: anywhere;',
                ],
                'attributes' => [
                    'is_visible:integer',
                    'asset_type:integer',
                    'asset_group:integer',
                    [
                        'attribute' => 'digital_asset_category_id',
                        'value' => $model->digitalAssetCategory?->title,
                    ],
                    'title',
                    'date_issued:date',
                    'asset_name',
                    'asset_url',
                    'size:integer',
                    'mime_type',
                    'view_counter:integer',
                    'download_counter:integer',
                    'description:ntext',
                ],
            ]) ?>
        </div>
    </div>
</div>
