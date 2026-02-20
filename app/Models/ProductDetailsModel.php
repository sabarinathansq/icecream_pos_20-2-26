<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductDetailsModel extends Model
{
    protected $table = 'product_details';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'com_id',
        'product_id',
        'type',
        'size',
        'pricing_cate',
        'price',
        'pack_units',
        'in_stock',
        'is_active',
        'is_auto_re_order',
        're_order_level',
        'min_order',
        'production_unit',
        'tax',
        'is_price_tax',
        'is_discount_available',
        'stock_count',
        'weight',
        'volume',
        'volume_copy',
        'is_trash'
    ];

    protected $useTimestamps = false;
}
