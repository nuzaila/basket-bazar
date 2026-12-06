<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table         = 'product';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['category_id', 'name', 'subtitle', 'description', 'price', 'stock', 'image_url', 'is_available'];
    protected $returnType    = 'array';
}
