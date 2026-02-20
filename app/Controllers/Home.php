<?php

namespace App\Controllers;

use App\Models\GeneralSettingsModel;
use App\Models\PermissionModel;
use App\Models\StaffModel;
use App\Models\StoresModel;

class Home extends BaseController
{
    private $MENU_CODE = 1;
    private $permissionModel;

    protected $db;
    protected $id, $name, $role, $admin, $storeId;

    private $storeModel, $staffModel, $generalSettingsModel;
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
        $this->staffModel = new StaffModel();
        $this->generalSettingsModel = new GeneralSettingsModel();


        /* ===== PERMISSIONS ===== */
        $this->permissionModel = new PermissionModel();

    }

    public function index()
    {
        $header['title'] = 'Dashboard';

        $perm = $this->permissionModel->where('menu_code', $this->MENU_CODE)->first();
        $users = !empty($perm) && !empty($perm->users) ? explode(',', $perm->users) : [];

        if ($this->role == 'admin' || in_array($this->id, $users)) {
            return view('template/header', $header)
                . view('index')
                . view('template/footer');
        } else {
            return redirect('profile');
        }


    }

}
