<?php

/**
 * @var yii\web\View $this
 * @var common\models\project\ApplicantAlmamater $model
 * @var array $options
 */

$this->title = Yii::t('backend', 'Create {modelClass}', ['modelClass' => Yii::t('backend', 'Applicant Almamater')]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Applicant Almamaters'), 'url' => ['index', 'applicantId' => $this->context->parentApplicant->id]];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="applicant-almamater-create">

    <?= $this->render('_form', [
        'model' => $model,
        'options' => $options,
    ]) ?>

</div>
