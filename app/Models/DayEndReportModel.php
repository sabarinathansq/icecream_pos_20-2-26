<?php

namespace App\Models;

use CodeIgniter\Model;

class DayEndReportModel extends Model
{
    protected $table = 'day_end_reports';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';
    protected $allowedFields = [
        'store_id',
        'date',
        'total_bills',
        'total_qty',
        'sub_total',
        'tax_total',
        'grand_total',
        'payment_json',
        'closed_by',
        'closed_role',
        'closed_at',
    ];

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField  = '';
}
