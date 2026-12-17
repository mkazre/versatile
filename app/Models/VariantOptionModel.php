<?php

namespace App\Models;

use CodeIgniter\Model;

class VariantOptionModel extends Model
{
    protected $table          = 'product_variant_options';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useTimestamps  = false;
    protected $allowedFields  = [
        'variant_type_id',
        'label',
        'price',
        'sale_price',
        'sku',
        'stock_qty',
        'litres',
        'sort_order',
    ];
}
