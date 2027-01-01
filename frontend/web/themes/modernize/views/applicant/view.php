<?php

use common\models\project\Applicant;
use yii\helpers\Html;

/** @var Applicant $model */
/** @var array $fields */
/** @var bool $editable */

$this->title = Yii::t('frontend', 'Profile');
$this->params['breadcrumbs'][] = ['label' => Yii::t('frontend', 'PSB'), 'url' => ['/applicant/summary']];
$this->params['breadcrumbs'][] = $this->title;
$groups = [
    'Personal identity' => ['identity_number', 'nick_name', 'family_card_number', 'birth_certificate_number',
        'birth_place', 'date_birth', 'gender_status', 'religion_id', 'citizenship_status'],
    'Address and contact' => ['address_street', 'address_village', 'address_sub_district', 'address_city',
        'address_province', 'phone_number'],
    'Family information' => ['birth_order', 'child_status', 'number_of_sibling', 'number_of_step_sibling', 'number_of_dependent'],
    'Physical and health information' => ['blood_type', 'height', 'weight', 'illness', 'disability'],
    'Additional information' => ['native_language', 'hobby', 'description'],
];
?>
<div class="card">
    <div class="card-body">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
            <h1 class="h4 mb-0"><?= Html::encode($this->title) ?></h1>
            <?= $editable
                ? Html::a(Yii::t('frontend', 'Edit Data'), ['update'], ['class' => 'btn btn-primary', 'id' => 'edit-applicant'])
                : Html::button(Yii::t('frontend', 'Edit Data'), ['class' => 'btn btn-primary', 'id' => 'edit-applicant', 'disabled' => true]) ?>
        </div>
        <div class="row align-items-start g-4">
            <div class="col-sm-auto">
                <div class="border rounded overflow-hidden bg-light d-flex align-items-center justify-content-center"
                     style="width:150px;aspect-ratio:3/4">
                    <?php if ($model->hasPhoto()): ?>
                        <?= Html::img(['photo'], ['alt' => Yii::t('frontend', 'Applicant photo'), 'class' => 'w-100 h-100', 'style' => 'object-fit:cover']) ?>
                    <?php else: ?>
                        <span class="text-muted"><?= Html::encode(Yii::t('frontend', 'No photo')) ?></span>
                    <?php endif ?>
                </div>
                <?= $this->render('_form_avatar', ['model' => $model, 'editable' => $editable]) ?>
            </div>
            <div class="col">
                <h2 class="h3"><?= Html::encode($model->title ?: '—') ?></h2>
                <p class="text-muted mb-3"><?= Html::encode($model->record_number ?: '—') ?></p>
                <dl class="row mb-0">
                    <dt class="col-sm-4"><?= Html::encode(Yii::t('frontend', 'Finalization status')) ?></dt>
                    <dd class="col-sm-8"><span class="badge <?= $editable ? 'bg-warning text-dark' : 'bg-success' ?>">
                        <?= Html::encode($model->enumLabel('final_status')) ?></span></dd>
                    <dt class="col-sm-4"><?= Html::encode(Yii::t('frontend', 'Admission period')) ?></dt>
                    <dd class="col-sm-8"><?= Html::encode($model->admissionPeriod?->title ?? '—') ?></dd>
                    <dt class="col-sm-4">Email</dt>
                    <dd class="col-sm-8"><?= Html::encode($model->email ?: '—') ?></dd>
                    <dt class="col-sm-4"><?= Html::encode($model->getAttributeLabel('phone_number')) ?></dt>
                    <dd class="col-sm-8"><?= Html::encode($model->phone_number ?: '—') ?></dd>
                </dl>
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
                    <div class="<?= $type === 'textarea' ? 'col-12' : 'col-md-6' ?>">
                        <dt class="text-muted fw-normal small"><?= Html::encode($model->getAttributeLabel($attribute)) ?></dt>
                        <dd class="mb-0 text-break"><?= Html::encode($value === null || $value === '' ? '—' : (string) $value) ?></dd>
                    </div>
                <?php endforeach ?>
            </dl>
        </div>
    </section>
<?php endforeach ?>
