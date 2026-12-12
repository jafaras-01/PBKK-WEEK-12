<?php

namespace App\Models;

use CodeIgniter\Model;

class AddressModel extends Model
{
    protected $table         = 'addresses';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'user_id', 'recipient_name', 'phone', 'full_address', 'city', 'province', 'postal_code',
    ];
    protected $useTimestamps = true;
}
