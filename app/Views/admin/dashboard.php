<?= $this->extend('admin/layout/template'); ?>

<?= $this->section('content'); ?>
<!-- Content -->
<div class="main-content my-5 d-flex flex-column justify-content-center text-center align-items-center">
    <h1 class="title">Sistem Informasi Pengarsipan <br> SPJ BPDAS Barito</h1>
    <p class="info">[ <?= esc($totalSpj) ?> Dokumen Arsip Tersedia ]</p>
    <img src="<?= base_url(); ?>/img/logo.png" alt="Ilustrasi Arsip" class="box-img img-fluid">
    <div class="container">
        <div class="row d-flex justify-content-between">
            <small class="col"><?= date('Y'); ?> © BPDAS BARITO</small>
            <small class="col"><a href="/admin/up_tup" class="link">Lihat Halaman Arsip ↗</a></small>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>