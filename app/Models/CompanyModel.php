<?php

namespace App\Models;

use CodeIgniter\Model;

class CompanyModel extends Model
{
    protected $table = 'company';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'name',
        'display_name',
        'mobile_number',
        'email',
        'password',
        'role',
        'pricing_category',
        'production',
        'newOrder',
        'underProduction',
        'gstin',
        'pan',
        'bank_name',
        'branch_name',
        'ifsc_code',
        'acc_holder',
        'acc_number',
        'upi',
        'status',
        'address',
        'all_leads',
        'vendor_permission'
    ];

    protected $useTimestamps = false;
}
