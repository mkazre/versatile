<?php

namespace App\Models;

use CodeIgniter\Model;

class ReviewModel extends Model
{
    protected $table          = 'reviews';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useTimestamps  = true;
    protected $allowedFields  = [
        'product_id',
        'user_id',
        'name',
        'email',
        'rating',
        'title',
        'body',
        'is_verified',
        'status',
    ];
}
