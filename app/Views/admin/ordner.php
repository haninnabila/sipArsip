<?= $this->extend('admin/layout/template'); ?>

<?= $this->section('content'); ?>
<div class="main-content d-flex flex-column flex-grow-1 h-100">
    <div class="up container-fluid">
        <div class="row justify-content-center align-items-center" style="min-height: calc(100vh - 100px)">
            <div class="col-lg-6 col-md-8">
                <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                    <!-- Header Card -->
                    <div class="card-header bg-white border-0 pt-4 pb-0 px-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="fw-bold mb-0" style="color: #28514f;" id="maintenanceTitle">Ordner</h5>
                            <span class="badge bg-light text-dark px-3 py-2 rounded-pill">
                                <i class="fas fa-hourglass-half me-1" style="color: #28514f;"></i> Belum Tersedia
                            </span>
                        </div>
                    </div>
                    
                    <!-- Body Card -->
                    <div class="card-body p-5 text-center">
                        <div class="mb-5">
                            <div class="position-relative d-inline-block">
                                <div class="position-absolute top-50 start-50 translate-middle" style="width: 120px; height: 120px; background: rgba(40, 81, 79, 0.05); border-radius: 50%;"></div>
                                <div class="bg-white shadow-sm rounded-circle p-4" style="width: 100px; height: 100px; display: flex; align-items: center; justify-content: center;">
                                    <i class="fa-solid fa-screwdriver-wrench fa-3x" style="color: #28514f;"></i>
                                </div>
                            </div>
                        </div>
                        
                        <h5 class="fw-bold mb-2" style="color: #28514f;">On Progress</h5>
                        <p class="text-muted mx-3" id="maintenanceDescription" style="line-height: 1.6;">
                            Saat ini halaman <strong id="menuName">Ordner</strong> masih belum bisa diakses.
                        </p>
                        
                        <!-- Animasi Loading -->
                        <div class="d-flex justify-content-center gap-2 py-3">
                            <div class="dot-pulse"></div>
                            <div class="dot-pulse" style="animation-delay: 0.2s;"></div>
                            <div class="dot-pulse" style="animation-delay: 0.4s;"></div>
                        </div>
                        <div class="d-flex justify-content-center mt-3">
                            <a href="<?= base_url('admin/dashboard') ?>" class="btn btn-sm px-4 py-2 rounded-3" style="background: #28514f; color: white; border: none;">
                                <i class="fas fa-arrow-left me-2"></i>Kembali ke Dashboard
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const currentMenu = localStorage.getItem('currentMenu') || 'Ordner';
        
        document.getElementById('maintenanceTitle').textContent = 'Halaman ' + currentMenu;
        document.getElementById('menuName').textContent = currentMenu;
    });
</script>

<style>
    .card {
        transition: all 0.2s ease;
        border: 1px solid rgba(0,0,0,0.03) !important;
    }

    /* Dot Pulse Animation */
    .dot-pulse {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #28514f;
        opacity: 0.5;
        animation: pulse 1.5s ease-in-out infinite;
    }

    @keyframes pulse {
        0%, 100% {
            opacity: 0.2;
            transform: scale(0.8);
        }
        50% {
            opacity: 0.8;
            transform: scale(1.2);
        }
    }

    /* Badge styling */
    .badge.bg-light {
        background-color: #f8f9fa !important;
        font-weight: 500;
        font-size: 0.75rem;
        border: 1px solid rgba(0,0,0,0.03);
    }

    /* Ikon container */
    .bg-white.shadow-sm {
        box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.02) !important;
    }

    /* Garis pemisah */
    hr {
        width: 50px;
        margin-left: auto;
        margin-right: auto;
        background-color: #28514f;
    }

    /* Tombol hover */
    .btn {
        transition: all 0.2s ease;
    }

    .btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(40, 81, 79, 0.15);
    }

    /* Responsive */
    @media (max-width: 768px) {
        .card-body {
            padding: 2rem 1.5rem !important;
        }
        
        .min-vh-80 {
            min-height: auto;
            margin: 2rem 0;
        }
        
        .display-4 {
            font-size: 2rem;
        }
    }

    /* Text styling */
    .text-muted {
        color: #6c757d !important;
        font-size: 0.9rem;
    }

    /* Footer styling */
    .card-footer {
        background-color: white;
        border-top: 1px solid rgba(0,0,0,0.02);
    }
</style>

<!-- MAIN CONTENT -->
<!-- <div class="main-content d-flex flex-column flex-grow-1 h-100">
    <div class="up container-fluid">
        NOTIFIKASI CONTAINER
        <div id="notificationContainer" class="position-fixed end-0 top-0 p-3" style="z-index: 9999; pointer-events: none; max-width: 400px;">
            NOTIFIKASI SUKSES
            <?php if (session()->has('success')): ?>
                <div class="alert alert-success alert-dismissible auto-dismiss shadow-lg border-0 rounded-4 mb-3" role="alert" style="pointer-events: all;">
                    <i class="fas fa-check-circle me-2"></i>
                    <strong>Berhasil!</strong> <?= session('success') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            NOTIFIKASI ERROR
            <?php if (session()->has('error')): ?>
                <div class="alert alert-danger alert-dismissible auto-dismiss shadow-lg border-0 rounded-4 mb-3" role="alert" style="pointer-events: all;">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>Gagal!</strong> <?= session('error') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            NOTIFIKASI VALIDASI ERROR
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
        <h1 class="heading">Ordner</h1>
        <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap">
            <p class="sub-heading">Kelola Data Ordner (UP/TUP)</p>
            <button type="button" class="btn btn-dark btn-sm" data-bs-toggle="modal" data-bs-target="#ordnerModal" onclick="setTambahModeSetup()">
                <i class="fas fa-plus"></i> Tambah Data Ordner
            </button>
        </div>

        TABEL DATA KEGIATAN
        <div class="card p-0">
            <table class="table table-hover table-setup m-0" id="dataTable" cellspacing="0">
                <thead>
                    <tr>
                        <th scope="col" class="col-s1">No.</th>
                        <th scope="col" class="col-s2">Tahun</th>
                        <th scope="col" class="col-s3">Nomor Drpp</th>
                        <th scope="col" class="col-s3">Nomor SPJ</th>
                        <th scope="col" class="col-s1">Action</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                    <?php
                    $perPage = 10;
                    $page = $pager->getCurrentPage('ordner');
                    $no = ($page - 1) * $perPage + 1;
                    ?>
                    <?php foreach ($ordner as $o): ?>
                        <tr>
                            <th scope="row" class="col-s1"><?= $no++; ?>.</th>
                            <td class="col-s2"><?= $o['tahun'] ?></td>
                            <td class="col-s3"><?= $o['no_drpp'] ?></td>
                            <td class="col-s3"><?= $o['no_spj'] ?></td>
                            <td class="col-s2">
                                <button type="button" class="btn btn-warning btn-sm" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#ordnerModal" 
                                        onclick="setEditModeSetup(<?= $o['id'] ?>, '<?= $o['tahun'] ?>', '<?= $o['id_drpp'] ?>', '<?= $o['id_up'] ?>', '<?= addslashes($o['no_spj']) ?>')"
                                        title="Edit">Edit
                                </button>
                                <button type="button" class="btn btn-danger btn-sm" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#deleteConfirmModal"
                                    onclick="setDeleteLinkSetup('<?= base_url('admin/ordner/delete/' . $o['id']) ?>')"
                                    title="Hapus">Hapus
                                </button>
                            </td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
            PAGINATION
            <div class="pagination-modern">
                <?= $pager->links('ordner', 'modern_pagination') ?>
            </div>
        </div>
    </div>
</div> -->


<!-- MODAL TAMBAH & EDIT -->
<!-- <div class="modal fade" id="ordnerModal" tabindex="-1" aria-labelledby="ordnerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 shadow-lg border-0">
            <div class="modal-header" style="background: linear-gradient(90deg, #28514f 0%, #52695eff 100%); color: white;">
                <h5 class="modal-title fw-bold" id="ordnerModalLabel">
                    <i class="fas fa-plus-circle me-2" id="modalIcon"></i>
                    <span id="modalTitle">Tambah Data Ordner</span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="formOrdner" action="<?= base_url('admin/ordner/store') ?>" method="POST">
                <?= csrf_field() ?>
                <input type="hidden" id="ordnerId" name="id" value="">
                <div class="modal-body py-4">
                    <div class="mb-3">
                        <label for="tahun" class="form-label fw-bold text-dark m-1">
                            Tahun <span class="text-danger">*</span>
                        </label>
                        <input type="text" 
                            class="form-control form-control-md" 
                            id="tahun" 
                            name="tahun" 
                            placeholder="Masukkan Tahun" 
                            maxlength="4"
                            required>
                        <small class="text-muted m-1">Format: 4 digit angka (contoh: 2025)</small>
                    </div>

                    <div class="mb-3">
                        <label for="id_drpp" class="form-label fw-bold text-dark m-1">
                            Nomor DRPP <span class="text-danger">*</span>
                        </label>
                        <select class="form-select form-select-md" id="id_drpp" name="id_drpp" required>
                            <option value="">-- Pilih Nomor DRPP --</option>
                            <?php foreach ($drppList as $drpp): ?>
                                <option value="<?= $drpp['id'] ?>"><?= $drpp['no_drpp'] ?></option>
                            <?php endforeach; ?>
                        </select>
                        <small class="text-muted m-1">Pilih Nomor DRPP dari daftar</small>
                    </div>

                    <div class="mb-3">
                        <label for="id_up" class="form-label fw-bold text-dark m-1">
                            Nomor SPJ <span class="text-danger">*</span>
                        </label>
                        <select class="form-select form-select-md" id="id_up" name="id_up" required>
                            <option value="">-- Pilih Nomor SPJ --</option>
                            <?php foreach ($upTupList as $uptup): ?>
                                <option value="<?= $uptup['id'] ?>"><?= $uptup['no_spj'] ?></option>
                            <?php endforeach; ?>
                        </select>
                        <small class="text-muted m-1">Nomor SPJ yang belum digunakan yang tampil</small>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i>Batal
                    </button>
                    <button type="submit" class="btn btn-success btn-sm">
                        <i class="fas fa-save me-2"></i>Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div> -->


<!-- MODAL ALERT HAPUS -->
<!-- <div class="modal fade" id="deleteConfirmModal" tabindex="-1" aria-hidden="true">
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
                <p class="mb-0 fw-medium">Yakin ingin menghapus Ordner ini?</p>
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
</div> -->


<!-- <script>
function setTambahMode() {
    document.getElementById('modalTitle').textContent = 'Tambah Data Ordner';
    document.getElementById('modalIcon').className = 'fas fa-plus-circle me-2';
    document.getElementById('formOrdner').action = '<?= base_url('admin/ordner/store') ?>';
    document.getElementById('ordnerId').value = '';
    document.getElementById('tahun').value = '';
    document.getElementById('id_drpp').value = '';
    document.getElementById('id_up').value = '';

    // Hapus option tambahan jika ada
    removeCurrentSpjOption();
}

function setEditMode(id, tahun, id_drpp, id_up, no_spj) {
    document.getElementById('modalTitle').textContent = 'Edit Data Ordner';
    document.getElementById('modalIcon').className = 'fas fa-edit me-2';
    document.getElementById('formOrdner').action = '<?= base_url('admin/ordner/update/') ?>' + id;
    document.getElementById('ordnerId').value = id;
    document.getElementById('tahun').value = tahun;
    document.getElementById('id_drpp').value = id_drpp;

    // Tambahkan option SPJ yang sedang dipakai kalo belum ada
    addCurrentSpjOption(id_up, no_spj);
    
    // Set value dropdown
    document.getElementById('id_up').value = id_up;
}

function addCurrentSpjOption(id_up, no_spj) {
    const selectSpj = document.getElementById('id_up');
    
    // Cek apakah option sudah ada
    const existingOption = selectSpj.querySelector(`option[value="${id_up}"]`);
    
    if (!existingOption) {
        const newOption = document.createElement('option');
        newOption.value = id_up;
        newOption.textContent = no_spj + ' (Sedang Digunakan)';
        newOption.setAttribute('data-current', 'true');
        
        selectSpj.insertBefore(newOption, selectSpj.options[1]);
    }
}

function removeCurrentSpjOption() {
    const selectSpj = document.getElementById('id_up');
    const currentOption = selectSpj.querySelector('option[data-current="true"]');
    
    if (currentOption) {
        currentOption.remove();
    }
}

function setDeleteLink(url) {
    document.getElementById('confirmDeleteBtn').href = url;
}
</script> -->

<?= $this->endSection(); ?>