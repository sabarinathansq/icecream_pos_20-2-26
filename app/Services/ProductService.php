<?php

namespace App\Services;

use App\Models\PosMenuCategoryModel;
use App\Models\PosMenuModel;
use App\Models\PosProductMappingModel;

class ProductService
{
    protected $mappingModel;
    protected $menuModel;
    protected $categoryModel;

    public function __construct()
    {
        $this->mappingModel = new PosProductMappingModel();
        $this->menuModel = new PosMenuModel();
        $this->categoryModel = new PosMenuCategoryModel();
    }

    public function fetchProducts($menus, $categories)
    {
        if (empty($menus) && empty($categories)) {
            return [];
        }

        $mappings = $this->mappingModel
            ->whereIn('menu', $menus)
            ->whereIn('menu_category', $categories)
            ->findAll();

        if (empty($mappings))
            return [];

        $mappingIds = array_column($mappings, 'id');

        return $this->mappingModel->allProducts($mappingIds);
    }

    public function fetchMenuCategoryProducts($menus, $categories)
    {
        if (empty($menus))
            return [];

        $menusData = $this->menuModel
            ->whereIn('id', $menus)
            ->where('status', 1)
            ->findAll();

        $final = [];

        foreach ($menusData as $menu) {

            $categoryQuery = $this->categoryModel
                ->where('menu_id', $menu['id'])
                ->where('status', 1);

            if (!empty($categories)) {
                $categoryQuery->whereIn('id', $categories);
            }

            $categoriesData = $categoryQuery->findAll();

            $categoryArray = [];

            foreach ($categoriesData as $category) {

                $mappings = $this->mappingModel
                    ->where('menu', $menu['id'])
                    ->where('menu_category', $category['id'])
                    ->findAll();

                if (empty($mappings))
                    continue;

                $mappingIds = array_column($mappings, 'id');

                $products = $this->mappingModel->allProducts($mappingIds);

                if (empty($products))
                    continue;

                $categoryArray[] = [
                    'category' => $category,
                    'products' => $products
                ];
            }

            if (!empty($categoryArray)) {
                $final[] = [
                    'menu' => $menu,
                    'categories' => $categoryArray
                ];
            }
        }

        return $final;
    } 



}
