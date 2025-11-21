<?php

namespace App\Controllers\admin;

use App\Controllers\BaseController;
use App\Models\UpTupModel;

class UpTup extends BaseController
{
    protected $upTupModel;
    public function __construct()
    {
        $this->upTupModel = new UpTupModel();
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