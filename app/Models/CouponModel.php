<?php

namespace App\Models;

use CodeIgniter\Model;

class CouponModel extends Model
{
    protected $table          = 'coupons';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useTimestamps  = true;
    protected $allowedFields  = [
        'code',
        'description',
        'type',
        'value',
        'min_spend',
        'max_uses',
        'per_customer_limit',
        'used_count',
        'starts_at',
        'expires_at',
        'is_active',
    ];
}
