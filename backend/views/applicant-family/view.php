<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/**
 * @var yii\web\View $this
 * @var common\models\project\ApplicantFamily $model
 */

$this->title = $model->title ?? implode(', ', $model->getPrimaryKey(true));
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Applicant Families'), 'url' => ['index', 'applicantId' => $this->context->parentApplicant->id]];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="applicant-family-view">
    <div class="card">
        <div class="card-header d-flex flex-wrap align-items-center">
            <?php if (Yii::$app->user->can('applicantFamily.index')): ?>
                <?= Html::a(Yii::t('yii', 'Back'), ['index', 'applicantId' => $this->context->parentApplicant->id], ['class' => 'btn btn-secondary mr-2 my-1']) ?>
            <?php endif; ?>
            <?php if ($this->context->parentApplicant->isEditable() && Yii::$app->user->can('applicantFamily.update', ['model' => $model])): ?>
                <?= Html::a(Yii::t('backend', 'Update'), ['update', 'applicantId' => $this->context->parentApplicant->id, 'id' => $model->id], [
                    'class' => 'btn btn-primary mr-2 my-1 text-wrap',
                ]) ?>
            <?php endif; ?>
            <?php if ($this->context->parentApplicant->isEditable() && Yii::$app->user->can('applicantFamily.delete', ['model' => $model])): ?>
                <?= Html::beginForm(['delete', 'applicantId' => $this->context->parentApplicant->id, 'id' => $model->id], 'post', ['class' => 'd-inline-flex my-1']) ?>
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
                    ['attribute' => 'family_type', 'value' => $model->enumLabel('family_type')],
                    'title',
                    'identity_number',
                    'birth_place',
                    'date_birth:datetime',
                    [
                        'attribute' => 'religion_id',
                        'value' => $model->religion?->title,
                    ],
                    [
                        'attribute' => 'educational_stage_id',
                        'value' => $model->educationalStage?->title,
                    ],
                    [
                        'attribute' => 'occupation_id',
                        'value' => $model->occupation?->title,
                    ],
                    [
                        'attribute' => 'income_id',
                        'value' => $model->income?->title,
                    ],
                    'phone_number',
                    ['attribute' => 'citizenship_status', 'value' => $model->enumLabel('citizenship_status')],
                    'address_street',
                    'address_village',
                    'address_sub_district',
                    'address_city',
                    'address_province',
                    'description:ntext',
                ],
            ]) ?>
        </div>
    </div>
</div>
