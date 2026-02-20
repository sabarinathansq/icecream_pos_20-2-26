<?php

namespace App\Models;

use CodeIgniter\Model;

class BillPaymentItemModel extends Model
{
    protected $table = 'bill_payment_items';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';
    protected $protectFields = true;

    protected $allowedFields = [
        'store_id',
        'bill_payment_id',
        'bill_id',
        'payment_mode_id',
        'paid_amount',
        'cash_given',
        'change_amount',
        'reference_no',
        'remarks'
    ];

    // Timestamps
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';

    // bill_payment_items table does not have updated_at
    protected $updatedField = '';

}
