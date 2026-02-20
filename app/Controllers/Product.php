<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\GeneralSettingsModel;
use App\Models\PosProductMappingModel;
use App\Models\StoresModel;
use App\Services\ProductService;

class Product extends BaseController
{
    protected $db;
    protected $id, $name, $role, $admin, $storeId;

    private $storeModel, $posProductMappingModel, $generalSettingsModel;

    private $productService;
    protected $createProductDetails;
    protected $createTaxDetails;
    protected $updateProductDetails;
    protected $updateTaxDetails;
    protected $inventoryType;
    protected $menuApproved;
    protected $categoriesApproved;

    public function __construct()
    {
        $session = session();

        $login = $session->get('login');
        $permission = $session->get('store_permission');

        /* ===== USER DATA ===== */
        $this->name = $login['name'];
        $this->id = $login['id'];
        $this->role = $login['role'];
        $this->admin = $login['admin'];

        /* ===== STORE ID SAFE ACCESS ===== */
        $this->storeId = $this->admin;

        /* ===== PERMISSIONS FROM SESSION ===== */
        $this->createProductDetails = $permission->products_create == 1;
        $this->createTaxDetails = $permission->tax_create == 1;
        $this->updateProductDetails = $permission->product_operations == 1;
        $this->updateTaxDetails = $permission->tax_change == 1;
        $this->inventoryType = $permission->inventory_type ?? 1;

        $this->menuApproved = !empty($permission->menus)
            ? explode(',', $permission->menus)
            : [];

        $this->categoriesApproved = !empty($permission->categories)
            ? explode(',', $permission->categories)
            : [];

        /* ===== DB & MODELS ===== */
        $this->db = \Config\Database::connect();
        $this->storeModel = new StoresModel();
        $this->posProductMappingModel = new PosProductMappingModel();
        $this->generalSettingsModel = new GeneralSettingsModel();


        /* ===== SERVICES ===== */
        $this->productService = new ProductService();

    }


    # Product Index
    public function index()
    {
        $header['title'] = 'Products';
        $productAdd = $this->createProductDetails;
        return view('template/header', $header) . view('products/index', compact('productAdd')) . view('template/footer');
    }

    # Fetch Products
    public function fetchProducts()
    {
        try {
            // code...
            $products = $this->productService->fetchProducts($this->menuApproved, $this->categoriesApproved);
            if (empty($products))
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'No Products Found!'
                ]);

            $HTML = '';
            foreach ($products as $row) {

                $HTML .= '
                    <tr>

                    </tr>
                ';
            }

            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Products Fetched',
                'data' => ''
            ]);

        } catch (\Throwable $th) {
            //throw $th;
            return $this->response->setJSON([
                'status' => 'error',
                'message' => $th->getMessage()
            ]);
        }
    }

    # ADD PRODUCTS
    public function addProduct()
    {
        if ($_SERVER['REQUEST_METHOD'] == "GET") {
            $productAdd = $this->createProductDetails;
            $taxAdd = $this->createTaxDetails;

            $storeTaxes = $this->storeModel->storeTaxes($this->admin);
            if (!$taxAdd)
                $storeTaxes = [];

            return view(
                'products/modal/add',
                compact(
                    'productAdd',
                    'taxAdd',
                    'storeTaxes'
                )
            );
        }

    }





}
