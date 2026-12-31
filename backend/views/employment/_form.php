<?php

use yii\bootstrap4\ActiveForm;
use yii\helpers\Html;

/**
 * @var yii\web\View $this
 * @var common\models\project\Employment $model
 * @var array $options
 */
?>

<div class="employment-form">
    <?php $form = ActiveForm::begin(['options' => ['class' => 'crud-form']]); ?>
    <div class="card">
        <div class="card-body">
            <?= $form->errorSummary($model) ?>

            <?php if (!$model->isNewRecord): ?>
                <?= Html::hiddenInput('verlock', (string) $model->getAttribute('verlock')) ?>
            <?php endif; ?>

            <?= $form->field($model, 'office_id')->dropDownList($options['office_id'], ['prompt' => '']) ?>
            <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>
            <?= $form->field($model, 'description')->textarea(['rows' => 6]) ?>
            <?= $form->field($model, 'sequence')->input('number', ['step' => '1']) ?>
        </div>
        <div class="card-footer d-flex flex-wrap align-items-center">
            <?= Html::submitButton(
                $model->isNewRecord ? Yii::t('backend', 'Create') : Yii::t('backend', 'Update'),
                ['class' => [$model->isNewRecord ? 'btn btn-success' : 'btn btn-primary', 'mr-2', 'my-1', 'text-wrap']]
            ) ?>
            <?php if (Yii::$app->user->can('employment.index')): ?>
                <?= Html::a(Yii::t('yii', 'Cancel'), ['index'], ['class' => 'btn btn-secondary my-1 text-wrap']) ?>
            <?php endif; ?>
        </div>
    </div>
    <?php ActiveForm::end(); ?>
</div>
