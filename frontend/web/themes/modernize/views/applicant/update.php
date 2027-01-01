<?php

use common\models\project\Applicant;
use common\models\project\ApplicantAlmamater;
use common\models\project\ApplicantFamily;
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
            <?php foreach ($fields as $attribute => $type): ?>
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
            <?php endforeach ?>
            <?= Html::submitButton(Yii::t('frontend', 'Save'), ['class' => 'btn btn-primary']) ?>
            <?php if ($model instanceof Applicant): ?>
                <?= Html::a(Yii::t('frontend', 'Cancel'), ['view'], ['class' => 'btn btn-outline-secondary ms-2']) ?>
            <?php elseif ($model instanceof ApplicantAlmamater): ?>
                <?= Html::a(Yii::t('frontend', 'Cancel'), ['almamater', 'edu' => $model->educational_stage_id], ['class' => 'btn btn-outline-secondary ms-2']) ?>
            <?php elseif ($model instanceof ApplicantFamily): ?>
                <?= Html::a(Yii::t('frontend', 'Cancel'), ['family', 'type' => $model->family_type], ['class' => 'btn btn-outline-secondary ms-2']) ?>
            <?php endif ?>
            <?php ActiveForm::end() ?>
        <?php else: ?>
            <p><?= Html::encode(Yii::t('frontend', 'The applicant record is finalized.')) ?></p>
            <dl class="mb-0">
                <?php foreach ($fields as $attribute => $type): ?>
                    <?php $value = $model->$attribute ?>
                    <dt><?= Html::encode($model->getAttributeLabel($attribute)) ?></dt>
                    <dd class="mb-3"><?= Html::encode(is_array($type) ? ($type[$value] ?? '') : (string) $value) ?></dd>
                <?php endforeach ?>
            </dl>
        <?php endif ?>
    </div>
</div>
