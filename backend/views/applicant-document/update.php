<?php

/**
 * @var yii\web\View $this
 * @var common\models\project\ApplicantDocument $model
 * @var array $options
 */

$label = $model->title ?? implode(', ', $model->getPrimaryKey(true));
$this->title = rtrim(Yii::t('backend', 'Update {modelClass}: ', ['modelClass' => Yii::t('backend', 'Applicant Document')])) . ' ' . $label;
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Applicant Documents'), 'url' => ['index', 'applicantId' => $this->context->parentApplicant->id]];
$this->params['breadcrumbs'][] = ['label' => $label, 'url' => ['view', 'applicantId' => $this->context->parentApplicant->id, 'id' => $model->id]];
$this->params['breadcrumbs'][] = Yii::t('backend', 'Update');
?>
<div class="applicant-document-update">

    <?= $this->render('_form', [
        'model' => $model,
        'options' => $options,
    ]) ?>

</div>
