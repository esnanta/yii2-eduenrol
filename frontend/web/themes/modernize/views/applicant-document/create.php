<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\project\ApplicantDocument $model */
/** @var array $documentList */

$this->title = Yii::t('frontend', 'Upload PDF');
$this->params['breadcrumbs'][] = ['label' => Yii::t('frontend', 'PSB'), 'url' => ['/applicant/summary']];
$this->params['breadcrumbs'][] = ['label' => Yii::t('frontend', 'Documents'), 'url' => ['documents']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="card">
    <div class="card-body">
        <h1 class="h4 mb-3"><?= Html::encode($this->title) ?></h1>
        <?= $this->render('_form', ['model' => $model, 'documentList' => $documentList]) ?>
    </div>
</div>
