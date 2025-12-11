<?php

namespace App\Controllers\admin;

use App\Controllers\BaseController;
use App\Models\DrppModel;
use Config\Database;

class Drpp extends BaseController
{
    protected $drppModel;
    protected $db;
    public function __construct()
    {
        $this->drppModel = new DrppModel();
        $this->db = Database::connect();
    }

    // Halaman Drpp
    public function index()
    {
        $perPage = 10; // Maks 10 data per halaman

        $drpp = $this->drppModel->paginate($perPage, 'drpp');
        $pager = $this->drppModel->pager;

        $data = [
            'title' => 'Drpp | SipArsip',
            'drpp' => $drpp,
            'pager' => $pager,
        ];

        return view('admin/drpp', $data);
    }
}
