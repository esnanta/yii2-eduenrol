<?php

use common\models\project\Applicant;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var Applicant $applicant */
/** @var common\models\project\ApplicantAlmamater[] $schools */
/** @var common\models\project\ApplicantFamily[] $family */
/** @var int $gradeCount */
/** @var int $filledGrades */
/** @var int $documentCount */

$this->title = Yii::t('frontend', 'Summary');
$this->params['breadcrumbs'][] = $this->title;
$open = (int) $applicant->final_status === Applicant::FINAL_STATUS_OPEN;
$canFinalize = $open && (int) $applicant->approval_status === Applicant::APPROVAL_STATUS_PENDING;
$sections = [[Yii::t('frontend', 'Profile'), ['view'], $applicant, [
    'identity_number', 'title', 'gender_status', 'birth_place', 'date_birth', 'religion_id', 'citizenship_status',
    'address_street', 'address_village', 'address_sub_district', 'address_city', 'address_province',
    'phone_number', 'hobby', 'blood_type', 'height', 'weight', 'illness', 'disability',
]]];
$schoolFields = [
    'title', 'national_registration_number', 'school_registration_number', 'residence_id', 'address_street',
    'address_village', 'address_sub_district', 'address_city', 'address_province', 'transportation_id', 'tuition_payer',
];
foreach ($schools as $id => $school) {
    $sections[] = [$school->educationalStage?->title ?? Yii::t('frontend', 'Almamater'),
        ['almamater', 'edu' => $id], $school, $schoolFields];
}
$familyFields = [
    'title', 'identity_number', 'birth_place', 'date_birth', 'religion_id', 'citizenship_status',
    'educational_stage_id', 'occupation_id', 'income_id', 'address_street', 'address_village',
    'address_sub_district', 'address_city', 'address_province', 'phone_number',
];
foreach ($family as $type => $member) {
    $sections[] = [$member->enumLabel('family_type') ?? Yii::t('frontend', 'Family'),
        ['family', 'type' => $type], $member, $familyFields];
}
?>
<div class="card">
    <div class="card-body">
        <h1 class="h4 mb-3"><?= Html::encode($this->title) ?></h1>
        <dl class="row">
            <dt class="col-sm-4"><?= Html::encode(Yii::t('frontend', 'Registration number')) ?></dt>
            <dd class="col-sm-8"><?= Html::encode($applicant->record_number) ?></dd>
            <dt class="col-sm-4"><?= Html::encode(Yii::t('frontend', 'Admission period')) ?></dt>
            <dd class="col-sm-8"><?= Html::encode($applicant->admissionPeriod?->title) ?></dd>
            <dt class="col-sm-4"><?= Html::encode(Yii::t('frontend', 'Finalization status')) ?></dt>
            <dd class="col-sm-8"><?= Html::encode($applicant->enumLabel('final_status')) ?></dd>
        </dl>
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
            <h2 class="h5 mb-0"><?= Html::encode(Yii::t('frontend', 'Completion progress')) ?></h2>
            <?php if ($canFinalize): ?>
                <?= Html::a(Html::encode(Yii::t('frontend', 'Finalize')), '#confirm-finalization', [
                    'class' => 'btn btn-danger',
                    'data-bs-toggle' => 'modal',
                ]) ?>
            <?php elseif (!$open && $applicant->date_final): ?>
                <p class="mb-0"><?= Html::encode(Yii::t('frontend', 'Finalized on {date}', ['date' => Yii::$app->formatter->asDatetime($applicant->date_final)])) ?></p>
            <?php endif ?>
        </div>
        <div class="d-flex flex-wrap gap-2 mb-3" id="applicant-print-actions">
            <?php foreach ([
                'print-card' => 'Cetak Kartu',
                'print-card-achievement' => 'Cetak Kartu (Jalur Prestasi)',
                'print-document' => 'Cetak Berkas',
            ] as $route => $label): ?>
                <?php $options = ['id' => $route, 'class' => 'btn btn-success']; ?>
                <?= (int) $applicant->final_status === Applicant::FINAL_STATUS_FINALIZED
                    ? Html::a(Html::encode($label), [$route], $options)
                    : Html::button(Html::encode($label), $options + ['disabled' => true]) ?>
            <?php endforeach ?>
        </div>
        <p class="bg-light rounded p-3 mb-3"><?= Html::encode(Yii::t('frontend', 'Use the completion indicators as a guide before finalizing.')) ?></p>
        <ul class="list-group list-group-flush">
            <?php foreach ($sections as [$label, $route, $record, $columns]): ?>
                <?php
                $missing = array_filter($columns, static fn ($attribute) => empty($record->$attribute));
                $progress = (int) ceil((count($columns) - count($missing)) * 100 / count($columns));
                ?>
                <li class="list-group-item px-0 py-3">
                    <div class="d-flex justify-content-between gap-3 mb-2">
                        <?= Html::a(Html::encode($label), $route, ['class' => 'fw-semibold']) ?>
                        <span><?= $progress ?>%</span>
                    </div>
                    <div class="progress" role="progressbar" aria-label="<?= Html::encode($label) ?>"
                         aria-valuemin="0" aria-valuemax="100" aria-valuenow="<?= $progress ?>">
                        <div class="progress-bar" style="width: <?= $progress ?>%"></div>
                    </div>
                    <?php if ($missing !== []): ?>
                        <details class="mt-2 text-muted">
                            <summary><?= Html::encode(Yii::t('frontend', '{count, plural, one{# field missing} other{# fields missing}}', ['count' => count($missing)])) ?></summary>
                            <ul class="mb-0 mt-2">
                                <?php foreach ($missing as $attribute): ?>
                                    <li><?= Html::encode($record->getAttributeLabel($attribute)) ?></li>
                                <?php endforeach ?>
                            </ul>
                        </details>
                    <?php endif ?>
                </li>
            <?php endforeach ?>
            <li class="list-group-item px-0 py-3 d-flex justify-content-between gap-3">
                <?= Html::a(Html::encode(Yii::t('frontend', 'Grade')), ['grades'], ['class' => 'fw-semibold']) ?>
                <span><?= Html::encode(Yii::t('frontend', '{filled} of {total} completed', ['filled' => $filledGrades, 'total' => $gradeCount])) ?></span>
            </li>
            <li class="list-group-item px-0 py-3 d-flex justify-content-between gap-3">
                <?= Html::a(Html::encode(Yii::t('frontend', 'Documents')), ['documents'], ['class' => 'fw-semibold']) ?>
                <span><?= Html::encode(Yii::t('frontend', '{count} uploaded', ['count' => $documentCount])) ?></span>
            </li>
        </ul>
    </div>
</div>
<?php if ($canFinalize): ?>
    <?= $this->render('../layouts/_confirm-action', [
        'id' => 'confirm-finalization',
        'title' => Yii::t('frontend', 'Finalize'),
        'message' => Yii::t('frontend', 'Finalized data cannot be edited. Continue?'),
        'route' => ['/applicant/final'],
        'fields' => ['verlock' => $applicant->verlock],
    ]) ?>
<?php endif ?>
