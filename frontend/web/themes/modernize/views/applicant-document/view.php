<?php

use common\models\project\ApplicantDocument;
use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\project\ApplicantDocument $model */
/** @var string $title */
/** @var bool $editable */

$this->title = $title;
$this->params['breadcrumbs'][] = ['label' => Yii::t('frontend', 'PSB'), 'url' => ['/applicant/summary']];
$this->params['breadcrumbs'][] = ['label' => Yii::t('frontend', 'Documents'), 'url' => ['documents']];
$this->params['breadcrumbs'][] = $this->title;
$statusLabel = $model->enumLabel('document_status');
$statusClass = match ((int) $model->document_status) {
    ApplicantDocument::DOCUMENT_STATUS_PENDING => 'text-bg-warning',
    ApplicantDocument::DOCUMENT_STATUS_APPROVED => 'text-bg-success',
    ApplicantDocument::DOCUMENT_STATUS_REJECTED => 'text-bg-danger',
    default => 'text-bg-secondary',
};
?>
<div class="card">
    <div class="card-body">
        <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
            <h1 class="h4 mb-0"><?= Html::encode($title) ?></h1>
            <?php if ($statusLabel !== null): ?>
                <span class="badge <?= $statusClass ?>"><?= Html::encode($statusLabel) ?></span>
            <?php endif ?>
        </div>
        <?php if ($model->file_name || $editable): ?>
            <div class="d-flex flex-wrap gap-2 mb-3">
                <?php if ($model->file_name): ?>
                    <?= Html::a(Html::encode(Yii::t('frontend', 'Preview PDF')),
                        ['document-file', 'id' => $model->id, 'disposition' => 'inline'], [
                            'class' => 'btn btn-outline-primary',
                            'target' => '_blank',
                            'rel' => 'noopener noreferrer',
                        ]) ?>
                    <?= Html::a(Html::encode(Yii::t('frontend', 'Download PDF')), ['document-file', 'id' => $model->id], [
                        'class' => 'btn btn-outline-primary',
                    ]) ?>
                <?php endif ?>
                <?php if ($editable): ?>
                    <?= Html::a(Html::encode(Yii::t('frontend', 'Delete document')), ['document-delete', 'id' => $model->id], [
                        'class' => 'btn btn-outline-danger',
                        'data-method' => 'post',
                        'data-params' => ['verlock' => $model->verlock],
                        'data-confirm' => Yii::t('frontend', 'Delete this document?'),
                    ]) ?>
                <?php endif ?>
            </div>
        <?php endif ?>
        <?php if ($editable): ?>
            <?php $form = ActiveForm::begin(['id' => 'applicant-document-details-form']); ?>
            <?= Html::hiddenInput('verlock', $model->verlock) ?>
            <?= $form->errorSummary($model) ?>
            <?= $form->field($model, 'title')->textInput() ?>
            <?= $form->field($model, 'description')->textarea(['rows' => 3]) ?>
            <?= Html::submitButton(Html::encode(Yii::t('frontend', 'Save')), ['class' => 'btn btn-primary']) ?>
            <?php ActiveForm::end() ?>
        <?php else: ?>
            <p><?= Html::encode($model->title) ?></p>
            <p><?= Html::encode($model->description) ?></p>
        <?php endif ?>
    </div>
</div>
