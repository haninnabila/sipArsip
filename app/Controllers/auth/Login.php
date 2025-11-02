<?php

namespace App\Controllers\auth;

use App\Controllers\BaseController;

class Login extends BaseController
{
    public function index()
    {
        $data = [
            'title' => 'Login | SipArsip',
        ];
        return view('auth/login', $data);
    }
}