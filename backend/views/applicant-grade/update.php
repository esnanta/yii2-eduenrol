<?php

/**
 * @var yii\web\View $this
 * @var common\models\project\ApplicantGrade $model
 * @var array $options
 */

$label = $model->title ?? implode(', ', $model->getPrimaryKey(true));
$this->title = rtrim(Yii::t('backend', 'Update {modelClass}: ', ['modelClass' => Yii::t('backend', 'Applicant Grade')])) . ' ' . $label;
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Applicant Grades'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $label, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = Yii::t('backend', 'Update');
?>
<div class="applicant-grade-update">

    <?= $this->render('_form', [
        'model' => $model,
        'options' => $options,
    ]) ?>

</div>
