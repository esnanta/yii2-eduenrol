<?php

use common\models\project\ApplicantAlmamater;

use yii\bootstrap4\ActiveForm;
use yii\helpers\Html;

/**
 * @var yii\web\View $this
 * @var backend\models\search\ApplicantAlmamaterSearch $model
 * @var array $options
 */

$advancedValues = $model->getAttributes(['national_registration_number', 'school_registration_number', 'educational_stage_id', 'school_status', 'phone_number', 'date_graduation_from', 'date_graduation_to', 'study_time_length', 'tuition_payer', 'certificate_serial_number', 'examination_serial_number', 'examination_card_number', 'address_street', 'address_village', 'address_sub_district', 'address_city', 'address_province', 'residence_id', 'distance', 'transportation_id', 'description']);
$open = array_filter($advancedValues, static fn ($value): bool => $value !== null && $value !== '') !== [];
?>

<details class="p-3" <?= $open ? 'open' : '' ?>>
    <summary><?= Html::encode(Yii::t('backend', 'Advanced search')) ?></summary>

    <?php $form = ActiveForm::begin(['action' => ['index', 'applicantId' => $this->context->parentApplicant->id], 'method' => 'get', 'options' => ['class' => 'mt-3']]); ?>
    <?php foreach (['title', 'national_school_principal_number'] as $attribute): ?>
        <?php if (is_scalar($model->$attribute) && $model->$attribute !== ''): ?>
            <?= Html::activeHiddenInput($model, $attribute, ['id' => null]) ?>
        <?php endif; ?>
    <?php endforeach; ?>
    <div class="row">
        <div class="col-12 col-md-6 col-xl-4">
            <?= $form->field($model, 'national_registration_number') ?>
        </div>
        <div class="col-12 col-md-6 col-xl-4">
            <?= $form->field($model, 'school_registration_number') ?>
        </div>
        <div class="col-12 col-md-6 col-xl-4">
            <?= $form->field($model, 'educational_stage_id')->dropDownList($options['educational_stage_id'], ['prompt' => '']) ?>
        </div>
        <div class="col-12 col-md-6 col-xl-4">
            <?= $form->field($model, 'school_status')->dropDownList(ApplicantAlmamater::options('school_status'), ['prompt' => '']) ?>
        </div>
        <div class="col-12 col-md-6 col-xl-4">
            <?= $form->field($model, 'phone_number') ?>
        </div>
        <div class="col-12 col-md-6 col-xl-4">
            <?= $form->field($model, 'date_graduation_from')->input('date')->label(
                $model->getAttributeLabel('date_graduation') . ' ' . Yii::t('backend', 'From')
            ) ?>
        </div>
        <div class="col-12 col-md-6 col-xl-4">
            <?= $form->field($model, 'date_graduation_to')->input('date')->label(
                $model->getAttributeLabel('date_graduation') . ' ' . Yii::t('backend', 'To')
            ) ?>
        </div>
        <div class="col-12 col-md-6 col-xl-4">
            <?= $form->field($model, 'study_time_length')->input('number', ['step' => '1']) ?>
        </div>
        <div class="col-12 col-md-6 col-xl-4">
            <?= $form->field($model, 'tuition_payer')->dropDownList(ApplicantAlmamater::options('tuition_payer'), ['prompt' => '']) ?>
        </div>
        <div class="col-12 col-md-6 col-xl-4">
            <?= $form->field($model, 'certificate_serial_number') ?>
        </div>
        <div class="col-12 col-md-6 col-xl-4">
            <?= $form->field($model, 'examination_serial_number') ?>
        </div>
        <div class="col-12 col-md-6 col-xl-4">
            <?= $form->field($model, 'examination_card_number') ?>
        </div>
        <div class="col-12 col-md-6 col-xl-4">
            <?= $form->field($model, 'address_street') ?>
        </div>
        <div class="col-12 col-md-6 col-xl-4">
            <?= $form->field($model, 'address_village') ?>
        </div>
        <div class="col-12 col-md-6 col-xl-4">
            <?= $form->field($model, 'address_sub_district') ?>
        </div>
        <div class="col-12 col-md-6 col-xl-4">
            <?= $form->field($model, 'address_city') ?>
        </div>
        <div class="col-12 col-md-6 col-xl-4">
            <?= $form->field($model, 'address_province') ?>
        </div>
        <div class="col-12 col-md-6 col-xl-4">
            <?= $form->field($model, 'residence_id')->dropDownList($options['residence_id'], ['prompt' => '']) ?>
        </div>
        <div class="col-12 col-md-6 col-xl-4">
            <?= $form->field($model, 'distance')->input('number', ['step' => '1']) ?>
        </div>
        <div class="col-12 col-md-6 col-xl-4">
            <?= $form->field($model, 'transportation_id')->dropDownList($options['transportation_id'], ['prompt' => '']) ?>
        </div>
        <div class="col-12 col-md-6 col-xl-4">
            <?= $form->field($model, 'description') ?>
        </div>
    </div>
    <div class="d-flex flex-wrap align-items-center">
        <?= Html::submitButton(Yii::t('backend', 'Search'), ['class' => 'btn btn-primary my-1 text-wrap']) ?>
    </div>
    <?php ActiveForm::end(); ?>
</details>
