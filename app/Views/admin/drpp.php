<?= $this->extend('admin/layout/template'); ?>

<?= $this->section('content'); ?>
<!-- MAIN CONTENT -->
<div class="main-content d-flex flex-column flex-grow-1 h-100">
    <div class="up container-fluid">
        <h1 class="heading">DRPP</h1>
        <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap">
            <p class="sub-heading">Kelola Data DRPP (UP/TUP)</p>
            <button type="button" class="btn btn-dark btn-sm">
                <i class="fas fa-plus"></i> Tambah Data DRPP
            </button>
        </div>

        <!-- TABEL DATA KEGIATAN -->
        <div class="card p-0">
            <table class="table table-hover table-setup m-0" id="dataTable" cellspacing="0">
                <thead>
                    <tr>
                        <th scope="col" class="col-s1">No.</th>
                        <th scope="col" class="col-s2">Nomor DRPP</th>
                        <th scope="col" class="col-s2">Jumlah Lampiran</th>
                        <th scope="col" class="col-s1">Action</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                    <?php
                    $perPage = 10;
                    $page = $pager->getCurrentPage('drpp');
                    $no = ($page - 1) * $perPage + 1;
                    ?>
                    <?php foreach ($drpp as $d): ?>
                        <tr>
                            <th scope="row" class="col-s1"><?= $no++; ?>.</th>
                            <td class="col-s2"><?= $d['no_drpp'] ?></td>
                            <td class="col-s2"><?= $d['jml_lampiran'] ?></td>
                            <td class="col-s1">
                                <a href="<?= base_url('admin/drpp/edit/' . $d['id']); ?>" class="btn btn-warning btn-sm" title="Edit">
                                    Edit
                                </a>
                                <a href="<?= base_url('admin/drpp/delete/' . $d['id']); ?>" class="btn btn-danger btn-sm" title="Hapus" onclick="return confirm('Yakin ingin menghapus data ini?')">
                                    Hapus
                                </a>
                            </td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
            <!-- PAGINATION -->
            <div class="pagination-modern">
                <?= $pager->links('drpp', 'modern_pagination') ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>