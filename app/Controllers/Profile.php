<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\GeneralSettingsModel;
use App\Models\StaffModel;
use App\Models\StoresModel;
use CodeIgniter\HTTP\ResponseInterface;

class Profile extends BaseController
{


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

    }

    public function index()
    {
        $header['title'] = 'Profile';
        $header['menu'] = 'profile';

        $data = [];
        if ($this->role == 'admin') {
            $data['user'] = db_connect()->table('stores')->where('id', $this->admin)->get()->getRow();
            return view('template/header', $header) . view('profile/index', $data) . view('template/footer');
        } else {
            $data['user'] = $this->staffModel->where('store_id', $this->admin)->find($this->id);
            return view('template/header', $header) . view('profile/staff', $data) . view('template/footer');
        }

    }

    public function saveProfileData()
    {
        try {
            //code...
            $input = $this->request->getVar();

            if ($this->role == 'admin') {
                $displayName = $input['name'] ?? '';
            } else {
                $username = $input['username'] ?? '';
                $name = $input['name'] ?? '';

                if (empty($name) || empty($username))
                    return $this->response->setJSON([
                        'status' => 'error',
                        'message' => 'Invalid Data Given!'
                    ]);

                $isExist = $this->staffModel
                    ->groupStart()
                    ->where('id !=', $this->id)
                    ->groupStart()
                    ->where('name', $name)
                    ->orWhere('username', trim($username))
                    ->groupEnd()
                    ->groupEnd()
                    ->countAllResults();

                if ($isExist > 0) {
                    return $this->response->setJSON([
                        'status' => 'error',
                        'message' => 'Staff already with this Name/Username!'
                    ]);
                }

                $this->staffModel->update(
                    $this->id,
                    [
                        'name' => $name,
                        'username' => $username
                    ]
                );

                return $this->response->setJSON([
                    'status' => 'success',
                    'message' => 'Updated Successfully!'
                ]);
            }



        } catch (\Throwable $th) {
            //throw $th;
            return $this->response->setJSON(['status' => 'error', 'message' => $th->getMessage()]);
        }
    }

    public function changePasswordStaff()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'GET') {
            return view('profile/modal/change_password');
        }

        try {
            //code...
            $input = $this->request->getVar();

            if ($this->role == 'admin') {
                $displayName = $input['name'] ?? '';
            } else {
                $password = $input['password'] ?? '';
                $old_password = $input['old_password'] ?? '';
                $staff = $this->staffModel->find($this->id);

                if (empty($old_password) || empty($password) || empty($staff)) {
                    return $this->response->setJSON([
                        'status' => 'error',
                        'message' => 'Invalid Data Given!'
                    ]);
                }

                if (md5($old_password) != $staff->password) {
                    return $this->response->setJSON([
                        'status' => 'error',
                        'message' => 'Wrong Password Given!'
                    ]);
                }

                if (md5($old_password) == md5($password)) {
                    return $this->response->setJSON([
                        'status' => 'error',
                        'message' => 'Please Try Different Password!'
                    ]);
                }

                $this->staffModel->update(
                    $this->id,
                    [
                        'password' => md5($password)
                    ]
                );

                return $this->response->setJSON([
                    'status' => 'success',
                    'message' => 'Updated Successfully!'
                ]);
            }



        } catch (\Throwable $th) {
            //throw $th;
            return $this->response->setJSON(['status' => 'error', 'message' => $th->getMessage()]);
        }

    }

}
