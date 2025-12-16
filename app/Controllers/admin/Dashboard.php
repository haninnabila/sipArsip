<?php

namespace App\Controllers\admin;

use App\Controllers\BaseController;
use App\Models\UpTupModel;
use App\Models\LsModel;
// use App\Models\KkpModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $title = [
            'title' => 'Dashboard | SipArsip',
        ];

        $upTupModel = new UpTupModel();
        $lsModel    = new LsModel();
        // $kkpModel   = new KkpModel();

        // Hitung total SPJ
        $totalSpj =
            $upTupModel->countAllResults() +
            $lsModel->countAllResults();
            // $kkpModel->countAllResults();

        return view('admin/dashboard', [
            'title'    => 'Dashboard | SipArsip',
            'totalSpj' => $totalSpj
        ]);
    }

    // Halaman User's Role
    public function users()
    {
        $title = [
            'title' => 'Users | SipArsip',
        ];
        return view('admin/users', $title);
    }
}
