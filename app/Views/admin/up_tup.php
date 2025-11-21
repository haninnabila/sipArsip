<?= $this->extend('admin/layout/template'); ?>

<?= $this->section('content'); ?>
<!-- MAIN CONTENT -->
<div class="col d-flex flex-column flex-grow-1 h-100">
    <div class="up container-fluid d-flex flex-column flex-grow-1">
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
            <div class="d-flex flex-wrap gap-2 mb-4">
                <button class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#filterModal">
                    <i class="fas fa-filter"></i> Filter
                </button>
                <button type="button" class="btn btn-secondary" id="openAddForm">
                    <i class="fas fa-plus"></i> Tambah Data SPJ
                </button>
            </div>
            <!-- TABEL DATA UP/TUP -->
            <div class="table-container-wrapper flex-fill d-flex flex-column">
                <div class="table-responsive table-scroll-container flex-fill">
                    <table class="table table-sm table-hover table-fixed mb-0" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr class="table-active">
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
                        <tbody class="table-bordered">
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

<script>
    // JS FORM TAMBAH
    const openBtn = document.getElementById('openAddForm');
    const overlay = document.getElementById('addFormOverlay');
    const closeBtns = document.querySelectorAll('#closeForm, #closeFormBottom');

    openBtn.addEventListener('click', () => {
        overlay.classList.add('show');
        document.body.style.overflow = 'hidden';
    });

    closeBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            overlay.classList.remove('show');
            document.body.style.overflow = 'auto';
        });
    });

    // FORM MENUTUP SAAT KLIK DI LUAR FORM
    overlay.addEventListener('click', (e) => {
        if (e.target === overlay) {
            overlay.classList.remove('show');
            document.body.style.overflow = 'auto';
        }
    });

    // FORMAT JUMLAH RUPIAH
    function formatRupiah(angka, prefix = "Rp ") {
        let number_string = angka.replace(/[^,\d]/g, "").toString(),
            split = number_string.split(","),
            sisa = split[0].length % 3,
            rupiah = split[0].substr(0, sisa),
            ribuan = split[0].substr(sisa).match(/\d{3}/gi);

        if (ribuan) {
            separator = sisa ? "." : "";
            rupiah += separator + ribuan.join(".");
        }

        rupiah = split[1] != undefined ? rupiah + "," + split[1] : rupiah;
        return prefix + rupiah;
    }

    // FORMAT SAAT INPUT JUMLAH
    document.getElementById('inputRupiah')?.addEventListener('keyup', function(e) {
        this.value = formatRupiah(this.value);
    });

    // SUBMIT FORM MENGHAPUS FORMAT RUPIAH
    document.getElementById('formTambah')?.addEventListener('submit', function(e) {
        let input = document.getElementById('inputRupiah');
        if (input) {
            input.value = input.value.replace(/\D/g, ''); // cuma angka
        }
    });
</script>
<?= $this->endSection(); ?>