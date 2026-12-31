<?php

use yii\bootstrap4\ActiveForm;
use common\models\project\Staff;
use yii\helpers\Html;

/**
 * @var yii\web\View $this
 * @var backend\models\search\StaffSearch $model
 */

$advancedValues = $model->getAttributes(['identity_number', 'phone_number', 'gender_status', 'active_status', 'address', 'asset_name', 'email', 'description']);
$open = array_filter($advancedValues, static fn ($value): bool => $value !== null && $value !== '') !== [];
?>

<details class="p-3" <?= $open ? 'open' : '' ?>>
    <summary><?= Html::encode(Yii::t('backend', 'Advanced search')) ?></summary>

    <?php $form = ActiveForm::begin(['action' => ['index'], 'method' => 'get', 'options' => ['class' => 'mt-3']]); ?>
    <?php foreach (['office_id', 'user_id', 'employment_id', 'title', 'initial'] as $attribute): ?>
        <?php if (is_scalar($model->$attribute) && $model->$attribute !== ''): ?>
            <?= Html::activeHiddenInput($model, $attribute, ['id' => null]) ?>
        <?php endif; ?>
    <?php endforeach; ?>
    <div class="row">
        <div class="col-12 col-md-6 col-xl-4">
            <?= $form->field($model, 'identity_number') ?>
        </div>
        <div class="col-12 col-md-6 col-xl-4">
            <?= $form->field($model, 'phone_number') ?>
        </div>
        <div class="col-12 col-md-6 col-xl-4">
            <?= $form->field($model, 'gender_status')->dropDownList(Staff::genderOptions(), ['prompt' => '']) ?>
        </div>
        <div class="col-12 col-md-6 col-xl-4">
            <?= $form->field($model, 'active_status')->dropDownList(Staff::activeStatusOptions(), ['prompt' => '']) ?>
        </div>
        <div class="col-12 col-md-6 col-xl-4">
            <?= $form->field($model, 'address') ?>
        </div>
        <div class="col-12 col-md-6 col-xl-4">
            <?= $form->field($model, 'asset_name') ?>
        </div>
        <div class="col-12 col-md-6 col-xl-4">
            <?= $form->field($model, 'email') ?>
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
