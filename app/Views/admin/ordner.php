<?= $this->extend('admin/layout/template'); ?>

<?= $this->section('content'); ?>
<!-- MAIN CONTENT -->
<div class="main-content d-flex flex-column flex-grow-1 h-100">
    <div class="up container-fluid">
        <h1 class="heading">Ordner</h1>
        <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap">
            <p class="sub-heading">Kelola Data Ordner (UP/TUP)</p>
            <button type="button" class="btn btn-dark btn-sm">
                <i class="fas fa-plus"></i> Tambah Data Ordner
            </button>
        </div>

        <!-- TABEL DATA KEGIATAN -->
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
                                <a href="<?= base_url('admin/ordner/edit/' . $o['id']); ?>" class="btn btn-warning btn-sm" title="Edit">
                                    Edit
                                </a>
                                <a href="<?= base_url('admin/ordner/delete/' . $o['id']); ?>" class="btn btn-danger btn-sm" title="Hapus" onclick="return confirm('Yakin ingin menghapus data ini?')">
                                    Hapus
                                </a>
                            </td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
            <!-- PAGINATION -->
            <div class="pagination-modern">
                <?= $pager->links('ordner', 'modern_pagination') ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>