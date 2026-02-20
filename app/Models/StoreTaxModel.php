<?php

namespace App\Models;

use CodeIgniter\Model;

class StoreTaxModel extends Model
{
    protected $table = 'store_taxes';
    protected $primaryKey = 'id';

    protected $useAutoIncrement = true;
    protected $returnType = 'array';

    protected $allowedFields = [
        'store_id',
        'name',
        'percentage',
        'status',
        'sub_divisions',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at'
    ];

    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    protected $dateFormat = 'datetime';

  

}
