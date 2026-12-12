<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\KaryawanModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class KaryawanController extends BaseController
{
    public function __construct(private readonly KaryawanModel $karyawan = new KaryawanModel())
    {
    }

    public function index()
    {
        $q       = trim((string) $this->request->getGet('q'));
        $jabatan = (string) $this->request->getGet('jabatan');

        $builder = $this->karyawan->orderBy('created_at', 'DESC');
        if ($q !== '') {
            $builder->groupStart()->like('nama', $q)->orLike('nip', $q)->groupEnd();
        }
        if ($jabatan !== '') {
            $builder->where('jabatan', $jabatan);
        }

        return view('admin/karyawan/index', [
            'title'    => 'Data Karyawan — ShopEase',
            'karyawan' => $builder->paginate(8),
            'pager'    => $this->karyawan->pager,
        ]);
    }

    public function create()
    {
        return view('admin/karyawan/form', ['title' => 'Tambah Karyawan', 'item' => null]);
    }

    public function store()
    {
        $rules = [
            'nip'           => 'required|numeric|min_length[8]|max_length[20]|is_unique[karyawan.nip]',
            'nama'          => 'required|min_length[3]|max_length[100]',
            'jabatan'       => 'required|in_list[Admin Toko,Staf Gudang,Customer Service,Kurir,Kasir]',
            'email'         => 'required|valid_email|is_unique[karyawan.email]',
            'telepon'       => 'required|numeric|min_length[10]|max_length[15]',
            'tanggal_masuk' => 'required|valid_date[Y-m-d]',
            'status'        => 'required|in_list[aktif,nonaktif]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->karyawan->insert($this->request->getPost(['nip', 'nama', 'jabatan', 'email', 'telepon', 'tanggal_masuk', 'status']));

        return redirect()->to('/admin/karyawan')->with('success', 'Data karyawan berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $item = $this->karyawan->find($id);
        if (! $item) {
            throw PageNotFoundException::forPageNotFound('Data karyawan tidak ditemukan.');
        }

        return view('admin/karyawan/form', ['title' => 'Edit Karyawan', 'item' => $item]);
    }

    public function update(int $id)
    {
        $this->karyawan->update($id, $this->request->getPost(['nip', 'nama', 'jabatan', 'email', 'telepon', 'tanggal_masuk', 'status']));

        return redirect()->to('/admin/karyawan')->with('success', 'Data karyawan berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $this->karyawan->delete($id);

        return redirect()->to('/admin/karyawan')->with('success', 'Data karyawan berhasil dihapus.');
    }
}
