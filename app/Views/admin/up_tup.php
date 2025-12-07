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
                <div class="position-relative flex-grow-1" style="max-width: 300px;">
                    <input type="text" id="tableSearch" class="form-control form-control-lg ps-5"
                        placeholder="Cari SPJ..." autocomplete="off">
                    <i class="fas fa-search position-absolute ms-3 top-50 translate-middle-y text-muted"></i>
                    <small class="text-muted position-absolute end-0 top-50 translate-middle-y pe-3"
                        id="searchInfo">Tersedia: <?= count($uptup) ?> SPJ</small>
                </div>
                <button class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#filterModal">
                    <i class="fas fa-filter"></i> Filter
                </button>
                <button type="button" class="btn btn-secondary" id="openAddForm">
                    <i class="fas fa-plus"></i> Tambah Data SPJ
                </button>
            </div>
            <!-- GANTI MODAL INI (yang sekarang kosong atau isinya filter lain) -->
            <div class="modal fade" id="filterModal" tabindex="-1" aria-labelledby="filterModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-scrollable modal-lg">
                    <div class="modal-content rounded-4 shadow-lg">
                        <div class="modal-header bg-dark text-white">
                            <h5 class="modal-title" id="filterModalLabel">
                                <i class="fas fa-list-check me-2"></i>Filter Berdasarkan Kegiatan
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <!-- Check All -->
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="checkbox" id="checkAllKegiatan">
                                <label class="form-check-label fw-bold" for="checkAllKegiatan">
                                    Pilih Semua / Batal Pilih Semua
                                </label>
                            </div>
                            <hr>

                            <!-- Daftar Checkbox Kegiatan -->
                            <div class="row">
                                <?php foreach ($kegiatans as $k):
                                    $keg = htmlspecialchars($k['kegiatan']);
                                ?>
                                    <div class="col-md-6">
                                        <div class="form-check mb-2">
                                            <input class="form-check-input kegiatan-checkbox" type="checkbox"
                                                value="<?= $keg ?>" id="keg_<?= md5($keg) ?>">
                                            <label class="form-check-label" for="keg_<?= md5($keg) ?>">
                                                <?= $keg ?>
                                            </label>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="button" class="btn btn-success" id="applyFilterKegiatan" data-bs-dismiss="modal">
                                Terapkan Filter
                            </button>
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
                                <th scope="col">No.</th>
                                <th scope="col">SD</th>
                                <th scope="col">PPK</th>
                                <th scope="col">No. DRPP</th>
                                <th scope="col">Bln Rea</th>
                                <th scope="col">Cara Bayar</th>
                                <th scope="col">No. Bukti</th>
                                <th scope="col">Tanggal</th>
                                <th scope="col">Akun</th>
                                <th scope="col">Penerima</th>
                                <th scope="col">Kegiatan</th>
                                <th scope="col">Uraian</th>
                                <th scope="col">Jumlah</th>
                                <th scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody id="tableBody" class="text-center">
                            <?php $no = 1; ?>
                            <?php foreach ($uptup as $u): ?>
                                <tr>
                                    <th scope="row"><?= $no++; ?>.</th>
                                    <td><?= $u['kd_sd'] ?></td>
                                    <td><?= $u['kd_ppk'] ?></td>
                                    <td><?= $u['no_drpp'] ?></td>
                                    <td><?= $u['bln_realisasi'] ?></td>
                                    <td><?= $u['cara_bayar'] ?></td>
                                    <td><?= $u['no_spj'] ?></td>
                                    <td><?= $u['tgl_spj'] ?></td>
                                    <td><?= $u['akun'] ?></td>
                                    <td><?= $u['penerima'] ?></td>
                                    <td><?= $u['kegiatan'] ?></td>
                                    <td><?= $u['uraian'] ?></td>
                                    <td>
                                        Rp <?= number_format($u['jumlah'] ?? 0, 0, ',', '.') ?>
                                    </td>
                                    <td>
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