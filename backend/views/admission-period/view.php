<?php

use common\models\project\AdmissionPeriod;

use yii\helpers\Html;
use yii\widgets\DetailView;

/**
 * @var yii\web\View $this
 * @var common\models\project\AdmissionPeriod $model
 */

$this->title = $model->title ?? implode(', ', $model->getPrimaryKey(true));
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Admission Periods'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="admission-period-view">
    <div class="card">
        <div class="card-header d-flex flex-wrap align-items-center">
            <?php if (Yii::$app->user->can('admissionPeriod.index')): ?>
                <?= Html::a(Yii::t('yii', 'Back'), ['index'], ['class' => 'btn btn-secondary mr-2 my-1']) ?>
            <?php endif; ?>
            <?php if (Yii::$app->user->can('admissionPeriod.update', ['model' => $model])): ?>
                <?= Html::a(Yii::t('backend', 'Update'), ['update', 'id' => $model->id], [
                    'class' => 'btn btn-primary mr-2 my-1 text-wrap',
                ]) ?>
            <?php endif; ?>
            <?php if (Yii::$app->user->can('admissionPeriod.delete', ['model' => $model])): ?>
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
                    'title',
                    'date_start:datetime',
                    'date_end:datetime',
                    'location:ntext',
                    'content:ntext',
                    'view_counter:integer',
                    'description:ntext',
                    ['attribute' => 'is_open_registration', 'value' => AdmissionPeriod::flagOptions()[$model->is_open_registration] ?? $model->is_open_registration],
                    ['attribute' => 'is_using_comingsoon', 'value' => AdmissionPeriod::flagOptions()[$model->is_using_comingsoon] ?? $model->is_using_comingsoon],
                    ['attribute' => 'is_active', 'value' => AdmissionPeriod::flagOptions()[$model->is_active] ?? $model->is_active],
                    'days_for_comingsoon:integer',
                ],
            ]) ?>
        </div>
    </div>
</div>
