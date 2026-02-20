<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\GeneralSettingsModel;
use App\Models\InventoryLogsModel;
use App\Models\InventoryModel;
use App\Models\PermissionModel;
use App\Models\PosProductMappingModel;
use App\Models\PosProductsModel;
use App\Models\StoresModel;
use App\Services\ProductService;
use CodeIgniter\HTTP\ResponseInterface;

class Inventory extends BaseController
{

    private $MENU_CODE = 3;
    private $permissionModel;


    protected $db;
    protected $id, $name, $role, $admin, $storeId;

    private $storeModel, $posProductMappingModel, $generalSettingsModel;

    private $productsModel, $productService, $inventoryModel, $inventoryLogsModel;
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
        $this->productsModel = new PosProductsModel();
        $this->posProductMappingModel = new PosProductMappingModel();
        $this->generalSettingsModel = new GeneralSettingsModel();
        $this->inventoryModel = new InventoryModel();
        $this->inventoryLogsModel = new InventoryLogsModel();

        /* ===== SERVICES ===== */
        $this->productService = new ProductService();


        /* ===== PERMISSIONS ===== */
        $this->permissionModel = new PermissionModel();
    }

    # Inventory
    public function index()
    {
        $header['title'] = 'Inventory';
        $data['products'] = $this->productService->fetchProducts($this->menuApproved, $this->categoriesApproved);


        $perm = $this->permissionModel->where('menu_code', $this->MENU_CODE)->first();
        $users = !empty($perm) && !empty($perm->users) ? explode(',', $perm->users) : [];

        if ($this->role == 'admin' || in_array($this->id, $users)) {
            return view('template/header', $header)
                . view('inventory/index', $data)
                . view('template/footer');
        } else {
            return redirect('profile');
        }

    }

    # Fetch Inventory
    public function fetchInventory()
    {
        try {
            //code...
            $inventory = $this->storeModel->fetchInventory($this->admin);
            if (empty($inventory))
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'No Data Found!'
                ]);

            $HTML = '';
            foreach ($inventory as $i => $row) {
                $product = $this->productsModel->find($row->product_id);
                $pName = !empty($product) && !empty($product['name']) ? ucfirst($product['name']) : '-';

                $lastUpdatedAt = $row->updated_at ? date('d-m-Y h:i A', strtotime($row->updated_at)) : '-';

                $view = '
                    <a href="' . base_url('inventory/view-inventory/') . $row->product_id . '" class="btn btn-info   btn-sm" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="View">
                        <i class="fas fa-eye"></i>
                    </a>
                ';

                $HTML .= '
                    <tr>
                        <td>' . ($i + 1) . '</td>
                        <td>' . $pName . '</td>
                        <td>' . $row->stock_qty . '</td>
                        <td>' . $lastUpdatedAt . '</td>
                        <td>
                            ' . $view . '
                        </td>
                    </tr>
                ';
            }
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Data Fetched Successfully!',
                'data' => $HTML
            ]);

        } catch (\Throwable $th) {
            //throw $th;
            return $this->response->setJSON([
                'status' => 'error',
                'message' => $th->getMessage()
            ]);
        }
    }

    # View Inventory
    public function viewLogs()
    {
        $header['title'] = 'Inventory Logs';
        $data['products'] = $this->productService->fetchProducts($this->menuApproved, $this->categoriesApproved);

        $perm = $this->permissionModel->where('menu_code', $this->MENU_CODE)->first();
        $users = !empty($perm) && !empty($perm->users) ? explode(',', $perm->users) : [];

        if ($this->role == 'admin' || in_array($this->id, $users)) {
            return view('template/header', $header)
                . view('inventory/view', $data)
                . view('template/footer');
        } else {
            return redirect('profile');
        }

    }

    public function viewInventory($id)
    {
        $header['title'] = 'Inventory Logs';
        $perm = $this->permissionModel->where('menu_code', $this->MENU_CODE)->first();
        $users = !empty($perm) && !empty($perm->users) ? explode(',', $perm->users) : [];

        if ($this->role == 'admin' || in_array($this->id, $users)) {
            return view('template/header', $header)
                . view('inventory/view_inventory', compact('id'))
                . view('template/footer');
        } else {
            return redirect('profile');
        }
    }

    public function fetchLogs($id)
    {
        try {
            //code...

            $input = $this->request->getVar();

            $product = $input['product'] ?? '';

            if (empty($id)) {
                $inventory = $this->storeModel->fetchInventoryLogs($this->admin);
            } else {
                $inventory = $this->storeModel->fetchInventoryLogsProduct($this->admin, $id);
            }

            if (empty($inventory))
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'No Data Found!'
                ]);

            $filteredData = $inventory;

            if (!empty($product) && $product != 'ALL') {
                $filteredData = [];

                foreach ($inventory as $row) {
                    if ($row->product_id == $product) {
                        $filteredData[] = $row;
                    }
                }
            }

            if (empty($filteredData)) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'No Data Found!'
                ]);
            }

            $inventory = $filteredData;
            $typeMap = [
                'INVOICE_IN' => [
                    'label' => '<span class="p-1 px-2 border border-success rounded text-success fw-bold">IN</span>',
                    'bg' => '#b7efc5'
                ],
                'SALE_OUT' => [
                    'label' => '<span class="p-1 px-2 border border-danger rounded text-danger fw-bold">OUT</span>',
                    'bg' => '#f9bec7'
                ],
                'BILL_UPDATE_SALE' => [
                    'label' => '<span class="p-1 px-2 border border-danger rounded text-danger fw-bold">UPDATE OUT</span>',
                    'bg' => '#ffd6d6'
                ],
                'BILL_UPDATE_RESTORE' => [
                    'label' => '<span class="p-1 px-2 border border-success rounded text-success fw-bold">RESTORE IN</span>',
                    'bg' => '#d8f3dc'
                ],
                'ADJUSTMENT' => [
                    'label' => '<span class="p-1 px-2 border border-info rounded text-info fw-bold">Adjustment</span>',
                    'bg' => '#ade8f4'
                ]
            ];



            $HTML = '';
            foreach ($inventory as $i => $row) {
                $product = $this->productsModel->find($row->product_id);
                $pName = !empty($product) && !empty($product['name']) ? ucfirst($product['name']) : '-';

                $lastUpdatedAt = $row->updated_at ? date('d-m-Y h:i A', strtotime($row->updated_at)) : '-';

                $typeData = $typeMap[$row->type] ?? $typeMap['ADJUSTMENT'];

                $type = $typeData['label'];
                $bg = $typeData['bg'];

                $HTML .= '
                    <tr style="background-color: ' . $bg . ';">
                        <td>' . date('d-m-Y h:i A', strtotime($row->created_at)) . '</td>
                        <td>' . $pName . '</td>
                        <td>' . $type . '</td>
                        <td>' . $row->stock_before . '</td>
                        <td>' . $row->qty_change . '</td>
                        <td>' . $row->stock_after . '</td>
                    </tr>
                ';
            }
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Data Fetched Successfully!',
                'data' => $HTML
            ]);

        } catch (\Throwable $th) {
            //throw $th;
            return $this->response->setJSON([
                'status' => 'error',
                'message' => $th->getMessage()
            ]);
        }
    }





}

