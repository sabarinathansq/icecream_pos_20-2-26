<?php

namespace App\Models;

use CodeIgniter\Model;

class InventoryLogsModel extends Model
{
    protected $table = 'inventory_logs';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'store_id',
        'product_id',
        'type',
        'qty_change',
        'stock_before',
        'stock_after',
        'remarks',
        'created_by',
        'updated_by',
    ];

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

}
