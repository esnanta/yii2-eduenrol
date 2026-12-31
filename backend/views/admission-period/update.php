<?php

/**
 * @var yii\web\View $this
 * @var common\models\project\AdmissionPeriod $model
 */

$label = $model->title ?? implode(', ', $model->getPrimaryKey(true));
$this->title = rtrim(Yii::t('backend', 'Update {modelClass}: ', ['modelClass' => Yii::t('backend', 'Admission Period')])) . ' ' . $label;
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Admission Periods'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $label, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = Yii::t('backend', 'Update');
?>
<div class="admission-period-update">

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
