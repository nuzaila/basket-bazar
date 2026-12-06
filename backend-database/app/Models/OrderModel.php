<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderModel extends Model
{
    protected $table         = 'order';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['order_code', 'customer_id', 'full_name', 'phone', 'address', 'city', 'payment_method', 'subtotal', 'delivery_fee', 'total', 'status'];
    protected $returnType    = 'array';
}
