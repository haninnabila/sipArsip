<?= $this->extend('admin/layout/template'); ?>

<?= $this->section('content'); ?>
<!-- MAIN CONTENT -->
<div class="main-content d-flex flex-column flex-grow-1 h-100">
    <div class="up container-fluid">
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
        <h1 class="heading">DRPP</h1>
        <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap">
            <p class="sub-heading">Kelola Data DRPP (UP/TUP)</p>
            <button type="button" class="btn btn-dark btn-sm" data-bs-toggle="modal" data-bs-target="#drppModal" onclick="setTambahMode()">
                <i class="fas fa-plus"></i> Tambah Data DRPP
            </button>
        </div>

        <!-- TABEL DATA KEGIATAN -->
        <div class="card p-0">
            <table class="table table-hover table-setup m-0" id="dataTable" cellspacing="0">
                <thead>
                    <tr>
                        <th scope="col" class="col-s1">No.</th>
                        <th scope="col" class="col-s2">Nomor DRPP</th>
                        <th scope="col" class="col-s2">Jumlah Lampiran</th>
                        <th scope="col" class="col-s1">Action</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                    <?php
                    $perPage = 10;
                    $page = $pager->getCurrentPage('drpp');
                    $no = ($page - 1) * $perPage + 1;
                    ?>
                    <?php foreach ($drpp as $d): ?>
                        <tr>
                            <th scope="row" class="col-s1"><?= $no++; ?>.</th>
                            <td class="col-s2"><?= $d['no_drpp'] ?></td>
                            <td class="col-s2"><?= $d['jml_lampiran'] ?></td>
                            <td class="col-s1">
                                <button type="button" class="btn btn-warning btn-sm" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#drppModal" 
                                        onclick="setEditMode(<?= $d['id'] ?>, '<?= addslashes($d['no_drpp']) ?>', '<?= addslashes($d['jml_lampiran']) ?>')"
                                        title="Edit">Edit
                                </button>
                                <button type="button" class="btn btn-danger btn-sm" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#deleteConfirmModal"
                                    onclick="setDeleteLink('<?= base_url('admin/drpp/delete/' . $d['id']) ?>')"
                                    title="Hapus">Hapus
                                </button>
                            </td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
            <!-- PAGINATION -->
            <div class="pagination-modern">
                <?= $pager->links('drpp', 'modern_pagination') ?>
            </div>
        </div>
    </div>
</div>

<!-- MODAL TAMBAH & EDIT -->
<div class="modal fade" id="drppModal" tabindex="-1" aria-labelledby="drppModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 shadow-lg border-0">
            <div class="modal-header" style="background: linear-gradient(90deg, #28514f 0%, #52695eff 100%); color: white;">
                <h5 class="modal-title fw-bold" id="drppModalLabel">
                    <i class="fas fa-plus-circle me-2" id="modalIcon"></i>
                    <span id="modalTitle">Tambah Data DRPP</span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="formDrpp" action="<?= base_url('admin/drpp/store') ?>" method="POST">
                <?= csrf_field() ?>
                <input type="hidden" id="drppId" name="id" value="">
                <div class="modal-body py-4">
                    <div class="mb-3">
                        <!-- Field Kode DRPP -->
                        <label for="no_drpp" class="form-label fw-bold text-dark m-1">
                            Nomor DRPP <span class="text-danger">*</span>
                        </label>
                        <input type="text" 
                            class="form-control form-control-md" 
                            id="no_drpp" 
                            name="no_drpp" 
                            placeholder="Masukkan Nomor DRPP" 
                            required>
                        <!-- <small class="text-muted m-1">Contoh: PPK01, PPK02, dll</small> -->
                    </div>
                    <div class="mb-3">
                        <!-- Field Jumlah Lampiran -->
                        <label for="jml_lampiran" class="form-label fw-bold text-dark m-1">
                            Jumlah Lampiran
                        </label>
                        <input type="text" 
                            class="form-control form-control-md" 
                            id="jml_lampiran" 
                            name="jml_lampiran" 
                            placeholder="Masukkan Jumlah Lampiran">
                        <!-- <small class="text-muted m-1">Contoh: RHL, TU, dll</small> -->
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i>Batal</button>
                    <button type="submit" class="btn btn-success btn-sm">
                        <i class="fas fa-save me-2"></i>Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL ALERT HAPUS -->
<div class="modal fade" id="deleteConfirmModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 shadow-lg border-0 overflow-hidden">
            <div class="modal-header text-white" style="background: linear-gradient(135deg, #9d281bff, #b42819ff);">
                <h5 class="modal-title fw-bold">
                    <i class="fas fa-exclamation-triangle me-2"></i> Konfirmasi Hapus
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body py-4 text-center">
                <i class="fas fa-trash-alt fa-3x text-danger mb-3"></i>
                <p class="mb-0 fw-medium">Yakin ingin menghapus data DRPP ini?</p>
                <small class="text-muted d-block mt-1">Tindakan ini tidak dapat dibatalkan.</small>
            </div>
            <div class="modal-footer border-0 justify-content-center gap-3 pb-4">
                <button type="button" class="btn btn-secondary btn-sm px-4" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i> Batal
                </button>
                <a href="#" id="confirmDeleteBtn" class="btn btn-danger btn-sm px-4">
                    <i class="fas fa-trash me-1"></i> Hapus
                </a>
            </div>
        </div>
    </div>
</div>

<script>
function setTambahMode() {
    document.getElementById('modalTitle').textContent = 'Tambah Data DRPP';
    document.getElementById('modalIcon').className = 'fas fa-plus-circle me-2';
    document.getElementById('formDrpp').action = '<?= base_url('admin/drpp/store') ?>';
    document.getElementById('drppId').value = '';
    document.getElementById('no_drpp').value = '';
    document.getElementById('jml_lampiran').value = '';
}

function setEditMode(id, no_drpp, jml_lampiran) {
    document.getElementById('modalTitle').textContent = 'Edit Data DRPP';
    document.getElementById('modalIcon').className = 'fas fa-edit me-2';
    document.getElementById('formDrpp').action = '<?= base_url('admin/drpp/update/') ?>' + id;
    document.getElementById('drppId').value = id;
    document.getElementById('no_drpp').value = no_drpp;
    document.getElementById('jml_lampiran').value = jml_lampiran;
}

function setDeleteLink(url) {
    document.getElementById('confirmDeleteBtn').href = url;
}
</script>

<?= $this->endSection(); ?>