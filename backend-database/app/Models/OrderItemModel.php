<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderItemModel extends Model
{
    protected $table         = 'orderitem';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['order_id', 'product_id', 'product_name', 'unit_price', 'quantity', 'line_total'];
    protected $returnType    = 'array';
}
