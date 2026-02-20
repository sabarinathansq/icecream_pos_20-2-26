<?php

namespace App\Models;

use CodeIgniter\Model;

class BillPaymentModel extends Model
{
    protected $table = 'bill_payments';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';
    protected $protectFields = true;

    protected $allowedFields = [
        'store_id',
        'bill_id',
        'payment_type',
        'total_paid',
        'balance',
        'created_by'
    ];

    // Timestamps
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

}
