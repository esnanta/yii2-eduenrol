<?php

/**
 * @var yii\web\View $this
 * @var common\models\project\AdmissionPeriod $model
 */

$this->title = Yii::t('backend', 'Create {modelClass}', ['modelClass' => Yii::t('backend', 'Admission Period')]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Admission Periods'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="admission-period-create">

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
