<?php

use yii\bootstrap4\ActiveForm;
use yii\helpers\Html;

/**
 * @var yii\web\View $this
 * @var common\models\project\DigitalAsset $model
 * @var array $options
 */
?>

<div class="digital-asset-form">
    <?php $form = ActiveForm::begin(['options' => ['class' => 'crud-form']]); ?>
    <div class="card">
        <div class="card-body">
            <?= $form->errorSummary($model) ?>

            <?php if (!$model->isNewRecord): ?>
                <?= Html::hiddenInput('verlock', (string) $model->getAttribute('verlock')) ?>
            <?php endif; ?>

            <?= $form->field($model, 'is_visible')->input('number', ['step' => '1']) ?>
            <?= $form->field($model, 'asset_type')->input('number', ['step' => '1']) ?>
            <?= $form->field($model, 'asset_group')->input('number', ['step' => '1']) ?>
            <?= $form->field($model, 'digital_asset_category_id')->dropDownList($options['digital_asset_category_id'], ['prompt' => '']) ?>
            <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>
            <?= $form->field($model, 'date_issued')->input('date') ?>
            <?= $form->field($model, 'asset_name')->textInput(['maxlength' => true]) ?>
            <?= $form->field($model, 'asset_url')->textInput(['maxlength' => true]) ?>
            <?= $form->field($model, 'size')->input('number', ['step' => '1']) ?>
            <?= $form->field($model, 'mime_type')->textInput(['maxlength' => true]) ?>
            <?= $form->field($model, 'view_counter')->input('number', ['step' => '1']) ?>
            <?= $form->field($model, 'download_counter')->input('number', ['step' => '1']) ?>
            <?= $form->field($model, 'description')->textarea(['rows' => 6]) ?>
        </div>
        <div class="card-footer d-flex flex-wrap align-items-center">
            <?= Html::submitButton(
                $model->isNewRecord ? Yii::t('backend', 'Create') : Yii::t('backend', 'Update'),
                ['class' => [$model->isNewRecord ? 'btn btn-success' : 'btn btn-primary', 'mr-2', 'my-1', 'text-wrap']]
            ) ?>
            <?php if (Yii::$app->user->can('digitalAsset.index')): ?>
                <?= Html::a(Yii::t('yii', 'Cancel'), ['index'], ['class' => 'btn btn-secondary my-1 text-wrap']) ?>
            <?php endif; ?>
        </div>
    </div>
    <?php ActiveForm::end(); ?>
</div>
