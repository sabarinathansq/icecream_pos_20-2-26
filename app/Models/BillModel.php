<?php

namespace App\Models;

use CodeIgniter\Model;

class BillModel extends Model
{
    protected $table = 'bills';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';

    protected $allowedFields = [
        'store_id',
        'prefix',
        'suffix',
        'customer_id',
        'order_type',
        'subtotal',
        'tax',
        'grand_total',
        'status',
        'created_by',
        'is_staff_created',
        'updated_by',
        'is_staff_updated',
    ];
    // Dates
    protected $useTimestamps = false;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';


    public function items($billId)
    {
        $itemsModel = new BillItemModel();
        return $itemsModel->where('bill_id', $billId)->findAll();
    }

}
