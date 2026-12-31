<?php

use common\models\project\ApplicantAlmamater;
use kartik\datetime\DateTimePicker;
use yii\bootstrap4\ActiveForm;
use yii\helpers\Html;

/**
 * @var yii\web\View $this
 * @var common\models\project\ApplicantAlmamater $model
 * @var array $options
 */
?>

<div class="applicant-almamater-form">
    <?php $form = ActiveForm::begin(['options' => ['class' => 'crud-form']]); ?>
    <div class="card">
        <div class="card-body">
            <?= $form->errorSummary($model) ?>

            <?php if (!$model->isNewRecord): ?>
                <?= Html::hiddenInput('verlock', (string) $model->getAttribute('verlock')) ?>
            <?php endif; ?>

            <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>
            <?= $form->field($model, 'national_school_principal_number')->textInput(['maxlength' => true]) ?>
            <?= $form->field($model, 'national_registration_number')->textInput(['maxlength' => true]) ?>
            <?= $form->field($model, 'school_registration_number')->textInput(['maxlength' => true]) ?>
            <?= $form->field($model, 'educational_stage_id')->dropDownList($options['educational_stage_id'], ['prompt' => '']) ?>
            <?= $form->field($model, 'school_status')->dropDownList(ApplicantAlmamater::options('school_status'), ['prompt' => '']) ?>
            <?= $form->field($model, 'phone_number')->textInput(['maxlength' => true]) ?>
            <?= $form->field($model, 'date_graduation')->widget(DateTimePicker::class, [
                'pluginOptions' => ['format' => 'yyyy-mm-dd hh:ii:ss', 'autoclose' => true, 'minuteStep' => 1],
            ]) ?>
            <?= $form->field($model, 'study_time_length')->input('number', ['step' => '1']) ?>
            <?= $form->field($model, 'tuition_payer')->dropDownList(ApplicantAlmamater::options('tuition_payer'), ['prompt' => '']) ?>
            <?= $form->field($model, 'certificate_serial_number')->textInput(['maxlength' => true]) ?>
            <?= $form->field($model, 'examination_serial_number')->textInput(['maxlength' => true]) ?>
            <?= $form->field($model, 'examination_card_number')->textInput(['maxlength' => true]) ?>
            <?= $form->field($model, 'address_street')->textarea(['rows' => 6]) ?>
            <?= $form->field($model, 'address_village')->textarea(['rows' => 6]) ?>
            <?= $form->field($model, 'address_sub_district')->textarea(['rows' => 6]) ?>
            <?= $form->field($model, 'address_city')->textarea(['rows' => 6]) ?>
            <?= $form->field($model, 'address_province')->textarea(['rows' => 6]) ?>
            <?= $form->field($model, 'residence_id')->dropDownList($options['residence_id'], ['prompt' => '']) ?>
            <?= $form->field($model, 'distance')->input('number', ['step' => '1']) ?>
            <?= $form->field($model, 'transportation_id')->dropDownList($options['transportation_id'], ['prompt' => '']) ?>
            <?= $form->field($model, 'description')->textarea(['rows' => 6]) ?>
        </div>
        <div class="card-footer d-flex flex-wrap align-items-center">
            <?= Html::submitButton(
                $model->isNewRecord ? Yii::t('backend', 'Create') : Yii::t('backend', 'Update'),
                ['class' => [$model->isNewRecord ? 'btn btn-success' : 'btn btn-primary', 'mr-2', 'my-1', 'text-wrap']]
            ) ?>
            <?php if (Yii::$app->user->can('applicantAlmamater.index')): ?>
                <?= Html::a(Yii::t('yii', 'Cancel'), ['index', 'applicantId' => $this->context->parentApplicant->id], ['class' => 'btn btn-secondary my-1 text-wrap']) ?>
            <?php endif; ?>
        </div>
    </div>
    <?php ActiveForm::end(); ?>
</div>
