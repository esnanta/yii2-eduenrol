<?php

use common\models\project\Applicant;

use yii\helpers\Html;
use yii\widgets\DetailView;

/**
 * @var yii\web\View $this
 * @var common\models\project\Applicant $model
 */

$this->title = $model->title ?? implode(', ', $model->getPrimaryKey(true));
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Applicants'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="applicant-view">
    <div class="card">
        <div class="card-header d-flex flex-wrap align-items-center">
            <?php
            $workflowActions = match ((int) $model->approval_status) {
                Applicant::APPROVAL_STATUS_PENDING => match ((int) $model->final_status) {
                    Applicant::FINAL_STATUS_OPEN => [['finalize', 'applicant.finalize', Yii::t('backend', 'Finalize')]],
                    Applicant::FINAL_STATUS_FINALIZED => [
                        ['reopen', 'applicant.reopen', Yii::t('backend', 'Reopen')],
                        ['approve', 'applicant.approve', Yii::t('backend', 'Approve')],
                        ['reject', 'applicant.reject', Yii::t('backend', 'Reject')],
                    ],
                    default => [],
                },
                Applicant::APPROVAL_STATUS_APPROVED, Applicant::APPROVAL_STATUS_REJECTED => [
                    ['reset-approval', 'applicant.resetApproval', Yii::t('backend', 'Reset Approval')],
                ],
                default => [],
            };
            ?>
            <?php foreach ($workflowActions as [$action, $permission, $label]): ?>
                <?php if (Yii::$app->user->can($permission, ['model' => $model])): ?>
                    <?= Html::beginForm([$action, 'id' => $model->id], 'post', ['class' => 'mr-2 my-1']) ?>
                    <?= Html::hiddenInput('verlock', (string) $model->verlock) ?>
                    <?= Html::submitButton($label, ['class' => 'btn btn-secondary']) ?>
                    <?= Html::endForm() ?>
                <?php endif; ?>
            <?php endforeach; ?>

            <?php if (Yii::$app->user->can('applicant.index')): ?>
                <?= Html::a(Yii::t('yii', 'Back'), ['index'], ['class' => 'btn btn-secondary mr-2 my-1']) ?>
            <?php endif; ?>
            <?php if ($model->isEditable() && Yii::$app->user->can('applicant.update', ['model' => $model])): ?>
                <?= Html::a(Yii::t('backend', 'Update'), ['update', 'id' => $model->id], [
                    'class' => 'btn btn-primary mr-2 my-1 text-wrap',
                ]) ?>
            <?php endif; ?>
            <?php if (Yii::$app->user->can('applicant.delete', ['model' => $model])): ?>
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
            <?php foreach ([
                'almamater' => ['applicantAlmamater.index', Yii::t('backend', 'Almamater')],
                'family' => ['applicantFamily.index', Yii::t('backend', 'Family')],
                'grade' => ['applicantGrade.index', Yii::t('backend', 'Grades')],
                'document' => ['applicantDocument.index', Yii::t('backend', 'Documents')],
            ] as $route => [$permission, $label]): ?>
                <?php if (Yii::$app->user->can($permission)): ?>
                    <?= Html::a($label, ['/applicant-' . $route . '/index', 'applicantId' => $model->id], ['class' => 'btn btn-outline-primary mb-2']) ?>
                <?php endif; ?>
            <?php endforeach; ?>
            <?php if (Yii::$app->user->can('applicantGrade.index')): ?>
                <p><?= Html::encode(Yii::t('backend', 'Grade average: {average}', ['average' => $model->sumAverage()])) ?></p>
            <?php endif; ?>
            <?= DetailView::widget([
                'model' => $model,
                'options' => [
                    'class' => ['table', 'table-striped', 'table-bordered', 'detail-view', 'mb-0', 'w-100', 'text-wrap', 'text-break'],
                    'style' => 'width: 100%; table-layout: fixed; white-space: normal; overflow-wrap: anywhere;',
                ],
                'attributes' => [
                    [
                        'attribute' => 'office_id',
                        'value' => $model->office?->title,
                    ],
                    [
                        'attribute' => 'admission_period_id',
                        'value' => $model->admissionPeriod?->title,
                    ],
                    'user_id:integer',
                    'email',
                    'record_number',
                    'family_card_number',
                    'identity_number',
                    'birth_certificate_number',
                    'title',
                    'nick_name',
                    ['attribute' => 'gender_status', 'value' => $model->enumLabel('gender_status')],
                    'birth_place',
                    ['attribute' => 'date_birth', 'value' => $model->date_birth === null ? null : substr($model->date_birth, 0, 10)],
                    [
                        'attribute' => 'religion_id',
                        'value' => $model->religion?->title,
                    ],
                    ['attribute' => 'citizenship_status', 'value' => $model->enumLabel('citizenship_status')],
                    'address_street',
                    'address_village',
                    'address_sub_district',
                    'address_city',
                    'address_province',
                    'phone_number',
                    'hobby:ntext',
                    ['attribute' => 'blood_type', 'value' => $model->enumLabel('blood_type')],
                    'height:integer',
                    'weight:integer',
                    'head_circle:integer',
                    'number_of_sibling:integer',
                    'number_of_dependent:integer',
                    'number_of_step_sibling:integer',
                    'birth_order:integer',
                    ['attribute' => 'child_status', 'value' => $model->enumLabel('child_status')],
                    'native_language',
                    'illness:ntext',
                    'disability:ntext',
                    'file_name',
                    ['attribute' => 'final_status', 'value' => $model->enumLabel('final_status')],
                    'date_final:datetime',
                    ['attribute' => 'approval_status', 'value' => $model->enumLabel('approval_status')],
                    'date_approval:integer',
                    'approved_by:integer',
                    'description:ntext',
                ],
            ]) ?>
        </div>
    </div>
</div>
