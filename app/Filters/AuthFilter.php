<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $user  = session()->get('shopease_auth');
        $isApi = str_starts_with(trim($request->getPath(), '/'), 'api/');

        if (! is_array($user)) {
            return $isApi
                ? service('response')->setStatusCode(401)->setJSON(['message' => 'Unauthorized'])
                : redirect()->to('/login');
        }

        if (is_array($arguments) && $arguments !== [] && ! in_array($user['role'] ?? '', $arguments, true)) {
            return $isApi
                ? service('response')->setStatusCode(403)->setJSON(['message' => 'Forbidden'])
                : redirect()->to('/')->with('error', 'Akses ditolak.');
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
