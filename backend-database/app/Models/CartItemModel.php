<?php

namespace App\Models;

use CodeIgniter\Model;

class CartItemModel extends Model
{
    protected $table         = 'cartitem';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['cart_id', 'product_id', 'quantity'];
    protected $returnType    = 'array';
}
