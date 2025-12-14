<?= $this->extend('admin/layout/template'); ?>

<?= $this->section('content'); ?>
<!-- MAIN CONTENT -->
<div class="main-content d-flex flex-column flex-grow-1 h-100">
    <div class="up container-fluid ">
        <h1 class="heading">UP/TUP</h1>
        <p class="sub-heading">Kelola Data Arsip UP/TUP</p>
        <div class="d-flex align-items-center mb-2 flex-wrap">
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
            <button class="btn btn-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#filterModal">
                <i class="fas fa-filter"></i> Filter
            </button>
            <button type="button" class="btn btn-dark btn-sm" data-bs-toggle="modal" data-bs-target="#upTupModal" onclick="setTambahMode()">
                <i class="fas fa-plus"></i> Tambah Data SPJ
            </button>
        </div>

        <!-- NOTIFIKASI SUKSES -->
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
                            <button type="button" class="btn btn-outline-danger btn-sm" id="clearAllFilters">
                                <i class="fa-regular fa-trash-can me-1"></i> Hapus filter
                            </button>
                            <div class="d-flex gap-2">
                                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                                <button type="button" class="btn btn-success btn-sm" id="applyFilterKegiatan" data-bs-dismiss="modal">
                                    Terapkan Filter
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- TABEL DATA UP/TUP -->
        <div class="card w-100 p-0">
            <div class="table-responsive table-scroll-container flex-fill">
                <table class="table table-sm table-hover table-arsip mb-0" id="dataTable" cellspacing="0">
                    <thead>
                        <tr>
                            <th scope="col" class="col-a1">No.</th>
                            <th scope="col" class="col-a1">SD</th>
                            <th scope="col" class="col-a1">PPK</th>
                            <th scope="col" class="col-a1">Nomor DRPP</th>
                            <th scope="col" class="col-a1">Bln Rea</th>
                            <th scope="col" class="col-a1">Cara Bayar</th>
                            <th scope="col" class="col-a1">No. Bukti</th>
                            <th scope="col" class="col-a2">Tanggal</th>
                            <th scope="col" class="col-a2">Akun</th>
                            <th scope="col" class="col-a3">Penerima</th>
                            <th scope="col" class="col-a3">Kegiatan</th>
                            <th scope="col" class="col-a4">Uraian</th>
                            <th scope="col" class="col-a5">Jumlah</th>
                            <th scope="col" class="col-a6">Action</th>
                        </tr>
                    </thead>
                    <tbody id="tableBody">
                        <?php
                        $perPage = 5;
                        $page = $pager->getCurrentPage('up_tup');
                        $no = ($page - 1) * $perPage + 1;
                        ?>
                        <?php foreach ($uptup as $u): ?>
                            <tr>
                                <th scope="row" class="col-a1"><?= $no++; ?>.</th>
                                <td class="col-a1"><?= $u['kd_sd'] ?></td>
                                <td class="col-a1"><?= $u['kd_ppk'] ?></td>
                                <td class="col-a1"><?= $u['no_drpp'] ?></td>
                                <td class="col-a1"><?= $u['bln_realisasi'] ?></td>
                                <td class="col-a1"><?= $u['cara_bayar'] ?></td>
                                <td class="col-a1"><?= $u['no_spj'] ?></td>
                                <td class="col-a2"><?= $u['tgl_spj'] ?></td>
                                <td class="col-a2"><?= $u['akun'] ?></td>
                                <td class="col-a3"><?= $u['penerima'] ?></td>
                                <td class="col-a3"><?= $u['kegiatan'] ?></td>
                                <td class="col-a4"><?= $u['uraian'] ?></td>
                                <td class="col-a5">
                                    Rp <?= number_format($u['jumlah'] ?? 0, 0, ',', '.') ?>
                                </td>
                                <td class="col-a6">
                                    <?php if (!empty($u['file_path'])): ?>
                                        <a href="<?= base_url($u['file_path']) ?>" class="btn btn-info btn-sm" target="_blank" title="Download">
                                            <i class="fas fa-download"></i>
                                        </a>
                                    <?php else: ?>
                                        <button class="btn btn-secondary btn-sm" disabled title="File tidak tersedia">
                                            <i class="fas fa-download"></i>
                                        </button>
                                    <?php endif; ?>
                                    <button type="button" class="btn btn-warning btn-sm" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#upTupModal" 
                                        onclick="setEditMode(<?= $u['id'] ?>)"
                                        title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button type="button" class="btn btn-danger btn-sm" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#deleteConfirmModal"
                                        onclick="setDeleteLink('<?= base_url('admin/up_tup/delete/' . $u['id']) ?>')"
                                        title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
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
            <!-- PAGINATION -->
            <div class="pagination-modern">
                <?= $pager->links('up_tup', 'modern_pagination') ?>
            </div>
        </div>
    </div>
</div>

<!-- MODAL TAMBAH & EDIT -->
<div class="modal fade" id="upTupModal" tabindex="-1" aria-labelledby="upTupModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content rounded-4 shadow-lg border-0">
            <div class="modal-header" style="background: linear-gradient(90deg, #28514f 0%, #52695eff 100%); color: white;">
                <h5 class="modal-title fw-bold" id="upTupModalLabel">
                    <i class="fas fa-plus-circle me-2" id="modalIcon"></i>
                    <span id="modalTitle">Tambah Data UP/TUP</span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="formUpTup" action="<?= base_url('admin/up_tup/store') ?>" method="POST" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <input type="hidden" id="upTupId" name="id" value="">
                <div class="modal-body py-4">
                    <div class="row">
                        <!-- Sumber Dana -->
                        <div class="col-md-4 mb-3">
                            <label for="id_sd" class="form-label fw-bold text-dark m-1">
                                Sumber Dana <span class="text-danger">*</span>
                            </label>
                            <select class="form-select form-select-md" id="id_sd" name="id_sd" required>
                                <option value="">-- Pilih Sumber Dana --</option>
                                <?php foreach ($sumberDanas as $sd): ?>
                                    <option value="<?= $sd['id'] ?>"><?= $sd['kd_sd'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Kode PPK -->
                        <div class="col-md-4 mb-3">
                            <label for="id_ppk" class="form-label fw-bold text-dark m-1">
                                Kode PPK <span class="text-danger">*</span>
                            </label>
                            <select class="form-select form-select-md" id="id_ppk" name="id_ppk" required>
                                <option value="">-- Pilih Kode PPK --</option>
                                <?php foreach ($ppks as $ppk): ?>
                                    <option value="<?= $ppk['id'] ?>"><?= $ppk['kd_ppk'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Nomor DRPP -->
                        <div class="col-md-4 mb-3">
                            <label for="id_drpp" class="form-label fw-bold text-dark m-1">
                                Nomor DRPP <span class="text-danger">*</span>
                            </label>
                            <select class="form-select form-select-md" id="id_drpp" name="id_drpp" required>
                                <option value="">-- Pilih Nomor DRPP --</option>
                                <?php foreach ($drpps as $drpp): ?>
                                    <option value="<?= $drpp['id'] ?>"><?= $drpp['no_drpp'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Kegiatan -->
                        <div class="col-md-4 mb-3">
                            <label for="id_kegiatan" class="form-label fw-bold text-dark m-1">
                                Kegiatan <span class="text-danger">*</span>
                            </label>
                            <select class="form-select form-select-md" id="id_kegiatan" name="id_kegiatan" required>
                                <option value="">-- Pilih Kegiatan --</option>
                                <?php foreach ($kegiatans as $k): ?>
                                    <option value="<?= $k['id'] ?>"><?= $k['kegiatan'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Bulan Realisasi -->
                        <div class="col-md-4 mb-3">
                            <label for="bln_realisasi" class="form-label fw-bold text-dark m-1">
                                Bulan Realisasi <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control form-control-md" id="bln_realisasi" name="bln_realisasi" 
                                placeholder="Contoh: Januari" required>
                        </div>

                        <!-- Cara Bayar -->
                        <div class="col-md-4 mb-3">
                            <label for="cara_bayar" class="form-label fw-bold text-dark m-1">
                                Cara Bayar <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control form-control-md" id="cara_bayar" name="cara_bayar" 
                                placeholder="Contoh: GU" required>
                        </div>

                        <!-- Nomor SPJ -->
                        <div class="col-md-4 mb-3">
                            <label for="no_spj" class="form-label fw-bold text-dark m-1">
                                Nomor SPJ <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control form-control-md" id="no_spj" name="no_spj" 
                                placeholder="Contoh: 1, 10, 100" required>
                        </div>

                        <!-- Tanggal SPJ -->
                        <div class="col-md-4 mb-3">
                            <label for="tgl_spj" class="form-label fw-bold text-dark m-1">
                                Tanggal SPJ <span class="text-danger">*</span>
                            </label>
                            <input type="date" class="form-control form-control-md" id="tgl_spj" name="tgl_spj" required>
                        </div>

                        <!-- Akun -->
                        <div class="col-md-4 mb-3">
                            <label for="akun" class="form-label fw-bold text-dark m-1">
                                Akun <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control form-control-md" id="akun" name="akun" 
                                placeholder="Contoh: 522113" required>
                        </div>

                        <!-- Penerima -->
                        <div class="col-md-4 mb-3">
                            <label for="penerima" class="form-label fw-bold text-dark m-1">
                                Penerima <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control form-control-md" id="penerima" name="penerima" 
                                placeholder="Nama Penerima" required>
                        </div>

                        <!-- Uraian -->
                        <div class="col-md-4 mb-3">
                            <label for="uraian" class="form-label fw-bold text-dark m-1">
                                Uraian <span class="text-danger">*</span>
                            </label>
                            <textarea class="form-control form-control-md" id="uraian" name="uraian" rows="3" 
                                placeholder="Uraian kegiatan..." required></textarea>
                        </div>

                        <!-- Jumlah -->
                        <div class="col-md-4 mb-3">
                            <label for="inputRupiah" class="form-label fw-bold text-dark m-1">
                                Jumlah <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control form-control-md" id="inputRupiah" name="jumlah" 
                                placeholder="Rp 0" required>
                            <small class="text-muted m-1">Format: Rp 100.000</small>
                        </div>

                        <!-- File Upload -->
                        <div class="col-md-4 mb-3">
                            <label for="file_path" class="form-label fw-bold text-dark m-1">
                                Upload File PDF <span class="text-danger" id="fileRequired">*</span>
                            </label>
                            <input type="file" class="form-control form-control-md" id="file_path" name="file_path" accept=".pdf">
                            <small class="text-muted m-1">Maksimal 100 MB, format PDF</small>
                            <div id="currentFile" class="mt-2" style="display: none;">
                                <small class="text-info m-1">
                                    <i class="fas fa-file-pdf"></i> File saat ini: <span id="currentFileName"></span>
                                </small>
                            </div>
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
                <p class="mb-0 fw-medium">Yakin ingin menghapus data UP/TUP ini?</p>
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
    // SET MODE TAMBAH
    function setTambahMode() {
        document.getElementById('modalTitle').textContent = 'Tambah Data UP/TUP';
        document.getElementById('modalIcon').className = 'fas fa-plus-circle me-2';
        document.getElementById('formUpTup').action = '<?= base_url('admin/up_tup/store') ?>';
        document.getElementById('upTupId').value = '';
        
        // Reset form
        document.getElementById('id_sd').value = '';
        document.getElementById('id_ppk').value = '';
        document.getElementById('id_drpp').value = '';
        document.getElementById('id_kegiatan').value = '';
        document.getElementById('bln_realisasi').value = '';
        document.getElementById('cara_bayar').value = '';
        document.getElementById('no_spj').value = '';
        document.getElementById('tgl_spj').value = '';
        document.getElementById('akun').value = '';
        document.getElementById('penerima').value = '';
        document.getElementById('uraian').value = '';
        document.getElementById('inputRupiah').value = '';
        document.getElementById('file_path').value = '';
        
        // File required untuk tambah
        document.getElementById('fileRequired').style.display = 'inline';
        document.getElementById('file_path').required = true;
        document.getElementById('currentFile').style.display = 'none';
    }

    // SET MODE EDIT
    function setEditMode(id) {
        document.getElementById('modalTitle').textContent = 'Edit Data UP/TUP';
        document.getElementById('modalIcon').className = 'fas fa-edit me-2';
        document.getElementById('formUpTup').action = '<?= base_url('admin/up_tup/update/') ?>' + id;
        document.getElementById('upTupId').value = id;
        
        // File optional untuk edit
        document.getElementById('fileRequired').style.display = 'none';
        document.getElementById('file_path').required = false;
        
        // Fetch data
        fetch(`<?= base_url('admin/up_tup/getEdit/') ?>${id}`)
            .then(response => response.json())
            .then(data => {
                if (data.error) {
                    alert('Data tidak ditemukan!');
                    return;
                }
                
                // Populate form
                document.getElementById('id_sd').value = data.id_sd;
                document.getElementById('id_ppk').value = data.id_ppk;
                document.getElementById('id_drpp').value = data.id_drpp;
                document.getElementById('id_kegiatan').value = data.id_kegiatan;
                document.getElementById('bln_realisasi').value = data.bln_realisasi;
                document.getElementById('cara_bayar').value = data.cara_bayar;
                document.getElementById('no_spj').value = data.no_spj;
                document.getElementById('tgl_spj').value = data.tgl_spj;
                document.getElementById('akun').value = data.akun;
                document.getElementById('penerima').value = data.penerima;
                document.getElementById('uraian').value = data.uraian;
                
                // Format jumlah to Rupiah
                const jumlah = parseInt(data.jumlah);
                document.getElementById('inputRupiah').value = formatRupiah(jumlah.toString(), 'Rp ');
                
                // Show current file
                if (data.file_path) {
                    const fileName = data.file_path.split('/').pop();
                    document.getElementById('currentFileName').textContent = fileName;
                    document.getElementById('currentFile').style.display = 'block';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat mengambil data!');
            });
    }

    // SET DELETE LINK
    function setDeleteLink(url) {
        document.getElementById('confirmDeleteBtn').href = url;
    }

    // FORMAT RUPIAH
    function formatRupiah(angka, prefix = "Rp ") {
        let number_string = angka.replace(/[^,\d]/g, "").toString(),
            split = number_string.split(","),
            sisa = split[0].length % 3,
            rupiah = split[0].substr(0, sisa),
            ribuan = split[0].substr(sisa).match(/\d{3}/gi);

        if (ribuan) {
            let separator = sisa ? "." : "";
            rupiah += separator + ribuan.join(".");
        }
        rupiah = split[1] !== undefined ? rupiah + "," + split[1] : rupiah;
        return prefix + rupiah;
    }

    // Rupiah input handler
    document.getElementById('inputRupiah')?.addEventListener('keyup', function () {
        this.value = formatRupiah(this.value, 'Rp ');
    });

    // Form submit handler - remove Rupiah format
    document.getElementById('formUpTup')?.addEventListener('submit', function (e) {
        const input = document.getElementById('inputRupiah');
        if (input) {
            // Remove all non-numeric characters
            input.value = input.value.replace(/\D/g, '');
        }
    });

    // FILTER STATE
    let filterCriteria = {
        tahun: '',
        sd: new Set(),
        ppk: new Set(),
        kegiatan: ''
    };

    // Badge tombol Filter
    function updateFilterButton() {
        const total = (filterCriteria.tahun ? 1 : 0) + filterCriteria.sd.size + filterCriteria.ppk.size + (filterCriteria.kegiatan ? 1 : 0);
        const btn = document.querySelector('[data-bs-target="#filterModal"]');
        if (total === 0) {
            btn.innerHTML = `<i class="fas fa-filter"></i> Filter`;
        } else {
            btn.innerHTML = `<i class="fas fa-filter"></i> Filter <span class="badge bg-light text-dark ms-2">${total}</span>`;
        }
    }

    // TAHUN
    document.getElementById('filterTahun')?.addEventListener('change', function () {
        filterCriteria.tahun = this.value;
        updateFilterButton();
    });

    // SD & PPK
    document.querySelectorAll('.sd-btn, .ppk-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            const val = btn.dataset.value;
            const isSD = btn.classList.contains('sd-btn');
            const set = isSD ? filterCriteria.sd : filterCriteria.ppk;

            if (set.has(val)) {
                set.delete(val);
                btn.classList.remove('active');
                btn.innerHTML = `<i class="fa-solid fa-plus me-1"></i> ${val}`;
            } else {
                set.add(val);
                btn.classList.add('active');
                btn.innerHTML = `<i class="fa-solid fa-check me-1"></i> ${val}`;
            }
            updateFilterButton();
        });
    });

    // KEGIATAN
    document.getElementById('filterKegiatan')?.addEventListener('change', function () {
        filterCriteria.kegiatan = this.value;
        updateFilterButton();
    });

    // HAPUS FILTER
    document.getElementById('clearAllFilters')?.addEventListener('click', () => {
        filterCriteria = { tahun: '', sd: new Set(), ppk: new Set(), kegiatan: '' };

        document.getElementById('filterTahun').value = '';
        document.getElementById('filterKegiatan').value = '';
        document.querySelectorAll('.pill-btn-modern').forEach(b => {
            b.classList.remove('active');
            const val = b.dataset.value;
            b.innerHTML = `<i class="fa-solid fa-plus me-1"></i> ${val}`;
        });

        updateFilterButton();
        renderTable();
    });

    // TERAPKAN FILTER
    document.getElementById('applyFilterKegiatan')?.addEventListener('click', renderTable);

    // RENDER TABEL + FILTERING
    function renderTable() {
        const query = document.getElementById('tableSearch')?.value.toLowerCase().trim() || '';
        let visible = 0;

        document.querySelectorAll('#tableBody tr:not(#noDataRow)').forEach(row => {
            const cells = row.cells;
            const sd = cells[1].textContent.trim();
            const ppk = cells[2].textContent.trim();
            const tglSpj = cells[7].textContent.trim();
            const tahun = tglSpj ? new Date(tglSpj).getFullYear() : '';
            const kegiatan = cells[10].textContent.trim();
            const text = row.textContent.toLowerCase();

            const matchSearch = text.includes(query);
            const matchTahun = !filterCriteria.tahun || tahun == filterCriteria.tahun;
            const matchSD = filterCriteria.sd.size === 0 || [...filterCriteria.sd].includes(sd);
            const matchPPK = filterCriteria.ppk.size === 0 || [...filterCriteria.ppk].includes(ppk);
            const matchKegiatan = !filterCriteria.kegiatan || kegiatan === filterCriteria.kegiatan;

            if (matchSearch && matchTahun && matchSD && matchPPK && matchKegiatan) {
                row.style.display = '';
                visible++;
            } else {
                row.style.display = 'none';
            }
        });

        const adaFilter = filterCriteria.tahun || filterCriteria.sd.size > 0 || filterCriteria.ppk.size > 0 || filterCriteria.kegiatan;
        const noData = visible === 0 && (query !== '' || adaFilter);

        document.getElementById('noDataRow').classList.toggle('d-none', !noData);
        document.getElementById('searchInfo').textContent = noData ? 'Tidak ditemukan' : `Total: ${visible} SPJ`;
    }

    // TABLE SEARCH
    document.getElementById('tableSearch')?.addEventListener('keyup', renderTable);

    // Initialize
    updateFilterButton();
    renderTable();
</script>

<?= $this->endSection(); ?>