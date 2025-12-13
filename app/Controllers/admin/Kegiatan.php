<?php

namespace App\Controllers\admin;

use App\Controllers\BaseController;
use App\Models\KegiatanModel;
use Config\Database;

class Kegiatan extends BaseController
{
    protected $kegiatanModel;
    protected $db;
    public function __construct()
    {
        $this->kegiatanModel = new KegiatanModel();
        $this->db = Database::connect();
    }

    // Halaman Kegiatan
    public function index()
    {
        $perPage = 10; // Maks 10 data per halaman

        $kegiatan = $this->kegiatanModel->paginate($perPage, 'kegiatan');
        $pager = $this->kegiatanModel->pager;

        $data = [
            'title' => 'Kegiatan | SipArsip',
            'kegiatan' => $kegiatan,
            'pager' => $pager,
        ];

        return view('admin/kegiatan', $data);
    }

    // Simpan Data Kegiatan
    public function store()
    {
        // Validasi data
        $rules = [
            'kegiatan' => [
                'rules' => 'required|min_length[3]|max_length[200]',
                'errors' => [
                    'required' => 'Nama kegiatan harus diisi',
                    'min_length' => 'Nama kegiatan minimal 3 karakter',
                    'max_length' => 'Nama kegiatan maksimal 200 karakter'
                ]
            ]
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Simpan data
        $data = [
            'kegiatan' => $this->request->getPost('kegiatan')
        ];

        if ($this->kegiatanModel->insert($data)) {
            return redirect()->to('admin/kegiatan')->with('success', 'Data kegiatan berhasil ditambahkan!');
        } else {
            return redirect()->back()->withInput()->with('error', 'Gagal menambahkan data kegiatan.');
        }
    }
}
