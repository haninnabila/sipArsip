<?= $this->extend('admin/layout/template'); ?>

<?= $this->section('content'); ?>
<!-- MAIN CONTENT -->
<div class="main-content d-flex flex-column flex-grow-1 h-100">
    <div class="up container-fluid">
        <!-- NOTIFIKASI -->
        <?php if (session()->has('error')): ?>
            <div class="alert alert-danger alert-dismissible auto-dismiss" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i>
                <strong>Gagal!</strong> <?= session('error') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- HEADER -->
        <h1 class="heading mb-1">Laporan Log Aktivitas Pengguna</h1>
        <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">
            <p class="sub-heading mb-0">Filter dan Cetak Laporan Aktivitas Sistem</p>
            <a href="<?= base_url('admin/report/laporan') ?>" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left me-2"></i>Kembali
            </a>
        </div>

        <!-- FORM FILTER -->
        <div class="card">
            <div class="card-header" style="background: linear-gradient(90deg, #28514f 0%, #52695eff 100%); color: white; padding: 1rem 1.5rem;">
                <h5 class="mb-0 fw-bold">
                    <i class="fas fa-filter me-2"></i>Filter Laporan
                </h5>
            </div>
            <div class="card-body p-4">
                <form action="<?= base_url('admin/report/log-aktivitas/pdf') ?>" method="POST" target="_blank">
                    <?= csrf_field() ?>

                    <div class="row g-3">
                        <!-- FILTER USER -->
                        <div class="col-md-6">
                            <label for="user_id" class="form-label fw-bold" style="color: #375b6b;">
                                <i class="fas fa-user me-1"></i> User
                            </label>
                            <select class="form-select" id="user_id" name="user_id" style="font-size: 0.92rem;">
                                <option value="">-- Semua User --</option>
                                <?php foreach ($userList as $user): ?>
                                    <option value="<?= $user['id'] ?>"><?= $user['nama'] ?></option>
                                <?php endforeach; ?>
                            </select>
                            <small class="text-muted" style="font-size: 0.85rem;">Pilih user yang melakukan aktivitas</small>
                        </div>

                        <!-- FILTER ACTION -->
                        <div class="col-md-6">
                            <label for="action" class="form-label fw-bold" style="color: #375b6b;">
                                <i class="fas fa-bolt me-1"></i> Aksi
                            </label>
                            <select class="form-select" id="action" name="action" style="font-size: 0.92rem;">
                                <option value="">-- Semua Aksi --</option>
                                <?php foreach ($actionList as $act): ?>
                                    <option value="<?= $act['action'] ?>"><?= ucfirst(str_replace('_', ' ', $act['action'])) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <small class="text-muted" style="font-size: 0.85rem;">Pilih jenis aktivitas</small>
                        </div>

                        <!-- FILTER TANGGAL AWAL -->
                        <div class="col-md-6">
                            <label for="tanggal_awal" class="form-label fw-bold" style="color: #375b6b;">
                                <i class="fas fa-calendar-day me-1"></i> Tanggal Awal
                            </label>
                            <input type="date" class="form-control" id="tanggal_awal" name="tanggal_awal" style="font-size: 0.92rem;">
                            <small class="text-muted" style="font-size: 0.85rem;">Filter berdasarkan tanggal aktivitas (opsional)</small>
                        </div>

                        <!-- FILTER TANGGAL AKHIR -->
                        <div class="col-md-6">
                            <label for="tanggal_akhir" class="form-label fw-bold" style="color: #375b6b;">
                                <i class="fas fa-calendar-day me-1"></i> Tanggal Akhir
                            </label>
                            <input type="date" class="form-control" id="tanggal_akhir" name="tanggal_akhir" style="font-size: 0.92rem;">
                            <small class="text-muted" style="font-size: 0.85rem;">Filter berdasarkan tanggal aktivitas (opsional)</small>
                        </div>
                    </div>

                    <!-- INFO BOX -->
                    <div class="alert alert-info mt-4" role="alert" style="font-size: 0.9rem;">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Info:</strong> 
                        Filter yang tidak dipilih akan menampilkan semua data. 
                        Untuk filter periode, pastikan tanggal awal dan tanggal akhir terisi.
                    </div>

                    <!-- TOMBOL AKSI -->
                    <div class="d-flex gap-2 mt-4 justify-content-end">
                        <button type="reset" class="btn btn-secondary btn-sm" style="font-weight: 600;">
                            <i class="fas fa-redo me-2"></i>Reset Filter
                        </button>
                        <button type="submit" class="btn btn-sm" style="background: linear-gradient(90deg, #28514f 0%, #52695eff 100%); color: white; font-weight: 600;">
                            <i class="fas fa-file-pdf me-2"></i>Generate PDF
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- PREVIEW INFO -->
        <div class="card mt-4">
            <div class="card-header" style="background-color: #f8f9fa; padding: 0.75rem 1.25rem;">
                <h6 class="mb-0 fw-bold" style="color: #375b6b; font-size: 0.95rem;">
                    <i class="fas fa-eye me-2"></i>Preview Laporan
                </h6>
            </div>
            <div class="card-body" style="font-size: 0.9rem;">
                <p class="mb-2"><strong>Format Laporan:</strong> PDF (Landscape)</p>
                <p class="mb-2"><strong>Kolom yang akan Ditampilkan:</strong></p>
                <ul class="mb-0" style="font-size: 0.85rem;">
                    <li>No</li>
                    <li>Tanggal & Waktu</li>
                    <li>User (yang melakukan aktivitas)</li>
                    <li>Aksi (create, update, delete, dll)</li>
                    <li>Target User (user yang terkena aksi, jika ada)</li>
                    <li>Deskripsi</li>
                </ul>
                <p class="mt-2 mb-0"><strong>Footer:</strong> Total Aktivitas</p>
                <p class="mt-1 mb-0 text-muted" style="font-size: 0.85rem;"><em>*IP Address dan User Agent tidak ditampilkan</em></p>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection(); ?>