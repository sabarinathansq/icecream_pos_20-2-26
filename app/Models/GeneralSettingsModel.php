<?php

namespace App\Models;

use CodeIgniter\Model;

class GeneralSettingsModel extends Model
{
    protected $table = 'general_settings';
    protected $primaryKey = 'id';
    protected $returnType = 'object';

    protected $allowedFields = [
        'store_id',
        'shop_name',
        'gst_number',
        'shop_logo',
        'fssai_number',
        'bill_prefix',
        'bill_suffix',
        'default_product_image',
        'created_by',
        'updated_by',
    ];

    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
}
