<?php

use common\models\project\Applicant;
use trntv\filekit\widget\Upload;
use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;
use yii\web\JsExpression;

/** @var Applicant $model */
/** @var bool $editable */
?>
<?php if ($editable): ?>
    <?php $form = ActiveForm::begin(['action' => ['photo-save'], 'id' => 'applicant-photo-form', 'options' => ['class' => 'mb-0']]); ?>
    <?= Html::hiddenInput('verlock', $model->verlock) ?>
    <?= $form->field($model, 'photo')->widget(Upload::class, [
        'url' => ['photo-upload'],
        'maxFileSize' => 2097152,
        'maxNumberOfFiles' => 1,
        'acceptFileTypes' => new JsExpression('/(\.|\/)(jpe?g|png)$/i'),
        'errorHandler' => Upload::YII_ERROR_HANDLER,
    ])->label(Yii::t('frontend', 'Change Photo'))->hint('JPG / PNG · 2 MB') ?>
    <?= Html::submitButton(Yii::t('frontend', 'Save Photo'), ['class' => 'btn btn-outline-primary btn-sm']) ?>
    <?= Html::button(Yii::t('frontend', 'Cancel'), ['class' => 'btn btn-outline-secondary btn-sm ms-2', 'data-bs-dismiss' => 'modal']) ?>
    <?php ActiveForm::end(); ?>
<?php else: ?>
    <?= Html::button(Yii::t('frontend', 'Change Photo'), ['class' => 'btn btn-outline-primary btn-sm mt-3', 'disabled' => true]) ?>
<?php endif ?>
