<?php

namespace App\Models;

use CodeIgniter\Model;

class InvoiceModel extends Model
{
    protected $table = 'invoice';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';
    protected $allowedFields = [
        'com_id',
        'store_id',
        'order_id',
        'dispatch_id',
        'reference_no',
        'sub_total',
        'discount_amt',
        'tax_amt',
        'other_charges',
        'total',
        'dispatch_quantity',
        'store_balance',
        'remarks',
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_on';
    protected $updatedField  = 'updated_on';
}
