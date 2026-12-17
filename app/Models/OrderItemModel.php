<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderItemModel extends Model
{
    protected $table          = 'order_items';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useTimestamps  = false;
    protected $allowedFields  = [
        'order_id',
        'product_id',
        'variant_option_ids',
        'product_name',
        'variant_label',
        'sku',
        'unit_price',
        'qty',
        'line_discount',
        'line_total',
        'bundle_name',
        'discount_type',
    ];
}
