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
            'uptup' => $up_tup
        ];

        // Tambahkan ini saja
        $data['kegiatans'] = $this->db->table('kegiatan')
            ->select('kegiatan')
            ->distinct()
            ->orderBy('kegiatan', 'ASC')
            ->get()
            ->getResultArray();

        return view('admin/up_tup', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Tambah Data UP/TUP',
        ];

        return view('admin/add_up', $data);
    }
}