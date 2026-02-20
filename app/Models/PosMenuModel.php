<?php

namespace App\Models;

use CodeIgniter\Model;

class PosMenuModel extends Model
{
    protected $table = 'pos_menus';
    protected $primaryKey = 'id';

    protected $useAutoIncrement = true;
    protected $returnType = 'array';

    protected $allowedFields = [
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
     * Get menu with its categories
     */
    public function getMenuWithLinkedCategories($menuId)
    {
        $menu = $this->where('id', $menuId)
            ->where('status', 1)
            ->first();

        if (!$menu) {
            return [];
        }

        $categories = $this->db->table('pos_menu_category')
            ->where('menu_id', $menuId)
            ->where('status', 1)
            ->get()
            ->getResultArray();

        $menu['categories'] = $categories;

        return $menu;
    }


}
