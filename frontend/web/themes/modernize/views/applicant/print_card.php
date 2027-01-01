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
        .logo-print {
            display: block !important;
        }
        .d-print-none {
            display: none !important;
        }
    }
    /* Show logo by default, hide only if needed */
    /* .logo-print { display: none; } */
</style>

<div class="container-fluid">
    <!-- Invoice Header -->
    <div class="row my-4 align-items-center">
        <div class="col-3 text-center">
            
        </div>
        <div class="col-6 text-center">
            <h3>
                Kartu Peserta Ujian SPMB<br/>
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

    <!-- Invoice Footer -->
    <div class="row">
        <div class="col-7">
            <div class="border p-3 mb-3">
                <p class="mb-2"><strong>Jadwal Kegiatan PPDB TP 2026/2027 Gel 2</strong></p>
                <p class="small text-muted">Informasi jadwal lama (2026); bukan konfirmasi jadwal periode saat ini.</p>
                <ul class="list-unstyled mb-2">
                    <li>Pendaftaran Calon Siswa : 12 Feb - 20 Februari 2026</li>
                    <li>Tes Akademik, Kesehatan & Wawancara : 31 Maret 2026, pukul 08.00 - Selesai</li>
                    <li>Pengumuman Kelulusan : 02 April 2026</li>
                    <li>Rapat Dengan Komite : 04 April 2026, Pukul 09.00-Selesai</li>
                    <li>Pendaftaran Ulang : 04-10 April 2026, Pukul 08.30-15.00 (Sabtu, Pukul 08.30-14.00)</li>
                </ul>
                <p class="mb-2"><strong>Informasi Tes</strong></p>
                <ul class="list-unstyled mb-2">
                    <li>Hari/Tanggal : 31 Maret 2026</li>
                    <li>Mapel : Matematika, Bahasa Indonesia, IPA, Bahasa Inggris</li>
                    <li>Waktu : Tes Akademik 08.00-10.30 / Wawancara & Kesehatan (11.00 - selesai)</li>
                    <li>Lokasi : SMAN Modal Bangsa Arun</li>
                </ul>
                <p class="mb-2"><strong>Perlengkapan Peserta Tes</strong></p>
                <ul class="list-unstyled mb-2">
                    <li>Kartu Peserta PPDB 2026/2027</li>
                    <li>Laptop atau smartphone</li>
                    <li>Pakaian Seragam Sekolah Asal dan Memakai Sepatu</li>
                    <li>Alat Tulis : Pensil, Karet Penghapus, Rautan, Pulpen</li>
                </ul>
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
                            <td style="width: 50%">Tes Akademik</td>
                            <td>:</td>
                        </tr>
                        <tr>
                            <td>Kemampuan Bahasa</td>
                            <td>:</td>
                        </tr>
                        <tr>
                            <td>Wawancara<br/></td>
                            <td>:</td>
                        </tr>
                        <tr>
                            <td>Baca Quran</td>
                            <td>:</td>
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