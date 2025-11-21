<?= $this->extend('admin/layout/template'); ?>

<?= $this->section('content'); ?>
<!-- MAIN CONTENT -->
<div class="col d-flex flex-column flex-grow-1 h-100">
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
                    <div class="small"><strong>No. Bukti : </strong>[1 - 53]</div>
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
                                        <a href="<?= base_url('admin/up_tup/detail/' . $u['file_path']); ?>" class="btn btn-info btn-sm" title="Download">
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
                        <label>Sumber Daya</label>
                        <select name="kd_sd" required>
                            <option value="">Pilih Kode PPK</option>
                            <option value="RM">RM</option>
                            <option value="PNP">PNP</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Kode PPK</label>
                        <select name="kd_ppk" required>
                            <option value="">Pilih Kode PPK</option>
                            <option value="PPK01">PPK01</option>
                            <option value="PPK02">PPK02</option>
                            <option value="PPK03">PPK03</option>
                            <option value="PPK04">PPK04</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>No. DRPP</label>
                        <input type="text" name="no_drpp" required>
                    </div>
                    <div class="form-group">
                        <label>Bulan Realisasi</label>
                        <input type="text" name="bln_rea" required>
                    </div>
                    <div class="form-group">
                        <label>Cara Bayar</label>
                        <input type="text" name="cara_bayar" required>
                    </div>
                    <div class="form-group">
                        <label>No. Bukti (SPJ)</label>
                        <input type="text" name="no_spj" required>
                    </div>
                    <div class="form-group">
                        <label>Tanggal SPJ</label>
                        <input type="date" name="tgl_spj" required>
                    </div>
                    <div class="form-group">
                        <label>Akun</label>
                        <input type="text" name="akun" required>
                    </div>
                    <div class="form-group">
                        <label>Penerima</label>
                        <input type="text" name="penerima" required>
                    </div>
                    <div class="form-group">
                        <label>Kegiatan</label>
                        <input type="text" name="kegiatan" required>
                    </div>
                    <div class="form-group">
                        <label>Uraian</label>
                        <textarea name="uraian" rows="3" required></textarea>
                    </div>
                    <div class="form-group">
                        <label>Jumlah (Rp)</label>
                        <input type="number" name="jumlah" required>
                    </div>
                    <div class="form-group">
                        <label>Upload File Scan SPJ (PDF)</label>
                        <div class="file-upload">
                            <i class="fas fa-cloud-upload-alt fa-3x text-muted mb-2"></i>
                            <p class="text-muted">Klik untuk upload file PDF</p>
                            <input type="file" name="file_spj" accept=".pdf" required style="opacity:0;position:absolute;inset:0;cursor:pointer;">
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