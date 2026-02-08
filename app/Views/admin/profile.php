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

        <h1 class="heading">Profil Saya</h1>
        <p class="sub-heading">Kelola Profil Anda</p>
        
        <div class="row">
            <!-- CARD PROFIL -->
            <div class="col-md-4 mb-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center p-4">
                        <div class="position-relative d-inline-block mb-3">
                            <?php if ($user['foto_profil']): ?>
                                <img src="<?= base_url($user['foto_profil']) ?>" 
                                     alt="<?= $user['nama'] ?>" 
                                     class="rounded-circle profile-photo-large" 
                                     id="profilePhotoPreview"
                                     width="150" height="150" 
                                     style="object-fit: cover; border: 4px solid #28514f;">
                            <?php else: ?>
                                <div class="avatar-placeholder-xlarge" id="profilePhotoPreview">
                                    <?= strtoupper(substr($user['nama'], 0, 2)) ?>
                                </div>
                            <?php endif; ?>
                            
                            <!-- Hapus Foto (muncul jika ada foto) -->
                            <?php if ($user['foto_profil']): ?>
                                <button type="button" class="btn btn-danger btn-sm rounded-circle position-absolute" 
                                        style="bottom: 5px; right: 5px; width: 35px; height: 35px;"
                                        onclick="deleteFotoProfil()"
                                        title="Hapus foto profil">
                                    <i class="fas fa-trash"></i>
                                </button>
                            <?php endif; ?>
                        </div>
                        
                        <h4 class="mb-1 fw-bold text-dark"><?= esc($user['nama']) ?></h4>
                        <p class="text-muted mb-2"><?= esc($user['email']) ?></p>
                        
                        <span class="badge <?= $user['role'] == 'admin' ? 'bg-success' : 'bg-info' ?> mb-3">
                            <?= ucfirst($user['role']) ?>
                        </span>
                        <hr>
                        <div class="text-start">
                            <p class="mb-2">
                                <i class="fas fa-circle text-success me-2" style="font-size: 0.6rem;"></i>
                                <strong>Status:</strong> 
                                <span class="badge badge-<?= $user['status'] == 'aktif' ? 'aktif' : 'nonaktif' ?>">
                                    <?= ucfirst($user['status']) ?>
                                </span>
                            </p>
                            <p class="mb-2">
                                <i class="fas fa-clock text-muted me-2"></i>
                                <strong>Terakhir Login:</strong><br>
                                <small class="text-muted ms-4">
                                    <?= $user['last_login'] ? \CodeIgniter\I18n\Time::parse($user['last_login']) ->format('d/m/Y h:i A') : 'Belum pernah login'?>
                                </small>
                            </p>
                            <p class="mb-0">
                                <i class="fas fa-calendar-plus text-muted me-2"></i>
                                <strong>Bergabung:</strong><br>
                                <small class="text-muted ms-4">
                                    <?= date('d/m/Y', strtotime($user['created_at'])) ?>
                                </small>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- FORM EDIT PROFIL & PASSWORD -->
            <div class="col-md-8">
                <!-- CARD EDIT PROFIL -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header" style="background: linear-gradient(90deg, #28514f 0%, #52695eff 100%); color: white;">
                        <h5 class="mb-0 fw-bold">
                            <i class="fas fa-user-edit me-2"></i> Edit Profil
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <form action="<?= base_url('admin/profile/update') ?>" method="POST" enctype="multipart/form-data">
                            <?= csrf_field() ?>
                            
                            <div class="row">
                                <!-- Upload Foto -->
                                <div class="col-md-12 mb-3">
                                    <label for="foto_profil" class="form-label fw-bold text-dark">
                                        <i class="fas fa-camera me-1"></i> Foto Profil
                                    </label>
                                    <input type="file" class="form-control" id="foto_profil" name="foto_profil" 
                                           accept="image/*" onchange="previewFotoProfile(event)">
                                    <small class="text-muted">Format: JPG, PNG, GIF, WEBP (Max 2MB)</small>
                                </div>

                                <!-- Nama -->
                                <div class="col-md-6 mb-3">
                                    <label for="nama" class="form-label fw-bold text-dark">
                                        <i class="fas fa-user me-1"></i> Nama Lengkap <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control" id="nama" name="nama" 
                                           value="<?= esc($user['nama']) ?>" required>
                                </div>

                                <!-- Email -->
                                <div class="col-md-6 mb-3">
                                    <label for="email" class="form-label fw-bold text-dark">
                                        <i class="fas fa-envelope me-1"></i> Email <span class="text-danger">*</span>
                                    </label>
                                    <input type="email" class="form-control" id="email" name="email" 
                                           value="<?= esc($user['email']) ?>" required>
                                </div>

                                <!-- Role (Read-only) -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold text-dark">
                                        <i class="fas fa-user-shield me-1"></i> Role
                                    </label>
                                    <input type="text" class="form-control" value="<?= ucfirst($user['role']) ?>" disabled>
                                    <small class="text-muted">Role tidak dapat diubah sendiri</small>
                                </div>

                                <!-- Status (Read-only) -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold text-dark">
                                        <i class="fas fa-toggle-on me-1"></i> Status
                                    </label>
                                    <input type="text" class="form-control" value="<?= ucfirst($user['status']) ?>" disabled>
                                    <small class="text-muted">Status tidak dapat diubah sendiri</small>
                                </div>
                            </div>

                            <div class="text-end mt-3">
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-save me-2"></i> Simpan Perubahan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- CARD UBAH PASSWORD -->
                <div class="card border-0 shadow-sm">
                    <div class="card-header" style="background: linear-gradient(90deg, #9d281bff 0%, #b42819ff 100%); color: white;">
                        <h5 class="mb-0 fw-bold">
                            <i class="fas fa-key me-2"></i> Ubah Password
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <form action="<?= base_url('admin/profile/updatePassword') ?>" method="POST">
                            <?= csrf_field() ?>
                            
                            <div class="row">
                                <!-- Password Lama -->
                                <div class="col-md-12 mb-3">
                                    <label for="current_password" class="form-label fw-bold text-dark">
                                        <i class="fas fa-lock me-1"></i> Password Lama <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <input type="password" class="form-control" id="current_password" 
                                               name="current_password" required>
                                        <button class="btn btn-outline-secondary" type="button" 
                                                onclick="togglePassword('current_password')">
                                            <i class="fas fa-eye" id="current_password_icon"></i>
                                        </button>
                                    </div>
                                </div>

                                <!-- Password Baru -->
                                <div class="col-md-6 mb-3">
                                    <label for="new_password" class="form-label fw-bold text-dark">
                                        <i class="fas fa-key me-1"></i> Password Baru <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <input type="password" class="form-control" id="new_password" 
                                               name="new_password" required minlength="6">
                                        <button class="btn btn-outline-secondary" type="button" 
                                                onclick="togglePassword('new_password')">
                                            <i class="fas fa-eye" id="new_password_icon"></i>
                                        </button>
                                    </div>
                                    <small class="text-muted">Minimal 6 karakter</small>
                                </div>

                                <!-- Konfirmasi Password -->
                                <div class="col-md-6 mb-3">
                                    <label for="confirm_password" class="form-label fw-bold text-dark">
                                        <i class="fas fa-check-circle me-1"></i> Konfirmasi Password <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <input type="password" class="form-control" id="confirm_password" 
                                               name="confirm_password" required minlength="6">
                                        <button class="btn btn-outline-secondary" type="button" 
                                                onclick="togglePassword('confirm_password')">
                                            <i class="fas fa-eye" id="confirm_password_icon"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="alert alert-warning mt-3">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                <strong>Perhatian!</strong> Setelah password diubah, Anda akan tetap login di sesi ini. 
                                Password baru akan digunakan untuk login berikutnya.
                            </div>

                            <div class="text-end mt-3">
                                <button type="submit" class="btn btn-danger">
                                    <i class="fas fa-key me-2"></i> Ubah Password
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
// Preview foto profil
function previewFotoProfile(event) {
    const file = event.target.files[0];
    
    if (file) {
        // Validasi tipe
        const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
        if (!allowedTypes.includes(file.type)) {
            alert('Tipe file tidak valid! Hanya JPG, PNG, GIF, WEBP yang diperbolehkan.');
            event.target.value = '';
            return;
        }
        
        // Validasi ukuran (max 2MB)
        if (file.size > 2048000) {
            alert('Ukuran file terlalu besar! Maksimal 2MB.');
            event.target.value = '';
            return;
        }
        
        // Preview
        const reader = new FileReader();
        reader.onload = function(e) {
            const preview = document.getElementById('profilePhotoPreview');
            
            // Jika sebelumnya avatar placeholder
            if (preview.classList.contains('avatar-placeholder-xlarge')) {
                preview.outerHTML = `<img src="${e.target.result}" alt="Preview" class="rounded-circle profile-photo-large" id="profilePhotoPreview" width="150" height="150" style="object-fit: cover; border: 4px solid #28514f;">`;
            } else {
                preview.src = e.target.result;
            }
        };
        reader.readAsDataURL(file);
    }
}

// Toggle password visibility
function togglePassword(fieldId) {
    const field = document.getElementById(fieldId);
    const icon = document.getElementById(fieldId + '_icon');
    
    if (field.type === 'password') {
        field.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        field.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}

// Hapus foto profil
function deleteFotoProfil() {
    if (!confirm('Yakin ingin menghapus foto profil?')) {
        return;
    }
    
    fetch('<?= base_url('admin/profile/deleteFoto') ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            // Reload halaman
            location.reload();
        } else {
            alert(data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Terjadi kesalahan saat menghapus foto!');
    });
}
</script>

<?= $this->endSection(); ?>