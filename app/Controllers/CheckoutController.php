<?php

namespace App\Controllers;

use App\Services\ShopService;

class CheckoutController extends BaseController
{
    public function __construct(private readonly ShopService $shop = new ShopService())
    {
    }

    public function listAddresses()
    {
        $userId = (int) (session()->get('shopease_auth.id_user') ?? 0);
        return $this->response->setJSON(['addresses' => $this->shop->listAddresses($userId)]);
    }

    public function createAddress()
    {
        $userId = (int) (session()->get('shopease_auth.id_user') ?? 0);
        $res    = $this->shop->saveAddress($userId, $this->request->getJSON(true) ?? []);
        return $this->response->setStatusCode($res['ok'] ? 201 : 422)->setJSON($res);
    }

    public function updateAddress(int $id)
    {
        $userId = (int) (session()->get('shopease_auth.id_user') ?? 0);
        $res    = $this->shop->saveAddress($userId, $this->request->getJSON(true) ?? [], $id);
        return $this->response->setStatusCode($res['ok'] ? 200 : 422)->setJSON($res);
    }

    public function deleteAddress(int $id)
    {
        $userId = (int) (session()->get('shopease_auth.id_user') ?? 0);
        $res    = $this->shop->deleteAddress($userId, $id);
        return $this->response->setStatusCode($res['ok'] ? 200 : 422)->setJSON($res);
    }

    public function checkout()
    {
        return $this->response->setJSON(['message' => 'Checkout transaksi diproses.']);
    }
}
