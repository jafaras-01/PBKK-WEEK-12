<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ProductModel;

class InventoryController extends BaseController
{
    public function __construct(private readonly ProductModel $products = new ProductModel())
    {
    }

    public function index()
    {
        $tab     = (string) ($this->request->getGet('tab') ?? 'all');
        $builder = $this->products->orderBy('stock', 'ASC');

        if ($tab === 'low') {
            $builder->where('stock >=', 1)->where('stock <=', 5);
        } elseif ($tab === 'out') {
            $builder->where('stock', 0);
        }

        return view('admin/inventory/index', [
            'title'    => 'Inventori Stok — ShopEase',
            'tab'      => $tab,
            'products' => $builder->findAll(),
        ]);
    }

    public function update(string $id)
    {
        $stock = (int) $this->request->getPost('stock');
        if ($stock < 0 || $stock > 1000000000) {
            return redirect()->back()->with('error', 'Stok harus bilangan bulat antara 0 dan 1.000.000.000.');
        }

        $product = $this->products->find($id);
        if ($product) {
            $updateData = ['stock' => $stock];
            if ($stock === 0) {
                $updateData['status'] = 'inactive';
            }
            $this->products->update($id, $updateData);
        }

        return redirect()->to('/admin/inventory')->with('success', 'Stok produk berhasil diperbarui.');
    }
}
