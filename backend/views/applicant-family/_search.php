<?php

use common\models\project\ApplicantFamily;

use yii\bootstrap4\ActiveForm;
use yii\helpers\Html;

/**
 * @var yii\web\View $this
 * @var backend\models\search\ApplicantFamilySearch $model
 * @var array $options
 */

$advancedValues = $model->getAttributes(['identity_number', 'birth_place', 'date_birth_from', 'date_birth_to', 'religion_id', 'educational_stage_id', 'occupation_id', 'income_id', 'phone_number', 'citizenship_status', 'address_street', 'address_village', 'address_sub_district', 'address_city', 'address_province', 'description']);
$open = array_filter($advancedValues, static fn ($value): bool => $value !== null && $value !== '') !== [];
?>

<details class="p-3" <?= $open ? 'open' : '' ?>>
    <summary><?= Html::encode(Yii::t('backend', 'Advanced search')) ?></summary>

    <?php $form = ActiveForm::begin(['action' => ['index', 'applicantId' => $this->context->parentApplicant->id], 'method' => 'get', 'options' => ['class' => 'mt-3']]); ?>
    <?php foreach (['family_type', 'title'] as $attribute): ?>
        <?php if (is_scalar($model->$attribute) && $model->$attribute !== ''): ?>
            <?= Html::activeHiddenInput($model, $attribute, ['id' => null]) ?>
        <?php endif; ?>
    <?php endforeach; ?>
    <div class="row">
        <div class="col-12 col-md-6 col-xl-4">
            <?= $form->field($model, 'identity_number') ?>
        </div>
        <div class="col-12 col-md-6 col-xl-4">
            <?= $form->field($model, 'birth_place') ?>
        </div>
        <div class="col-12 col-md-6 col-xl-4">
            <?= $form->field($model, 'date_birth_from')->input('date')->label(
                $model->getAttributeLabel('date_birth') . ' ' . Yii::t('backend', 'From')
            ) ?>
        </div>
        <div class="col-12 col-md-6 col-xl-4">
            <?= $form->field($model, 'date_birth_to')->input('date')->label(
                $model->getAttributeLabel('date_birth') . ' ' . Yii::t('backend', 'To')
            ) ?>
        </div>
        <div class="col-12 col-md-6 col-xl-4">
            <?= $form->field($model, 'religion_id')->dropDownList($options['religion_id'], ['prompt' => '']) ?>
        </div>
        <div class="col-12 col-md-6 col-xl-4">
            <?= $form->field($model, 'educational_stage_id')->dropDownList($options['educational_stage_id'], ['prompt' => '']) ?>
        </div>
        <div class="col-12 col-md-6 col-xl-4">
            <?= $form->field($model, 'occupation_id')->dropDownList($options['occupation_id'], ['prompt' => '']) ?>
        </div>
        <div class="col-12 col-md-6 col-xl-4">
            <?= $form->field($model, 'income_id')->dropDownList($options['income_id'], ['prompt' => '']) ?>
        </div>
        <div class="col-12 col-md-6 col-xl-4">
            <?= $form->field($model, 'phone_number') ?>
        </div>
        <div class="col-12 col-md-6 col-xl-4">
            <?= $form->field($model, 'citizenship_status')->dropDownList(ApplicantFamily::options('citizenship_status'), ['prompt' => '']) ?>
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
            <?= $form->field($model, 'description') ?>
        </div>
    </div>
    <div class="d-flex flex-wrap align-items-center">
        <?= Html::submitButton(Yii::t('backend', 'Search'), ['class' => 'btn btn-primary my-1 text-wrap']) ?>
    </div>
    <?php ActiveForm::end(); ?>
</details>
