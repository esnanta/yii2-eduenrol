<?php
use yii\helpers\Html;

?>

<style>
    @media print {
        body {
            width: 100%;
            margin: 0;
        }
        .container-fluid {
            padding: 0 !important;
            margin: 0 !important;
        }
        .row.my-4 {
            margin-top: 0 !important;
            margin-bottom: 0.5rem !important;
        }
        .row.align-items-center {
            margin-top: 0 !important;
        }
        html, body {
            padding: 0 !important;
        }
    }
    .logo-print {
        display: none;
    }
</style>

    <div class="container-fluid">
        <!-- Invoice Header -->
        <div class="row my-4 align-items-center">
            <div class="col-3 text-center">
                
            </div>
            <div class="col-6 text-center">
                <h3>
                    Kartu Peserta Ujian PPDB<br/>
                    SMAN Modal Bangsa Arun<br/>
                    <?= Html::encode($applicant->admissionPeriod?->title) ?>
                </h3>
            </div>
            <div class="col-3 text-center">
                
            </div>
        </div>

        <!-- Invoice Details -->
        <div class="row mb-4">
            <div class="col-3">
                <div class="border p-3">
                    <?php if ($applicant->hasPhoto()): ?>
                    <?= Html::img(['/applicant/photo'], ['alt' => 'Pasfoto', 'class' => 'img-fluid', 'style' => 'width:112px;aspect-ratio:3/4;object-fit:cover']) ?>
                <?php else: ?>
                    <div class="text-center text-muted" style="min-height:150px">Pasfoto</div>
                <?php endif ?>
                </div>
            </div>
            <div class="col-9">
                <div class="border p-3">
                    <div class="d-flex justify-content-between align-items-start">
                        <h4>
                            Nomor Peserta : <?= Html::encode($applicant->record_number) ?>
                        </h4>
                        <small class="text-muted"><i class="fas fa-print"></i> <?= Yii::$app->formatter->format(time(), 'date'); ?></small>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <table class="table table-sm table-borderless mb-0">
                                <tbody>
                                <tr>
                                    <td style="width: 80px">Nama</td>
                                    <td>: <?= Html::encode($applicant->title) ?></td>
                                </tr>
                                <tr>
                                    <td>NISN</td>
                                    <td>: <?= Html::encode($applicantAlmamaterJunior?->national_registration_number ?? "-") ?></td>
                                </tr>
                                <tr>
                                    <td>Almamater</td>
                                    <td>: <?= Html::encode($applicantAlmamaterJunior?->title ?? "-") ?></td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <div class="row">
            <div class="col-7">
                <div class="border p-3 mb-3">
                    <p class="mb-2"><strong>SPMB 2026 Jalur Prestasi Minggu, 8 Februari 2026</strong></p>
                <p class="small text-muted">Informasi jadwal lama (2026); bukan konfirmasi jadwal periode saat ini.</p>
                    <ul class="list-unstyled mb-2">
                        <li class="mt-2">
                            <span class="fw-semibold">Materi Wawancara:</span>
                            <ul class="mb-1">
                                <li>Bakat minat</li>
                                <li>Kemampuan baca Quran</li>
                                <li>Kemampuan dasar Bahasa Inggris</li>
                            </ul>
                        </li>
                        <li class="mt-2">
                            <span class="fw-semibold">Berkas yang harus dibawa:</span>
                            <ul class="mb-1">
                                <li>Kartu Pendaftaran</li>
                                <li>Fotokopi Kartu NISN <span class="text-muted">(2 lembar)</span></li>
                                <li>Pasfoto warna 3×4 (2 lembar)</li>
                                <li>Fotokopi Kartu Keluarga</li>
                                <li>Fotokopi Akte Kelahiran</li>
                                <li>Fotokopi Rapor Semester 2, 3, 4, dan 5 <span class="text-muted">(legalisir)</span></li>
                                <li>Surat Keterangan Aktif <span class="text-muted">(asli)</span></li>
                                <li>Sertifikat Prestasi yang di-upload <span class="text-muted">(asli &amp; fotokopi)</span></li>
                            </ul>
                        </li>
                        <li class="mt-2">
                            <span class="fw-semibold">Catatan:</span>
                            <ul class="mb-1">
                                <li>Semua berkas dimasukkan dalam 1 folder:</li>
                                <li><strong><em>Merah</em></strong> untuk perempuan dan <strong><em>Biru</em></strong> untuk laki-laki</li>
                                <li>Memakai pakaian seragam sekolah asal</li>
                                <li>Membawa alat tulis yang diperlukan</li>
                            </ul>
                        </li>
                    </ul>
                    <p class="mb-0"><strong>Informasi Pemeriksaan Kesehatan dan Daftar Ulang akan disampaikan kemudian</strong></p>
                </div>
            </div>
            <div class="col-5">
                <div class="border p-3 mb-3">
                    <address class="mb-0">
                        <strong>VERIFIKASI PENGAWAS</strong>
                        <br/>
                        <br/>
                        <table class="table table-borderless">
                            <tbody>
                            <tr>
                                <td>Bakat Minat</td>

                            </tr>
                            <tr>
                                <td>Baca Quran</td>

                            </tr>
                            <tr>
                                <td>Bahasa Inggris</td>

                            </tr>
                            </tbody>
                        </table>
                    </address>
                </div>
                <div class="border p-3 text-center">
                    <address class="mb-0">
                        <span class="float-start">Lhokseumawe,</span><br>
                        Panitia
                        <br/>
                        <br/>
                        <br/>
                        <br/>
                        <br/>
                        (..................................................)
                    </address>
                </div>
            </div>
        </div>
        <button class="btn btn-primary my-3 float-end d-print-none" onclick="javascript:window.print();">
            <i class="fas fa-print"></i> Print
        </button>
    </div>

<?php $this->title = 'Cetak Kartu - ' . $applicant->title; ?>