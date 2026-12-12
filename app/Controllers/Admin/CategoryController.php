<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoryModel;
use App\Models\ProductModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class CategoryController extends BaseController
{
    public function __construct(
        private readonly CategoryModel $categories = new CategoryModel(),
        private readonly ProductModel $products = new ProductModel()
    ) {
    }

    public function index()
    {
        return view('admin/categories/index', [
            'title'      => 'Kelola Kategori — ShopEase',
            'categories' => $this->categories->orderBy('name', 'ASC')->findAll(),
        ]);
    }

    public function create()
    {
        return view('admin/categories/form', ['title' => 'Tambah Kategori', 'category' => null]);
    }

    public function store()
    {
        $rules = [
            'name'        => 'required|min_length[3]|max_length[100]',
            'description' => 'permit_empty|max_length[10000]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $id   = bin2hex(random_bytes(8));
        $name = trim((string) $this->request->getPost('name'));
        $slug = url_title($name, '-', true) . '-' . substr($id, 0, 6);

        $this->categories->insert([
            'id'          => $id,
            'name'        => $name,
            'slug'        => $slug,
            'description' => trim((string) $this->request->getPost('description')),
        ]);

        return redirect()->to('/admin/categories')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(string $id)
    {
        $category = $this->categories->find($id);
        if (! $category) {
            throw PageNotFoundException::forPageNotFound('Kategori tidak ditemukan.');
        }

        return view('admin/categories/form', ['title' => 'Edit Kategori', 'category' => $category]);
    }

    public function update(string $id)
    {
        $category = $this->categories->find($id);
        if (! $category) {
            throw PageNotFoundException::forPageNotFound('Kategori tidak ditemukan.');
        }

        $rules = [
            'name'        => 'required|min_length[3]|max_length[100]',
            'description' => 'permit_empty|max_length[10000]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $name = trim((string) $this->request->getPost('name'));
        $this->categories->update($id, [
            'name'        => $name,
            'slug'        => url_title($name, '-', true) . '-' . substr($id, 0, 6),
            'description' => trim((string) $this->request->getPost('description')),
        ]);

        return redirect()->to('/admin/categories')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function delete(string $id)
    {
        $usedCount = $this->products->where('category_id', $id)->countAllResults();
        if ($usedCount > 0) {
            return redirect()->to('/admin/categories')->with('error', 'Kategori masih digunakan oleh produk dan tidak dapat dihapus.');
        }

        $this->categories->delete($id);

        return redirect()->to('/admin/categories')->with('success', 'Kategori berhasil dihapus.');
    }
}
