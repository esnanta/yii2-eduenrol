<?php

use common\models\project\AdmissionPeriod;
use kartik\datetime\DateTimePicker;
use yii\bootstrap4\ActiveForm;
use yii\helpers\Html;

/**
 * @var yii\web\View $this
 * @var common\models\project\AdmissionPeriod $model
 */
?>

<div class="admission-period-form">
    <?php $form = ActiveForm::begin(['options' => ['class' => 'crud-form']]); ?>
    <div class="card">
        <div class="card-body">
            <?= $form->errorSummary($model) ?>

            <?php if (!$model->isNewRecord): ?>
                <?= Html::hiddenInput('verlock', (string) $model->getAttribute('verlock')) ?>
            <?php endif; ?>

            <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>
            <?= $form->field($model, 'date_start')->widget(DateTimePicker::class, [
                'pluginOptions' => ['format' => 'yyyy-mm-dd hh:ii:ss', 'autoclose' => true, 'minuteStep' => 1],
            ]) ?>
            <?= $form->field($model, 'date_end')->widget(DateTimePicker::class, [
                'pluginOptions' => ['format' => 'yyyy-mm-dd hh:ii:ss', 'autoclose' => true, 'minuteStep' => 1],
            ]) ?>
            <?= $form->field($model, 'location')->textarea(['rows' => 6]) ?>
            <?= $form->field($model, 'content')->textarea(['rows' => 6]) ?>
            <?= $form->field($model, 'description')->textarea(['rows' => 6]) ?>
            <?= $form->field($model, 'is_open_registration')->dropDownList(AdmissionPeriod::flagOptions(), ['prompt' => '']) ?>
            <?= $form->field($model, 'is_using_comingsoon')->dropDownList(AdmissionPeriod::flagOptions(), ['prompt' => '']) ?>
            <?= $form->field($model, 'is_active')->dropDownList(AdmissionPeriod::flagOptions(), ['prompt' => '']) ?>
            <?= $form->field($model, 'days_for_comingsoon')->input('number', ['step' => '1']) ?>
        </div>
        <div class="card-footer d-flex flex-wrap align-items-center">
            <?= Html::submitButton(
                $model->isNewRecord ? Yii::t('backend', 'Create') : Yii::t('backend', 'Update'),
                ['class' => [$model->isNewRecord ? 'btn btn-success' : 'btn btn-primary', 'mr-2', 'my-1', 'text-wrap']]
            ) ?>
            <?php if (Yii::$app->user->can('admissionPeriod.index')): ?>
                <?= Html::a(Yii::t('yii', 'Cancel'), ['index'], ['class' => 'btn btn-secondary my-1 text-wrap']) ?>
            <?php endif; ?>
        </div>
    </div>
    <?php ActiveForm::end(); ?>
</div>
