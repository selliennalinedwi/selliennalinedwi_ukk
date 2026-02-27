<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Services;

class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = Services::session();
        $user = $session->get('user');
        $allowedRoles = $arguments ?? [];

        if (!$user) {
            return redirect()->to(route_to('auth.login'))->with('error', 'Silakan login terlebih dahulu.');
        }

        if (!in_array($user['role'] ?? null, $allowedRoles, true)) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak.');
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return null;
    }
}
