<?php

namespace App\Controllers;

class CartController extends BaseController
{
    public function index()
    {
        return $this->response->setJSON(['items' => []]);
    }

    public function upsert()
    {
        $payload = $this->request->getJSON(true) ?? [];
        $qty     = (int) ($payload['quantity'] ?? 0);
        $action  = $qty === 0 ? 'Item dihapus dari keranjang.' : 'Jumlah keranjang diperbarui.';

        return $this->response->setJSON(['message' => $action, 'quantity' => $qty]);
    }
}
