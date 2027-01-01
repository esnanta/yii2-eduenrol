<?php

use common\models\project\Applicant;
use common\models\project\ApplicantDocument;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var Applicant $applicant */
/** @var common\models\project\ApplicantDocument[] $documents */

$this->title = Yii::t('frontend', 'Documents');
$this->params['breadcrumbs'][] = ['label' => Yii::t('frontend', 'PSB'), 'url' => ['/applicant/summary']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="card">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <h1 class="h4 mb-0"><?= Html::encode($this->title) ?></h1>
            <?php if ($applicant->isEditable()): ?>
                <?= Html::a(Html::encode(Yii::t('frontend', 'Upload PDF')), ['document-create'], ['class' => 'btn btn-primary']) ?>
            <?php endif ?>
        </div>
        <?php if ($documents === []): ?>
            <p class="mb-0"><?= Html::encode(Yii::t('frontend', 'No documents yet.')) ?></p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-striped align-middle">
                    <thead>
                        <tr>
                            <th scope="col"><?= Html::encode(Yii::t('frontend', 'Type')) ?></th>
                            <th scope="col"><?= Html::encode(Yii::t('frontend', 'Title')) ?></th>
                            <th scope="col"><?= Html::encode(Yii::t('frontend', 'Status')) ?></th>
                            <th scope="col" class="text-end"><?= Html::encode(Yii::t('frontend', 'Actions')) ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($documents as $document): ?>
                            <?php
                            $editable = $applicant->isEditable()
                                && (int) $document->document_status === ApplicantDocument::DOCUMENT_STATUS_PENDING;
                            $label = $editable ? Yii::t('frontend', 'Edit document') : Yii::t('frontend', 'View document');
                            ?>
                            <tr>
                                <th scope="row"><?= Html::encode($document->document?->title ?? Yii::t('frontend', 'Documents')) ?></th>
                                <td><?= Html::encode($document->title) ?></td>
                                <td><?= Html::encode($document->enumLabel('document_status')) ?></td>
                                <td class="text-end">
                                    <?= Html::a($editable
                                        ? '<i class="fas fa-pencil-alt" aria-hidden="true"></i>'
                                        : '<i class="fas fa-eye" aria-hidden="true"></i>',
                                        ['document', 'id' => $document->id], [
                                            'class' => 'btn btn-sm btn-outline-primary',
                                            'title' => $label,
                                            'aria-label' => $label,
                                        ]) ?>
                                </td>
                            </tr>
                        <?php endforeach ?>
                    </tbody>
                </table>
            </div>
        <?php endif ?>
    </div>
</div>
