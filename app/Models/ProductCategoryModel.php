<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductCategoryModel extends Model
{
    protected $table = 'product_category';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'com_id',
        'product_code',
        'pricing_cate',
        'description',
        'packing_details',
        'product_size',
        'pack_size',
        'brand_name',
        'master_hsn',
        'discount_cbx',
        'sortid',
        'ranking',
        'created_by'
    ];

    protected $useTimestamps = false;
}
