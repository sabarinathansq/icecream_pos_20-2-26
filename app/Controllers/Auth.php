<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Auth extends BaseController
{
    protected $db, $id;
    private $store, $company, $pos_store_permission;

    public function __construct()
    {
        // DB & Tables
        $this->db = \Config\Database::connect();
        $this->store = $this->db->table('stores');
        $this->company = $this->db->table('company');
        $this->pos_store_permission = $this->db->table('pos_store_permission');

    }

    public function index()
    {
        return view('auth/login');
    }

    public function unauthorizedUser()
    {
        return view('auth/unauthorized');
    }

    public function checkUserStore()
    {
        try {
            //code...
            $input = $this->request->getVar();
            $mobile_number = $input['mobile_number'] ?? '';
            $password = $input['password'] ?? '';

            if (empty($mobile_number) || empty($password))
                return $this->response->setJSON(['status' => 'error', 'message' => 'Invalid Data Given!']);

            $password = md5($password);

            $login = $this->store
                ->where('mobile_number', $mobile_number)
                ->where('password', $password)
                ->get()
                ->getRow();

            if (!$login) {
                $mobileExists = $this->store->where('mobile_number', $mobile_number)->countAllResults();
                $passwordExists = $this->store->where('password', $password)->countAllResults();

                if ($mobileExists == 0) {
                    $message = "Mobile Number Doesn't Exist!"; // Mobile Does Not Exist
                } elseif ($passwordExists == 0) {
                    $message = "Wrong Password Given!"; // Password is Wrong
                } else {
                    $message = "Unable to Find User!"; // Details Mismatch
                }
                return $this->response->setJSON(['status' => 'error', 'message' => $message]);
            } else {
                // Successful login
                if ($login->status == 1) {

                    $array = [
                        'id' => $login->id,
                        'name' => $login->name,
                        'role' => 'admin',
                        'admin' => $login->id,
                    ];
                    session()->set('login', $array);
                    return $this->response->setJSON(['status' => 'success', 'message' => 'Login Successful!']);
                } else {
                    return $this->response->setJSON(['status' => 'error', 'message' => "You're not Authorized to Login!"]);
                }
            }

        } catch (\Throwable $th) {
            //throw $th;
            return $this->response->setJSON(['status' => 'error', 'message' => $th->getMessage()]);
        }
    }

    public function checkUser()
    {
        try {

            $input = $this->request->getVar();
            $login_id = $input['login_id'] ?? '';
            $password = $input['password'] ?? '';

            if (empty($login_id) || empty($password)) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Invalid Data Given!'
                ]);
            }

            $password = md5($password); // ⚠️ Upgrade later

            /* ================= STORE LOGIN (Admin) ================= */

            $storeLogin = $this->db->table('stores')
                ->where('mobile_number', $login_id)
                ->where('password', $password)
                ->get()
                ->getRow();

            if ($storeLogin) {

                if ($storeLogin->status != 1) {
                    return $this->response->setJSON([
                        'status' => 'error',
                        'message' => "You're not Authorized to Login!"
                    ]);
                }

                $permission = $this->pos_store_permission->getWhere(['store_id' => $storeLogin->id])->getRow();
                if (empty($permission))
                    return $this->response->setJSON(['status' => 'error', 'message' => "You're not Authorized to Login!"]);

                if ($permission->status != 1)
                    return $this->response->setJSON(['status' => 'error', 'message' => "You're not Authorized to Login!"]);


                session()->set('login', [
                    'id' => $storeLogin->id,
                    'name' => $storeLogin->name,
                    'role' => 'admin',
                    'admin' => $storeLogin->id
                ]);

                return $this->response->setJSON([
                    'status' => 'success',
                    'message' => 'Admin Login Successful!'
                ]);
            }

            /* ================= STAFF LOGIN ================= */

            $staffLogin = $this->db->table('staffs')
                ->where('username', $login_id)
                ->where('password', $password)
                ->get()
                ->getRow();

            if ($staffLogin) {

                if ($staffLogin->status != 1) {
                    return $this->response->setJSON([
                        'status' => 'error',
                        'message' => "You're not Authorized to Login!"
                    ]);
                }

                $permission = $this->pos_store_permission->getWhere(['store_id' => $staffLogin->store_id])->getRow();
                if (empty($permission))
                    return $this->response->setJSON(['status' => 'error', 'message' => "You're not Authorized to Login!"]);

                if ($permission->status != 1)
                    return $this->response->setJSON(['status' => 'error', 'message' => "You're not Authorized to Login!"]);


                session()->set('login', [
                    'id' => $staffLogin->id,
                    'name' => $staffLogin->name,
                    'role' => 'staff',
                    'admin' => $staffLogin->store_id,
                ]);

                return $this->response->setJSON([
                    'status' => 'success',
                    'message' => 'Staff Login Successful!'
                ]);
            }

            /* ================= NO LOGIN FOUND ================= */

            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Invalid Login Credentials!'
            ]);

        } catch (\Throwable $th) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => $th->getMessage()
            ]);
        }
    }


    public function logoutUser()
    {
        $session = session();
        session()->destroy();
        return redirect()->to('/login');
    }

    # ========================== ADMIN LOGIN =============================
    public function adminIndex()
    {
        return view('auth/admin');
    }

    public function checkAdminUser()
    {
        try {
            //code...
            $input = $this->request->getVar();
            $mobile_number = $input['mobile_number'] ?? '';
            $password = $input['password'] ?? '';

            if (empty($mobile_number) || empty($password))
                return $this->response->setJSON(['status' => 'error', 'message' => 'Invalid Data Given!']);

            $password = md5($password);

            $login = $this->company
                ->where('mobile_number', $mobile_number)
                ->where('password', $password)
                ->get()
                ->getRow();

            if (!$login) {
                $mobileExists = $this->company->where('mobile_number', $mobile_number)->countAllResults();
                $passwordExists = $this->company->where('password', $password)->countAllResults();

                if ($mobileExists == 0) {
                    $message = "Mobile Number Doesn't Exist!"; // Mobile Does Not Exist
                } elseif ($passwordExists == 0) {
                    $message = "Wrong Password Given!"; // Password is Wrong
                } else {
                    $message = "Unable to Find User!"; // Details Mismatch
                }
                return $this->response->setJSON(['status' => 'error', 'message' => $message]);

            } else {
                // Successful login
                if ($login->status == 1) {
                    $array = [
                        'id' => $login->id,
                        'name' => $login->name,
                    ];
                    session()->set('admin', $array);
                    return $this->response->setJSON(['status' => 'success', 'message' => 'Login Successful!']);
                } else {
                    return $this->response->setJSON(['status' => 'error', 'message' => "You're not Authorized to Login!"]);
                }
            }

        } catch (\Throwable $th) {
            //throw $th;
            return $this->response->setJSON(['status' => 'error', 'message' => $th->getMessage()]);
        }
    }
    # ========================== ADMIN LOGIN =============================

}
