<?php

namespace App\Models;

use CodeIgniter\Model;

class PosStorePermissionModel extends Model
{
    protected $table = 'pos_store_permission';
    protected $primaryKey = 'id';
    protected $returnType = 'object';

    protected $allowedFields = [
        'store_id',
        'menus',
        'categories',
        'product_operations',
        'products_create',
        'inventory_type',
        'tax_change',
        'tax_create',
        'status',
        'created_by',
        'updated_by'
    ];

    protected $useTimestamps = true;
}
