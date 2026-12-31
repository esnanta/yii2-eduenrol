<?php

use common\models\project\AdmissionPeriod;

use yii\bootstrap4\ActiveForm;
use yii\helpers\Html;

/**
 * @var yii\web\View $this
 * @var backend\models\search\AdmissionPeriodSearch $model
 */

$advancedValues = $model->getAttributes(['date_start_from', 'date_start_to', 'date_end_from', 'date_end_to', 'view_counter', 'description', 'is_open_registration', 'is_using_comingsoon', 'is_active', 'days_for_comingsoon']);
$open = array_filter($advancedValues, static fn ($value): bool => $value !== null && $value !== '') !== [];
?>

<details class="p-3" <?= $open ? 'open' : '' ?>>
    <summary><?= Html::encode(Yii::t('backend', 'Advanced search')) ?></summary>

    <?php $form = ActiveForm::begin(['action' => ['index'], 'method' => 'get', 'options' => ['class' => 'mt-3']]); ?>
    <?php foreach (['title', 'location', 'content'] as $attribute): ?>
        <?php if (is_scalar($model->$attribute) && $model->$attribute !== ''): ?>
            <?= Html::activeHiddenInput($model, $attribute, ['id' => null]) ?>
        <?php endif; ?>
    <?php endforeach; ?>
    <div class="row">
        <div class="col-12 col-md-6 col-xl-4">
            <?= $form->field($model, 'date_start_from')->input('date')->label(
                $model->getAttributeLabel('date_start') . ' ' . Yii::t('backend', 'From')
            ) ?>
        </div>
        <div class="col-12 col-md-6 col-xl-4">
            <?= $form->field($model, 'date_start_to')->input('date')->label(
                $model->getAttributeLabel('date_start') . ' ' . Yii::t('backend', 'To')
            ) ?>
        </div>
        <div class="col-12 col-md-6 col-xl-4">
            <?= $form->field($model, 'date_end_from')->input('date')->label(
                $model->getAttributeLabel('date_end') . ' ' . Yii::t('backend', 'From')
            ) ?>
        </div>
        <div class="col-12 col-md-6 col-xl-4">
            <?= $form->field($model, 'date_end_to')->input('date')->label(
                $model->getAttributeLabel('date_end') . ' ' . Yii::t('backend', 'To')
            ) ?>
        </div>
        <div class="col-12 col-md-6 col-xl-4">
            <?= $form->field($model, 'view_counter')->input('number', ['step' => '1']) ?>
        </div>
        <div class="col-12 col-md-6 col-xl-4">
            <?= $form->field($model, 'description') ?>
        </div>
        <div class="col-12 col-md-6 col-xl-4">
            <?= $form->field($model, 'is_open_registration')->dropDownList(AdmissionPeriod::flagOptions(), ['prompt' => '']) ?>
        </div>
        <div class="col-12 col-md-6 col-xl-4">
            <?= $form->field($model, 'is_using_comingsoon')->dropDownList(AdmissionPeriod::flagOptions(), ['prompt' => '']) ?>
        </div>
        <div class="col-12 col-md-6 col-xl-4">
            <?= $form->field($model, 'is_active')->dropDownList(AdmissionPeriod::flagOptions(), ['prompt' => '']) ?>
        </div>
        <div class="col-12 col-md-6 col-xl-4">
            <?= $form->field($model, 'days_for_comingsoon')->input('number', ['step' => '1']) ?>
        </div>
    </div>
    <div class="d-flex flex-wrap align-items-center">
        <?= Html::submitButton(Yii::t('backend', 'Search'), ['class' => 'btn btn-primary my-1 text-wrap']) ?>
    </div>
    <?php ActiveForm::end(); ?>
</details>
