<?php

use yii\bootstrap4\ActiveForm;
use common\models\project\Staff;
use yii\helpers\Html;

/**
 * @var yii\web\View $this
 * @var common\models\project\Staff $model
 * @var array $options
 */
?>

<div class="staff-form">
    <?php $form = ActiveForm::begin(['options' => ['class' => 'crud-form']]); ?>
    <div class="card">
        <div class="card-body">
            <?= $form->errorSummary($model) ?>

            <?php if (!$model->isNewRecord): ?>
                <?= Html::hiddenInput('verlock', (string) $model->getAttribute('verlock')) ?>
            <?php endif; ?>

            <?= $form->field($model, 'office_id')->dropDownList($options['office_id'], ['prompt' => '']) ?>
            <?= $form->field($model, 'user_id')->input('number', ['step' => '1']) ?>
            <?= $form->field($model, 'employment_id')->dropDownList($options['employment_id'], ['prompt' => '']) ?>
            <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>
            <?= $form->field($model, 'initial')->textInput(['maxlength' => true]) ?>
            <?= $form->field($model, 'identity_number')->textInput(['maxlength' => true]) ?>
            <?= $form->field($model, 'phone_number')->textInput(['maxlength' => true]) ?>
            <?= $form->field($model, 'gender_status')->dropDownList(Staff::genderOptions(), ['prompt' => '']) ?>
            <?php if (!$model->isNewRecord): ?>
                <?= $form->field($model, 'active_status')->dropDownList(Staff::activeStatusOptions(), ['prompt' => '']) ?>
            <?php endif; ?>
            <?= $form->field($model, 'address')->textarea(['rows' => 6]) ?>
            <?= $form->field($model, 'email')->textInput(['maxlength' => true]) ?>
            <?= $form->field($model, 'description')->textarea(['rows' => 6]) ?>
        </div>
        <div class="card-footer d-flex flex-wrap align-items-center">
            <?= Html::submitButton(
                $model->isNewRecord ? Yii::t('backend', 'Create') : Yii::t('backend', 'Update'),
                ['class' => [$model->isNewRecord ? 'btn btn-success' : 'btn btn-primary', 'mr-2', 'my-1', 'text-wrap']]
            ) ?>
            <?php if (Yii::$app->user->can('staff.index')): ?>
                <?= Html::a(Yii::t('yii', 'Cancel'), ['index'], ['class' => 'btn btn-secondary my-1 text-wrap']) ?>
            <?php endif; ?>
        </div>
    </div>
    <?php ActiveForm::end(); ?>
</div>
