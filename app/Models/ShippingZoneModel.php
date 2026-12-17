<?php

namespace App\Models;

use CodeIgniter\Model;

class ShippingZoneModel extends Model
{
    protected $table          = 'shipping_zones';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useTimestamps  = false;
    protected $allowedFields  = [
        'province',
        'rate',
        'free_threshold',
        'eta_min_days',
        'eta_max_days',
        'is_active',
    ];
}
