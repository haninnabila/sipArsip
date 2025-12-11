<?php

namespace App\Controllers\admin;

use App\Controllers\BaseController;
use App\Models\PpkModel;
use Config\Database;

class Ppk extends BaseController
{
    protected $ppkModel;
    protected $db;
    public function __construct()
    {
        $this->ppkModel = new PpkModel();
        $this->db = Database::connect();
    }

    // Halaman PPK
    public function index()
    {
        $perPage = 10; // Maks 10 data per halaman

        $ppk = $this->ppkModel->paginate($perPage, 'ppk');
        $pager = $this->ppkModel->pager;
        // $ppk = $this->ppkModel->getAllData();

        $data = [
            'title' => 'PPK | SipArsip',
            'ppk' => $ppk,
            'pager' => $pager,
        ];

        return view('admin/ppk', $data);
    }
}
