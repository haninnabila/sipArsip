<?php

namespace App\Controllers;

class Login extends BaseController
{
    public function index(): string
    {
        $data = [
            'title' => 'Login | SipArsip',
        ];
        return view('pages/login', $data);
    }
}