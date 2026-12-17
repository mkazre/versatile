<?php

namespace App\Models;

use CodeIgniter\Model;

class VariantTypeModel extends Model
{
    protected $table          = 'product_variant_types';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useTimestamps  = false;
    protected $allowedFields  = [
        'product_id',
        'type',
        'sort_order',
    ];
}
