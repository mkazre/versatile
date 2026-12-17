<?php

namespace App\Models;

use CodeIgniter\Model;

class AddressModel extends Model
{
    protected $table          = 'addresses';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useTimestamps  = true;
    protected $allowedFields  = [
        'user_id',
        'label',
        'recipient',
        'company',
        'phone',
        'line1',
        'line2',
        'city',
        'province',
        'postal_code',
        'is_default',
    ];
}
