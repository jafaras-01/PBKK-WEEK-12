<?php

namespace App\Services;

use App\Models\AddressModel;

class ShopService
{
    public function __construct(private readonly AddressModel $addresses = new AddressModel())
    {
    }

    public function listAddresses(int $userId): array
    {
        return $this->addresses->where('user_id', $userId)->orderBy('id', 'DESC')->findAll();
    }

    public function saveAddress(int $userId, array $input, ?int $addressId = null): array
    {
        $postal = trim((string) ($input['postal_code'] ?? ''));
        if (! preg_match('/^\d{5}$/', $postal)) {
            return ['ok' => false, 'message' => 'Kode pos harus terdiri dari tepat 5 angka.'];
        }

        $payload = [
            'user_id'        => $userId,
            'recipient_name' => trim((string) ($input['recipient_name'] ?? '')),
            'phone'          => trim((string) ($input['phone'] ?? '')),
            'full_address'   => trim((string) ($input['full_address'] ?? '')),
            'city'           => trim((string) ($input['city'] ?? '')),
            'province'       => trim((string) ($input['province'] ?? '')),
            'postal_code'    => $postal,
        ];

        if ($addressId !== null) {
            $existing = $this->addresses->where('id', $addressId)->where('user_id', $userId)->first();
            if (! $existing) {
                return ['ok' => false, 'message' => 'Alamat tidak ditemukan.'];
            }
            if ($this->isAddressUsedInOrders($addressId)) {
                return ['ok' => false, 'message' => 'Alamat sudah dipakai pesanan dan tidak dapat diubah.'];
            }
            $this->addresses->update($addressId, $payload);
        } else {
            $this->addresses->insert($payload);
        }

        return ['ok' => true, 'addresses' => $this->listAddresses($userId)];
    }

    public function deleteAddress(int $userId, int $addressId): array
    {
        $existing = $this->addresses->where('id', $addressId)->where('user_id', $userId)->first();
        if (! $existing) {
            return ['ok' => false, 'message' => 'Alamat tidak ditemukan.'];
        }
        if ($this->isAddressUsedInOrders($addressId)) {
            return ['ok' => false, 'message' => 'Alamat sudah dipakai pesanan dan tidak dapat dihapus.'];
        }

        $this->addresses->delete($addressId);
        return ['ok' => true, 'addresses' => $this->listAddresses($userId)];
    }

    private function isAddressUsedInOrders(int $addressId): bool
    {
        return db_connect()->table('orders')->where('address_id', $addressId)->countAllResults() > 0;
    }
}
