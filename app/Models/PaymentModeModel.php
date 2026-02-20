<?php

namespace App\Models;

use CodeIgniter\Model;

class PaymentModeModel extends Model
{
    protected $table = 'payment_modes';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';

    protected $allowedFields = [
        'name',
        'status',
        'is_store',
        'created_by',
        'updated_by'
    ];

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

}
