<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderModel extends Model
{
    protected $table          = 'orders';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useTimestamps  = true;
    protected $allowedFields  = [
        'order_number',
        'user_id',
        'guest_token',
        'status',
        'payment_method',
        'payment_status',
        'email',
        'phone',
        'first_name',
        'last_name',
        'company',
        'vat_number',
        'po_number',
        'ship_line1',
        'ship_line2',
        'ship_city',
        'ship_province',
        'ship_postal_code',
        'billing_address',
        'delivery_method',
        'subtotal',
        'discount_total',
        'volume_discount',
        'shipping_total',
        'vat_total',
        'grand_total',
        'prices_incl_vat',
        'coupon_code',
        'customer_notes',
        'courier',
        'tracking_number',
        'paid_at',
        'ip_address',
    ];
}
