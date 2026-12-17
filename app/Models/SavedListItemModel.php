<?php

namespace App\Models;

use CodeIgniter\Model;

class SavedListItemModel extends Model
{
    protected $table          = 'saved_list_items';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useTimestamps  = false;
    protected $allowedFields  = [
        'list_id',
        'product_id',
        'variant_option_ids',
        'qty',
    ];
}
