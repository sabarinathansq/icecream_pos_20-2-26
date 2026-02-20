<?php

namespace App\Controllers;

use App\Controllers\BaseController;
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
    private $pos_store_permission, $pos_products, $pos_custom_products, $pos_product_mapping;

    protected $product_mapping, $invoice, $invoiced_items, $inventory, $inventory_logs;


    public function __construct()
    {
        $this->db = \Config\Database::connect();

        $this->store = new StoresModel();
       
        $this->products = $this->db->table('products');      
        $this->pos_store_permission = new PosStorePermissionModel();

        $this->pos_product_mapping = new PosProductMappingModel();
        $this->pos_products = new PosProductsModel();
        $this->pos_custom_products = new PosCustomProductsModel();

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

            $storeExists = $this->db->table('stores')
                ->where('id', $store['id'])
                ->get()
                ->getRowArray();

            if (!$storeExists) {
                return $this->fail('Store not found');
            }

            // --- PERMISSION UPSERT ONLY ---
            $permExists = $this->pos_store_permission
                ->where('store_id', $store['id'])
                ->get()
                ->getRowArray();

            $permData = [
                'store_id' => $store['id'],
                'product_operations' => (int) $permission['product_operations'],
                'tax_change' => (int) $permission['tax_change'],
                'inventory_type' => (int) $permission['inventory_type'],
                'created_by' => $permission['created_by'],
                'status' => (int) $permission['status'],
            ];

            if ($permExists) {
                $this->pos_store_permission
                    ->where('store_id', $store['id'])
                    ->update($permData);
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
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    public function saveStoreAccess1()
    {
        try {
            $input = $this->request->getJSON(true);

            $store = $input['store'] ?? [];
            $permission = $input['permission'] ?? [];

            if (empty($store) || empty($permission)) {
                return $this->fail('No data received');
            }

            $builder = $this->db->table('stores');

            // Check if Store exists
            if (!empty($store['id'])) {

                $exists = $builder->where('id', $store['id'])->get()->getRowArray();
                if ($exists) {
                    $builder->where('id', $store['id'])->update([
                        'display_name' => $store['name'] ?? '',
                        'mobile_number' => $store['mobile_number'] ?? '',
                        'email' => $store['email'] ?? '',
                        'password' => $store['password'] != "" ? trim($store['password']) : $exists['password'],
                    ]);
                    $perm = $this->pos_store_permission->where('store_id', $exists['id'])->get()->getRow();
                    if (!empty($perm)) {
                        $update = [
                            'product_operations' => $perm->product_operations,
                            'tax_change' => $perm->tax_change,
                            'inventory_type' => $perm->inventory_type,
                            'created_by' => $perm->created_by,
                            'status' => $perm->status,
                        ];
                        $this->pos_store_permission->where('id', $perm->id)->update($update);
                    } else {
                        $insert = [
                            'store_id' => $store,
                            'product_operations' => $perm->product_operations,
                            'tax_change' => $perm->tax_change,
                            'inventory_type' => $perm->type,
                            'created_by' => $perm->created_by,
                            'status' => $perm->created_by,
                        ];
                        $this->pos_store_permission->insert($insert);
                    }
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

            $db = $this->db;
            $db->transStart();

            /* ----------------------------
             * 1. Insert Mapping
             * ---------------------------- */
            $mapping = $input['mapping'];

            $this->pos_product_mapping->insert([
                'menu' => $mapping['menu'],
                'menu_category' => $mapping['menu_category'],
                'pricing_category' => $mapping['pricing_category'],
                'product_category' => $mapping['product_category'],
                'created_by' => $mapping['created_by'] ?? 0,
            ]);

            $mapID = $this->db->insertID();

            /* ----------------------------
             * 2. Insert Existing Products
             * ---------------------------- */
            if (!empty($input['products'])) {
                foreach ($input['products'] as $prod) {

                    $this->pos_products->insert([
                        'map_id' => $mapID,
                        'product_id' => $prod['product_id'],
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

            /* ----------------------------
             * 3. Insert New / Custom Products
             * ---------------------------- */
            if (!empty($input['new_products'])) {
                foreach ($input['new_products'] as $row) {
                    $this->pos_custom_products->insert([
                        'map_id' => $mapID,
                        'name' => $row['name'],
                        'selling_price' => $row['selling_price'],
                        'tax_id' => $row['tax_id'],
                        'is_tax_inclusive' => $row['is_tax_inclusive'],
                        'is_manual_inventory' => $row['is_manual_inventory'],
                        'status' => $row['status'] ?? 1,
                        'created_by' => $row['created_by'] ?? 0,
                    ]);
                }
            }

            $db->transComplete();

            if ($db->transStatus() === false) {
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
                        'display_name' => $store['name'] ?? '',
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
     * Sync Invoice and Items
     * Method: POST
     * Endpoint: /api/sync-invoice
     */
    public function saveInvoice()
    {
        $data = $this->request->getJSON(true);

        $invoice = $data['invoice'];
        $items = $data['items'];
        $storeId = $data['store_id'];

        $isStorePresent = $this->store->getWhere(['id' => $storeId])->getRow();
        if (empty($isStorePresent))
            return $this->respond([
                'status' => false,
                'message' => "Store Unavailable!"
            ]);

        // Insert Invoice
        $invoice['store_id'] = $storeId;
        $invId = $this->invoice->insert($invoice);

        foreach ($items as $item) {

            $productId = $item['product_id'];
            $category_id = $item['category_id'];
            $variant = trim($item['variant_name']);
            $qty = $item['dispatch_quantity'];
            $price = $item['price'];

            // Step A: Make sure mapping exists
            $map = $this->product_mapping
                ->where('store_id', $storeId)
                ->where('product_id', $productId)
                ->where('variant_name', $variant)
                ->get()
                ->getRow();

            if (!$map) {
                $this->product_mapping->insert([
                    'store_id' => $storeId,
                    'product_id' => $productId,
                    'variant_name' => $variant,
                    'price' => $price,
                ]);
            } else {
                $this->product_mapping->where('id', $map->id)->update([
                    'price' => $price,
                ]);
            }

            // Step B: Update Inventory
            $inv = $this->inventory
                ->where('store_id', $storeId)
                ->where('product_id', $productId)
                ->where('variant_name', $variant)
                ->get()
                ->getRow();

            if (!$inv) {
                // First time stock
                $this->inventory->insert([
                    'store_id' => $storeId,
                    'product_id' => $productId,
                    'variant_name' => $variant,
                    'current_stock' => $qty
                ]);
            } else {
                // Add stock
                $this->inventory
                    ->set('current_stock', 'current_stock + ' . (int) $qty, false)
                    ->where('id', $inv->id)
                    ->update();
            }

            // Step C: Insert stock log
            $this->inventory_logs->insert([
                'store_id' => $storeId,
                'product_id' => $productId,
                'variant_name' => $variant,
                'type' => 'INVOICE_IN',
                'quantity' => $qty
            ]);

            // Step D: Save invoiced item
            $this->invoiced_items->insert([
                'invoice_id' => $invId,
                'dispatch_id' => $item['dispatch_id'],
                'order_id' => $item['order_id'],
                'product_id' => $productId,
                'category_id' => $category_id,
                'variant_name' => $variant,
                'price' => $item['price'],
                'dispatch_quantity' => $qty,
                'created_on' => date('Y-m-d H:i:s')
            ]);
        }


        return $this->respond([
            'status' => true,
            'message' => "Invoice synced successfully"
        ]);
    }




}
