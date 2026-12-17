<?php

namespace App\Models;

use CodeIgniter\Model;

class StockNotificationModel extends Model
{
    protected $table          = 'stock_notifications';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useTimestamps  = false;
    protected $allowedFields  = [
        'product_id',
        'variant_option_id',
        'email',
        'notified_at',
        'created_at',
    ];
}
