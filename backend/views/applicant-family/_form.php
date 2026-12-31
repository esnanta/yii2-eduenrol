<?php

use yii\bootstrap4\ActiveForm;
use yii\helpers\Html;

/**
 * @var yii\web\View $this
 * @var common\models\project\ApplicantFamily $model
 * @var array $options
 */
?>

<div class="applicant-family-form">
    <?php $form = ActiveForm::begin(['options' => ['class' => 'crud-form']]); ?>
    <div class="card">
        <div class="card-body">
            <?= $form->errorSummary($model) ?>

            <?php if (!$model->isNewRecord): ?>
                <?= Html::hiddenInput('verlock', (string) $model->getAttribute('verlock')) ?>
            <?php endif; ?>

            <?= $form->field($model, 'office_id')->dropDownList($options['office_id'], ['prompt' => '']) ?>
            <?= $form->field($model, 'applicant_id')->dropDownList($options['applicant_id'], ['prompt' => '']) ?>
            <?= $form->field($model, 'admission_period_id')->dropDownList($options['admission_period_id'], ['prompt' => '']) ?>
            <?= $form->field($model, 'family_type')->input('number', ['step' => '1']) ?>
            <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>
            <?= $form->field($model, 'identity_number')->textInput(['maxlength' => true]) ?>
            <?= $form->field($model, 'birth_place')->textInput(['maxlength' => true]) ?>
            <?= $form->field($model, 'date_birth')->textInput(['placeholder' => 'YYYY-MM-DD HH:MM:SS']) ?>
            <?= $form->field($model, 'religion_id')->dropDownList($options['religion_id'], ['prompt' => '']) ?>
            <?= $form->field($model, 'educational_stage_id')->dropDownList($options['educational_stage_id'], ['prompt' => '']) ?>
            <?= $form->field($model, 'occupation_id')->dropDownList($options['occupation_id'], ['prompt' => '']) ?>
            <?= $form->field($model, 'income_id')->dropDownList($options['income_id'], ['prompt' => '']) ?>
            <?= $form->field($model, 'phone_number')->textInput(['maxlength' => true]) ?>
            <?= $form->field($model, 'citizenship_status')->input('number', ['step' => '1']) ?>
            <?= $form->field($model, 'address_street')->textInput(['maxlength' => true]) ?>
            <?= $form->field($model, 'address_village')->textInput(['maxlength' => true]) ?>
            <?= $form->field($model, 'address_sub_district')->textInput(['maxlength' => true]) ?>
            <?= $form->field($model, 'address_city')->textInput(['maxlength' => true]) ?>
            <?= $form->field($model, 'address_province')->textInput(['maxlength' => true]) ?>
            <?= $form->field($model, 'description')->textarea(['rows' => 6]) ?>
        </div>
        <div class="card-footer d-flex flex-wrap align-items-center">
            <?= Html::submitButton(
                $model->isNewRecord ? Yii::t('backend', 'Create') : Yii::t('backend', 'Update'),
                ['class' => [$model->isNewRecord ? 'btn btn-success' : 'btn btn-primary', 'mr-2', 'my-1', 'text-wrap']]
            ) ?>
            <?php if (Yii::$app->user->can('applicantFamily.index')): ?>
                <?= Html::a(Yii::t('yii', 'Cancel'), ['index'], ['class' => 'btn btn-secondary my-1 text-wrap']) ?>
            <?php endif; ?>
        </div>
    </div>
    <?php ActiveForm::end(); ?>
</div>
