<?php

use common\models\project\Applicant;
use yii\helpers\Html;
use yii\widgets\DetailView;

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
        'address_province'],
    'Family information' => ['birth_order', 'child_status', 'number_of_sibling', 'number_of_step_sibling', 'number_of_dependent'],
    'Physical and health information' => ['blood_type', 'height', 'weight', 'illness', 'disability'],
    'Additional information' => ['native_language', 'hobby', 'description'],
];
$detailOptions = [
    'model' => $model,
    'options' => ['class' => 'table table-sm mb-2 align-middle'],
    'template' => '<tr><th scope="row" class="fw-normal text-muted">{label}</th><td class="text-break">{value}</td></tr>',
];
// Registration uses 85% of the available width; its label occupies 35/85 of that table.
$this->registerCss(<<<CSS
#applicant-detail table th {
    width: 35%;
}
#applicant-detail table {
    table-layout: fixed;
    width: 100%;
}
#applicant-detail .profile-registration {
    display: grid;
    grid-template-columns: minmax(0, 85fr) minmax(0, 15fr);
    align-items: start;
}
#applicant-detail .profile-registration-data th {
    width: 41.1764705882%;
}
#applicant-detail #applicant-photo-panel {
    padding-inline-start: 5%;
}
@media (max-width: 575.98px) {
    #applicant-detail .profile-registration {
        grid-template-columns: minmax(0, 1fr);
    }
    #applicant-detail .profile-registration-data th {
        width: 35%;
    }
    #applicant-detail #applicant-photo-panel {
        width: 40%;
        padding-inline-start: 0;
        margin-inline: auto;
    }
}
CSS);
$displayValue = static fn ($value) => $value === null || $value === '' ? '—' : $value;
$finalized = (int) $model->final_status === Applicant::FINAL_STATUS_FINALIZED;
?>
<div class="card" id="applicant-detail">
    <div class="card-header bg-transparent d-flex justify-content-between align-items-center gap-2 py-2">
        <h1 class="h5 mb-0"><?= Html::encode($this->title) ?></h1>
        <?= $editable
            ? Html::a(Yii::t('frontend', 'Edit Data'), ['update'], ['class' => 'btn btn-primary btn-sm', 'id' => 'edit-applicant'])
            : Html::button(Yii::t('frontend', 'Edit Data'), ['class' => 'btn btn-primary btn-sm', 'id' => 'edit-applicant', 'disabled' => true]) ?>
    </div>
    <div class="card-body py-2">
        <h2 class="h6 bg-light rounded px-2 py-1 mb-1"><?= Html::encode(Yii::t('frontend', 'Registration Information')) ?></h2>
        <div class="profile-registration mb-2">
            <div class="profile-registration-data" id="applicant-registration">
                <?= DetailView::widget($detailOptions + [
                    'attributes' => [
                        ['attribute' => 'title', 'value' => $displayValue($model->title)],
                        ['attribute' => 'record_number', 'value' => $displayValue($model->record_number)],
                        ['attribute' => 'admission_period_id', 'value' => $displayValue($model->admissionPeriod?->title)],
                        [
                            'attribute' => 'final_status',
                            'label' => Yii::t('frontend', 'Finalization status'),
                            'value' => Html::tag('span', Html::encode($model->enumLabel('final_status')), [
                                'class' => 'badge ' . ($finalized ? 'bg-success' : 'bg-warning text-dark'),
                            ]),
                            'format' => 'raw',
                        ],
                        ['attribute' => 'email', 'value' => $displayValue($model->email)],
                        ['attribute' => 'phone_number', 'value' => $displayValue($model->phone_number)],
                    ],
                ]) ?>
            </div>
            <div class="d-flex flex-column align-items-center gap-2" id="applicant-photo-panel">
                <div class="border rounded overflow-hidden bg-light d-flex align-items-center justify-content-center"
                     style="width:100%;aspect-ratio:3/4">
                    <?php if ($model->hasPhoto()): ?>
                        <?= Html::img(['photo'], ['alt' => Yii::t('frontend', 'Applicant photo'), 'class' => 'w-100 h-100', 'style' => 'object-fit:cover']) ?>
                    <?php else: ?>
                        <span class="text-muted small"><?= Html::encode(Yii::t('frontend', 'No photo')) ?></span>
                    <?php endif ?>
                </div>
                <?= Html::button(Yii::t('frontend', 'Change Photo'), [
                    'class' => 'btn btn-outline-primary btn-sm w-100',
                    'id' => 'change-applicant-photo',
                    'disabled' => !$editable,
                    'data-bs-toggle' => $editable ? 'modal' : null,
                    'data-bs-target' => $editable ? '#applicant-photo-modal' : null,
                ]) ?>
            </div>
        </div>
        <?php foreach ($groups as $heading => $attributes): ?>
            <h2 class="h6 bg-light rounded px-2 py-1 mb-1"><?= Html::encode(Yii::t('frontend', $heading)) ?></h2>
            <?= DetailView::widget($detailOptions + [
                'attributes' => array_map(static function (string $attribute) use ($model, $fields, $displayValue): array {
                    $value = $model->$attribute;
                    $type = $fields[$attribute];
                    if (is_array($type)) {
                        $value = $type[$value] ?? null;
                    } elseif ($type === 'date' && $value) {
                        $value = Yii::$app->formatter->asDate($value);
                    }

                    return ['attribute' => $attribute, 'value' => $displayValue($value), 'format' => 'text'];
                }, $attributes),
            ]) ?>
        <?php endforeach ?>
    </div>
</div>
<?php if ($editable): ?>
    <div class="modal fade" id="applicant-photo-modal" tabindex="-1" aria-labelledby="applicant-photo-modal-title" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title fs-5" id="applicant-photo-modal-title"><?= Html::encode(Yii::t('frontend', 'Change Photo')) ?></h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="<?= Html::encode(Yii::t('frontend', 'Close')) ?>"></button>
                </div>
                <div class="modal-body">
                    <?= $this->render('_form_avatar', ['model' => $model, 'editable' => $editable]) ?>
                </div>
            </div>
        </div>
    </div>
<?php endif ?>
