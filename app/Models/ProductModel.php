<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table            = 'products';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = false;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'id', 'category_id', 'name', 'slug', 'price', 'stock', 'status', 'description', 'image',
    ];
    protected $useTimestamps    = true;
}
