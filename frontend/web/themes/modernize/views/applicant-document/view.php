<?php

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
?>
<div class="card">
    <div class="card-body">
        <h1 class="h4"><?= Html::encode($title) ?></h1>
        <p><?= Html::encode($model->enumLabel('document_status')) ?></p>
        <?php if ($model->file_name): ?>
            <?= Html::a(Html::encode(Yii::t('frontend', 'Download PDF')), ['document-file', 'id' => $model->id], ['class' => 'btn btn-outline-primary mb-3']) ?>
        <?php endif ?>
        <?php if ($editable): ?>
            <?php $form = ActiveForm::begin(['id' => 'applicant-document-details-form']); ?>
            <?= Html::hiddenInput('verlock', $model->verlock) ?>
            <?= $form->errorSummary($model) ?>
            <?= $form->field($model, 'title')->textInput() ?>
            <?= $form->field($model, 'description')->textarea(['rows' => 3]) ?>
            <?= Html::submitButton(Html::encode(Yii::t('frontend', 'Save')), ['class' => 'btn btn-primary']) ?>
            <?php ActiveForm::end() ?>
            <?= Html::a(Html::encode(Yii::t('frontend', 'Delete document')), ['document-delete', 'id' => $model->id], [
                'class' => 'btn btn-outline-danger mt-3',
                'data-method' => 'post',
                'data-params' => ['verlock' => $model->verlock],
                'data-confirm' => Yii::t('frontend', 'Delete this document?'),
            ]) ?>
        <?php else: ?>
            <p><?= Html::encode($model->title) ?></p>
            <p><?= Html::encode($model->description) ?></p>
        <?php endif ?>
    </div>
</div>
