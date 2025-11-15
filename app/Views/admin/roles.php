<?= $this->extend('admin/layout/template'); ?>

<?= $this->section('content'); ?>
<!-- Content -->
<div class=" col d-flex flex-column justify-content-center text-center align-items-center">
    <h1 class="title">Sistem Informasi Pengarsipan <br> SPJ BPDAS Barito</h1>
    <p class="info">[ ... Dokumen Arsip Tersedia ]</p>
    <div class="container">
        <div class="row d-flex justify-content-between">
            <small class="col"><?= date('Y'); ?> © BPDAS BARITO</small>
            <small class="col"><a href="#" class="link">Lihat Halaman Arsip ↗</a></small>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>