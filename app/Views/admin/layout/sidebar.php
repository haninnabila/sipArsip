<div class="container-fluid px-0">
    <div class="row g-0">
        <!-- Sidebar -->
        <div class="sidebar d-flex flex-column flex-shrink-0">
            <a href="/" class="d-flex align-items-center justify-content-center text-decoration-none">
                <img src="<?= base_url(); ?>/img/logo.png" alt="Logo" class="img-fluid logo">
                <span class="d-none d-sm-inline head ms-1">sipArsip.</span>
            </a>
            <hr class="divider">

            <ul class="nav flex-column px-1">
                <!-- Dashboard -->
                <li class="nav-group mb-1">
                    <small>General</small>
                </li>
                <!-- Sub-menu Dashboard -->
                <li class="nav-item">
                    <a href="<?= base_url('/'); ?>" class="sub-link <?= url_is('/') ? 'active' : '' ?> px-4">
                        <i class="fas fa-house-chimney me-1"></i> <span>Dashboard</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= base_url('admin/users'); ?>" class="sub-link <?= url_is('admin/users') ? 'active' : '' ?> px-4">
                        <i class="fa-solid fa-user-group me-1"></i> <span>Users</span>
                    </a>
                </li>

                <!-- Menu Arsip  -->
                <li class="nav-group mb-1 mt-3">
                    <small>Arsip</small>
                </li>
                <!-- Sub-menu Arsip -->
                <li class="nav-item">
                    <a href="<?= base_url('admin/up_tup'); ?>" class="sub-link <?= url_is('admin/up_tup') ? 'active' : '' ?> px-4">
                        <i class="fa-regular fa-folder-open me-1"></i> <span>UP/TUP</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= base_url('admin/ls'); ?>" class="sub-link <?= url_is('admin/ls') ? 'active' : '' ?> px-4">
                        <i class="fa-regular fa-folder-open me-1"></i> <span>LS Bendahara</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= base_url('admin/kkp'); ?>" class="sub-link <?= url_is('admin/kkp') ? 'active' : '' ?> px-4">
                        <i class="fa-regular fa-folder-open me-1"></i> <span>KKP</span>
                    </a>
                </li>

                <!-- Menu Setup  -->
                <li class="nav-group mb-1 mt-3">
                    <small>Setup</small>
                </li>
                <!-- Sub-menu Setup -->
                <li class="nav-item">
                    <a href="<?= base_url('admin/ordner'); ?>" class="sub-link <?= url_is('admin/ordner') ? 'active' : '' ?> px-4">
                        <i class="fa-solid fa-folder-plus me-1"></i> <span>Ordner</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= base_url('admin/drpp'); ?>" class="sub-link <?= url_is('admin/drpp') ? 'active' : '' ?> px-4">
                        <i class="fa-solid fa-money-check me-1"></i> <span>DRPP</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= base_url('admin/sd'); ?>" class="sub-link <?= url_is('admin/sd') ? 'active' : '' ?> px-4">
                        <i class="fa-solid fa-circle-dollar-to-slot me-1"></i><span>Sumber Dana</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= base_url('admin/ppk'); ?>" class="sub-link <?= url_is('admin/ppk') ? 'active' : '' ?> px-4">
                        <i class="fa-solid fa-building-user me-1"></i><span>PPK</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= base_url('admin/pegawai'); ?>" class="sub-link <?= url_is('admin/pegawai') ? 'active' : '' ?> px-4">
                        <i class="fa-regular fa-id-card me-1"></i> <span>Pegawai</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= base_url('admin/kegiatan'); ?>" class="sub-link <?= url_is('admin/kegiatan') ? 'active' : '' ?> px-4">
                        <i class="fa-solid fa-truck-pickup me-1"></i> <span>Kegiatan</span>
                    </a>
                </li>
            </ul>

            <hr class="divider mt-auto mb-3">
            <div class="dropdown px-1 pb-1">
                <a href="#" class="d-flex align-items-center justify-content-center text-decoration-none text-dark dropdown-toggle"
                    id="dropdownUser1" data-bs-toggle="dropdown" aria-expanded="false">
                    <img src="/img/ava.jpg" alt="user" width="32" height="32" class="rounded-circle me-3">
                    <span class="d-none d-sm-inline fw-bold">Sucipto</span>
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 mt-2">
                    <li>
                        <a class="dropdown-item py-2 px-3 d-flex align-items-center" href="#">
                            <i class="fas fa-user-edit me-3 text-primary"></i> Edit Profil
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item py-2 px-3 d-flex align-items-center" href="#">
                            <i class="fas fa-cog me-3 text-secondary"></i> Pengaturan
                        </a>
                    </li>
                    <li>
                        <hr class="dropdown-divider my-1">
                    </li>
                    <li>
                        <a class="dropdown-item py-1 px-3 text-danger fw-semibold d-flex align-items-center" href="/">
                            <i class="fas fa-sign-out-alt me-3"></i> Keluar
                        </a>
                    </li>
                </ul>
            </div>
        </div>
        <!-- akhir sidebar -->