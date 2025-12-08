<?= $this->extend('admin/layout/template'); ?>

<?= $this->section('content'); ?>
<!-- MAIN CONTENT -->
<div class="main-content d-flex flex-column flex-grow-1 h-100">
    <div class="up container-fluid ">
        <div class="row">
            <h1 class="heading">UP/TUP</h1>
            <p class="sub-heading">Kelola Data Arsip UP/TUP</p>
            <div class="d-flex align-items-center mb-3 flex-wrap">
                <div class="me-4">
                    <img src="<?= base_url('img/folder.svg') ?>" alt="Folder" class="img-fluid folder-img">
                </div>
                <div>
                    <div class="fw-bold fs-4">2025</div>
                    <div class="small"><strong>No. DRPP : </strong> [1 - 2] </div>
                    <div class="small"><strong>No. SPJ : </strong>[1 - 53]</div>
                    <div class="small">Total<strong> 26 </strong> arsip tersedia</div>
                </div>
            </div>
            <div class="d-flex flex-wrap gap-3 mb-4">
                <div class="position-relative flex-grow-1" style="max-width: 280px;">
                    <input type="text" id="tableSearch" class="form-control form-control-lg ps-5"
                        placeholder="Cari SPJ" autocomplete="off">
                    <i class="fas fa-search position-absolute ms-3 top-50 translate-middle-y text-muted"></i>
                    <small class="text-muted position-absolute end-0 top-50 translate-middle-y pe-3"
                        id="searchInfo">Tersedia: <?= count($uptup) ?> SPJ</small>
                </div>
                <button class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#filterModal">
                    <i class="fas fa-filter"></i> Filter
                </button>
                <button type="button" class="btn btn-dark" id="openAddForm">
                    <i class="fas fa-plus"></i> Tambah Data SPJ
                </button>
            </div>

            <!-- FILTER MODAL -->
            <div class="modal fade" id="filterModal" tabindex="-1" aria-labelledby="filterModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content rounded-4 shadow-lg border-0">
                        <div class="modal-header" style="background: linear-gradient(90deg, #28514f 0%, #52695eff 100%); color: white;">
                            <h5 class="modal-title fw-bold" id="filterModalLabel">Filter Berdasarkan</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body py-4">
                            <!-- TAHUN -->
                            <div class="mb-4">
                                <label class="form-label fw-bold text-dark">Tahun:</label>
                                <select class="form-select form-select-lg shadow-sm" id="filterTahun" style="height: 56px;">
                                    <option value="">-- Pilih Tahun --</option>
                                    <?php
                                    $currentYear = date('Y');
                                    $startYear = 2024;
                                    $availableYears = array_column($tahuns, 'tahun');
                                    $allYears = range($startYear, $currentYear);
                                    rsort($allYears);
                                    foreach ($allYears as $year):
                                    ?>
                                        <option value="<?= $year ?>"><?= $year ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <!-- SUMBER DANA -->
                            <div class="mb-4">
                                <label class="form-label fw-bold text-dark">Sumber Dana:</label>
                                <div class="d-flex flex-wrap gap-2">
                                    <?php foreach ($sumberDanas as $sd): ?>
                                        <button type="button" class="pill-btn-modern sd-btn" data-value="<?= $sd['kd_sd'] ?>">
                                            <i class="fa-solid fa-plus me-1"></i> <?= $sd['kd_sd'] ?>
                                        </button>
                                    <?php endforeach; ?>
                                </div>
                            </div>

                            <!-- PPK (Seksi) -->
                            <div class="mb-4">
                                <label class="form-label fw-bold text-dark">PPK (Seksi):</label>
                                <div class="d-flex flex-wrap gap-2">
                                    <?php foreach ($ppksFilter as $p): ?>
                                        <button type="button" class="pill-btn-modern ppk-btn" data-value="<?= $p['kd_ppk'] ?>">
                                            <i class="fa-solid fa-plus me-1"></i> <?= $p['kd_ppk'] ?>
                                        </button>
                                    <?php endforeach; ?>
                                </div>
                            </div>

                            <!-- KEGIATAN -->
                            <div class="mb-4">
                                <label class="form-label fw-bold text-dark">Kegiatan:</label>
                                <select class="form-select form-select-lg shadow-sm" id="filterKegiatan" style="height: 56px;">
                                    <option value="">-- Pilih Kegiatan --</option>
                                    <?php foreach ($kegiatans as $k): ?>
                                        <option value="<?= htmlspecialchars($k['kegiatan']) ?>"><?= htmlspecialchars($k['kegiatan']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <!-- Footer Modal -->
                        <div class="modal-footer border-0 pt-3">
                            <div class="d-flex justify-content-between w-100">
                                <button type="button" class="btn btn-outline-danger" id="clearAllFilters">
                                    <i class="fa-regular fa-trash-can me-1"></i> Hapus filter
                                </button>
                                <div class="d-flex gap-2">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                    <button type="button" class="btn btn-success" id="applyFilterKegiatan" data-bs-dismiss="modal">
                                        Terapkan Filter
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TABEL DATA UP/TUP -->
            <div class="table-container-wrapper flex-fill d-flex flex-column">
                <div class="table-responsive table-scroll-container flex-fill">
                    <table class="table table-sm table-hover table-fixed mb-0" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th scope="col" class="col-one">No.</th>
                                <th scope="col" class="col-one">SD</th>
                                <th scope="col" class="col-one">PPK</th>
                                <th scope="col" class="col-one">No. DRPP</th>
                                <th scope="col" class="col-one">Bln Rea</th>
                                <th scope="col" class="col-one">Cara Bayar</th>
                                <th scope="col" class="col-one">No. Bukti</th>
                                <th scope="col" class="col-two">Tanggal</th>
                                <th scope="col" class="col-two">Akun</th>
                                <th scope="col" class="col-three">Penerima</th>
                                <th scope="col" class="col-three">Kegiatan</th>
                                <th scope="col" class="col-four">Uraian</th>
                                <th scope="col" class="col-five">Jumlah</th>
                                <th scope="col" class="col-six">Action</th>
                            </tr>
                        </thead>
                        <tbody id="tableBody">
                            <?php $no = 1; ?>
                            <?php foreach ($uptup as $u): ?>
                                <tr>
                                    <th scope="row" class="col-one"><?= $no++; ?>.</th>
                                    <td class="col-one"><?= $u['kd_sd'] ?></td>
                                    <td class="col-one"><?= $u['kd_ppk'] ?></td>
                                    <td class="col-one"><?= $u['no_drpp'] ?></td>
                                    <td class="col-one"><?= $u['bln_realisasi'] ?></td>
                                    <td class="col-one"><?= $u['cara_bayar'] ?></td>
                                    <td class="col-one"><?= $u['no_spj'] ?></td>
                                    <td class="col-two"><?= $u['tgl_spj'] ?></td>
                                    <td class="col-two"><?= $u['akun'] ?></td>
                                    <td class="col-three"><?= $u['penerima'] ?></td>
                                    <td class="col-three"><?= $u['kegiatan'] ?></td>
                                    <td class="col-four"><?= $u['uraian'] ?></td>
                                    <td class="col-five">
                                        Rp <?= number_format($u['jumlah'] ?? 0, 0, ',', '.') ?>
                                    </td>
                                    <td class="col-six">
                                        <a href="<?= base_url('/' . $u['file_path']) ?>" class="btn btn-info btn-sm" target="_blank">
                                            <i class="fas fa-download"></i>
                                        </a>
                                        <a href="<?= base_url('admin/up_tup/edit/' . $u['id']); ?>" class="btn btn-warning btn-sm" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="<?= base_url('admin/up_tup/delete/' . $u['id']); ?>" class="btn btn-danger btn-sm" title="Hapus" onclick="return confirm('Yakin ingin menghapus data ini?')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach ?>
                        </tbody>
                        <!-- BARIS KOSONG UNTUK "TIDAK DITEMUKAN" -->
                        <tr id="noDataRow" class="d-none">
                            <td colspan="14" class="py-5">
                                <div class="text-center py-5 text-muted">
                                    <i class="fas fa-search fa-4x mb-3"></i>
                                    <h4>Data Tidak Ditemukan</h4>
                                    <p>Coba gunakan kata kunci lain atau hapus filter</p>
                                </div>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- NOTIFIKASI SUKSES -->
<?php if (session()->has('success')): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <i class="fas fa-check-circle"></i> <?= session('success') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<!-- NOTIFIKASI ERROR VALIDASI -->
<?php if (session()->has('errors')): ?>
    <div class="alert alert-danger alert-dismissible fade show">
        <i class="fas fa-exclamation-triangle"></i>
        <ul class="mb-0">
            <?php foreach (session('errors') as $error): ?>
                <li><?= esc($error) ?></li>
            <?php endforeach; ?>
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>
<!-- FORM TAMBAH DATA SPJ -->
<div class="form-overlay" id="addFormOverlay">
    <div class="form-card">
        <div class="form-header">
            <h3><i class="fas fa-plus-circle me-2"></i>Tambah Data UP/TUP</h3>
            <button type="button" class="close-form" id="closeForm">&times;</button>
        </div>
        <div class="form-body">
            <form action="<?= base_url('admin/up_tup/store') ?>" method="POST" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <div class="form-grid">
                    <div class="form-group">
                        <label for="kd_sd">Sumber Daya</label>
                        <select id="kd_sd" name="kd_sd">
                            <option value="">--Pilih Kode PPK--</option>
                            <?php foreach ($sumberDaya as $sd): ?>
                                <option value="<?= $sd['kd_sd']; ?>"><?= $sd['kd_sd'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="kd_ppk">Kode PPK</label>
                        <select id="kd_ppk" name="kd_ppk">
                            <option value="">--Pilih Kode PPK--</option>
                            <?php foreach ($ppk as $p): ?>
                                <option value="<?= $p['kd_ppk'] ?>"><?= $p['kd_ppk'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="no_drpp">No. DRPP</label>
                        <input type="text" id="no_drpp" name="no_drpp">
                    </div>
                    <div class="form-group">
                        <label for="bln_rea">Bulan Realisasi</label>
                        <input type="text" id="bln_rea" name="bln_rea">
                    </div>
                    <div class="form-group">
                        <label for="cara_bayar">Cara Bayar</label>
                        <input type="text" id="cara_bayar" name="cara_bayar">
                    </div>
                    <div class="form-group">
                        <label for="no_spj">No. Bukti (SPJ)</label>
                        <input type="text" id="no_spj" name="no_spj">
                    </div>
                    <div class="form-group">
                        <label for="tgl_spj">Tanggal SPJ</label>
                        <input type="date" id="tgl_spj" name="tgl_spj">
                    </div>
                    <div class="form-group">
                        <label for="akun">Akun</label>
                        <input type="text" id="akun" name="akun">
                    </div>
                    <div class="form-group">
                        <label for="penerima">Penerima</label>
                        <input type="text" id="penerima" name="penerima">
                    </div>
                    <div class="form-group">
                        <label for="kegiatan">--Kegiatan--</label>
                        <select id="kegiatan" name="kegiatan">
                            <option value="">Pilih Kegiatan</option>
                            <?php foreach ($kegiatans as $k): ?>
                                <option value="<?= $k['kegiatan'] ?>"><?= $k['kegiatan'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="uraian">Uraian</label>
                        <textarea id="uraian" name="uraian" rows="3"></textarea>
                    </div>
                    <div class="form-group">
                        <label for="jumlah">Jumlah (Rp)</label>
                        <input type="number" id="jumlah" name="jumlah" min="0" value="<?= old('jumlah') ?>"
                            placeholder="Contoh: 1500000">
                    </div>
                    <div class="form-group">
                        <label for="file-path">Upload File Scan SPJ (PDF)</label>
                        <div class="file-upload">
                            <i class="fas fa-cloud-upload-alt fa-3x text-muted mb-2"></i>
                            <p class="text-muted">Klik untuk upload file PDF</p>
                            <input type="file" id="file_path" name="file_path" style="opacity:0;position:absolute;inset:0;cursor:pointer;">
                        </div>
                    </div>
                </div>
                <div class="mt-4 text-end">
                    <button type="button" class="btn btn-secondary me-2" id="closeFormBottom">Batal</button>
                    <button type="submit" class="btn btn-submit">
                        <i class="fas fa-save me-2"></i>Simpan Data SPJ
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>