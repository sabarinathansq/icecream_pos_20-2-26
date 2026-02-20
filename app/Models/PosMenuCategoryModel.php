<?php

namespace App\Models;

use CodeIgniter\Model;

class PosMenuCategoryModel extends Model
{
    protected $table = 'pos_menu_category';
    protected $primaryKey = 'id';

    protected $useAutoIncrement = true;
    protected $returnType = 'array';

    protected $allowedFields = [
        'menu_id',
        'name',
        'status',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at'
    ];

    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $dateFormat = 'datetime';

    /**
     * Get categories with menu details
     */
    public function getCategoriesWithMenu($conditions = [])
    {
        $builder = $this->db->table($this->table . ' c');
        $builder->select('
            c.*,
            m.name AS menu_name,
            m.status AS menu_status
        ');
        $builder->join('pos_menus m', 'm.id = c.menu_id', 'left');

        if (!empty($conditions)) {
            $builder->where($conditions);
        }

        return $builder->get()->getResultArray();
    }
}
