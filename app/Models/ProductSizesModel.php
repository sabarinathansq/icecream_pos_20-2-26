<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductSizesModel extends Model
{
    protected $table = 'product_sizes';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'com_id',
        'name',
        'product_type_id'
    ];

    protected $useTimestamps = false;
}
