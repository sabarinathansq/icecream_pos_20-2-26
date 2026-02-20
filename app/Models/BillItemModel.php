<?php

namespace App\Models;

use CodeIgniter\Model;

class BillItemModel extends Model
{
    protected $table = 'bill_items';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';

    protected $allowedFields = [
        'bill_id',
        'product_id',
        'price',
        'quantity',
        'base_amount',
        'tax_id',
        'tax_percentage',
        'tax_amount',
        'line_total',
        'is_tax_inclusive',
        'is_manual_inventory',
        'created_by',
        'updated_by',
    ];

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';


}
