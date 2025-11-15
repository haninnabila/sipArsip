<?= $this->extend('admin/layout/template'); ?>

<?= $this->section('content'); ?>
<!-- Content -->
<div class="col d-flex flex-column">
    <!-- <h1 class="title">UP/TUP</h1> -->
    <p class="info">Kelola Data Arsip UP/TUP</p>
    <div class="table-responsive">
        <table class="table table-sm table-hover" id="dataTable" width="100%" cellspacing="0">
            <thead>
                <tr>
                    <th scope="col">No.</th>
                    <th scope="col">SD</th>
                    <th scope="col">PPK</th>
                    <th scope="col">No.DRPP</th>
                    <th scope="col">Bln Rea</th>
                    <th scope="col">Cara Bayar</th>
                    <th scope="col">No. Bukti</th>
                    <th scope="col">Tgl Bukti</th>
                    <th scope="col">Akun</th>
                    <th scope="col">Penerima</th>
                    <th scope="col">Kegiatan</th>
                    <th scope="col">Uraian</th>
                    <th scope="col">Jumlah</th>
                    <th scope="col">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($uptup as $u): ?>
                    <tr>
                        <th scope="row"><?$no++; ?></th>
                        <td><?= $u['id_sd'] ?></td>
                        <td><?= $u['id_ppk'] ?></td>
                        <td><?= $u['id_drpp'] ?></td>
                        <td><?= $u['bln_realisasi'] ?></td>
                        <td><?= $u['cara_bayar'] ?></td>
                        <td><?= $u['no_spj'] ?></td>
                        <td><?= $u['tgl_spj'] ?></td>
                        <td><?= $u['akun'] ?></td>
                        <td><?= $u['penerima'] ?></td>
                        <td><?= $u['id_kegiatan'] ?></td>
                        <td><?= $u['uraian'] ?></td>
                        <td><?= $u['jumlah'] ?></td>
                        <td>
                            <a href="<?= base_url('admin/up_tup/detail/' . $u['id']); ?>" class="btn btn-info btn-sm" title="Download">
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
<?= $this->endSection(); ?>