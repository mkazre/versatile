<?php

namespace App\Models;

use CodeIgniter\Model;

class PriceTierModel extends Model
{
    protected $table         = 'product_price_tiers';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['product_id', 'min_qty', 'percent'];
}
