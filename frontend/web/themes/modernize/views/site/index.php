<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var DateTimeImmutable $now */
/** @var DateTimeImmutable|null $startsAt */
/** @var DateTimeImmutable|null $endsAt */
/** @var bool $registrationWindowOpen */
/** @var bool $registrationAvailable */
/** @var \common\models\project\Applicant|null $applicant */
/** @var string $schoolName */

$this->title = $schoolName === '' ? Yii::t('frontend', 'PPDB')
    : Yii::t('frontend', 'PPDB {school}', ['school' => $schoolName]);
$upcoming = $startsAt !== null && $endsAt !== null && $now < $startsAt;
$status = match (true) {
    $registrationWindowOpen => Yii::t('frontend', 'Ongoing'),
    $upcoming => Yii::t('frontend', 'Countdown'),
    default => Yii::t('frontend', 'Closed'),
};
$badgeClass = match (true) {
    $registrationWindowOpen => 'text-bg-success',
    $upcoming => 'text-bg-primary',
    default => 'text-bg-danger',
};
$transition = $registrationWindowOpen ? $endsAt->modify('+1 second') : ($upcoming ? $startsAt : null);

if ($transition !== null) {
    $this->registerJs(<<<'JS'
const countdown = document.getElementById('registration-countdown');
const deadline = performance.now() + Number(countdown.dataset.seconds) * 1000;
const updateCountdown = () => {
    const seconds = Math.max(0, Math.ceil((deadline - performance.now()) / 1000));
    const remaining = seconds % 86400;
    countdown.textContent = [
        Math.floor(seconds / 86400),
        Math.floor(remaining / 3600),
        Math.floor(remaining / 60) % 60,
        remaining % 60,
    ].map(value => String(value).padStart(2, '0')).join(':');

    if (deadline > performance.now()) {
        setTimeout(updateCountdown, 1000);
    } else {
        window.location.reload();
    }
};
updateCountdown();
JS);
}
?>
<div class="card border mb-3">
    <div class="card-header bg-light d-flex flex-wrap gap-2 align-items-center justify-content-between">
        <h1 class="badge text-bg-primary fw-normal fs-4 text-wrap text-start mb-0">
            <?= Html::encode($this->title) ?>
        </h1>
        <span class="badge fw-normal fs-4 <?= $badgeClass ?>">
            <?php if ($transition !== null): ?>
                <span id="registration-countdown"
                      data-seconds="<?= $transition->getTimestamp() - $now->getTimestamp() ?>"
                      aria-label="<?= Html::encode(Yii::t('frontend', 'Days, hours, minutes and seconds remaining')) ?>"></span>
            <?php else: ?>
                <?= Html::encode($status) ?>
            <?php endif ?>
        </span>
    </div>
    <div class="card-body">
        <?= $this->render('_closed_registration', [
            'status' => $status,
            'startsAt' => $startsAt,
            'endsAt' => $endsAt,
        ]) ?>
        <?php if ($registrationAvailable || $applicant !== null): ?>
            <?= $this->render('_open_registration', [
                'registrationAvailable' => $registrationAvailable,
                'applicant' => $applicant,
            ]) ?>
        <?php endif ?>
    </div>
</div>
