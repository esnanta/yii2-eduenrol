<?php

use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\base\BaseActiveRecord $model */
/** @var string $title */
/** @var array $fields */
/** @var bool $editable */

$this->title = $title;
$this->params['breadcrumbs'][] = ['label' => Yii::t('frontend', 'PSB'), 'url' => ['/applicant/summary']];
$this->params['breadcrumbs'][] = $title;
?>
<div class="card">
    <div class="card-body">
        <h1 class="h4 mb-4"><?= Html::encode($title) ?></h1>
        <?php if ($editable): ?>
            <?php $form = ActiveForm::begin(['id' => 'applicant-edit-form']); ?>
            <?= Html::hiddenInput('verlock', $model->verlock) ?>
            <?= $form->errorSummary($model) ?>
            <div class="row">
                <?php foreach ($fields as $attribute => $type): ?>
                    <div class="col-md-6">
                        <?php $field = $form->field($model, $attribute) ?>
                        <?php if (is_array($type)): ?>
                            <?= $field->dropDownList($type, ['prompt' => '']) ?>
                        <?php elseif ($type === 'textarea'): ?>
                            <?= $field->textarea(['rows' => 3]) ?>
                        <?php elseif ($type === 'date'): ?>
                            <?= $field->input('date', ['value' => substr((string) $model->$attribute, 0, 10)]) ?>
                        <?php else: ?>
                            <?= $field->textInput() ?>
                        <?php endif ?>
                    </div>
                <?php endforeach ?>
            </div>
            <?= Html::submitButton(Yii::t('frontend', 'Save'), ['class' => 'btn btn-primary']) ?>
            <?php ActiveForm::end() ?>
        <?php else: ?>
            <p><?= Html::encode(Yii::t('frontend', 'The applicant record is finalized.')) ?></p>
            <dl class="row mb-0">
                <?php foreach ($fields as $attribute => $type): ?>
                    <?php $value = $model->$attribute ?>
                    <dt class="col-sm-5"><?= Html::encode($model->getAttributeLabel($attribute)) ?></dt>
                    <dd class="col-sm-7"><?= Html::encode(is_array($type) ? ($type[$value] ?? '') : (string) $value) ?></dd>
                <?php endforeach ?>
            </dl>
        <?php endif ?>
    </div>
</div>
