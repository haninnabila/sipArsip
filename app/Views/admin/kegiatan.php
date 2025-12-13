<?= $this->extend('admin/layout/template'); ?>

<?= $this->section('content'); ?>
<!-- MAIN CONTENT -->
<div class="main-content d-flex flex-column flex-grow-1 h-100">
    <div class="up container-fluid">
        <h1 class="heading">Kegiatan</h1>
        <div class="d-flex justify-content-between align-items-center flex-wrap my-1">
            <p class="sub-heading">Kelola Data Kegiatan</p>
            <button type="button" class="btn btn-dark btn-sm" data-bs-toggle="modal" data-bs-target="#tambahKegiatanModal">
                <i class="fas fa-plus"></i> Tambah Data Kegiatan
            </button>
        </div>

        <!-- NOTIFIKASI SUCCESS -->
        <?php if (session()->has('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i><?= session('success') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- NOTIFIKASI ERROR -->
        <?php if (session()->has('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i><?= session('error') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- NOTIFIKASI VALIDASI ERROR -->
        <?php if (session()->has('errors')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i>
                <ul class="mb-0">
                    <?php foreach (session('errors') as $error): ?>
                        <li><?= esc($error) ?></li>
                    <?php endforeach; ?>
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- TABEL DATA KEGIATAN -->
        <div class="card p-0">
            <table class="table table-hover table-setup m-0" id="dataTable" cellspacing="0">
                <thead>
                    <tr>
                        <th scope="col" class="col-s1">No.</th>
                        <th scope="col" class="col-s3">Nama Kegiatan</th>
                        <th scope="col" class="col-s1">Action</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                    <?php
                    $perPage = 10;
                    $page = $pager->getCurrentPage('kegiatan');
                    $no = ($page - 1) * $perPage + 1;
                    ?>
                    <?php foreach ($kegiatan as $k): ?>
                        <tr>
                            <th scope="row" class="col-s1"><?= $no++; ?>.</th>
                            <td class="col-s3"><?= $k['kegiatan'] ?></td>
                            <td class="col-s1">
                                <a href="<?= base_url('admin/kegiatan/edit/' . $k['id']); ?>" class="btn btn-warning btn-sm" title="Edit">
                                    Edit
                                </a>
                                <a href="<?= base_url('admin/kegiatan/delete/' . $k['id']); ?>" class="btn btn-danger btn-sm" title="Hapus" onclick="return confirm('Yakin ingin menghapus data ini?')">
                                    Hapus
                                </a>
                            </td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
            <!-- PAGINATION -->
            <div class="pagination-modern">
                <?= $pager->links('kegiatan', 'modern_pagination') ?>
            </div>
        </div>
    </div>
</div>

<!-- MODAL TAMBAH KEGIATAN -->
<div class="modal fade" id="tambahKegiatanModal" tabindex="-1" aria-labelledby="tambahKegiatanModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 shadow-lg border-0">
            <div class="modal-header" style="background: linear-gradient(90deg, #28514f 0%, #52695eff 100%); color: white;">
                <h5 class="modal-title fw-bold" id="tambahKegiatanModalLabel">
                    <i class="fas fa-plus-circle me-2"></i>Tambah Data Kegiatan
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= base_url('admin/kegiatan/store') ?>" method="POST">
                <?= csrf_field() ?>
                <div class="modal-body py-4">
                    <div class="mb-3">
                        <label for="kegiatan" class="form-label fw-bold text-dark m-1">Nama Kegiatan <span class="text-danger">*</span></label>
                        <input type="text" class="form-control form-control-md" id="kegiatan" name="kegiatan" 
                               placeholder="Masukkan nama kegiatan" value="<?= old('kegiatan') ?>" required>
                        <small class="text-muted m-1">Contoh: Operasional Kantor, Pengadaan, dll.</small>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success btn-sm">
                        <i class="fas fa-save me-2"></i>Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection(); ?>