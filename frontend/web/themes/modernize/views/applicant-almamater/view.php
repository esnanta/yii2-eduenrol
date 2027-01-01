<?php

use common\models\project\ApplicantAlmamater;
use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var ApplicantAlmamater $model */
/** @var string $title */
/** @var array $fields */
/** @var bool $editable */

$this->title = $title;
$this->params['breadcrumbs'][] = ['label' => Yii::t('frontend', 'PSB'), 'url' => ['/applicant/summary']];
$this->params['breadcrumbs'][] = $title;
$groups = [
    'School information' => ['title', 'national_school_principal_number', 'school_status'],
    'Student information' => ['national_registration_number', 'school_registration_number', 'tuition_payer',
        'study_time_length', 'date_graduation'],
    'School address' => ['address_street', 'address_village', 'address_sub_district', 'address_city', 'address_province'],
    'Residence and transportation' => ['residence_id', 'transportation_id', 'distance'],
    'Additional information' => ['description'],
];
?>
<div class="card" id="almamater-detail">
    <div class="card-header bg-transparent d-flex justify-content-between align-items-center gap-2 py-2">
        <h1 class="h5 mb-0"><?= Html::encode($title) ?></h1>
        <?= $editable
            ? Html::a(Yii::t('frontend', 'Edit Data'), ['almamater-update', 'edu' => $model->educational_stage_id], ['class' => 'btn btn-primary btn-sm', 'id' => 'edit-almamater'])
            : Html::button(Yii::t('frontend', 'Edit Data'), ['class' => 'btn btn-primary btn-sm', 'id' => 'edit-almamater', 'disabled' => true]) ?>
    </div>
    <div class="card-body py-2">
        <?php foreach ($groups as $heading => $attributes): ?>
            <h2 class="h6 bg-light rounded px-2 py-1 mb-1"><?= Html::encode(Yii::t('frontend', $heading)) ?></h2>
            <?= DetailView::widget([
                'model' => $model,
                'options' => ['class' => 'table table-sm mb-2 align-middle'],
                'template' => '<tr><th scope="row" class="fw-normal text-muted" style="width:35%">{label}</th><td class="text-break">{value}</td></tr>',
                'attributes' => array_map(static function (string $attribute) use ($model, $fields): array {
                    $value = $model->$attribute;
                    $type = $fields[$attribute];
                    if (is_array($type)) {
                        $value = $type[$value] ?? null;
                    } elseif ($type === 'date' && $value) {
                        $value = Yii::$app->formatter->asDate($value);
                    }

                    return [
                        'attribute' => $attribute,
                        'value' => $value === null || $value === '' ? '—' : $value,
                        'format' => 'text',
                    ];
                }, $attributes),
            ]) ?>
        <?php endforeach ?>
    </div>
</div>
