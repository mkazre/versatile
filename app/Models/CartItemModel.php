<?php

namespace App\Models;

use CodeIgniter\Model;

class CartItemModel extends Model
{
    protected $table          = 'cart_items';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useTimestamps  = true;
    protected $allowedFields  = [
        'session_id',
        'user_id',
        'product_id',
        'variant_option_ids',
        'variant_label',
        'unit_price',
        'qty',
    ];
}
