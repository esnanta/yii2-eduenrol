<?php

/** @var yii\web\View $this */
/** @var common\models\project\ApplicantDocument $model */
/** @var array $documentList */

$this->title = 'Unggah PDF';
$this->params['breadcrumbs'][] = ['label' => 'PSB', 'url' => ['/applicant/summary']];
$this->params['breadcrumbs'][] = ['label' => 'Dokumen', 'url' => ['documents']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="card">
    <div class="card-body">
        <h1 class="h4 mb-3"><?= $this->title ?></h1>
        <?= $this->render('_form', ['model' => $model, 'documentList' => $documentList]) ?>
    </div>
</div>
