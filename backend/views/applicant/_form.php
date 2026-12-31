<?php

use yii\bootstrap4\ActiveForm;
use yii\helpers\Html;

/**
 * @var yii\web\View $this
 * @var common\models\project\Applicant $model
 * @var array $options
 */
?>

<div class="applicant-form">
    <?php $form = ActiveForm::begin(['options' => ['class' => 'crud-form']]); ?>
    <div class="card">
        <div class="card-body">
            <?= $form->errorSummary($model) ?>

            <?php if (!$model->isNewRecord): ?>
                <?= Html::hiddenInput('verlock', (string) $model->getAttribute('verlock')) ?>
            <?php endif; ?>

            <?= $form->field($model, 'office_id')->dropDownList($options['office_id'], ['prompt' => '']) ?>
            <?= $form->field($model, 'admission_period_id')->dropDownList($options['admission_period_id'], ['prompt' => '']) ?>
            <?= $form->field($model, 'user_id')->input('number', ['step' => '1']) ?>
            <?= $form->field($model, 'email')->textInput(['maxlength' => true]) ?>
            <?= $form->field($model, 'family_card_number')->textInput(['maxlength' => true]) ?>
            <?= $form->field($model, 'identity_number')->textInput(['maxlength' => true]) ?>
            <?= $form->field($model, 'birth_certificate_number')->textInput(['maxlength' => true]) ?>
            <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>
            <?= $form->field($model, 'nick_name')->textInput(['maxlength' => true]) ?>
            <?= $form->field($model, 'gender_status')->input('number', ['step' => '1']) ?>
            <?= $form->field($model, 'birth_place')->textInput(['maxlength' => true]) ?>
            <?= $form->field($model, 'date_birth')->textInput(['placeholder' => 'YYYY-MM-DD HH:MM:SS']) ?>
            <?= $form->field($model, 'religion_id')->dropDownList($options['religion_id'], ['prompt' => '']) ?>
            <?= $form->field($model, 'citizenship_status')->input('number', ['step' => '1']) ?>
            <?= $form->field($model, 'address_street')->textInput(['maxlength' => true]) ?>
            <?= $form->field($model, 'address_village')->textInput(['maxlength' => true]) ?>
            <?= $form->field($model, 'address_sub_district')->textInput(['maxlength' => true]) ?>
            <?= $form->field($model, 'address_city')->textInput(['maxlength' => true]) ?>
            <?= $form->field($model, 'address_province')->textInput(['maxlength' => true]) ?>
            <?= $form->field($model, 'phone_number')->textInput(['maxlength' => true]) ?>
            <?= $form->field($model, 'hobby')->textarea(['rows' => 6]) ?>
            <?= $form->field($model, 'blood_type')->input('number', ['step' => '1']) ?>
            <?= $form->field($model, 'height')->input('number', ['step' => '1']) ?>
            <?= $form->field($model, 'weight')->input('number', ['step' => '1']) ?>
            <?= $form->field($model, 'head_circle')->input('number', ['step' => '1']) ?>
            <?= $form->field($model, 'number_of_sibling')->input('number', ['step' => '1']) ?>
            <?= $form->field($model, 'number_of_dependent')->input('number', ['step' => '1']) ?>
            <?= $form->field($model, 'number_of_step_sibling')->input('number', ['step' => '1']) ?>
            <?= $form->field($model, 'birth_order')->input('number', ['step' => '1']) ?>
            <?= $form->field($model, 'child_status')->input('number', ['step' => '1']) ?>
            <?= $form->field($model, 'native_language')->textInput(['maxlength' => true]) ?>
            <?= $form->field($model, 'illness')->textarea(['rows' => 6]) ?>
            <?= $form->field($model, 'disability')->textarea(['rows' => 6]) ?>
            <?= $form->field($model, 'description')->textarea(['rows' => 6]) ?>
        </div>
        <div class="card-footer d-flex flex-wrap align-items-center">
            <?= Html::submitButton(
                $model->isNewRecord ? Yii::t('backend', 'Create') : Yii::t('backend', 'Update'),
                ['class' => [$model->isNewRecord ? 'btn btn-success' : 'btn btn-primary', 'mr-2', 'my-1', 'text-wrap']]
            ) ?>
            <?php if (Yii::$app->user->can('applicant.index')): ?>
                <?= Html::a(Yii::t('yii', 'Cancel'), ['index'], ['class' => 'btn btn-secondary my-1 text-wrap']) ?>
            <?php endif; ?>
        </div>
    </div>
    <?php ActiveForm::end(); ?>
</div>
