<?php

namespace App\Models;

use CodeIgniter\Model;

class InquiryModel extends Model
{
    protected $table         = 'inquiry';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['name', 'address', 'phone', 'message', 'admin_response', 'status', 'responded_at'];
    protected $returnType    = 'array';
}
