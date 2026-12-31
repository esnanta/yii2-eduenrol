<?php

use yii\bootstrap4\Nav;

/** @var common\models\project\Applicant $applicant */
/** @var string $section */

$items = [
    [
        'label' => Yii::t('backend', 'Personal Information'),
        'url' => ['/applicant/view', 'id' => $applicant->id],
        'visible' => Yii::$app->user->can('applicant.view', ['model' => $applicant]),
        'active' => $section === 'personal',
    ],
];
foreach ([
    'almamater' => ['applicantAlmamater.index', Yii::t('backend', 'Almamater')],
    'family' => ['applicantFamily.index', Yii::t('backend', 'Family')],
    'grade' => ['applicantGrade.index', Yii::t('backend', 'Grades')],
    'document' => ['applicantDocument.index', Yii::t('backend', 'Documents')],
] as $key => [$permission, $label]) {
    $items[] = [
        'label' => $label,
        'url' => ['/applicant-' . $key . '/index', 'applicantId' => $applicant->id],
        'visible' => Yii::$app->user->can($permission),
        'active' => $section === $key,
    ];
}
?>
<nav aria-label="<?= \yii\helpers\Html::encode(Yii::t('backend', 'Applicant sections')) ?>">
    <?= Nav::widget(['options' => ['class' => 'nav-tabs mb-3 applicant-sections'], 'items' => $items]) ?>
</nav>
