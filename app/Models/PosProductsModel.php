<?php

namespace App\Models;

use CodeIgniter\Model;

class PosProductsModel extends Model
{
    protected $table = 'pos_products';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'map_id',
        'product_id',
        'name',
        'variant_id',
        'selling_price',
        'tax_id',
        'is_tax_inclusive',
        'is_manual_inventory',
        'image_file',
        'status',
        'created_by',
        'updated_by'
    ];

    protected $useTimestamps = true;

    public function mapping()
    {
        return $this->select('pos_products.*, pos_product_mapping.menu, pos_product_mapping.menu_category')
            ->join(
                'pos_product_mapping',
                'pos_product_mapping.id = pos_products.map_id',
                'left'
            );
    }
}
