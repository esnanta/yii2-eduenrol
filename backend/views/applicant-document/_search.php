<?php

use common\models\project\ApplicantDocument;

use yii\bootstrap4\ActiveForm;
use yii\helpers\Html;

/**
 * @var yii\web\View $this
 * @var backend\models\search\ApplicantDocumentSearch $model
 */

$advancedValues = $model->getAttributes(['quantity', 'file_name', 'document_status', 'description']);
$open = array_filter($advancedValues, static fn ($value): bool => $value !== null && $value !== '') !== [];
?>

<details class="p-3" <?= $open ? 'open' : '' ?>>
    <summary><?= Html::encode(Yii::t('backend', 'Advanced search')) ?></summary>

    <?php $form = ActiveForm::begin(['action' => ['index', 'applicantId' => $this->context->parentApplicant->id], 'method' => 'get', 'options' => ['class' => 'mt-3']]); ?>
    <?php foreach (['document_id', 'title'] as $attribute): ?>
        <?php if (is_scalar($model->$attribute) && $model->$attribute !== ''): ?>
            <?= Html::activeHiddenInput($model, $attribute, ['id' => null]) ?>
        <?php endif; ?>
    <?php endforeach; ?>
    <div class="row">
        <div class="col-12 col-md-6 col-xl-4">
            <?= $form->field($model, 'quantity')->input('number', ['step' => '1']) ?>
        </div>
        <div class="col-12 col-md-6 col-xl-4">
            <?= $form->field($model, 'file_name') ?>
        </div>
        <div class="col-12 col-md-6 col-xl-4">
            <?= $form->field($model, 'document_status')->dropDownList(ApplicantDocument::options('document_status'), ['prompt' => '']) ?>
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
