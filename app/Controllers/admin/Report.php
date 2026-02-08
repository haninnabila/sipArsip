<?php

namespace App\Controllers\admin;

use App\Controllers\BaseController;
use App\Models\ReportModel;
use App\Models\SdModel;
use App\Models\PpkModel;
use App\Models\KegiatanModel;

class Report extends BaseController
{
    protected $reportModel;
    protected $sdModel;
    protected $ppkModel;
    protected $kegiatanModel;

    public function __construct()
    {
        $this->reportModel = new ReportModel();
        $this->sdModel = new SdModel();
        $this->ppkModel = new PpkModel();
        $this->kegiatanModel = new KegiatanModel();
        
        helper('pdf');
    }

    public function index()
    {
        $data = [
            'title' => 'Laporan | SipArsip'
        ];

        return view('report/laporan', $data);
    }

    // =========== REKAP UP/TUP ===========
    public function rekapUpTup()
    {
        $data = [
            'title' => 'Laporan Rekapitulasi UP/TUP | SipArsip',
            'sdList' => $this->sdModel->findAll(),
            'ppkList' => $this->ppkModel->findAll(),
            'kegiatanList' => $this->kegiatanModel->findAll(),
            'tahunList' => $this->getTahunList()
        ];

        return view('report/rekap_uptup', $data);
    }

    public function generateRekapUpTupPdf()
    {
        if (ob_get_contents()) ob_end_clean();

        $filters = [
            'tahun' => $this->request->getPost('tahun'),
            'id_sd' => $this->request->getPost('id_sd'),
            'id_ppk' => $this->request->getPost('id_ppk'),
            'id_kegiatan' => $this->request->getPost('id_kegiatan'),
            'tanggal_awal' => $this->request->getPost('tanggal_awal'),
            'tanggal_akhir' => $this->request->getPost('tanggal_akhir')
        ];

        $data = $this->reportModel->getRekapUpTup($filters);
        $summary = $this->reportModel->getSummaryInfo($filters);

        if (empty($data)) {
            return redirect()->back()->with('error', 'Tidak ada data untuk filter yang dipilih!');
        }

        $pdf = new \PDF_Report();

        $pdf->setKopSurat(
            'KEMENTERIAN KEHUTANAN',
            'DIREKTORAT JENDERAL PENGELOLAAN DAERAH ALIRAN SUNGAI DAN REHABILITASI HUTAN',
            'BALAI PENGELOLAAN DAERAH ALIRAN SUNGAI BARITO'
        );

        $pdf->setJudulLaporan('LAPORAN REKAPITULASI SPJ UP/TUP');
        
        $dicetak_oleh = ucfirst(session()->get('role') ?? 'Admin');
        
        $filter_text = [];
        if (!empty($summary['filter_aktif'])) {
            foreach ($summary['filter_aktif'] as $key => $value) {
                $filter_text[] = "$key: $value";
            }
        }
        $filter_info = !empty($filter_text) ? implode(' | ', $filter_text) : 'Semua Data';
        
        $pdf->setMetadata($dicetak_oleh, $filter_info);

        $pdf->AddPage('L');

        $pdf->SetFillColor(220, 220, 220);
        $pdf->SetTextColor(0, 0, 0);
        $pdf->SetFont('helvetica', 'B', 9);

        $pdf->Cell(10, 10, 'No', 1, 0, 'C', true);
        $pdf->Cell(20, 10, 'No SPJ', 1, 0, 'C', true);
        $pdf->Cell(25, 10, 'Tgl SPJ', 1, 0, 'C', true);
        $pdf->Cell(30, 10, 'Sumber Dana', 1, 0, 'C', true);
        $pdf->Cell(30, 10, 'PPK', 1, 0, 'C', true);
        $pdf->Cell(60, 10, 'Kegiatan', 1, 0, 'C', true);
        $pdf->Cell(50, 10, 'Penerima', 1, 0, 'C', true);
        $pdf->Cell(35, 10, 'Jumlah (Rp)', 1, 0, 'C', true);
        $pdf->Ln();

        $pdf->SetFont('helvetica', '', 8);

        $no = 1;
        $total = 0;

        foreach ($data as $row) {
            $pdf->SetFillColor(($no % 2 == 0) ? 245 : 255, ($no % 2 == 0) ? 245 : 255, ($no % 2 == 0) ? 245 : 255);

            $pdf->Cell(10, 8, $no++, 1, 0, 'C', true);
            $pdf->Cell(20, 8, $row['no_spj'], 1, 0, 'C', true);
            $pdf->Cell(25, 8, date('d/m/Y', strtotime($row['tgl_spj'])), 1, 0, 'C', true);
            $pdf->Cell(30, 8, $row['nama_sd'], 1, 0, 'L', true);
            $pdf->Cell(30, 8, $row['nama_ppk'], 1, 0, 'L', true);
            $pdf->Cell(60, 8, substr($row['nama_kegiatan'], 0, 40), 1, 0, 'L', true);
            $pdf->Cell(50, 8, substr($row['penerima'], 0, 30), 1, 0, 'L', true);
            $pdf->Cell(35, 8, number_format($row['jumlah'], 0, ',', '.'), 1, 0, 'R', true);
            $pdf->Ln();

            $total += $row['jumlah'];
        }

        $pdf->SetFont('helvetica', 'B', 9);
        $pdf->SetFillColor(200, 200, 200);
        $pdf->SetTextColor(0, 0, 0);
        $pdf->Cell(225, 9, 'TOTAL', 1, 0, 'C', true);
        $pdf->Cell(35, 9, number_format($total, 0, ',', '.'), 1, 0, 'R', true);
        $pdf->Ln();

        $pdf->Ln(5);
        $pdf->SetTextColor(0, 0, 0);
        $pdf->SetFont('helvetica', '', 9);
        $pdf->Cell(0, 5, 'Total SPJ: ' . $summary['total_spj'] . ' dokumen', 0, 1);
        $pdf->Cell(0, 5, 'Total Nominal: ' . formatRupiahPdf($summary['total_nominal']), 0, 1);

        $filename = 'Laporan_Rekap_UPTUP_' . date('Ymd_His') . '.pdf';
        $pdf->Output($filename, 'I');
        exit();
    }

    private function getTahunList()
    {
        $db = \Config\Database::connect();
        $query = $db->query("
            SELECT DISTINCT YEAR(tgl_spj) as tahun 
            FROM up_tup 
            WHERE deleted_at IS NULL 
            ORDER BY tahun DESC
        ");
        
        return array_column($query->getResultArray(), 'tahun');
    }

    // =========== REKAP LS ===========
    public function rekapLs()
    {
        $data = [
            'title' => 'Laporan Rekapitulasi LS Bendahara | SipArsip',
            'sdList' => $this->sdModel->findAll(),
            'ppkList' => $this->ppkModel->findAll(),
            'kegiatanList' => $this->kegiatanModel->findAll(),
            'tahunList' => $this->getTahunListLs()
        ];

        return view('report/rekap_ls', $data);
    }

    public function generateRekapLsPdf()
    {
        if (ob_get_contents()) ob_end_clean();

        $filters = [
            'tahun' => $this->request->getPost('tahun'),
            'id_sd' => $this->request->getPost('id_sd'),
            'id_ppk' => $this->request->getPost('id_ppk'),
            'id_kegiatan' => $this->request->getPost('id_kegiatan'),
            'tanggal_awal' => $this->request->getPost('tanggal_awal'),
            'tanggal_akhir' => $this->request->getPost('tanggal_akhir')
        ];

        $data = $this->reportModel->getRekapLs($filters);
        $summary = $this->reportModel->getSummaryInfoLs($filters);

        if (empty($data)) {
            return redirect()->back()->with('error', 'Tidak ada data untuk filter yang dipilih!');
        }

        $pdf = new \PDF_Report();

        $pdf->setKopSurat(
            'KEMENTERIAN KEHUTANAN',
            'DIREKTORAT JENDERAL PENGELOLAAN DAERAH ALIRAN SUNGAI DAN REHABILITASI HUTAN',
            'BALAI PENGELOLAAN DAERAH ALIRAN SUNGAI BARITO'
        );

        $pdf->setJudulLaporan('LAPORAN REKAPITULASI SPJ LS BENDAHARA');

        $dicetak_oleh = ucfirst(session()->get('role') ?? 'Admin');

        $filter_text = [];
        if (!empty($summary['filter_aktif'])) {
            foreach ($summary['filter_aktif'] as $key => $value) {
                $filter_text[] = "$key: $value";
            }
        }
        $filter_info = !empty($filter_text) ? implode(' | ', $filter_text) : 'Semua Data';
        $pdf->setMetadata($dicetak_oleh, $filter_info);

        $pdf->AddPage('L');

        $pdf->SetFillColor(220, 220, 220);
        $pdf->SetTextColor(0, 0, 0);
        $pdf->SetFont('helvetica', 'B', 9);

        $pdf->Cell(10, 10, 'No', 1, 0, 'C', true);
        $pdf->Cell(20, 10, 'No SPJ', 1, 0, 'C', true);
        $pdf->Cell(25, 10, 'Tgl SPJ', 1, 0, 'C', true);
        $pdf->Cell(30, 10, 'Sumber Dana', 1, 0, 'C', true);
        $pdf->Cell(30, 10, 'PPK', 1, 0, 'C', true);
        $pdf->Cell(60, 10, 'Kegiatan', 1, 0, 'C', true);
        $pdf->Cell(50, 10, 'Penerima', 1, 0, 'C', true);
        $pdf->Cell(35, 10, 'Jumlah (Rp)', 1, 0, 'C', true);
        $pdf->Ln();

        $pdf->SetFont('helvetica', '', 8);
        $no = 1;
        $total = 0;

        foreach ($data as $row) {
            $pdf->SetFillColor(($no % 2 == 0) ? 245 : 255, ($no % 2 == 0) ? 245 : 255, ($no % 2 == 0) ? 245 : 255);

            $pdf->Cell(10, 8, $no++, 1, 0, 'C', true);
            $pdf->Cell(20, 8, $row['no_spj'], 1, 0, 'C', true);
            $pdf->Cell(25, 8, date('d/m/Y', strtotime($row['tgl_spj'])), 1, 0, 'C', true);
            $pdf->Cell(30, 8, $row['nama_sd'], 1, 0, 'L', true);
            $pdf->Cell(30, 8, $row['nama_ppk'], 1, 0, 'L', true);
            $pdf->Cell(60, 8, substr($row['nama_kegiatan'], 0, 40), 1, 0, 'L', true);
            $pdf->Cell(50, 8, substr($row['penerima'], 0, 30), 1, 0, 'L', true);
            $pdf->Cell(35, 8, number_format($row['jumlah'], 0, ',', '.'), 1, 0, 'R', true);
            $pdf->Ln();

            $total += (float) $row['jumlah'];
        }

        $pdf->SetFont('helvetica', 'B', 9);
        $pdf->SetFillColor(200, 200, 200);
        $pdf->Cell(225, 9, 'TOTAL', 1, 0, 'C', true);
        $pdf->Cell(35, 9, number_format($total, 0, ',', '.'), 1, 0, 'R', true);
        $pdf->Ln();

        $pdf->Ln(5);
        $pdf->SetFont('helvetica', '', 9);
        $pdf->Cell(0, 5, 'Total SPJ: ' . $summary['total_spj'] . ' dokumen', 0, 1);
        $pdf->Cell(0, 5, 'Total Nominal: ' . formatRupiahPdf($summary['total_nominal']), 0, 1);

        $filename = 'Laporan_Rekap_LS_' . date('Ymd_His') . '.pdf';
        $pdf->Output($filename, 'I');
        exit();
    }

    private function getTahunListLs()
    {
        $db = \Config\Database::connect();
        $query = $db->query("
            SELECT DISTINCT YEAR(tgl_spj) as tahun
            FROM ls
            WHERE deleted_at IS NULL
            ORDER BY tahun DESC
        ");

        return array_column($query->getResultArray(), 'tahun');
    }

    // =========== REKAP KKP ===========
    public function rekapKkp()
    {
        $data = [
            'title' => 'Laporan Rekapitulasi KKP | SipArsip',
            'sdList' => $this->sdModel->findAll(),
            'ppkList' => $this->ppkModel->findAll(),
            'kegiatanList' => $this->kegiatanModel->findAll(),
            'tahunList' => $this->getTahunListKkp()
        ];

        return view('report/rekap_kkp', $data);
    }

    public function generateRekapKkpPdf()
    {
        if (ob_get_contents()) ob_end_clean();

        $filters = [
            'tahun' => $this->request->getPost('tahun'),
            'id_sd' => $this->request->getPost('id_sd'),
            'id_ppk' => $this->request->getPost('id_ppk'),
            'id_kegiatan' => $this->request->getPost('id_kegiatan'),
            'tanggal_awal' => $this->request->getPost('tanggal_awal'),
            'tanggal_akhir' => $this->request->getPost('tanggal_akhir')
        ];

        $data = $this->reportModel->getRekapKkp($filters);
        $summary = $this->reportModel->getSummaryInfoKkp($filters);

        if (empty($data)) {
            return redirect()->back()->with('error', 'Tidak ada data untuk filter yang dipilih!');
        }

        $pdf = new \PDF_Report();

        $pdf->setKopSurat(
            'KEMENTERIAN KEHUTANAN',
            'DIREKTORAT JENDERAL PENGELOLAAN DAERAH ALIRAN SUNGAI DAN REHABILITASI HUTAN',
            'BALAI PENGELOLAAN DAERAH ALIRAN SUNGAI BARITO'
        );

        $pdf->setJudulLaporan('LAPORAN REKAPITULASI SPJ KKP');

        $dicetak_oleh = ucfirst(session()->get('role') ?? 'Admin');

        $filter_text = [];
        if (!empty($summary['filter_aktif'])) {
            foreach ($summary['filter_aktif'] as $key => $value) {
                $filter_text[] = "$key: $value";
            }
        }
        $filter_info = !empty($filter_text) ? implode(' | ', $filter_text) : 'Semua Data';
        $pdf->setMetadata($dicetak_oleh, $filter_info);

        $pdf->AddPage('L');

        $pdf->SetFillColor(220, 220, 220);
        $pdf->SetTextColor(0, 0, 0);
        $pdf->SetFont('helvetica', 'B', 9);

        $pdf->Cell(10, 10, 'No', 1, 0, 'C', true);
        $pdf->Cell(20, 10, 'No SPJ', 1, 0, 'C', true);
        $pdf->Cell(25, 10, 'Tgl SPJ', 1, 0, 'C', true);
        $pdf->Cell(30, 10, 'Sumber Dana', 1, 0, 'C', true);
        $pdf->Cell(30, 10, 'PPK', 1, 0, 'C', true);
        $pdf->Cell(60, 10, 'Kegiatan', 1, 0, 'C', true);
        $pdf->Cell(50, 10, 'Penerima', 1, 0, 'C', true);
        $pdf->Cell(35, 10, 'Jumlah (Rp)', 1, 0, 'C', true);
        $pdf->Ln();

        $pdf->SetFont('helvetica', '', 8);
        $no = 1;
        $total = 0;

        foreach ($data as $row) {
            $pdf->SetFillColor(($no % 2 == 0) ? 245 : 255, ($no % 2 == 0) ? 245 : 255, ($no % 2 == 0) ? 245 : 255);

            $pdf->Cell(10, 8, $no++, 1, 0, 'C', true);
            $pdf->Cell(20, 8, $row['no_spj'], 1, 0, 'C', true);
            $pdf->Cell(25, 8, date('d/m/Y', strtotime($row['tgl_spj'])), 1, 0, 'C', true);
            $pdf->Cell(30, 8, $row['nama_sd'], 1, 0, 'L', true);
            $pdf->Cell(30, 8, $row['nama_ppk'], 1, 0, 'L', true);
            $pdf->Cell(60, 8, substr($row['nama_kegiatan'], 0, 40), 1, 0, 'L', true);
            $pdf->Cell(50, 8, substr($row['penerima'], 0, 30), 1, 0, 'L', true);
            $pdf->Cell(35, 8, number_format($row['jumlah'], 0, ',', '.'), 1, 0, 'R', true);
            $pdf->Ln();

            $total += (float) $row['jumlah'];
        }

        $pdf->SetFont('helvetica', 'B', 9);
        $pdf->SetFillColor(200, 200, 200);
        $pdf->Cell(225, 9, 'TOTAL', 1, 0, 'C', true);
        $pdf->Cell(35, 9, number_format($total, 0, ',', '.'), 1, 0, 'R', true);
        $pdf->Ln();

        $pdf->Ln(5);
        $pdf->SetFont('helvetica', '', 9);
        $pdf->Cell(0, 5, 'Total SPJ: ' . $summary['total_spj'] . ' dokumen', 0, 1);
        $pdf->Cell(0, 5, 'Total Nominal: ' . formatRupiahPdf($summary['total_nominal']), 0, 1);

        $filename = 'Laporan_Rekap_KKP_' . date('Ymd_His') . '.pdf';
        $pdf->Output($filename, 'I');
        exit();
    }

    private function getTahunListKkp()
    {
        $db = \Config\Database::connect();
        $query = $db->query("
            SELECT DISTINCT YEAR(tgl_spj) as tahun
            FROM kkp
            WHERE deleted_at IS NULL
            ORDER BY tahun DESC
        ");

        return array_column($query->getResultArray(), 'tahun');
    }

    // =========== DRPP & LAMPIRAN ===========
    public function drppLampiran()
    {
        $data = [
            'title' => 'Laporan DRPP & Lampiran SPJ | SipArsip',
            'tahunList' => $this->getTahunListDrpp()
        ];

        return view('report/drpp_lampiran', $data);
    }

    public function generateDrppLampiranPdf()
    {
        if (ob_get_contents()) ob_end_clean();

        $filters = [
            'tanggal_awal' => $this->request->getPost('tanggal_awal'),
            'tanggal_akhir' => $this->request->getPost('tanggal_akhir')
        ];

        $data = $this->reportModel->getDrppLampiran($filters);
        $summary = $this->reportModel->getSummaryInfoDrpp($filters);

        if (empty($data)) {
            return redirect()->back()->with('error', 'Tidak ada data untuk filter yang dipilih!');
        }

        $pdf = new \PDF_Report();

        $pdf->setKopSurat(
            'KEMENTERIAN KEHUTANAN',
            'DIREKTORAT JENDERAL PENGELOLAAN DAERAH ALIRAN SUNGAI DAN REHABILITASI HUTAN',
            'BALAI PENGELOLAAN DAERAH ALIRAN SUNGAI BARITO'
        );

        $pdf->setJudulLaporan('LAPORAN DRPP & LAMPIRAN SPJ');

        $dicetak_oleh = ucfirst(session()->get('role') ?? 'Admin');

        $filter_text = [];
        if (!empty($filters['tanggal_awal']) && !empty($filters['tanggal_akhir'])) {
            $tgl_awal = date('d/m/Y', strtotime($filters['tanggal_awal']));
            $tgl_akhir = date('d/m/Y', strtotime($filters['tanggal_akhir']));
            $filter_text[] = "Periode: $tgl_awal - $tgl_akhir";
        }
        $filter_info = !empty($filter_text) ? implode(' | ', $filter_text) : 'Semua Data';
        $pdf->setMetadata($dicetak_oleh, $filter_info);

        $pdf->AddPage('P'); // Portrait

        $pdf->SetFillColor(220, 220, 220);
        $pdf->SetTextColor(0, 0, 0);
        $pdf->SetFont('helvetica', 'B', 10);

        $pdf->Cell(15, 10, 'No', 1, 0, 'C', true);
        $pdf->Cell(100, 10, 'Nomor DRPP', 1, 0, 'C', true);
        $pdf->Cell(65, 10, 'Jumlah Lampiran', 1, 0, 'C', true);
        $pdf->Ln();

        $pdf->SetFont('helvetica', '', 9);
        $no = 1;
        $total_lampiran = 0;

        foreach ($data as $row) {
            $pdf->SetFillColor(($no % 2 == 0) ? 245 : 255, ($no % 2 == 0) ? 245 : 255, ($no % 2 == 0) ? 245 : 255);

            $pdf->Cell(15, 8, $no++, 1, 0, 'C', true);
            $pdf->Cell(100, 8, $row['no_drpp'], 1, 0, 'L', true);
            $pdf->Cell(65, 8, $row['jml_lampiran'] . ' lampiran', 1, 0, 'C', true);
            $pdf->Ln();

            $total_lampiran += (int) $row['jml_lampiran'];
        }

        $pdf->SetFont('helvetica', 'B', 10);
        $pdf->SetFillColor(200, 200, 200);
        $pdf->Cell(115, 9, 'TOTAL', 1, 0, 'C', true);
        $pdf->Cell(65, 9, $total_lampiran . ' lampiran', 1, 0, 'C', true);
        $pdf->Ln();

        $pdf->Ln(5);
        $pdf->SetFont('helvetica', '', 9);
        $pdf->Cell(0, 5, 'Total DRPP: ' . $summary['total_drpp'] . ' dokumen', 0, 1);
        $pdf->Cell(0, 5, 'Total Lampiran: ' . $total_lampiran . ' lampiran', 0, 1);

        $filename = 'Laporan_DRPP_Lampiran_' . date('Ymd_His') . '.pdf';
        $pdf->Output($filename, 'I');
        exit();
    }

    private function getTahunListDrpp()
    {
        $db = \Config\Database::connect();
        $query = $db->query("
            SELECT DISTINCT YEAR(created_at) as tahun
            FROM drpp
            WHERE deleted_at IS NULL
            ORDER BY tahun DESC
        ");

        return array_column($query->getResultArray(), 'tahun');
    }

    // =========== LOG AKTIVITAS ===========
    public function logAktivitas()
    {
        $db = \Config\Database::connect();
        
        $usersQuery = $db->query("
            SELECT DISTINCT u.id, u.nama 
            FROM activity_log al
            JOIN users u ON u.id = al.user_id
            ORDER BY u.nama ASC
        ");
        $userList = $usersQuery->getResultArray();

        $actionsQuery = $db->query("
            SELECT DISTINCT action 
            FROM activity_log 
            ORDER BY action ASC
        ");
        $actionList = $actionsQuery->getResultArray();

        $data = [
            'title' => 'Laporan Log Aktivitas Pengguna | SipArsip',
            'userList' => $userList,
            'actionList' => $actionList,
            'tahunList' => $this->getTahunListLog()
        ];

        return view('report/log_aktivitas', $data);
    }

    public function generateLogAktivitasPdf()
    {
        if (ob_get_contents()) ob_end_clean();

        $filters = [
            'user_id' => $this->request->getPost('user_id'),
            'action' => $this->request->getPost('action'),
            'tanggal_awal' => $this->request->getPost('tanggal_awal'),
            'tanggal_akhir' => $this->request->getPost('tanggal_akhir')
        ];

        $data = $this->reportModel->getLogAktivitas($filters);
        $summary = $this->reportModel->getSummaryInfoLog($filters);

        if (empty($data)) {
            return redirect()->back()->with('error', 'Tidak ada data untuk filter yang dipilkan!');
        }

        $pdf = new \PDF_Report();

        $pdf->setKopSurat(
            'KEMENTERIAN KEHUTANAN',
            'DIREKTORAT JENDERAL PENGELOLAAN DAERAH ALIRAN SUNGAI DAN REHABILITASI HUTAN',
            'BALAI PENGELOLAAN DAERAH ALIRAN SUNGAI BARITO'
        );

        $pdf->setJudulLaporan('LAPORAN LOG AKTIVITAS PENGGUNA SISTEM');

        $dicetak_oleh = ucfirst(session()->get('role') ?? 'Admin');

        $filter_text = [];
        if (!empty($summary['filter_aktif'])) {
            foreach ($summary['filter_aktif'] as $key => $value) {
                $filter_text[] = "$key: $value";
            }
        }
        $filter_info = !empty($filter_text) ? implode(' | ', $filter_text) : 'Semua Data';
        $pdf->setMetadata($dicetak_oleh, $filter_info);

        $pdf->AddPage('L'); // Landscape

        $pdf->SetFillColor(220, 220, 220);
        $pdf->SetTextColor(0, 0, 0);
        $pdf->SetFont('helvetica', 'B', 9);

        $pdf->Cell(10, 10, 'No', 1, 0, 'C', true);
        $pdf->Cell(40, 10, 'Tanggal & Waktu', 1, 0, 'C', true);
        $pdf->Cell(40, 10, 'User', 1, 0, 'C', true);
        $pdf->Cell(30, 10, 'Aksi', 1, 0, 'C', true);
        $pdf->Cell(40, 10, 'Target User', 1, 0, 'C', true);
        $pdf->Cell(100, 10, 'Deskripsi', 1, 0, 'C', true);
        $pdf->Ln();

        $pdf->SetFont('helvetica', '', 8);
        $no = 1;

        foreach ($data as $row) {
            $pdf->SetFillColor(($no % 2 == 0) ? 245 : 255, ($no % 2 == 0) ? 245 : 255, ($no % 2 == 0) ? 245 : 255);

            $tanggal = date('d/m/Y H:i', strtotime($row['created_at']));
            
            $pdf->Cell(10, 8, $no++, 1, 0, 'C', true);
            $pdf->Cell(40, 8, $tanggal, 1, 0, 'C', true);
            $pdf->Cell(40, 8, substr($row['nama_user'], 0, 25), 1, 0, 'L', true);
            $pdf->Cell(30, 8, $row['action'], 1, 0, 'C', true);
            $pdf->Cell(40, 8, substr($row['target_user_name'] ?? '-', 0, 25), 1, 0, 'L', true);
            $pdf->Cell(100, 8, substr($row['description'], 0, 60), 1, 0, 'L', true);
            $pdf->Ln();
        }

        $pdf->Ln(5);
        $pdf->SetFont('helvetica', '', 9);
        $pdf->Cell(0, 5, 'Total Aktivitas: ' . $summary['total_log'] . ' aktivitas', 0, 1);

        $filename = 'Laporan_Log_Aktivitas_' . date('Ymd_His') . '.pdf';
        $pdf->Output($filename, 'I');
        exit();
    }

    private function getTahunListLog()
    {
        $db = \Config\Database::connect();
        $query = $db->query("
            SELECT DISTINCT YEAR(created_at) as tahun
            FROM activity_log
            ORDER BY tahun DESC
        ");

        return array_column($query->getResultArray(), 'tahun');
    }
}