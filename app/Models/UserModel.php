<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table          = 'users';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useTimestamps  = true;
    protected $allowedFields  = [
        'role',
        'first_name',
        'last_name',
        'email',
        'password_hash',
        'phone',
        'company',
        'vat_number',
        'account_status',
        'credit_limit',
        'is_active',
        'marketing_opt_in',
        'reset_token',
        'reset_expires',
        'last_login_at',
    ];
}
