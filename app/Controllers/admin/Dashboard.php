<?php

namespace App\Controllers\admin;

use App\Controllers\BaseController;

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

    // Halaman KKP
    public function kkp()
    {
        $title = [
            'title' => 'KKP | SipArsip',
        ];
        return view('admin/kkp', $title);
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
