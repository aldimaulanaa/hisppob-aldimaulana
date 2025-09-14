<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = \Config\Services::session();
        $publicRoutes = [
            '/login',
            '/register',
            '/auth/login',
            '/auth/register',
            '/api/login',
            '/api/register'
        ];
        
        $currentPath = $request->getUri()->getPath();
        foreach ($publicRoutes as $route) {
            if (strpos($currentPath, $route) === 0) {
                return;
            }
        }
        
        if (!$session->has('logged_in')) {
            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        
    }
}