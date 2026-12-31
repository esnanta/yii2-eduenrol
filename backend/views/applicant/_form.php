<?php

use common\models\project\Applicant;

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

            <fieldset class="mb-3">
                <legend class="h5"><?= Html::encode(Yii::t('backend', 'Placement and account')) ?></legend>
                <div class="form-row">
                    <div class="col-md-6">
                        <?= $form->field($model, 'office_id')->dropDownList($options['office_id'], ['prompt' => '']) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $form->field($model, 'admission_period_id')->dropDownList($options['admission_period_id'], ['prompt' => '']) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $form->field($model, 'user_id')->input('number', ['step' => '1']) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $form->field($model, 'email')->textInput(['maxlength' => true]) ?>
                    </div>
                </div>
            </fieldset>
            <fieldset class="mb-3">
                <legend class="h5"><?= Html::encode(Yii::t('backend', 'Identity')) ?></legend>
                <div class="form-row">
                    <div class="col-md-6">
                        <?= $form->field($model, 'family_card_number')->textInput(['maxlength' => true]) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $form->field($model, 'identity_number')->textInput(['maxlength' => true]) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $form->field($model, 'birth_certificate_number')->textInput(['maxlength' => true]) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $form->field($model, 'nick_name')->textInput(['maxlength' => true]) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $form->field($model, 'gender_status')->dropDownList(Applicant::options('gender_status'), ['prompt' => '']) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $form->field($model, 'birth_place')->textInput(['maxlength' => true]) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $form->field($model, 'date_birth')->input('date', ['value' => substr((string) $model->date_birth, 0, 10)]) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $form->field($model, 'religion_id')->dropDownList($options['religion_id'], ['prompt' => '']) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $form->field($model, 'citizenship_status')->dropDownList(Applicant::options('citizenship_status'), ['prompt' => '']) ?>
                    </div>
                </div>
            </fieldset>
            <fieldset class="mb-3">
                <legend class="h5"><?= Html::encode(Yii::t('backend', 'Contact and address')) ?></legend>
                <div class="form-row">
                    <div class="col-md-6">
                        <?= $form->field($model, 'address_street')->textInput(['maxlength' => true]) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $form->field($model, 'address_village')->textInput(['maxlength' => true]) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $form->field($model, 'address_sub_district')->textInput(['maxlength' => true]) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $form->field($model, 'address_city')->textInput(['maxlength' => true]) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $form->field($model, 'address_province')->textInput(['maxlength' => true]) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $form->field($model, 'phone_number')->textInput(['maxlength' => true]) ?>
                    </div>
                </div>
            </fieldset>
            <fieldset class="mb-3">
                <legend class="h5"><?= Html::encode(Yii::t('backend', 'Family and interests')) ?></legend>
                <div class="form-row">
                    <div class="col-md-6">
                        <?= $form->field($model, 'hobby')->textarea(['rows' => 6]) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $form->field($model, 'number_of_sibling')->input('number', ['step' => '1']) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $form->field($model, 'number_of_dependent')->input('number', ['step' => '1']) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $form->field($model, 'number_of_step_sibling')->input('number', ['step' => '1']) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $form->field($model, 'birth_order')->input('number', ['step' => '1']) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $form->field($model, 'child_status')->dropDownList(Applicant::options('child_status'), ['prompt' => '']) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $form->field($model, 'native_language')->textInput(['maxlength' => true]) ?>
                    </div>
                </div>
            </fieldset>
            <fieldset class="mb-3">
                <legend class="h5"><?= Html::encode(Yii::t('backend', 'Health and notes')) ?></legend>
                <div class="form-row">
                    <div class="col-md-6">
                        <?= $form->field($model, 'blood_type')->dropDownList(Applicant::options('blood_type'), ['prompt' => '']) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $form->field($model, 'height')->input('number', ['step' => '1']) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $form->field($model, 'weight')->input('number', ['step' => '1']) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $form->field($model, 'head_circle')->input('number', ['step' => '1']) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $form->field($model, 'illness')->textarea(['rows' => 6]) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $form->field($model, 'disability')->textarea(['rows' => 6]) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $form->field($model, 'description')->textarea(['rows' => 6]) ?>
                    </div>
                </div>
            </fieldset>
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
