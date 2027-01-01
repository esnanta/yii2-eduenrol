<?php

use common\models\project\ApplicantFamily;
use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var ApplicantFamily $model */
?>
<section class="card mt-3">
    <div class="card-body">
        <h3 class="h5"><?= Html::encode($model->enumLabel('family_type') ?? 'Keluarga') ?></h3>
        <h4 class="h6 mt-3">Biodata</h4>
        <?= DetailView::widget([
            'model' => $model,
            'options' => ['class' => 'table table-sm table-bordered'],
            'attributes' => [
                'title',
                'identity_number',
                'birth_place',
                'date_birth:date',
                ['attribute' => 'religion_id', 'value' => $model->religion?->title],
                ['attribute' => 'citizenship_status', 'value' => $model->enumLabel('citizenship_status')],
                ['attribute' => 'educational_stage_id', 'value' => $model->educationalStage?->title],
                ['attribute' => 'occupation_id', 'value' => $model->occupation?->title],
                ['attribute' => 'income_id', 'value' => $model->income?->title],
            ],
        ]) ?>
        <h4 class="h6 mt-3">Alamat</h4>
        <?= DetailView::widget([
            'model' => $model,
            'options' => ['class' => 'table table-sm table-bordered'],
            'attributes' => [
                'address_street',
                'address_village',
                'address_sub_district',
                'address_city',
                'address_province',
                'phone_number',
            ],
        ]) ?>
    </div>
</section>
