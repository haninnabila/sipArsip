<?php

namespace App\Controllers\admin;

use App\Controllers\BaseController;

class Dashboard extends BaseController
{
    public function index(): string
    {
        $data = [
            'title' => 'Dashboard | SipArsip',
        ];
        return view('admin/dashboard', $data);
    }
}
