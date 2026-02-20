<?php

namespace App\Models;

use CodeIgniter\Model;

class PricingCategoryModel extends Model
{
    protected $table = 'pricing_category';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'com_id',
        'category_code',
        'packing_details',
        'stores',
        'staffs',
        'description',
        'vendor_portal_msg',
        'notes',
        'termsAndCondition',
        'logo_file_name',
        'logo_file_location',
        'checkNotes',
        'checktermsAndConditions',
        'checkSignature',
        'checkAddress',
        'created_by',
        'sortid',
        'bg',
        'color'
    ];

    protected $useTimestamps = false;
}
