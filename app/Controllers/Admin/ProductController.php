<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoryModel;
use App\Models\ProductImageModel;
use App\Models\ProductModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class ProductController extends BaseController
{
    private const MAX_IMAGES = 5;
    private const MAX_BYTES  = 2097152; // 2 MB

    public function __construct(
        private readonly ProductModel $products = new ProductModel(),
        private readonly CategoryModel $categories = new CategoryModel(),
        private readonly ProductImageModel $images = new ProductImageModel()
    ) {
    }

    public function index()
    {
        $q        = trim((string) $this->request->getGet('q'));
        $category = (string) $this->request->getGet('category');
        $stock    = (string) $this->request->getGet('stock');

        $builder = $this->products->orderBy('created_at', 'DESC');
        if ($q !== '') {
            $builder->like('name', $q);
        }
        if ($category !== '') {
            $builder->where('category_id', $category);
        }
        if ($stock === 'low') {
            $builder->where('stock >=', 1)->where('stock <=', 5);
        } elseif ($stock === 'out') {
            $builder->where('stock', 0);
        }

        return view('admin/products/index', [
            'title'      => 'Kelola Produk — ShopEase',
            'products'   => $builder->paginate(8),
            'pager'      => $this->products->pager,
            'categories' => $this->categories->orderBy('name', 'ASC')->findAll(),
            'summary'    => [
                'total'      => $this->products->countAll(),
                'categories' => $this->categories->countAll(),
                'active'     => $this->products->where('status', 'active')->countAllResults(),
                'inactive'   => $this->products->where('status', 'inactive')->countAllResults(),
            ],
        ]);
    }

    public function create()
    {
        return view('admin/products/form', [
            'title'      => 'Tambah Produk',
            'product'    => null,
            'categories' => $this->categories->orderBy('name', 'ASC')->findAll(),
            'images'     => [],
        ]);
    }

    public function store()
    {
        $rules = [
            'name'        => 'required|min_length[3]|max_length[150]',
            'category_id' => 'required|is_not_unique[categories.id]',
            'price'       => 'required|integer|greater_than_equal_to[0]|less_than_equal_to[1000000000]',
            'stock'       => 'required|integer|greater_than_equal_to[0]|less_than_equal_to[1000000000]',
            'status'      => 'required|in_list[tersedia,tidak_tersedia]',
            'description' => 'permit_empty|max_length[10000]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $stock  = (int) $this->request->getPost('stock');
        $status = ($stock === 0 || $this->request->getPost('status') === 'tidak_tersedia') ? 'inactive' : 'active';
        $id     = bin2hex(random_bytes(8));
        $name   = trim((string) $this->request->getPost('name'));

        $db = db_connect();
        $db->transStart();
        $this->products->insert([
            'id'          => $id,
            'category_id' => (string) $this->request->getPost('category_id'),
            'name'        => $name,
            'slug'        => url_title($name, '-', true) . '-' . substr($id, 0, 6),
            'price'       => (int) $this->request->getPost('price'),
            'stock'       => $stock,
            'status'      => $status,
            'description' => trim((string) $this->request->getPost('description')),
            'image'       => '/images/placeholder.svg',
        ]);
        $db->transComplete();

        return redirect()->to('/admin/products')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(string $id)
    {
        $product = $this->products->find($id);
        if (! $product) {
            throw PageNotFoundException::forPageNotFound('Produk tidak ditemukan.');
        }

        return view('admin/products/form', [
            'title'      => 'Edit Produk',
            'product'    => $product,
            'categories' => $this->categories->orderBy('name', 'ASC')->findAll(),
            'images'     => $this->images->where('product_id', $id)->findAll(),
        ]);
    }

    public function update(string $id)
    {
        $product = $this->products->find($id);
        if (! $product) {
            throw PageNotFoundException::forPageNotFound('Produk tidak ditemukan.');
        }

        $stock  = (int) $this->request->getPost('stock');
        $status = ($stock === 0 || $this->request->getPost('status') === 'tidak_tersedia') ? 'inactive' : 'active';

        $db = db_connect();
        $db->transStart();
        $db->query('SELECT id FROM products WHERE id = ? FOR UPDATE', [$id]);
        $this->products->update($id, [
            'category_id' => (string) $this->request->getPost('category_id'),
            'name'        => trim((string) $this->request->getPost('name')),
            'price'       => (int) $this->request->getPost('price'),
            'stock'       => $stock,
            'status'      => $status,
            'description' => trim((string) $this->request->getPost('description')),
        ]);
        $db->transComplete();

        return redirect()->to('/admin/products')->with('success', 'Produk berhasil diperbarui.');
    }

    public function delete(string $id)
    {
        $db       = db_connect();
        $inCart   = $db->table('cart_items')->where('product_id', $id)->countAllResults();
        if ($inCart > 0) {
            return redirect()->to('/admin/products')->with('error', 'Produk masih ada di keranjang customer. Ubah status menjadi Tidak Tersedia.');
        }

        $this->products->delete($id);
        return redirect()->to('/admin/products')->with('success', 'Produk berhasil dihapus.');
    }

    public function setPrimaryImage(string $id, int $imageId)
    {
        $img = $this->images->where('id', $imageId)->where('product_id', $id)->first();
        if (! $img) {
            return redirect()->back()->with('error', 'Foto tidak ditemukan.');
        }

        $db = db_connect();
        $db->transStart();
        $this->images->where('product_id', $id)->set(['is_primary' => 0])->update();
        $this->images->update($imageId, ['is_primary' => 1]);
        $this->products->update($id, ['image' => $img['image_url']]);
        $db->transComplete();

        return redirect()->back()->with('success', 'Foto utama berhasil diperbarui.');
    }

    public function deleteImage(string $id, int $imageId)
    {
        $img = $this->images->where('id', $imageId)->where('product_id', $id)->first();
        if ($img) {
            $this->images->delete($imageId);
            $next = $this->images->where('product_id', $id)->first();
            $this->products->update($id, ['image' => $next ? $next['image_url'] : '/images/placeholder.svg']);
        }

        return redirect()->back()->with('success', 'Foto berhasil dihapus.');
    }
}
