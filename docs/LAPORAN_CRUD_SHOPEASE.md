# Laporan Tugas Pertemuan 12 — Implementasi CRUD pada *ShopEase*

> **Nama** : Ja'far Abdurrahman Shidiq  
> **NRP** : 5025241208  
> **Mata Kuliah / Kelas** : Pemrograman Berbasis Kerangka Kerja (PBKK) — C 2026  
> **Topik** : Implementasi Create, Read, Update, Delete (CRUD) Multi-Modul pada CodeIgniter 4 & MySQL/MariaDB

---

## 1. Ringkasan Modul CRUD

Aplikasi **ShopEase** menerapkan operasi **Create, Read, Update, Delete (CRUD)** penuh pada lima modul utama (**Kategori, Produk, Galeri Produk, Data Karyawan, dan Alamat Pengiriman**), serta operasi parsial pada **Inventori** (Read & Update) dan **Keranjang** (Upsert/Delete dengan jumlah `0`).

| Modul | Operasi | Hak Akses | Aturan Bisnis Utama |
| --- | --- | --- | --- |
| **Kategori** | Create, Read, Update, Delete | Admin, Operator | Ditolak hapus jika masih dipakai produk |
| **Produk** | Create, Read, Update, Delete | Admin, Operator | Stok `0` otomatis `inactive`; ditolak hapus jika ada di `cart_items` |
| **Galeri Produk** | Upload, Lihat, Set Utama, Hapus | Admin, Operator | Maks. 5 foto, 2 MB/foto (JPG/PNG/WEBP), fallback `/images/placeholder.svg` |
| **Data Karyawan** | Create, Read, Update, Delete | Khusus Admin | Tabel `karyawan` terpisah dari `users`; NIP & email unik |
| **Alamat Pengiriman** | Create, Read, Update, Delete (API) | Customer | Kode pos 5 digit; tidak bisa diubah/dihapus jika sudah dipakai pesanan |
| **Inventori** | Read, Update | Admin, Operator | Tab Stok Rendah (1–5), Stok Habis (0), Semua Produk |
| **Keranjang** | Read, Upsert, Delete (`qty = 0`) | Customer | Dibatasi pada sesi customer aktif & tidak melebihi stok |

---

## 2. Arsitektur, Keamanan & Relasi Basis Data

- **Auto-routing dinonaktifkan** (`$routes->setAutoRoute(false)`) sehingga hanya endpoint eksplisit di `app/Config/Routes.php` yang dapat diakses.
- **Lapisan keamanan**: sesi login + `AuthFilter` berbasis role, token CSRF (`csrf_field()` pada form PHP dan header `X-CSRF-Token` pada API React), validasi sisi server, `allowedFields` pada Model, pembatasan kepemilikan (`user_id` dari sesi), serta `esc()` pada View.
- **Relasi utama (`database/schema.sql`)**:
  - `categories 1──< products 1──< product_images` (`ON DELETE CASCADE` untuk galeri).
  - `products 1──< order_items` (`ON DELETE SET NULL` agar riwayat pesanan tetap utuh).
  - `users 1──< addresses`, `carts`, `orders`.
  - `karyawan` berdiri sendiri tanpa otomatis membuat akun login.

---

## 3. Implementasi Tiap Modul

1. **Kategori (`Admin\CategoryController`, `CategoryModel`)**: Validasi nama 3–100 karakter, pembuatan ID acak & slug, pengurutan alfabetis, dan pengecekan relasi produk sebelum penghapusan.
2. **Produk & Galeri (`Admin\ProductController`, `ProductModel`, `ProductImageModel`)**: Validasi harga/stok `0–1.000.000.000`, paginasi 8 produk per halaman, filter kategori & stok, transaksi database dengan `SELECT ... FOR UPDATE`, serta manajemen foto utama galeri.
3. **Data Karyawan (`Admin\KaryawanController`, `KaryawanModel`)**: Khusus Admin; validasi NIP numerik 8–20 digit unik, jabatan tetap (`Admin Toko`, `Staf Gudang`, `Customer Service`, `Kurir`, `Kasir`), telepon 10–15 digit, dan paginasi 8 baris per halaman.
4. **Alamat Pengiriman (`CheckoutController`, `ShopService`, `AddressModel`, `frontend/ShopEase.tsx`)**: API JSON untuk customer; validasi kode pos tepat 5 angka dan proteksi agar alamat yang sudah dipakai pada tabel `orders` tidak dapat diubah atau dihapus.
5. **Inventori, Keranjang & Pesanan (`Admin\InventoryController`, `CartController`, `ApiController`)**: Pembaruan stok cepat, keranjang berbasis sesi customer, dan alur checkout transaksional.

---

## 4. Repository GitHub

- **Source Code & Dokumentasi**: https://github.com/jafaras-01/PBKK-WEEK-12

---

## 5. Dokumentasi Tampilan

![Panel CRUD Manajemen Produk ShopEase](./Screenshot_CRUD_Dashboard.png)
