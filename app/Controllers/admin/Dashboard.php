<?php

namespace App\Controllers\admin;

use App\Controllers\BaseController;
use App\Models\UpTupModel;

class Dashboard extends BaseController
{
    // Dashboard Admin
    public function index()
    {
        $title = [
            'title' => 'Dashboard | SipArsip',
        ];
        return view('admin/dashboard', $title);
    }
    
    // // Halaman UP/TUP
    // public function up_tup()
    // {
    //     $model = new UpTupModel();
    //     $data['uptup'] = $model->getJoinedData();

    //     // Debug untuk memeriksa data
    //     // var_dump($data['uptup']); 

    //     $title = [
    //         'title' => 'UP/TUP | SipArsip',
    //     ];

    //     if (empty($data['uptup'])) {
    //         echo 'Data tidak ditemukan.';
    //     }

    //     return view('admin/up_tup', $title, $data);
    // }

    // Halaman LS Bendahara
    public function ls()
    {
        $title = [
            'title' => 'LS Bendahara | SipArsip',
        ];
        return view('admin/ls', $title);
    }

    // Halaman KKP
    public function kkp()
    {
        $title = [
            'title' => 'KKP | SipArsip',
        ];
        return view('admin/kkp', $title);
    }

    // Halaman User's Role
    public function roles()
    {
        $title = [
            'title' => 'User`s Role | SipArsip',
        ];
        return view('admin/roles', $title);
    }
}
