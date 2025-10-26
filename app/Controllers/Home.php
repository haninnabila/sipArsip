<?php

namespace App\Controllers;

class Home extends BaseController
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

// <?php

// namespace App\Controllers;

// class Home extends BaseController
// {
//     public function index(): string
//     {
//         return view('welcome_message');
//     }

//     public function pages(): string
//     {
//         return view('pages');
//     }
// }