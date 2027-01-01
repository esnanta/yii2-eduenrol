<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\project\ApplicantGrade[] $grades */
/** @var array $semesters */
/** @var int|null $semesterId */
/** @var bool $editable */

$this->title = Yii::t('frontend', 'Grade');
$this->params['breadcrumbs'][] = ['label' => Yii::t('frontend', 'PSB'), 'url' => ['/applicant/summary']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="card">
    <div class="card-body">
        <h1 class="h4"><?= Html::encode($this->title) ?></h1>
        <div class="d-flex gap-2 flex-wrap mb-3">
            <?= Html::a(Html::encode(Yii::t('frontend', 'All semesters')), ['grades'], ['class' => 'btn btn-sm btn-outline-primary']) ?>
            <?php foreach ($semesters as $id => $label): ?>
                <?= Html::a(Html::encode($label), ['grades', 'sem' => $id], [
                    'class' => 'btn btn-sm ' . ((int) $id === $semesterId ? 'btn-primary' : 'btn-outline-primary'),
                ]) ?>
            <?php endforeach ?>
        </div>
        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th scope="col"><?= Html::encode(Yii::t('frontend', 'Semester')) ?></th>
                        <th scope="col"><?= Html::encode(Yii::t('frontend', 'Subject')) ?></th>
                        <th scope="col"><?= Html::encode(Yii::t('frontend', 'Grade')) ?></th>
                        <?php if ($editable): ?>
                            <th scope="col" class="text-end"><?= Html::encode(Yii::t('frontend', 'Actions')) ?></th>
                        <?php endif ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($grades as $grade): ?>
                        <tr>
                            <td><?= Html::encode($grade->semester?->title) ?></td>
                            <th scope="row"><?= Html::encode($grade->course?->title ?? $grade->title) ?></th>
                            <td><?= Html::encode($grade->grade) ?></td>
                            <?php if ($editable): ?>
                                <td class="text-end">
                                    <?= Html::a('<i class="fas fa-pencil-alt" aria-hidden="true"></i>',
                                        ['grade', 'id' => $grade->id], [
                                            'class' => 'btn btn-sm btn-outline-primary',
                                            'aria-label' => Yii::t('frontend', 'Edit grade for {subject}', [
                                                'subject' => $grade->course?->title ?? $grade->title,
                                            ]),
                                            'title' => Yii::t('frontend', 'Edit grade'),
                                        ]) ?>
                                </td>
                            <?php endif ?>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
