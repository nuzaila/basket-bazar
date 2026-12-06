<?php

namespace App\Models;

use CodeIgniter\Model;

class CustomerModel extends Model
{
    protected $table         = 'customer';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['name', 'phone', 'email', 'password_hash', 'address', 'city'];
    protected $returnType    = 'array';
}
