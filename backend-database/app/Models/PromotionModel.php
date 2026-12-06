<?php

namespace App\Models;

use CodeIgniter\Model;

class PromotionModel extends Model
{
    protected $table         = 'promotion';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['offer_name', 'product_id', 'discount_percent', 'valid_from', 'valid_to', 'is_active'];
    protected $returnType    = 'array';
}
