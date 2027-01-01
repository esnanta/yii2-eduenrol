<?php

use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\project\ApplicantDocument $model */
/** @var string $title */
/** @var bool $editable */

$this->title = $title;
$this->params['breadcrumbs'][] = ['label' => 'PSB', 'url' => ['/applicant/summary']];
$this->params['breadcrumbs'][] = ['label' => 'Dokumen', 'url' => ['documents']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="card">
    <div class="card-body">
        <h1 class="h4"><?= Html::encode($title) ?></h1>
        <p><?= Html::encode($model->enumLabel('document_status')) ?></p>
        <?php if ($model->file_name): ?>
            <?= Html::a('Unduh PDF', ['document-file', 'id' => $model->id], ['class' => 'btn btn-outline-primary mb-3']) ?>
        <?php endif ?>
        <?php if ($editable): ?>
            <?php $form = ActiveForm::begin(['id' => 'applicant-document-details-form']); ?>
            <?= Html::hiddenInput('verlock', $model->verlock) ?>
            <?= $form->errorSummary($model) ?>
            <?= $form->field($model, 'title')->textInput() ?>
            <?= $form->field($model, 'description')->textarea(['rows' => 3]) ?>
            <?= Html::submitButton('Simpan', ['class' => 'btn btn-primary']) ?>
            <?php ActiveForm::end() ?>
            <?= Html::a('Hapus dokumen', ['document-delete', 'id' => $model->id], [
                'class' => 'btn btn-outline-danger mt-3',
                'data-method' => 'post',
                'data-params' => ['verlock' => $model->verlock],
                'data-confirm' => 'Hapus dokumen ini?',
            ]) ?>
        <?php else: ?>
            <p><?= Html::encode($model->title) ?></p>
            <p><?= Html::encode($model->description) ?></p>
        <?php endif ?>
    </div>
</div>
