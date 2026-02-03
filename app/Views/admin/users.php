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
                    <strong>Perhatian!</strong> Ada kesalahan validasi:
                    <ul class="mb-0 mt-2 ps-4">
                        <?php foreach (session('errors') as $error): ?>
                            <li><?= esc($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
        </div>

        <h1 class="heading">Users</h1>
        <p class="sub-heading">Kelola Data Pengguna Sistem</p>
        
        <!-- STATISTIK -->
        <div class="row mb-4">
            <div class="col-md-3 mb-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-users fa-2x text-primary"></i>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <div class="text-muted small">Total Users</div>
                                <div class="fs-4 fw-bold"><?= $totalUsers ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-user-shield fa-2x text-success"></i>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <div class="text-muted small">Admin</div>
                                <div class="fs-4 fw-bold"><?= $totalAdmins ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-user-tie fa-2x text-info"></i>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <div class="text-muted small">Pegawai</div>
                                <div class="fs-4 fw-bold"><?= $totalPegawai ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-check-circle fa-2x text-success"></i>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <div class="text-muted small">Aktif / Nonaktif</div>
                                <div class="fs-4 fw-bold"><?= $totalAktif ?> / <?= $totalNonaktif ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex align-items-center flex-wrap gap-3 mb-4">
            <!-- SEARCH -->
            <div class="position-relative flex-grow-1" style="max-width: 290px;">
                <input type="text" id="tableSearch" class="form-control form-control-lg ps-5"
                    placeholder="Cari user..." autocomplete="off">
                <i class="fas fa-search position-absolute ms-3 top-50 translate-middle-y text-muted"></i>
                <small class="text-muted position-absolute end-0 top-50 translate-middle-y"
                    id="searchInfo">Total: <?= $totalUsers ?> users</small>
                <button type="button" id="clearTableSearch" class="btn-clear-search" style="display: none;">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <!-- BUTTON TAMBAH & LOG AKTIVITAS -->
            <div class="d-flex gap-3 ms-auto flex-column flex-sm-row">
                <button class="btn btn-info" data-bs-toggle="modal" data-bs-target="#activityLogModal">
                    <i class="fas fa-history"></i> Activity Log
                </button>
                <button type="button" class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#userModal" onclick="setTambahUser()">
                    <i class="fas fa-plus"></i> Tambah User
                </button>
            </div>
        </div>

        <!-- TABEL DATA USERS -->
        <div class="card w-100 p-0">
            <div class="table-responsive table-scroll-container flex-fill">
                <table class="table table-sm table-hover table-arsip mb-0" id="dataTable" cellspacing="0">
                    <thead>
                        <tr>
                            <th scope="col" class="col-a1">No.</th>
                            <th scope="col" class="col-a3">User</th>
                            <th scope="col" class="col-a3">Email</th>
                            <th scope="col" class="col-a1">Role</th>
                            <th scope="col" class="col-a1">Status</th>
                            <th scope="col" class="col-a2">Terakhir Login</th>
                            <th scope="col" class="col-a6">Action</th>
                        </tr>
                    </thead>
                    <tbody id="tableBody">
                        <?php
                        $perPage = 10;
                        $page = $pager->getCurrentPage('users');
                        $no = ($page - 1) * $perPage + 1;
                        ?>

                        <!-- DATA PAGINATION -->
                        <?php foreach ($users as $u): ?>
                            <tr class="pagination-row">
                                <th scope="row" class="col-a1"><?= $no++; ?>.</th>
                                <td class="col-a3">
                                    <div class="d-flex align-items-center">
                                        <div class="user-avatar me-2">
                                            <?php if ($u['foto_profil']): ?>
                                                <img src="<?= base_url($u['foto_profil']) ?>" alt="<?= $u['nama'] ?>" class="rounded-circle" width="40" height="40">
                                            <?php else: ?>
                                                <div class="avatar-placeholder">
                                                    <?= strtoupper(substr($u['nama'], 0, 2)) ?>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                        <div>
                                            <div class="fw-bold"><?= $u['nama'] ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td class="col-a3"><?= $u['email'] ?></td>
                                <td class="col-a1">
                                    <span class="badge <?= $u['role'] == 'admin' ? 'bg-success' : 'bg-info' ?>">
                                        <?= ucfirst($u['role']) ?>
                                    </span>
                                </td>
                                <td class="col-a1">
                                    <span class="badge-status <?= $u['status'] == 'aktif' ? 'badge-aktif' : 'badge-nonaktif' ?>" 
                                          style="cursor: pointer;" 
                                          onclick="toggleUserStatus(<?= $u['id'] ?>)" 
                                          title="Klik untuk ubah status">
                                        <?= $u['status'] == 'aktif' ? '🟢 Aktif' : '🔴 Nonaktif' ?>
                                    </span>
                                </td>
                                <td class="col-a2">
                                    <?= $u['last_login'] ? date('d/m/Y H:i', strtotime($u['last_login'])) : '-' ?>
                                </td>
                                <td class="col-a6">
                                    <button type="button" class="btn btn-warning btn-sm" 
                                        data-bs-toggle="modal" data-bs-target="#userModal" 
                                        onclick="setEditUser(<?= $u['id'] ?>)" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button type="button" class="btn btn-info btn-sm" 
                                        onclick="resetPassword(<?= $u['id'] ?>)" title="Reset Password">
                                        <i class="fas fa-key"></i>
                                    </button>
                                    <?php if ($u['id'] != session('user_id')): ?>
                                        <button type="button" class="btn btn-danger btn-sm" 
                                            data-bs-toggle="modal" data-bs-target="#deleteConfirmModal"
                                            onclick="setDeleteUser('<?= base_url('admin/users/delete/' . $u['id']) ?>')" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    <?php else: ?>
                                        <button type="button" class="btn btn-secondary btn-sm" disabled title="Tidak bisa hapus diri sendiri">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach ?>

                        <!-- SEMUA DATA -->
                        <?php $allNo = 1; foreach ($allUsers as $u): ?>
                            <tr class="all-data-row" style="display: none;" data-all-row="true">
                                <th scope="row" class="col-a1"><?= $allNo++; ?>.</th>
                                <td class="col-a3">
                                    <div class="d-flex align-items-center">
                                        <div class="user-avatar me-2">
                                            <?php if ($u['foto_profil']): ?>
                                                <img src="<?= base_url($u['foto_profil']) ?>" alt="<?= $u['nama'] ?>" class="rounded-circle" width="40" height="40">
                                            <?php else: ?>
                                                <div class="avatar-placeholder">
                                                    <?= strtoupper(substr($u['nama'], 0, 2)) ?>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                        <div>
                                            <div class="fw-bold"><?= $u['nama'] ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td class="col-a3"><?= $u['email'] ?></td>
                                <td class="col-a1">
                                    <span class="badge <?= $u['role'] == 'admin' ? 'bg-success' : 'bg-info' ?>">
                                        <?= ucfirst($u['role']) ?>
                                    </span>
                                </td>
                                <td class="col-a1">
                                    <span class="badge-status <?= $u['status'] == 'aktif' ? 'badge-aktif' : 'badge-nonaktif' ?>" 
                                          style="cursor: pointer;" 
                                          onclick="toggleUserStatus(<?= $u['id'] ?>)" 
                                          title="Klik untuk ubah status">
                                        <?= $u['status'] == 'aktif' ? '🟢 Aktif' : '🔴 Nonaktif' ?>
                                    </span>
                                </td>
                                <td class="col-a2">
                                    <?= $u['last_login'] ? date('d/m/Y H:i', strtotime($u['last_login'])) : '-' ?>
                                </td>
                                <td class="col-a6">
                                    <button type="button" class="btn btn-warning btn-sm" 
                                        data-bs-toggle="modal" data-bs-target="#userModal" 
                                        onclick="setEditUser(<?= $u['id'] ?>)" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button type="button" class="btn btn-info btn-sm" 
                                        onclick="resetPassword(<?= $u['id'] ?>)" title="Reset Password">
                                        <i class="fas fa-key"></i>
                                    </button>
                                    <?php if ($u['id'] != session('user_id')): ?>
                                        <button type="button" class="btn btn-danger btn-sm" 
                                            data-bs-toggle="modal" data-bs-target="#deleteConfirmModal"
                                            onclick="setDeleteUser('<?= base_url('admin/users/delete/' . $u['id']) ?>')" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    <?php else: ?>
                                        <button type="button" class="btn btn-secondary btn-sm" disabled title="Tidak bisa hapus diri sendiri">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach ?>
                    </tbody>
                    <!-- Jika "DATA TIDAK DITEMUKAN" -->
                    <tr id="noDataRow" class="d-none">
                        <td colspan="7" class="py-5">
                            <div class="text-center py-5 text-muted">
                                <i class="fas fa-search fa-4x mb-3"></i>
                                <h4>Data Tidak Ditemukan</h4>
                                <p>Coba gunakan kata kunci lain</p>
                            </div>
                        </td>
                    </tr>
                </table>
            </div>
            <!-- PAGINATION -->
            <div class="pagination-modern">
                <?= $pager->links('users', 'modern_pagination') ?>
            </div>
        </div>
    </div>
</div>

<!-- MODAL TAMBAH & EDIT USER -->
<div class="modal fade" id="userModal" tabindex="-1" aria-labelledby="userModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content rounded-4 shadow-lg border-0">
            <div class="modal-header" style="background: linear-gradient(90deg, #28514f 0%, #52695eff 100%); color: white;">
                <h5 class="modal-title fw-bold" id="userModalLabel">
                    <i class="fas fa-plus-circle me-2" id="modalIcon"></i>
                    <span id="modalTitle">Tambah User</span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="formUser" action="<?= base_url('admin/users/store') ?>" method="POST" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <input type="hidden" id="userId" name="id" value="">
                <div class="modal-body py-4">
                    <div class="row">
                        <!-- Foto Profil -->
                        <div class="col-md-12 mb-3 text-center">
                            <div class="foto-profil-preview mb-2">
                                <img id="fotoPreview" src="" alt="Preview" class="rounded-circle" width="120" height="120" style="display: none; object-fit: cover; border: 3px solid #28514f;">
                                <div id="fotoPlaceholder" class="avatar-placeholder-large">
                                    <i class="fas fa-user fa-3x"></i>
                                </div>
                            </div>
                            <input type="file" class="form-control" id="foto_profil" name="foto_profil" accept="image/*" onchange="previewFoto(event)">
                            <small class="text-muted">Foto profil (opsional, max 2MB)</small>
                        </div>

                        <!-- Nama -->
                        <div class="col-md-6 mb-3">
                            <label for="nama" class="form-label fw-bold text-dark m-1">
                                Nama Lengkap <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control form-control-md" id="nama" name="nama" 
                                placeholder="Nama lengkap user" required>
                        </div>

                        <!-- Email -->
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label fw-bold text-dark m-1">
                                Email <span class="text-danger">*</span>
                            </label>
                            <input type="email" class="form-control form-control-md" id="email" name="email" 
                                placeholder="email@example.com" required>
                        </div>

                        <!-- Password -->
                        <div class="col-md-6 mb-3" id="passwordField">
                            <label for="password" class="form-label fw-bold text-dark m-1">
                                Password <span class="text-danger" id="passwordRequired">*</span>
                            </label>
                            <input type="password" class="form-control form-control-md" id="password" name="password" 
                                placeholder="Minimal 6 karakter">
                            <small class="text-muted m-1">Minimal 6 karakter</small>
                        </div>

                        <!-- Role -->
                        <div class="col-md-6 mb-3">
                            <label for="role" class="form-label fw-bold text-dark m-1">
                                Role <span class="text-danger">*</span>
                            </label>
                            <select class="form-select form-select-md" id="role" name="role" required>
                                <option value="">-- Pilih Role --</option>
                                <option value="admin">Admin</option>
                                <option value="pegawai">Pegawai</option>
                            </select>
                        </div>

                        <!-- Status -->
                        <div class="col-md-12 mb-3">
                            <label for="status" class="form-label fw-bold text-dark m-1">
                                Status <span class="text-danger">*</span>
                            </label>
                            <select class="form-select form-select-md" id="status" name="status" required>
                                <option value="aktif">Aktif</option>
                                <option value="nonaktif">Nonaktif</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i>Batal
                    </button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save me-2"></i>Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL KONFRIMASI RESET PASSWORD -->
<div class="modal fade" id="resetPasswordConfirmModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 shadow-lg border-0 overflow-hidden">
            <div class="modal-header text-white" style="background: linear-gradient(135deg, #f39c12, #e67e22);">
                <h5 class="modal-title fw-bold">
                    <i class="fas fa-key me-2"></i> Konfirmasi Reset Password
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body py-4 text-center">
                <i class="fas fa-exclamation-triangle fa-4x text-warning mb-3"></i>
                <p class="mb-3 fw-medium fs-5">Yakin ingin mereset password user ini?</p>
                <p class="text-muted">Password akan diganti dengan password acak baru dan ditampilkan di layar.</p>
                <small class="text-danger d-block mt-2">Tindakan ini tidak dapat dibatalkan!</small>
            </div>
            <div class="modal-footer border-0 justify-content-center gap-3 pb-4">
                <button type="button" class="btn btn-secondary btn-sm px-4" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i> Batal
                </button>
                <button type="button" class="btn btn-warning btn-sm px-4" id="confirmResetBtn">
                    <i class="fas fa-key me-1"></i> Reset Password
                </button>
            </div>
        </div>
    </div>
</div>

<!-- MODAL RESET PASSWORD -->
<div class="modal fade" id="resetPasswordModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 shadow-lg border-0">
            <div class="modal-header text-white" style="background: linear-gradient(135deg, #28514f, #52695eff);">
                <h5 class="modal-title fw-bold">
                    <i class="fas fa-key me-2"></i> Password Baru
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body py-4 text-center">
                <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                <p class="mb-2 fw-medium">Password berhasil direset untuk:</p>
                <p class="mb-3 fw-bold fs-5" id="resetUserName"></p>
                <div class="alert alert-warning">
                    <p class="mb-2"><strong>Password Baru:</strong></p>
                    <div class="input-group">
                        <input type="text" class="form-control form-control-lg text-center fw-bold" id="newPassword" readonly>
                        <button class="btn btn-outline-secondary" type="button" onclick="copyPassword()">
                            <i class="fas fa-copy"></i> Copy
                        </button>
                    </div>
                </div>
                <small class="text-danger d-block">⚠️ Pastikan Anda menyalin password ini! Password tidak akan ditampilkan lagi.</small>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal">
                    <i class="fas fa-check me-1"></i> Sudah Disalin
                </button>
            </div>
        </div>
    </div>
</div>

<!-- MODAL HAPUS KONFIRMASI -->
<div class="modal fade" id="deleteConfirmModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 shadow-lg border-0 overflow-hidden">
            <div class="modal-header text-white" style="background: linear-gradient(135deg, #9d281bff, #b42819ff);">
                <h5 class="modal-title fw-bold">
                    <i class="fas fa-exclamation-triangle me-2"></i> Konfirmasi Hapus
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body py-4 text-center">
                <i class="fas fa-trash-alt fa-3x text-danger mb-3"></i>
                <p class="mb-0 fw-medium">Yakin ingin menghapus user ini?</p>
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

<!-- MODAL LOG AKTIVITAS -->
<div class="modal fade" id="activityLogModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content rounded-4 shadow-lg border-0">
            <div class="modal-header" style="background: linear-gradient(90deg, #28514f 0%, #52695eff 100%); color: white;">
                <h5 class="modal-title fw-bold">
                    <i class="fas fa-history me-2"></i> Activity Log
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body py-4">
                <div id="activityLogContent">
                    <p class="text-center text-muted">Loading...</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection(); ?>