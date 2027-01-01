<?php

use common\models\project\ApplicantFamily;
use yii\helpers\Html;

/** @var ApplicantFamily $model */
/** @var string $title */
/** @var array $fields */
/** @var bool $editable */

$this->title = $title;
$this->params['breadcrumbs'][] = ['label' => Yii::t('frontend', 'PSB'), 'url' => ['/applicant/summary']];
$this->params['breadcrumbs'][] = $title;
$groups = [
    'Personal identity' => ['identity_number', 'birth_place', 'date_birth', 'religion_id', 'citizenship_status'],
    'Education and occupation' => ['educational_stage_id', 'occupation_id', 'income_id'],
    'Address and contact' => ['address_street', 'address_village', 'address_sub_district', 'address_city',
        'address_province', 'phone_number'],
];
?>
<div class="card">
    <div class="card-body">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
            <h1 class="h4 mb-0"><?= Html::encode($title) ?></h1>
            <?= $editable
                ? Html::a(Yii::t('frontend', 'Edit Data'), ['family-update', 'type' => $model->family_type], ['class' => 'btn btn-primary', 'id' => 'edit-family'])
                : Html::button(Yii::t('frontend', 'Edit Data'), ['class' => 'btn btn-primary', 'id' => 'edit-family', 'disabled' => true]) ?>
        </div>
        <div class="d-flex align-items-center gap-3">
            <span class="bg-light text-primary rounded p-3 fs-6" aria-hidden="true"><i class="ti ti-user"></i></span>
            <div>
                <h2 class="h3 mb-1"><?= Html::encode($model->title ?: '—') ?></h2>
                <span class="text-muted"><?= Html::encode($title) ?></span>
            </div>
        </div>
    </div>
</div>
<?php foreach ($groups as $heading => $attributes): ?>
    <section class="card">
        <div class="card-body">
            <h2 class="h5 border-bottom pb-3 mb-3"><?= Html::encode(Yii::t('frontend', $heading)) ?></h2>
            <dl class="row g-3 mb-0">
                <?php foreach ($attributes as $attribute): ?>
                    <?php
                    $value = $model->$attribute;
                    $type = $fields[$attribute];
                    if (is_array($type)) {
                        $value = $type[$value] ?? null;
                    } elseif ($type === 'date' && $value) {
                        $value = Yii::$app->formatter->asDate($value);
                    }
                    ?>
                    <div class="<?= $attribute === 'address_street' ? 'col-12' : 'col-md-6' ?>">
                        <dt class="text-muted fw-normal small"><?= Html::encode($model->getAttributeLabel($attribute)) ?></dt>
                        <dd class="mb-0 text-break"><?= Html::encode($value === null || $value === '' ? '—' : (string) $value) ?></dd>
                    </div>
                <?php endforeach ?>
            </dl>
        </div>
    </section>
<?php endforeach ?>
