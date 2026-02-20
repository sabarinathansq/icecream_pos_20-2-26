<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\InventoryLogsModel;
use App\Models\InventoryModel;
use App\Models\InvoiceModel;
use App\Models\PosMenuCategoryModel;
use App\Models\PosMenuModel;
use App\Models\StoreTaxModel;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourceController;

use App\Models\PosStorePermissionModel;
use App\Models\PosProductMappingModel;
use App\Models\PosProductsModel;
use App\Models\PosCustomProductsModel;
use App\Models\StoresModel;

class SyncController extends ResourceController
{


    protected $format = 'json';
    protected $db;
    private $store, $products;
    private $pos_store_permission, $pos_products, $pos_product_mapping;
    private $posMenuModel, $posMenuCategoryModel, $storeTaxModel;
    private $invoiceModel, $inventoryModel, $inventoryLogsModel;
    public function __construct()
    {
        $this->db = \Config\Database::connect();

        $this->store = new StoresModel();

        $this->products = $this->db->table('products');
        $this->pos_store_permission = new PosStorePermissionModel();

        $this->pos_product_mapping = new PosProductMappingModel();
        $this->pos_products = new PosProductsModel();
        $this->posMenuModel = new PosMenuModel();
        $this->posMenuCategoryModel = new PosMenuCategoryModel();
        $this->storeTaxModel = new StoreTaxModel();

        $this->invoiceModel = new InvoiceModel();
        $this->inventoryModel = new InventoryModel();
        $this->inventoryLogsModel = new InventoryLogsModel();

    }

    /**
     * Sync Store Admin Access
     * Method: POST
     * Endpoint: /api/update-access
     */
    public function saveStoreAccess()
    {
        try {

            $input = $this->request->getJSON(true);

            $store = $input['store'] ?? [];
            $permission = $input['permission'] ?? [];

            if (empty($store['id']) || empty($permission)) {
                return $this->fail('Invalid data received');
            }

            $storeExists = $this->store->find($store['id']);
            if (!$storeExists) {
                return $this->fail('Store not found');
            }

            $permData = [
                'store_id' => $store['id'],
                'menus' => $permission['menus'],
                'categories' => $permission['categories'],
                'product_operations' => (int) $permission['product_operations'],
                'products_create' => (int) $permission['products_create'],
                'tax_change' => (int) $permission['tax_change'],
                'tax_create' => (int) $permission['tax_create'],
                'inventory_type' => (int) $permission['inventory_type'],
                'created_by' => $permission['created_by'],
                'status' => (int) $permission['status'],
            ];

            $permExists = $this->pos_store_permission
                ->where('store_id', $store['id'])
                ->first();

            if ($permExists) {
                $this->pos_store_permission->update($permExists->id, $permData);
            } else {
                $this->pos_store_permission->insert($permData);
            }

            return $this->respond([
                'status' => true,
                'message' => 'POS permission synced successfully',
            ]);

        } catch (\Throwable $e) {

            return $this->respond([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }


    /**
     * Sync Products Mapping from Icecream
     * Method: POST
     * Endpoint: /api/sync-mapping
     */
    public function syncMapping()
    {
        try {
            $input = $this->request->getJSON(true);

            if (empty($input['mapping'])) {
                throw new \Exception('Mapping data missing');
            }

            $this->db->transStart();

            $mapping = $input['mapping'];

            $this->pos_product_mapping->insert([
                'menu' => $mapping['menu'],
                'menu_category' => $mapping['menu_category'],
                'pricing_category' => $mapping['pricing_category'],
                'product_category' => $mapping['product_category'],
                'created_by' => $mapping['created_by'] ?? 0,
            ]);

            $mapID = $this->pos_product_mapping->getInsertID();

            if (!empty($input['products'])) {
                foreach ($input['products'] as $prod) {
                    $this->pos_products->insert([
                        'map_id' => $mapID,
                        'product_id' => $prod['product_id'],
                        'name' => $prod['name'],
                        'variant_id' => $prod['variant_id'],
                        'selling_price' => $prod['selling_price'],
                        'tax_id' => $prod['tax_id'],
                        'is_tax_inclusive' => $prod['is_tax_inclusive'],
                        'is_manual_inventory' => $prod['is_manual_inventory'],
                        'status' => $prod['status'] ?? 1,
                        'created_by' => $prod['created_by'] ?? 0,
                    ]);
                }
            }

            $this->db->transComplete();

            if ($this->db->transStatus() === false) {
                throw new \Exception('Database transaction failed');
            }

            return $this->respond([
                'status' => true,
                'message' => 'Mapping synced successfully',
                'map_id' => $mapID
            ]);

        } catch (\Throwable $e) {
            return $this->respond([
                'status' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Sync Product Mapping from Icecream
     * Method: POST
     * Endpoint: /api/sync-mapped-product
     */
    public function syncMappedProduct()
    {
        try {
            $input = $this->request->getJSON(true);

            if (empty($input['product'])) {
                throw new \Exception('Mapping data missing');
            }

            $this->db->transStart();

            $product = $input['product'];

            $dbProduct = $this->pos_products->find($product['id']);
            if (!empty($dbProduct)) {
                $this->pos_products->update($product['id'], [
                    'map_id' => $product['map_id'],
                    'product_id' => $product['product_id'],
                    'name' => $product['name'],
                    'variant_id' => $product['variant_id'],
                    'selling_price' => $product['selling_price'],
                    'tax_id' => $product['tax_id'],
                    'is_tax_inclusive' => $product['is_tax_inclusive'],
                    'is_manual_inventory' => $product['is_manual_inventory'],
                    'status' => $product['status'] ?? 1,
                    'updated_by' => $product['updated_by'] ?? 0,
                ]);
            } else {
                throw new \Exception('Product Not Found!');
            }


            $this->db->transComplete();

            if ($this->db->transStatus() === false) {
                throw new \Exception('Database transaction failed');
            }

            return $this->respond([
                'status' => true,
                'message' => 'Product Updated successfully',
            ]);

        } catch (\Throwable $e) {
            return $this->respond([
                'status' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Sync Menu from Icecream
     * Method: POST
     * Endpoint: /api/sync-menu
     */
    public function syncMenu()
    {
        try {
            $input = $this->request->getJSON(true);

            if (empty($input['menu']) || empty($input['type'])) {
                throw new \Exception('Mapping data missing');
            }

            $this->db->transStart();

            $menu = $input['menu'];
            $type = $input['type'];

            if ($type == 1) { // Insert
                $this->posMenuModel->insert([
                    'name' => $menu['name'],
                    'status' => $menu['status'],
                    'created_by' => $menu['created_by'] ?? 0,
                ]);
            } else { // Update
                $existingMenu = $this->posMenuModel->find($menu['id']);

                if (!empty($existingMenu)) {
                    $this->posMenuModel->update($menu['id'], [
                        'name' => $menu['name'],
                        'status' => $menu['status'],
                        'updated_by' => $menu['updated_by'] ?? 0,
                    ]);
                } else {
                    throw new \Exception('Menu not found');
                }

            }

            $this->db->transComplete();

            if ($this->db->transStatus() === false) {
                throw new \Exception('Database transaction failed');
            }

            return $this->respond([
                'status' => true,
                'message' => 'Menu Updated successfully',
            ]);

        } catch (\Throwable $e) {
            return $this->respond([
                'status' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Sync Menu Category from Icecream
     * Method: POST
     * Endpoint: /api/sync-menu-category
     */
    public function syncMenuCategory()
    {
        try {
            $input = $this->request->getJSON(true);

            if (empty($input['category']) || empty($input['type'])) {
                throw new \Exception('Mapping data missing');
            }

            $this->db->transStart();

            $category = $input['category'];
            $type = $input['type'];

            if ($type == 1) { // Insert
                $this->posMenuCategoryModel->insert([
                    'menu_id' => $category['menu_id'],
                    'name' => $category['name'],
                    'status' => $category['status'],
                    'created_by' => $category['created_by'] ?? 0,
                ]);
            } else { // Update
                $existingCategory = $this->posMenuCategoryModel->find($category['id']);
                if (!empty($existingCategory)) {
                    $this->posMenuCategoryModel
                        ->update($category['id'], [
                            'menu_id' => $category['menu_id'],
                            'name' => $category['name'],
                            'status' => $category['status'],
                            'updated_by' => $category['updated_by'] ?? 0,
                        ]);
                } else {
                    throw new \Exception('Category not found');
                }
            }

            $this->db->transComplete();

            if ($this->db->transStatus() === false) {
                throw new \Exception('Database transaction failed');
            }

            return $this->respond([
                'status' => true,
                'message' => 'Menu Category synced successfully',
            ]);

        } catch (\Throwable $e) {
            return $this->respond([
                'status' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Sync Store Tax from Icecream
     * Method: POST
     * Endpoint: /api/sync-store-tax
     */
    public function syncStoreTax()
    {
        try {
            $input = $this->request->getJSON(true);

            if (empty($input['tax']) || empty($input['type'])) {
                throw new \Exception('Mapping data missing');
            }

            $this->db->transStart();

            $tax = $input['tax'];
            $type = $input['type'];

            if ($type == 1) { // Insert
                $this->storeTaxModel->insert([
                    'store_id' => $tax['store_id'] ?? null,
                    'name' => $tax['name'],
                    'percentage' => $tax['percentage'],
                    'status' => $tax['status'],
                    'sub_divisions' => $tax['sub_divisions'] ?? '',
                    'created_by' => $tax['created_by'] ?? 0,
                ]);
            } else { // Update
                $existingTax = $this->storeTaxModel
                    ->find($tax['id']);

                if (!empty($existingTax)) {
                    $this->storeTaxModel
                        ->update($tax['id'], [
                            'store_id' => $tax['store_id'] ?? null,
                            'name' => $tax['name'],
                            'percentage' => $tax['percentage'],
                            'status' => $tax['status'],
                            'sub_divisions' => $tax['sub_divisions'] ?? '',
                            'updated_by' => $tax['updated_by'] ?? 0,
                        ]);
                }
            }

            $this->db->transComplete();

            if ($this->db->transStatus() === false) {
                throw new \Exception('Database transaction failed');
            }

            return $this->respond([
                'status' => true,
                'message' => 'Store tax synced successfully',
            ]);

        } catch (\Throwable $e) {
            return $this->respond([
                'status' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Sync Admin Company from Icecream
     * Method: POST
     * Endpoint: /api/sync-company
     */
    public function syncCompany()
    {
        try {
            $input = $this->request->getJSON(true);

            if (empty($input)) {
                return $this->fail('No data received');
            }

            $builder = $this->db->table('company');

            // Check if Company exists
            if ($input['id'] == 1) {
                $exists = $builder->where('id', $input['id'])->get()->getRowArray();
                if ($exists) {
                    $builder->where('id', $input['id'])->update($input);
                    $msg = 'Company updated';
                } else {
                    $builder->insert($input);
                    $msg = 'Company inserted';
                }
            } else {
                return $this->fail('Not Admin Data!');
            }

            return $this->respond([
                'status' => true,
                'message' => $msg,
                'product_id' => $input['id'] ?? null
            ]);
        } catch (\Throwable $e) {
            return $this->respond([
                'status' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }


    /**
     * Sync Store from Icecream (Direct update based on Store, admin side)
     * Method: POST
     * Endpoint: /api/sync-store
     */
    public function syncStore()
    {
        try {
            $input = $this->request->getJSON(true);

            $store = $input['store'] ?? [];

            if (empty($store)) {
                return $this->fail('No data received');
            }

            $builder = $this->db->table('stores');

            // Check if Store exists
            if ($store['id'] == 1) {
                $exists = $builder->where('id', $store['id'])->get()->getRowArray();
                if ($exists) {
                    $builder->where('id', $store['id'])->update([
                        'name' => $store['name'] ?? '',
                        'mobile_number' => $store['mobile_number'] ?? '',
                        'email' => $store['email'] ?? '',
                        'password' => $store['password'] != "" ? trim($store['password']) : $exists['password'],
                    ]);
                    $msg = 'Store updated';
                }
            } else {
                return $this->fail('Not Store Data!');
            }

            return $this->respond([
                'status' => true,
                'message' => $msg,
            ]);
        } catch (\Throwable $e) {
            return $this->respond([
                'status' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Sync Store from Icecream (admin side)
     * Method: POST
     * Endpoint: /api/sync-store-data
     */
    public function syncStoreData()
    {
        try {
            $input = $this->request->getJSON(true);

            $store = $input['store'] ?? [];

            if (empty($store)) {
                return $this->fail('No data received');
            }

            $builder = $this->db->table('stores');

            // Check if Store exists
            $storeExist = $builder->getWhere(['id' => $store['id']])->getRow();
            if (!empty($storeExist)) {
                $builder->where('id', $storeExist->id)->update([
                    'name' => $store['name'] ?? '',
                    'mobile_number' => $store['mobile_number'] ?? '',
                    'email' => $store['email'] ?? '',
                ]);
                $msg = 'Store updated';
            } else {
                unset($store['id'], $store['created_on']);
                $builder->insert($store);
                $msg = 'Store Created';
            }

            return $this->respond([
                'status' => true,
                'message' => $msg,
            ]);
        } catch (\Throwable $e) {
            return $this->respond([
                'status' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Sync Product from Icecream
     * Method: POST
     * Endpoint: /api/sync-product
     */
    public function syncProduct()
    {
        try {
            $input = $this->request->getJSON(true);

            if (empty($input)) {
                return $this->fail('No data received');
            }

            $builder = $this->db->table('products');

            // Check if product exists
            $exists = $builder->where('id', $input['id'])->get()->getRowArray();

            if ($exists) {
                $builder->where('id', $input['id'])->update($input);
                $msg = 'Product updated';
            } else {
                $builder->insert($input);
                $msg = 'Product inserted';
            }

            return $this->respond([
                'status' => true,
                'message' => $msg,
                'product_id' => $input['id'] ?? null
            ]);
        } catch (\Throwable $e) {
            return $this->respond([
                'status' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Sync Product Details from Icecream
     * Method: POST
     * Endpoint: /api/sync-product-details
     */
    public function syncProductDetails()
    {
        try {
            $input = $this->request->getJSON(true);

            if (empty($input['product_id']) || empty($input['details'])) {
                return $this->fail('Invalid product details payload');
            }

            $productId = $input['product_id'];
            $details = $input['details'];


            foreach ($details as $row) {

                // Convert object → array if needed
                $row = (array) $row;

                $builder = $this->db->table('product_details');
                $where = [
                    'product_id' => $productId,
                    'type' => $row['type'],
                    'size' => $row['size'],
                ];

                $exists = $builder->where($where)->get()->getRow();

                // Remove ID if present (avoid PK conflict)
                unset($row['id']);

                if ($exists) {
                    $builder->where($where)->update($row);
                } else {
                    $builder->insert($row);
                }
            }

            return $this->respond([
                'status' => true,
                'message' => 'Product details synced successfully',
                'product_id' => $productId
            ]);

        } catch (\Throwable $e) {
            return $this->respond([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Sync Product Category from Icecream
     * Method: POST
     * Endpoint: /api/sync-category
     */
    public function syncCategory()
    {
        try {
            $input = $this->request->getJSON(true);

            if (empty($input)) {
                return $this->fail('No data received');
            }

            $builder = $this->db->table('product_category');

            // Check if category exists
            $exists = $builder->where('id', $input['id'])->get()->getRowArray();

            if ($exists) {
                $builder->where('id', $input['id'])->update($input);
                $msg = 'Category updated';
            } else {
                $builder->insert($input);
                $msg = 'Category inserted';
            }

            return $this->respond([
                'status' => true,
                'message' => $msg,
                'category_id' => $input['id'] ?? null
            ]);
        } catch (\Throwable $e) {
            return $this->respond([
                'status' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Sync Pricing Category from Icecream
     * Method: POST
     * Endpoint: /api/sync-pricing-category
     */
    public function syncPricingCategory()
    {
        try {
            $input = $this->request->getJSON(true);

            if (empty($input)) {
                return $this->fail('No data received');
            }

            $builder = $this->db->table('pricing_category');

            // Check if category exists
            $exists = $builder->where('id', $input['id'])->get()->getRowArray();

            if ($exists) {
                $builder->where('id', $input['id'])->update($input);
                $msg = 'Pricing Category updated';
            } else {
                $builder->insert($input);
                $msg = 'Pricing Category inserted';
            }

            return $this->respond([
                'status' => true,
                'message' => $msg,
                'category_id' => $input['id'] ?? null
            ]);
        } catch (\Throwable $e) {
            return $this->respond([
                'status' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Save Invoice with Inventory from Icecream
     * Method: POST
     * Endpoint: /api/save-invoice
     */
    public function saveInvoice()
    {
        try {

            $input = $this->request->getJSON(true);

            if (empty($input['invoice']) || empty($input['store_id'])) {
                return $this->fail('No data received');
            }

            $storeId = (int) $input['store_id'];
            $invoice = $input['invoice'];
            $items = $input['items'] ?? [];

            $this->db->transStart();

            /* ---------------- SAVE INVOICE ---------------- */

            $invoiceData = (array) $invoice;
            // log_message('error', 'SYNC INPUT => ' . json_encode($input, JSON_PRETTY_PRINT));


            $invData = [
                'store_id' => $storeId,
                'com_id' => $invoiceData['com_id'],
                'order_id' => $invoiceData['order_id'],
                'dispatch_id' => $invoiceData['dispatch_id'],
                'reference_no' => $invoiceData['reference_no'],
                'sub_total' => $invoiceData['sub_total'],
                'discount_amt' => $invoiceData['discount_amt'],
                'tax_amt' => $invoiceData['tax_amt'],
                'other_charges' => $invoiceData['other_charges'],
                'total' => $invoiceData['total'],
                'dispatch_quantity' => $invoiceData['dispatch_quantity'],
                'store_balance' => $invoiceData['store_balance'],
                'remarks' => $invoiceData['remarks'],
            ];

            $this->invoiceModel->insert($invData);
            $invoiceId = $this->invoiceModel->getInsertID();

            if (!$invoiceId) {
                throw new \Exception(json_encode($this->invoiceModel->errors()));
            }

            $invReference = $invoiceData['reference_no'] ?? '';

            /* ---------------- CHECK INVENTORY TYPE ---------------- */

            $perm = $this->pos_store_permission
                ->where('store_id', $storeId)
                ->where('status', 1)
                ->first();

            if (!empty($perm) && $perm->inventory_type == 2 && !empty($items)) {

                foreach ($items as $item) {

                    $item = (array) $item;

                    $erpProductId = $item['product_id'] ?? 0;
                    $qty = (float) ($item['dispatch_quantity'] ?? 0);

                    if ($qty <= 0)
                        continue;

                    /* ---------------- FIND POS PRODUCT ---------------- */

                    $posProduct = $this->pos_products
                        ->where('product_id', $erpProductId)
                        ->where('status', 1)
                        ->first();

                    if (empty($posProduct))
                        continue;

                    $posProductId = $posProduct['id'];


                    /* ---------------- FETCH INVENTORY ---------------- */

                    $inventory = $this->inventoryModel
                        ->where('store_id', $storeId)
                        ->where('product_id', $posProductId)
                        ->first();

                    if (!empty($inventory)) {

                        $stockBefore = (float) $inventory->stock_qty;
                        $stockAfter = $stockBefore + $qty; // ✅ ADD STOCK

                        $this->inventoryModel->update($inventory->id, [
                            'stock_qty' => $stockAfter
                        ]);

                    } else {

                        $stockBefore = 0;
                        $stockAfter = $qty; // ✅ FIRST STOCK ENTRY

                        $this->inventoryModel->insert([
                            'store_id' => $storeId,
                            'product_id' => $posProductId,
                            'stock_qty' => $stockAfter,
                        ]);
                    }

                    /* ---------------- INSERT INVENTORY LOG ---------------- */

                    $this->inventoryLogsModel->insert([
                        'store_id' => $storeId,
                        'product_id' => $posProductId,
                        'type' => 'INVOICE_IN',
                        'qty_change' => $qty,
                        'stock_before' => $stockBefore,
                        'stock_after' => $stockAfter,
                        'remarks' => 'Dispatch Items Invoice Sync #' . $invReference,
                    ]);
                }
            }

            $this->db->transComplete();

            if ($this->db->transStatus() === false) {
                log_message('error', 'ERROR => Transaction Failed');
                return $this->fail('Transaction Failed');
            }

            return $this->respond([
                'status' => true,
                'message' => 'Invoice saved & inventory updated'
            ]);

        } catch (\Throwable $e) {
            log_message('error', 'ERROR => ' . $e->getMessage());
            return $this->respond([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }



}
