<?php

/**
 * @var yii\web\View $this
 * @var common\models\project\ApplicantFamily $model
 * @var array $options
 */

$this->title = Yii::t('backend', 'Create {modelClass}', ['modelClass' => Yii::t('backend', 'Applicant Family')]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Applicant Families'), 'url' => ['index', 'applicantId' => $this->context->parentApplicant->id]];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="applicant-family-create">

    <?= $this->render('_form', [
        'model' => $model,
        'options' => $options,
    ]) ?>

</div>
