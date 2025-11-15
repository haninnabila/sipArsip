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
        $up_tup = $this->upTupModel->findAll();
        // dd($up_tup);
        // $data['uptup'] = $upModel->getJoinedData();

        $data = [
            'title' => 'UP/TUP | SipArsip',
            'uptup' => $up_tup
        ];

        if (empty($data['uptup'])) {
            echo 'Data tidak ditemukan.';
        }

        return view('admin/up_tup', $data);
    }
}