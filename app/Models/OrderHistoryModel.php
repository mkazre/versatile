<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderHistoryModel extends Model
{
    protected $table          = 'order_status_history';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useTimestamps  = false;
    protected $allowedFields  = [
        'order_id',
        'status',
        'note',
        'is_customer_note',
        'created_by',
        'created_at',
    ];
}
