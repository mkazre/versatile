<?php

namespace App\Models;

use CodeIgniter\Model;

class SavedListModel extends Model
{
    protected $table          = 'saved_lists';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useTimestamps  = true;
    protected $allowedFields  = [
        'user_id',
        'name',
        'is_bundle',
    ];
}
