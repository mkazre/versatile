<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table          = 'products';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useTimestamps  = true;
    protected $allowedFields  = [
        'category_id',
        'name',
        'slug',
        'sku',
        'short_description',
        'long_description',
        'usage_instructions',
        'safety_info',
        'badge',
        'is_concentrate',
        'dilution_min',
        'dilution_max',
        'base_price',
        'sale_price',
        'stock_qty',
        'low_stock_threshold',
        'image_path',
        'gallery',
        'sds_file_path',
        'is_active',
        'is_featured',
        'allow_reviews',
        'meta_title',
        'meta_description',
        'views',
        'external_id',
        'tier_mode',
        'min_order_qty',
        'max_order_qty',
        'qty_step',
        'bundle_eligible',
    ];
}
