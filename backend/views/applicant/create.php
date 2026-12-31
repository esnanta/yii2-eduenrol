<?php

/**
 * @var yii\web\View $this
 * @var common\models\project\Applicant $model
 * @var array $options
 */

$this->title = Yii::t('backend', 'Create {modelClass}', ['modelClass' => Yii::t('backend', 'Applicant')]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Applicants'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="applicant-create">

    <?= $this->render('_form', [
        'model' => $model,
        'options' => $options,
    ]) ?>

</div>
