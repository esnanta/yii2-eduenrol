<?php

use common\models\project\ApplicantFamily;
use yii\helpers\Html;

$this->title = 'Cetak Berkas - ' . $applicant->title;
?>
<style>
    @media print {
        .table-responsive { overflow: visible !important; }
        tr { break-inside: avoid; }
    }
</style>
<div class="container-fluid">
    <h2 class="text-center">Pendaftaran Peserta Didik Baru<br>SMA Negeri Modal Bangsa Arun<br>
        <?= Html::encode($applicant->admissionPeriod?->title) ?></h2>
    <div class="row my-3">
        <div class="col-3">
            <?php if ($applicant->hasPhoto()): ?>
                    <?= Html::img(['/applicant/photo'], ['alt' => 'Pasfoto', 'class' => 'img-fluid', 'style' => 'width:112px;aspect-ratio:3/4;object-fit:cover']) ?>
                <?php else: ?>
                    <div class="text-center text-muted" style="min-height:150px">Pasfoto</div>
                <?php endif ?>
        </div>
        <div class="col-9">
            <h3 class="h5">Reg: <?= Html::encode($applicant->record_number) ?> - <?= Html::encode($applicant->title) ?></h3>
            <p>NISN: <?= Html::encode(($schools[3] ?? null)?->national_registration_number ?? '-') ?><br>
                Almamater: <?= Html::encode(($schools[3] ?? null)?->title ?? '-') ?><br>
                Rata-rata: <?= Html::encode($average) ?></p>
            <table class="table table-sm table-bordered">
                <thead><tr><th>Dokumen</th><th>Status</th></tr></thead>
                <tbody>
                    <?php foreach ($documents as $doc): ?>
                        <tr><td><?= Html::encode($doc->title ?? $doc->document?->title) ?></td>
                            <td><?= Html::encode($doc->enumLabel('document_status')) ?></td></tr>
                    <?php endforeach ?>
                    <?php if ($documents === []): ?><tr><td colspan="2">Tidak ada dokumen.</td></tr><?php endif ?>
                </tbody>
            </table>
        </div>
    </div>
    <?= $this->render('_report_applicant', ['model' => $applicant]) ?>
    <?php foreach ([3 => 'SD', 4 => 'SMP'] as $id => $label): ?>
        <?php if (isset($schools[$id])): ?>
            <?= $this->render('../applicant-almamater/_report_almamater', ['model' => $schools[$id]]) ?>
        <?php else: ?>
            <p>Data <?= Html::encode($label) ?> belum diisi.</p>
        <?php endif ?>
    <?php endforeach ?>
    <section class="card mt-3">
        <div class="card-body">
            <h3 class="h5">Nilai Semester — Rata-rata: <?= Html::encode($average) ?></h3>
            <div class="table-responsive">
                <table class="table table-sm table-bordered">
                    <thead><tr><th>No</th><th>Mata Pelajaran</th>
                        <?php foreach ($semesters as $semester): ?><th><?= Html::encode($semester->title) ?></th><?php endforeach ?>
                    </tr></thead>
                    <tbody>
                        <?php foreach ($courses as $i => $course): ?>
                            <tr><td><?= $i + 1 ?></td><td><?= Html::encode($course->title) ?></td>
                                <?php foreach ($semesters as $semester): ?>
                                    <?php $grade = $grades[$course->id][$semester->id] ?? null; ?>
                                    <td><?= $grade ? Html::encode(Yii::$app->formatter->asDecimal($grade)) : '-' ?></td>
                                <?php endforeach ?>
                            </tr>
                        <?php endforeach ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
    <?php foreach (ApplicantFamily::options('family_type') as $type => $label): ?>
        <?php if (isset($family[$type])): ?>
            <?= $this->render('../applicant-family/_report_family', ['model' => $family[$type]]) ?>
        <?php else: ?>
            <p>Data <?= Html::encode($label) ?> belum diisi.</p>
        <?php endif ?>
    <?php endforeach ?>
    <hr>
    <p>Dengan ini saya menyatakan bahwa data yang diisikan adalah benar. Jika di kemudian hari ditemukan kesalahan,
        saya siap menerima segala konsekuensi yang diputuskan oleh pihak sekolah.</p>
    <div class="row text-center mt-4">
        <div class="col-6"><div class="border p-3">Mengetahui<br>Orang Tua / Wali<br><br><br><br>
            (..................................................)</div></div>
        <div class="col-6"><div class="border p-3">................................, <?= Html::encode(Yii::$app->formatter->asDate(time())) ?><br>
            Calon Siswa<br><br><br><br>(<?= Html::encode($applicant->title) ?>)</div></div>
    </div>
    <button type="button" class="btn btn-primary mt-3 d-print-none" onclick="window.print()">Cetak</button>
</div>
