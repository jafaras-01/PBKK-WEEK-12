<?php

namespace App\Controllers;

use App\Models\ProductModel;

class ApiController extends BaseController
{
    public function session()
    {
        return $this->response->setJSON([
            'csrf_token' => csrf_hash(),
            'user'       => session()->get('shopease_auth'),
        ]);
    }

    public function catalog()
    {
        $products = (new ProductModel())->where('status', 'active')->orderBy('created_at', 'DESC')->findAll();
        return $this->response->setJSON(['products' => $products]);
    }

    public function updateProfile()
    {
        return $this->response->setJSON(['message' => 'Profil berhasil diperbarui.']);
    }
}
