<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\CustomerModel;
use App\Models\StoresModel;

class Customer extends BaseController
{
    protected $db;
    protected $id, $name, $role, $admin;
    private $customerModel;
    public function __construct()
    {
        $session = session();

        $login = $session->get('login');

        /* ===== USER DATA ===== */
        $this->name = $login['name'];
        $this->id = $login['id'];
        $this->role = $login['role'];
        $this->admin = $login['admin'];


        /* ===== DB & MODELS ===== */
        $this->db = \Config\Database::connect();
        $this->customerModel = new CustomerModel();



    }


    public function saveCustomer()
    {
        try {
            $input = $this->request->getVar();

            $name = trim($input['name'] ?? '');
            $mobile_number = trim($input['mobile_number'] ?? '');

            if ($name == '' || $mobile_number == '') {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'All fields are required'
                ]);
            }

            $isExist = $this->customerModel
                ->where('store_id', $this->admin)
                ->where('mobile_number', $mobile_number)
                ->countAllResults();

            if ($isExist > 0) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Already we have customer with same Mobile Number'
                ]);
            }

            $data = [
                'store_id' => $this->admin,
                'name' => $name,
                'mobile_number' => $mobile_number
            ];

            $this->customerModel->insert($data);
            $newid = $this->customerModel->getInsertID();

            $customers = $this->customerModel
                ->where('store_id', $this->admin)
                ->findAll();

            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Customer Saved Successfully!',
                'customers' => $customers,
                'newid' => $newid
            ]);

        } catch (\Throwable $th) {

            return $this->response->setJSON([
                'status' => 'error',
                'message' => $th->getMessage()
            ]);
        }
    }



}
