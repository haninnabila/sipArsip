<?php

namespace App\Controllers\admin;

use App\Controllers\BaseController;
use App\Models\OrdnerModel;
use Config\Database;

class Ordner extends BaseController
{
    protected $ordnerModel;
    protected $db;
    public function __construct()
    {
        $this->ordnerModel = new OrdnerModel();
        $this->db = Database::connect();
    }

    // Halaman Ordner
    public function index()
    {
        $perPage = 10; // Maks 10 data per halaman

        $this->ordnerModel
            ->select('ordner.*, drpp.no_drpp, up_tup.no_spj')
            ->join('drpp', 'drpp.id = ordner.id_drpp', 'left')
            ->join('up_tup', 'up_tup.id = ordner.id_up', 'left');
            
        $ordner = $this->ordnerModel->paginate($perPage, 'ordner');
        $pager = $this->ordnerModel->pager;

        $data = [
            'title' => 'Ordner | SipArsip',
            'ordner' => $ordner,
            'pager' => $pager,
        ];

        return view('admin/ordner', $data);
    }
}
