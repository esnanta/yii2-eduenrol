<?php

use common\models\project\ApplicantAlmamater;
use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var ApplicantAlmamater $model */
?>
<section class="card mt-3">
    <div class="card-body">
        <h3 class="h5"><?= Html::encode($model->educationalStage?->title ?? 'Almamater') ?></h3>
        <h4 class="h6 mt-3">Sekolah</h4>
        <?= DetailView::widget([
            'model' => $model,
            'options' => ['class' => 'table table-sm table-bordered'],
            'attributes' => [
                'title',
                'national_school_principal_number',
                ['attribute' => 'educational_stage_id', 'value' => $model->educationalStage?->title],
                ['attribute' => 'school_status', 'value' => $model->enumLabel('school_status')],
            ],
        ]) ?>
        <h4 class="h6 mt-3">Siswa</h4>
        <?= DetailView::widget([
            'model' => $model,
            'options' => ['class' => 'table table-sm table-bordered'],
            'attributes' => [
                'national_registration_number',
                'school_registration_number',
                ['attribute' => 'tuition_payer', 'value' => $model->enumLabel('tuition_payer')],
                'study_time_length',
                'date_graduation:date',
            ],
        ]) ?>
        <h4 class="h6 mt-3">Alamat Sekolah</h4>
        <?= DetailView::widget([
            'model' => $model,
            'options' => ['class' => 'table table-sm table-bordered'],
            'attributes' => [
                'address_street',
                'address_village',
                'address_sub_district',
                'address_city',
                'address_province',
            ],
        ]) ?>
        <h4 class="h6 mt-3">Rumah ke Sekolah</h4>
        <?= DetailView::widget([
            'model' => $model,
            'options' => ['class' => 'table table-sm table-bordered'],
            'attributes' => [
                ['attribute' => 'residence_id', 'value' => $model->residence?->title],
                ['attribute' => 'transportation_id', 'value' => $model->transportation?->title],
                'distance',
                'phone_number',
            ],
        ]) ?>
    </div>
</section>
