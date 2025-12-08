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
        $ppk = $this->ppkModel->getAllData();

        $data = [
            'title' => 'PPK | SipArsip',
            'ppk' => $ppk,
        ];

        return view('admin/ppk', $data);
    }
}
