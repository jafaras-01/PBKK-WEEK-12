<?php

namespace App\Models;

use CodeIgniter\Model;

class KaryawanModel extends Model
{
    protected $table         = 'karyawan';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'nip', 'nama', 'jabatan', 'email', 'telepon', 'tanggal_masuk', 'status',
    ];
    protected $useTimestamps = true;
}
