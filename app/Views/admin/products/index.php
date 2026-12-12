<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Kelola Produk — ShopEase') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold mb-0">Kelola Produk ShopEase</h3>
        <a href="<?= base_url('/admin/products/create') ?>" class="btn btn-primary">+ Tambah Produk</a>
    </div>
    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr><th>Produk</th><th>Harga</th><th>Stok</th><th>Status</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                <?php foreach ($products ?? [] as $p): ?>
                    <tr>
                        <td class="fw-semibold"><?= esc($p['name']) ?></td>
                        <td>Rp <?= number_format((int) $p['price'], 0, ',', '.') ?></td>
                        <td><?= esc($p['stock']) ?></td>
                        <td><span class="badge bg-<?= $p['status'] === 'active' ? 'success' : 'secondary' ?>"><?= esc($p['status']) ?></span></td>
                        <td>
                            <a href="<?= base_url('/admin/products/edit/' . $p['id']) ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                            <form method="post" action="<?= base_url('/admin/products/delete/' . $p['id']) ?>" class="d-inline">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>
