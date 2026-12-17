<?php

namespace App\Models;

use CodeIgniter\Model;

class ContactModel extends Model
{
    protected $table          = 'contact_submissions';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useTimestamps  = false;
    protected $allowedFields  = [
        'name',
        'email',
        'phone',
        'company',
        'topic',
        'message',
        'is_read',
        'ip_address',
        'created_at',
    ];
}
