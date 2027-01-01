<?php

use common\models\project\Applicant;
use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var Applicant $model */
?>
<section class="card mt-3">
    <div class="card-body">
        <h3 class="h5"><?= Html::encode('Biodata Calon Siswa') ?></h3>
        <h4 class="h6 mt-3">Biodata</h4>
        <?= DetailView::widget([
            'model' => $model,
            'options' => ['class' => 'table table-sm table-bordered'],
            'attributes' => [
                'title',
                'nick_name',
                'identity_number',
                'family_card_number',
                'birth_certificate_number',
                'birth_place',
                'date_birth:date',
                ['attribute' => 'religion_id', 'value' => $model->religion?->title],
                ['attribute' => 'citizenship_status', 'value' => $model->enumLabel('citizenship_status')],
                ['attribute' => 'gender_status', 'value' => $model->enumLabel('gender_status')],
                ['attribute' => 'blood_type', 'value' => $model->enumLabel('blood_type')],
                'height',
                'weight',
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
        <h4 class="h6 mt-3">Keluarga</h4>
        <?= DetailView::widget([
            'model' => $model,
            'options' => ['class' => 'table table-sm table-bordered'],
            'attributes' => [
                'birth_order',
                ['attribute' => 'child_status', 'value' => $model->enumLabel('child_status')],
                'number_of_sibling',
                'number_of_step_sibling',
                'number_of_dependent',
                'native_language',
            ],
        ]) ?>
        <h4 class="h6 mt-3">Lainnya</h4>
        <?= DetailView::widget([
            'model' => $model,
            'options' => ['class' => 'table table-sm table-bordered'],
            'attributes' => [
                'hobby',
                'illness',
                'disability',
                'description',
            ],
        ]) ?>
    </div>
</section>
