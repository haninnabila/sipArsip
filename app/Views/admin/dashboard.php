<?= $this->extend('admin/layout/template'); ?>

<?= $this->section('content'); ?>
<!-- Content -->
<div class="main-content my-5 d-flex flex-column justify-content-center text-center align-items-center">
    <!-- NOTIFIKASI CONTAINER -->
    <div id="notificationContainer" class="position-fixed end-0 top-0 p-3" style="z-index: 9999; pointer-events: none; max-width: 400px;">
        <!-- NOTIFIKASI SUKSES -->
        <?php if (session()->has('success')): ?>
            <div class="alert alert-success alert-dismissible auto-dismiss shadow-lg border-0 rounded-4 mb-3" role="alert" style="pointer-events: all;">
                <i class="fas fa-check-circle me-2"></i>
                <strong>Berhasil!</strong> <?= session('success') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- NOTIFIKASI ERROR -->
        <?php if (session()->has('error')): ?>
            <div class="alert alert-danger alert-dismissible auto-dismiss shadow-lg border-0 rounded-4 mb-3" role="alert" style="pointer-events: all;">
                <i class="fas fa-exclamation-triangle me-2"></i>
                <strong>Gagal!</strong> <?= session('error') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- NOTIFIKASI VALIDASI ERROR -->
        <?php if (session()->has('errors')): ?>
            <div class="alert alert-danger alert-dismissible auto-dismiss shadow-lg border-0 rounded-4 mb-3" role="alert" style="pointer-events: all;">
                <i class="fas fa-exclamation-triangle me-2"></i>
                <strong>Perhatian!</strong> Terdapat kesalahan:
                <ul class="mb-0 mt-2">
                    <?php foreach (session('errors') as $error): ?>
                        <li><?= esc($error) ?></li>
                    <?php endforeach; ?>
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
    </div>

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