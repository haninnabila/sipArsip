<?php

namespace App\Controllers\admin;

use App\Controllers\BaseController;
use App\Models\UpTupModel;
use Config\Database;

class UpTup extends BaseController
{
    protected $upTupModel;
    protected $db;
    public function __construct()
    {
        $this->upTupModel = new UpTupModel();
        $this->db = Database::connect();
    }

    // Halaman UP/TUP
    public function index()
    {
        $up_tup = $this->upTupModel->getAllData();
        // $up_tup = $this->upTupModel->findAll();
        // dd($up_tup);

        $data = [
            'title' => 'UP/TUP | SipArsip',
            'uptup' => $up_tup,

            // Untuk dropdown di form tambah
            'sumberDaya' => $this->db->table('sd')
                ->select('kd_sd')
                ->orderBy('id')
                ->get()->getResultArray(),

            'ppk' => $this->db->table('ppk')
                ->select('kd_ppk')
                ->orderBy('kd_ppk')
                ->get()->getResultArray(),

            // Untuk filter
            'tahuns' => $this->upTupModel->select('YEAR(tgl_spj) as tahun')
                ->distinct()
                ->orderBy('tahun', 'DESC')
                ->findAll(),

            'sumberDanas' => $this->db->table('sd')
                ->select('kd_sd')
                ->orderBy('kd_sd')
                ->get()->getResultArray(),

            'ppksFilter' => $this->db->table('ppk')
                ->select('kd_ppk')
                ->orderBy('kd_ppk')
                ->get()->getResultArray(),

            'kegiatans' => $this->db->table('kegiatan')
                ->select('kegiatan')
                ->distinct()
                ->orderBy('kegiatan', 'ASC')
                ->get()->getResultArray(),
        ];

        return view('admin/up_tup', $data);
    }

    public function store()
    {
        if (!$this->validate([
            'kd_sd'       => 'required',
            'kd_ppk'      => 'required',
            'no_drpp'     => 'required',
            'bln_rea'     => 'required',
            'cara_bayar'  => 'required',
            'no_spj'      => 'required|is_unique[up_tup.no_spj]',
            'tgl_spj'     => 'required|valid_date',
            'akun'        => 'required',
            'penerima'    => 'required',
            'kegiatan'    => 'required',
            'uraian'      => 'required',
            'jumlah'      => 'required|numeric|greater_than[0]',
            'file_path'   => 'uploaded[file_path]|max_size[file_path,102400]|ext_in[file_path,pdf]' // 100MB
        ])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Ambil data
        $tahun  = date('Y'); // atau ambil dari tgl_spj kalau perlu
        $noDrpp = $this->request->getPost('no_drpp');
        $file   = $this->request->getFile('file_path');

        // Format nama file: 2025_UP-TUP_001.pdf
        $ext      = $file->getClientExtension();
        $fileName = "{$tahun}_UP-TUP_{$noDrpp}.{$ext}";

        // Buat folder otomatis: uploads/spj/2025/DRPP-001/
        $uploadPath = "uploads/spj/{$tahun}/DRPP-{$noDrpp}";

        // Pastikan folder ada (buat otomatis kalau belum)
        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0755, true); // buat folder bertingkat
        }

        // Pindahkan file
        $file->move($uploadPath, $fileName);

        // Simpan ke database (hanya path relatif)
        $this->upTupModel->insert([
            'kd_sd'         => $this->request->getPost('kd_sd'),
            'kd_ppk'        => $this->request->getPost('kd_ppk'),
            'no_drpp'       => $noDrpp,
            'bln_realisasi' => $this->request->getPost('bln_rea'),
            'cara_bayar'    => $this->request->getPost('cara_bayar'),
            'no_spj'        => $this->request->getPost('no_spj'),
            'tgl_spj'       => $this->request->getPost('tgl_spj'),
            'akun'          => $this->request->getPost('akun'),
            'penerima'      => $this->request->getPost('penerima'),
            'kegiatan'      => $this->request->getPost('kegiatan'),
            'uraian'        => $this->request->getPost('uraian'),
            'jumlah'        => $this->request->getPost('jumlah'),
            'file_path'     => "uploads/spj/{$tahun}/DRPP-{$noDrpp}/{$fileName}",
        ]);

        return redirect()->to('/admin/up_tup')
            ->with('success', 'Data SPJ berhasil disimpan!');
    }
}