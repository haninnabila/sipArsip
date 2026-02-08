<?= $this->extend('admin/layout/template') ?>

<?= $this->section('content'); ?>
<!-- MAIN CONTENT -->
<div class="main-content d-flex flex-column flex-grow-1 h-100">
    <div class="up container-fluid">
        <h1 class="heading">Laporan</h1>
        <p class="sub-heading mb-4">Pilih Jenis Laporan yang Ingin Dicetak</p>

        <!-- CARD GRID LAPORAN -->
        <div class="row g-4">
            
            <!-- LAPORAN #1: REKAP UP/TUP -->
            <div class="col-md-6 col-lg-4">
                <div class="card h-100">
                    <div class="card-body text-center p-4">
                        <div class="mb-3">
                            <i class="fas fa-file-invoice fa-3x" style="color: #28514f;"></i>
                        </div>
                        <h5 class="fw-bold mb-2" style="color: #375b6b; font-size: 1.1rem;">
                            Laporan Rekapitulasi
                        </h5>
                        <p class="text-muted mb-3" style="font-size: 0.9rem;">
                            Arsip SPJ UP/TUP
                        </p>
                        <a href="<?= base_url('admin/report/rekap-up-tup') ?>" class="btn btn-sm w-100"
                           style="background: linear-gradient(90deg, #28514f 0%, #52695eff 100%); color: white; font-weight: 600;">
                            <i class="fas fa-print me-2"></i>Buat Laporan
                        </a>
                    </div>
                </div>
            </div>

            <!-- LAPORAN #2: REKAP LS BENDAHARA -->
            <div class="col-md-6 col-lg-4">
                <div class="card h-100">
                    <div class="card-body text-center p-4">
                        <div class="mb-3">
                            <i class="fas fa-file-invoice fa-3x" style="color: #28514f;"></i>
                        </div>
                        <h5 class="fw-bold mb-2" style="color: #375b6b; font-size: 1.1rem;">
                            Laporan Rekapitulasi
                        </h5>
                        <p class="text-muted mb-3" style="font-size: 0.9rem;">
                            Arsip SPJ LS Bendahara
                        </p>
                        <a href="<?= base_url('admin/report/rekap-ls') ?>" class="btn btn-sm w-100"
                           style="background: linear-gradient(90deg, #28514f 0%, #52695eff 100%); color: white; font-weight: 600;">
                            <i class="fas fa-print me-2"></i>Buat Laporan
                        </a>
                    </div>
                </div>
            </div>

            <!-- LAPORAN #3: REKAP KKP -->
            <div class="col-md-6 col-lg-4">
                <div class="card h-100">
                    <div class="card-body text-center p-4">
                        <div class="mb-3">
                            <i class="fas fa-file-invoice fa-3x" style="color: #28514f;"></i>
                        </div>
                        <h5 class="fw-bold mb-2" style="color: #375b6b; font-size: 1.1rem;">
                            Laporan Rekapitulasi
                        </h5>
                        <p class="text-muted mb-3" style="font-size: 0.9rem;">
                            Arsip SPJ KKP
                        </p>
                        <a href="<?= base_url('admin/report/rekap-kkp') ?>" class="btn btn-sm w-100"
                           style="background: linear-gradient(90deg, #28514f 0%, #52695eff 100%); color: white; font-weight: 600;">
                            <i class="fas fa-print me-2"></i>Buat Laporan
                        </a>
                    </div>
                </div>
            </div>

            <!-- LAPORAN #4: DRPP DAN LAMPIRAN -->
            <div class="col-md-6 col-lg-4">
                <div class="card h-100">
                    <div class="card-body text-center p-4">
                        <div class="mb-3">
                            <i class="fas fa-folder-open fa-3x" style="color: #28514f;"></i>
                        </div>
                        <h5 class="fw-bold mb-2" style="color: #375b6b; font-size: 1.1rem;">
                            Laporan DRPP & Lampiran SPJ
                        </h5>
                        <p class="text-muted mb-3" style="font-size: 0.9rem;">
                            Arsip DRPP UP/TUP
                        </p>
                        <a href="<?= base_url('admin/report/drpp-lampiran') ?>" class="btn btn-sm w-100"
                            style="background: linear-gradient(90deg, #28514f 0%, #52695eff 100%); color: white; font-weight: 600;">
                            <i class="fas fa-print me-2"></i>Buat Laporan
                        </a>
                    </div>
                </div>
            </div>

            <!-- LAPORAN #5: ACTIVITY LOG -->
            <div class="col-md-6 col-lg-4">
                <div class="card h-100">
                    <div class="card-body text-center p-4">
                        <div class="mb-3">
                            <i class="fas fa-history fa-3x" style="color: #28514f;"></i>
                        </div>
                        <h5 class="fw-bold mb-2" style="color: #375b6b; font-size: 1.1rem;">
                            Laporan Aktivitas
                        </h5>
                        <p class="text-muted mb-3" style="font-size: 0.9rem;">
                            Pengguna Sistem (Log)
                        </p>
                        <a href="<?= base_url('admin/report/log-aktivitas') ?>" class="btn btn-sm w-100"
                            style="background: linear-gradient(90deg, #28514f 0%, #52695eff 100%); color: white; font-weight: 600;">
                            <i class="fas fa-print me-2"></i>Buat Laporan
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<?= $this->endSection(); ?>