<?php

namespace App\Controllers;

class Pages extends BaseController
{
    public function index()
    {
        $data = [
            'title' => 'Home | SipArsip',
        ];
        return view('pages/home', $data);
    }
    
    public function about()
    {
        $data = [
            'title' => 'About | SipArsip',
        ];
        return view('pages/about', $data);
    }
    
    public function contact()
    {
        $data = [
            'title' => 'Contact | SipArsip',
        ];
        return view('pages/contact', $data);
    }
}