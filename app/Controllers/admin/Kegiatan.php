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
}
