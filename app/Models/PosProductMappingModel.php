<?php

namespace App\Models;

use CodeIgniter\Model;

class PosProductMappingModel extends Model
{
    protected $table = 'pos_product_mapping';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'menu',
        'menu_category',
        'pricing_category',
        'product_category',
        'created_by',
        'updated_by'
    ];

    protected $useTimestamps = true;

    public function products($mapId)
    {
        return (new PosProductsModel())
            ->where('map_id', $mapId)
            ->where('status', 1)
            ->findAll();
    }

    public function allProducts($mapIds)
    {
        return (new PosProductsModel())
            ->where('status', 1)
            ->whereIn('map_id', $mapIds)
            ->findAll();
    }


}
