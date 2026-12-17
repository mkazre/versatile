<?php

namespace App\Models;

use CodeIgniter\Model;

class QuoteModel extends Model
{
    protected $table          = 'quotes';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useTimestamps  = true;
    protected $allowedFields  = [
        'quote_number',
        'user_id',
        'name',
        'email',
        'phone',
        'company',
        'province',
        'message',
        'items',
        'subtotal',
        'quoted_total',
        'status',
        'admin_notes',
        'valid_until',
    ];
}
