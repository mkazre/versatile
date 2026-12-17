<?php

namespace App\Models;

use CodeIgniter\Model;

class ActivityModel extends Model
{
    protected $table          = 'activity_log';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useTimestamps  = false;
    protected $allowedFields  = [
        'user_id',
        'action',
        'entity',
        'entity_id',
        'details',
        'ip_address',
        'created_at',
    ];
}
