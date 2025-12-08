<?= $this->extend('admin/layout/template'); ?>

<?= $this->section('content'); ?>
<!-- MAIN CONTENT -->
<div class="main-content d-flex flex-column flex-grow-1 h-100">
    <div class="up container-fluid ">
        <div class="row">
            <h1 class="heading">PPK (Seksi)</h1>
            <p class="sub-heading">Kelola Data PPK</p>
            <div class="d-flex align-items-center mb-3 flex-wrap">
                <div class="me-4">
                    <img src="<?= base_url('img/folder.svg') ?>" alt="Folder" class="img-fluid folder-img">
                </div>
                <div>
                    <div class="fw-bold fs-4">2025</div>
                    <div class="small"><strong>No. SPJ : </strong>[1 - 53]</div>
                    <div class="small">Total<strong> 26 </strong> arsip tersedia</div>
                </div>
            </div>
            <div class="d-flex flex-wrap gap-3 mb-4">
                <button class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#filterModal">
                    <i class="fas fa-filter"></i> Filter
                </button>
                <button type="button" class="btn btn-secondary" id="openAddForm">
                    <i class="fas fa-plus"></i> Tambah Data
                </button>
            </div>

            <!-- TABEL DATA PPK -->
            <div class="table-container-wrapper flex-fill d-flex flex-column">
                <div class="table-responsive table-scroll-container flex-fill">
                    <table class="table table-sm table-hover table-fixed mb-0" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th scope="col" class="col-one">No.</th>
                                <th scope="col" class="col-one">Kode PPK</th>
                                <th scope="col" class="col-two">Keterangan</th>
                                <th scope="col" class="col-six">Action</th>
                            </tr>
                        </thead>
                        <tbody id="tableBody">
                            <?php $no = 1; ?>
                            <?php foreach ($ppk as $p): ?>
                                <tr>
                                    <th scope="row" class="col-one"><?= $no++; ?>.</th>
                                    <td class="col-one"><?= $p['kd_ppk'] ?></td>
                                    <td class="col-two"><?= $p['keterangan'] ?></td>
                                    <td class="col-six">
                                        <a href="<?= base_url('admin/ppk/edit/' . $p['id']); ?>" class="btn btn-warning btn-sm" title="Edit">
                                            Edit
                                        </a>
                                        <a href="<?= base_url('admin/ppk/delete/' . $p['id']); ?>" class="btn btn-danger btn-sm" title="Hapus" onclick="return confirm('Yakin ingin menghapus data ini?')">
                                            Hapus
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
<?= $this->endSection(); ?>