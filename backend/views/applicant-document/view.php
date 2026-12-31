<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/**
 * @var yii\web\View $this
 * @var common\models\project\ApplicantDocument $model
 */

$this->title = $model->title ?? implode(', ', $model->getPrimaryKey(true));
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Applicant Documents'), 'url' => ['index', 'applicantId' => $this->context->parentApplicant->id]];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="applicant-document-view">
    <div class="card">
        <div class="card-header d-flex flex-wrap align-items-center">
            <?php if (Yii::$app->user->can('applicantDocument.index')): ?>
                <?= Html::a(Yii::t('yii', 'Back'), ['index', 'applicantId' => $this->context->parentApplicant->id], ['class' => 'btn btn-secondary mr-2 my-1']) ?>
            <?php endif; ?>
            <?php if (Yii::$app->user->can('applicantDocument.update', ['model' => $model])): ?>
                <?= Html::a(Yii::t('backend', 'Update'), ['update', 'applicantId' => $this->context->parentApplicant->id, 'id' => $model->id], [
                    'class' => 'btn btn-primary mr-2 my-1 text-wrap',
                ]) ?>
            <?php endif; ?>
            <?php if (Yii::$app->user->can('applicantDocument.delete', ['model' => $model])): ?>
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
                    [
                        'attribute' => 'document_id',
                        'value' => $model->document?->title,
                    ],
                    'title',
                    'quantity:integer',
                    [
                        'attribute' => 'file_name',
                        'format' => 'raw',
                        'value' => $model->file_name && preg_match('/\A[a-f0-9]{32}\.pdf\z/', $model->file_name)
                            ? Html::a(Yii::t('backend', 'Download PDF'), ['file', 'id' => $model->id, 'applicantId' => $this->context->parentApplicant->id])
                            : null,
                    ],
                    ['attribute' => 'document_status', 'value' => $model->enumLabel('document_status')],
                    'description:ntext',
                ],
            ]) ?>
        </div>
    </div>
</div>
