<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductsModel extends Model
{
    protected $table = 'products';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'com_id',
        'product_id',
        'product_prefix',
        'name',
        'display_name',
        'product_cate',
        'pricing_cate',
        'product_img_file_name',
        'product_img_file_location',
        'discount_cbx',
        'hsn_code',
        'ecommerce_is_active',
        'common_file_name',
        'commom_file_location',
        'sub_image',
        'product_status',
        'sortid'
    ];

    protected $useTimestamps = false;
}
