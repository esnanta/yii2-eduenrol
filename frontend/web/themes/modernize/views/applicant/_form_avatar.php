<?php

use common\models\project\Applicant;
use yii\helpers\Html;

/** @var Applicant $model */
/** @var bool $editable */
?>
<?php if ($editable): ?>
    <?= Html::beginForm(['photo-upload'], 'post', ['enctype' => 'multipart/form-data', 'id' => 'applicant-photo-form', 'class' => 'mt-3']) ?>
    <?= Html::hiddenInput('verlock', $model->verlock) ?>
    <?= Html::label(Yii::t('frontend', 'Change Photo'), 'applicant-photo', ['class' => 'form-label']) ?>
    <?= Html::fileInput('photo', null, ['id' => 'applicant-photo', 'accept' => 'image/jpeg,image/png', 'required' => true, 'class' => 'form-control form-control-sm']) ?>
    <small class="text-muted">JPG / PNG · 2 MB</small>
    <?= Html::submitButton(Yii::t('frontend', 'Save Photo'), ['class' => 'btn btn-outline-primary btn-sm mt-2']) ?>
    <?= Html::endForm() ?>
<?php else: ?>
    <?= Html::button(Yii::t('frontend', 'Change Photo'), ['class' => 'btn btn-outline-primary btn-sm mt-3', 'disabled' => true]) ?>
<?php endif ?>
