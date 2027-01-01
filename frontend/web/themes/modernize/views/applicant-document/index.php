<?php

use common\models\project\Applicant;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var Applicant $applicant */
/** @var common\models\project\ApplicantDocument[] $documents */

$this->title = 'Dokumen';
$this->params['breadcrumbs'][] = ['label' => 'PSB', 'url' => ['/applicant/summary']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="card">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <h1 class="h4 mb-0"><?= Html::encode($this->title) ?></h1>
            <?php if ((int) $applicant->final_status === Applicant::FINAL_STATUS_OPEN): ?>
                <?= Html::a('Unggah PDF', ['document-create'], ['class' => 'btn btn-primary']) ?>
            <?php endif ?>
        </div>
        <?php if ($documents === []): ?>
            <p class="mb-0">Belum ada dokumen.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-striped align-middle">
                    <thead><tr><th scope="col">Jenis</th><th scope="col">Judul</th><th scope="col">Status</th></tr></thead>
                    <tbody>
                        <?php foreach ($documents as $document): ?>
                            <tr>
                                <th scope="row"><?= Html::a(Html::encode($document->document?->title ?? 'Dokumen'),
                                    ['document', 'id' => $document->id]) ?></th>
                                <td><?= Html::encode($document->title) ?></td>
                                <td><?= Html::encode($document->enumLabel('document_status')) ?></td>
                            </tr>
                        <?php endforeach ?>
                    </tbody>
                </table>
            </div>
        <?php endif ?>
    </div>
</div>
