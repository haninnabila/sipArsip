<?php

namespace App\Controllers\auth;

use App\Controllers\BaseController;

class LandingPage extends BaseController
{
    public function index()
    {
        $data = [
            'title' => 'Welcome Page | SipArsip',
        ];
        return view('auth/landingpage', $data);
    }

    public function login()
    {
        $data = [
            'title' => 'Login | SipArsip',
        ];
        return view('auth/login', $data);
    }
}