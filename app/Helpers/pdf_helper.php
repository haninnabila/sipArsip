<?php

if (!function_exists('formatRupiahPdf')) {
    function formatRupiahPdf($angka)
    {
        return 'Rp ' . number_format($angka, 0, ',', '.');
    }
}

if (!function_exists('formatTanggalIndonesia')) {
    function formatTanggalIndonesia($tanggal, $withTime = false)
    {
        if (empty($tanggal)) {
            return '-';
        }

        $bulan = [
            1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
        ];

        $timestamp = strtotime($tanggal);
        $day = date('d', $timestamp);
        $month = $bulan[(int)date('m', $timestamp)];
        $year = date('Y', $timestamp);

        if ($withTime) {
            $time = date('H:i', $timestamp);
            return "$day $month $year Pukul $time WITA";
        }

        return "$day $month $year";
    }
}

if (!class_exists('PDF_Report')) {
    class PDF_Report extends \TCPDF
    {
        public $instansi_nama = 'KEMENTERIAN KEHUTANAN';
        public $instansi_sub = 'DIREKTORAT JENDERAL PENGELOLAAN DAERAH ALIRAN SUNGAI DAN REHABILITASI HUTAN';
        public $instansi_unit = 'BALAI PENGELOLAAN DAERAH ALIRAN SUNGAI BARITO';
        public $instansi_alamat = 'Jl. Bhayangkara No.C08';
        public $instansi_telp = 'Telp. (0511) 4772627';
        public $instansi_faks = 'Fax. 4781694 Banjarbaru';
        public $instansi_website = 'Website : www.bpdasbarito.or.id';
        
        public $judul_laporan = 'LAPORAN REKAPITULASI SPJ UP/TUP';
        public $dicetak_oleh = 'Admin';
        public $filter_info = 'Semua Data';
        public $tanggal_cetak = '';

        public function __construct()
        {
            parent::__construct(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
            $this->SetCreator('SipArsip - Sistem Pengarsipan SPJ');
            $this->SetAuthor('BPDAS Barito');
            $this->SetTitle('Laporan Rekapitulasi SPJ');
            $this->setPrintHeader(true);
            $this->setPrintFooter(true);
            $this->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);
            $this->SetMargins(15, 65, 15);
            $this->SetHeaderMargin(10);
            $this->SetFooterMargin(15);
            $this->SetAutoPageBreak(TRUE, 25);
            $this->setImageScale(PDF_IMAGE_SCALE_RATIO);
            $this->SetFont('helvetica', '', 10);
            $this->tanggal_cetak = formatTanggalIndonesia(date('Y-m-d H:i:s'), true);
        }

        public function Header()
        {
            // Logo di kiri
            $logo_path = FCPATH . 'img/logo-bpdas.png';
            if (file_exists($logo_path)) {
                $this->Image($logo_path, 15, 10, 25, 25, 'PNG');
            }

            // Teks KOP - SEMUA RATA TENGAH
            $this->SetY(10);
            $this->SetFont('helvetica', 'B', 14);
            $this->Cell(0, 6, strtoupper($this->instansi_nama), 0, 1, 'C');
            
            $this->SetFont('helvetica', '', 11);
            $this->Cell(0, 5, strtoupper($this->instansi_sub), 0, 1, 'C');
            
            $this->SetFont('helvetica', 'B', 12);
            $this->Cell(0, 5, strtoupper($this->instansi_unit), 0, 1, 'C');
            
            $this->SetFont('helvetica', '', 9);
            $alamat_lengkap = $this->instansi_alamat . ' | ' . $this->instansi_telp . ' | ' . $this->instansi_faks;
            $this->Cell(0, 5, $alamat_lengkap, 0, 1, 'C');
            
            $this->Cell(0, 5, $this->instansi_website, 0, 1, 'C');

            // Garis pemisah DOUBLE (dari margin ke margin)
            $line_y = $this->GetY() + 2;
            $this->SetLineWidth(0.8);
            $this->Line(15, $line_y, 282, $line_y);
            $this->SetLineWidth(0.3);
            $this->Line(15, $line_y + 1, 282, $line_y + 1);
            $this->SetLineWidth(0.2);

            // METADATA
            $this->SetY($line_y + 4);
            $this->SetFont('helvetica', '', 9);
            
            $this->Cell(50, 4, 'Dicetak Oleh', 0, 0, 'L');
            $this->Cell(3, 4, ':', 0, 0, 'L');
            $this->Cell(78, 4, $this->dicetak_oleh, 0, 0, 'L');
            $this->Cell(50, 4, 'Dicetak Pada', 0, 0, 'R');
            $this->Cell(3, 4, ':', 0, 0, 'L');
            $this->Cell(79, 4, $this->tanggal_cetak, 0, 1, 'R');
            
            $this->Cell(50, 4, 'Filter', 0, 0, 'L');
            $this->Cell(3, 4, ':', 0, 0, 'L');
            $this->Cell(50, 4, $this->filter_info, 0, 1, 'L');

            // JUDUL
            $this->Ln(3);
            $this->SetFont('helvetica', 'B', 13);
            $this->Cell(0, 6, $this->judul_laporan, 0, 1, 'C');
            $this->Ln(3);
        }

        public function Footer()
        {
            $this->SetY(-20);
            $this->SetLineWidth(0.3);
            $this->Line(15, $this->GetY(), 282, $this->GetY());
            $this->SetLineWidth(0.2);
            
            $this->Ln(2);
            $this->SetFont('helvetica', 'I', 9);
            $this->Cell(0, 4, 'Dokumen digenerate otomatis oleh Sistem Informasi Pengarsipan SPJ BPDAS Barito', 0, 0, 'L');
            
            $this->Ln(2);
            $this->SetFont('helvetica', '', 9);
            $this->Cell(0, 4, 'Halaman ' . $this->getAliasNumPage() . ' dari ' . $this->getAliasNbPages(), 0, 0, 'R');
        }

        public function setKopSurat($nama, $sub, $unit)
        {
            $this->instansi_nama = $nama;
            $this->instansi_sub = $sub;
            $this->instansi_unit = $unit;
        }

        public function setJudulLaporan($judul)
        {
            $this->judul_laporan = $judul;
        }
        
        public function setMetadata($dicetak_oleh, $filter_info)
        {
            $this->dicetak_oleh = $dicetak_oleh;
            $this->filter_info = $filter_info;
        }
    }
}