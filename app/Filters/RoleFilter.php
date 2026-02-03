<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // Cek role user
        if (isset($arguments[0])) {
            $requiredRole = $arguments[0];
            $userRole = session()->get('role');
            
            if ($userRole !== $requiredRole) {
                session()->setFlashdata('error', 'Anda tidak memiliki akses ke halaman ini.');
                return redirect()->to('/admin/dashboard');
            }
        }
    }
    
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // ga ada apa-apa :)
    }
}