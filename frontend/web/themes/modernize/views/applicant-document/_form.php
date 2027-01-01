<?php

use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;

/** @var common\models\project\ApplicantDocument $model */
/** @var array $documentList */

$form = ActiveForm::begin(['id' => 'applicant-document-form', 'options' => ['enctype' => 'multipart/form-data']]);
?>
<?= $form->errorSummary($model) ?>
<?= $form->field($model, 'document_id')->dropDownList($documentList, ['prompt' => Yii::t('frontend', 'Select a document type')]) ?>
<?= $form->field($model, 'title')->textInput() ?>
<?= $form->field($model, 'description')->textarea(['rows' => 3]) ?>
<?= $form->field($model, 'file')->label(Yii::t('frontend', 'PDF file'))
    ->fileInput(['accept' => 'application/pdf'])->hint(Yii::t('frontend', 'PDF format, up to 2 MiB.')) ?>
<?= Html::submitButton(Html::encode(Yii::t('frontend', 'Upload PDF')), ['class' => 'btn btn-primary']) ?>
<?php ActiveForm::end() ?>
