<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\GeneralSettingsModel;
use App\Models\StoresModel;
use App\Models\StoreTaxModel;

class Settings extends BaseController
{
    protected $db;
    protected $id, $name, $role, $admin, $storeId;

    private $storeModel, $taxModel;
    protected $generalSettingsModel;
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
        $this->generalSettingsModel = new GeneralSettingsModel();
        $this->taxModel = new StoreTaxModel();


    }
    // INDEX PAGE
    public function index()
    {
        $header['title'] = 'Settings';
        $header['menu'] = 'settings';

        return view('template/header', $header) . view('settings/index') . view('template/footer');
    }

    /* ===== BILLS SETTINGS ===== */
    public function billsSettingsIndex()
    {
        $header['title'] = 'Bill Settings';
        $settings = $this->generalSettingsModel->where('store_id', $this->admin)->first();
        return view('template/header', $header) . view('bills/settings', compact('settings')) . view('template/footer');
    }

    public function saveBillsGeneralSettings()
    {
        try {
            //code...
            $input = $this->request->getVar();

            $bill_prefix = $input['bill_prefix'] ?? '';
            $bill_suffix = $input['bill_suffix'] ?? '';

            $bill_suffix = strlen($bill_suffix) < 2 ? str_pad($bill_suffix, 2, '0', STR_PAD_LEFT) : $bill_suffix;
            $data = [
                'bill_prefix' => $bill_prefix,
                'bill_suffix' => $bill_suffix,
            ];

            $settings = $this->generalSettingsModel->where('store_id', $this->admin)->first();
            if (!empty($settings)) { # Update
                $check = $this->generalSettingsModel->update($this->admin, $data);
            } else { # Insert
                $data['store_id'] = $this->admin;
                $check = $this->generalSettingsModel->insert($data);
            }

            if ($check)
                return $this->response->setJSON(['status' => 'success', 'message' => 'Saved Successfully!']);
            else
                return $this->response->setJSON(['status' => 'error', 'message' => 'Unable to Save!!']);

        } catch (\Throwable $th) {
            //throw $th;
            return $this->response->setJSON(['status' => 'error', 'message' => $th->getMessage()]);
        }
    }


    /* ===== PRODUCT SETTINGS ===== */
    public function productSettingsIndex()
    {
        $header['title'] = 'Product Settings';
        $settings = $this->generalSettingsModel->where('store_id', $this->admin)->first();
        return view('template/header', $header) . view('products/settings', compact('settings')) . view('template/footer');
    }

    public function saveProductsGeneralSettings()
    {
        try {
            //code...
            $settings = $this->generalSettingsModel
                ->where('store_id', $this->admin)
                ->first();

            $data = [];

            // IMAGE UPLOAD
            $file = $this->request->getFile('default_product_image');
            if ($file && $file->isValid() && !$file->hasMoved()) {

                $uploadPath = FCPATH . 'uploads/settings/';

                // Delete old image
                if (!empty($settings->default_product_image)) {
                    $oldPath = $uploadPath . $settings->default_product_image;
                    if (is_file($oldPath)) {
                        unlink($oldPath);
                    }
                }

                $newName = $file->getRandomName();
                $file->move($uploadPath, $newName);
                $fullLocation = 'uploads/settings/' . $newName;
                $data['default_product_image'] = $fullLocation;
            }

            if (!empty($settings)) {
                $check = $this->generalSettingsModel
                    ->update($settings->id, $data);
            } else {
                $data['store_id'] = $this->admin;
                $check = $this->generalSettingsModel
                    ->insert($data);
            }

            return $this->response->setJSON([
                'status' => $check ? 'success' : 'error',
                'message' => $check ? 'Saved Successfully!' : 'Unable to Save!'
            ]);

        } catch (\Throwable $th) {
            //throw $th;
            return $this->response->setJSON(['status' => 'error', 'message' => $th->getMessage()]);
        }
    }

    public function deleteDefaultProductImage()
    {
        try {
            $settings = $this->generalSettingsModel
                ->where('store_id', $this->admin)
                ->first();

            if (empty($settings->default_product_image)) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'No image to delete'
                ]);
            }

            $path = FCPATH . 'uploads/settings/' . $settings->default_product_image;
            if (is_file($path)) {
                unlink($path);
            }

            $this->generalSettingsModel
                ->update($settings->id, ['default_product_image' => null]);

            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Image deleted successfully'
            ]);

        } catch (\Throwable $th) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => $th->getMessage()
            ]);
        }
    }


    # ======================== TAX Functions ========================
    public function taxSettingsIndex()
    {
        $header['title'] = 'Taxes';

        return view('template/header', $header)
            . view('tax/index')
            . view('template/footer');
    }

    public function saveTaxOperationsSettings($id)
    {
        if ($_SERVER['REQUEST_METHOD'] == 'GET') {
            $data = [];
            if (empty($id)) {
                return view('tax/modal/add_tax', $data);
            } else {
                $data['edit'] = $this->taxModel->find($id);
                return view('tax/modal/edit_tax', $data);
            }
        } else {
            try {

                $input = $this->request->getVar();

                $name = trim($input['name'] ?? '');
                $percentage = (float) ($input['percentage'] ?? 0);
                $status = isset($input['status']) ? 1 : 0;

                // Prepare Sub Divisions
                $subDivisions = [];

                if (!empty($input['sub_tax_name']) && !empty($input['sub_tax_percentage'])) {
                    foreach ($input['sub_tax_name'] as $key => $subName) {
                        $subName = trim($subName);
                        $subPerc = (float) ($input['sub_tax_percentage'][$key] ?? 0);
                        if ($subName !== '' && $subPerc > 0) {
                            $subDivisions[] = [
                                'name' => $subName,
                                'percentage' => $subPerc
                            ];
                        }
                    }
                }

                $data = [
                    'store_id' => $this->admin,
                    'name' => $name,
                    'percentage' => $percentage,
                    'status' => $status,
                    'sub_divisions' => json_encode($subDivisions, JSON_UNESCAPED_UNICODE)
                ];

                // CREATE
                if (empty($id)) {

                    $data['created_by'] = $this->id;

                    $isExist = $this->taxModel
                        ->where('store_id', $this->admin)
                        ->where('name', $name)
                        ->countAllResults();

                    if ($isExist > 0) {
                        return $this->response->setJSON([
                            'status' => 'error',
                            'message' => 'Tax already exists!'
                        ]);
                    }

                    $this->taxModel->insert($data);


                    return $this->response->setJSON([
                        'status' => 'success',
                        'message' => 'Tax added successfully!'
                    ]);
                }

                // UPDATE
                $data['updated_by'] = $this->id;

                $isExist = $this->taxModel
                    ->where('store_id', $this->admin)
                    ->where('id !=', $id)
                    ->where('name', $name)
                    ->countAllResults();

                if ($isExist > 0) {
                    return $this->response->setJSON([
                        'status' => 'error',
                        'message' => 'Tax already exists!'
                    ]);
                }

                $this->taxModel->update($id, $data);

                return $this->response->setJSON([
                    'status' => 'success',
                    'message' => 'Tax updated successfully!'
                ]);

            } catch (\Throwable $th) {

                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => $th->getMessage()
                ]);
            }
        }
    }

    # Fetch Machine Status
    public function fetchStoreTaxes()
    {
        try {
            //code...
            $data = $this->storeModel->storeTaxes($this->admin);
            if (empty($data))
                return $this->response->setJSON(['status' => 'error', 'message' => 'Data Not Found!']);

            $HTML = '';
            foreach ($data as $index => $row) {

                $editUrl = "showMdModal('" . base_url('settings/tax/save-tax/') . $row['id'] . "','UPDATE TAX')";
                $edit = '
                     <a onclick="' . $editUrl . '" class="btn btn-info btn-sm" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Edit">
                         <i class="fas fa-edit"></i>
                     </a>
                 ';

                $status = '<span class="text-primary fw-bolder">Active</span>';
                if ($row['status'] == 0) {
                    $status = '<span class="text-danger fw-bolder">In-Active</span>';
                }

                $subHtml = '';
                if (!empty($row['sub_divisions'])) {
                    $subs = json_decode($row['sub_divisions'], true);
                    if (is_array($subs) && count($subs) > 0) {
                        foreach ($subs as $sub) {
                            $subName = ucfirst($sub['name'] ?? '');
                            $subPerc = $sub['percentage'] ?? '';
                            $subHtml .= '<div class="text-muted ms-3">↳ ' . $subName . ' - ' . $subPerc . '%</div>';
                        }
                    }
                }

                $taxDisplay = ucfirst($row['name']) . ' (' . $row['percentage'] . '%)';

                $HTML .= '
                    <tr>
                        <td>' . ++$index . '</td>
                        <td>' . $taxDisplay . '</td>
                        <td>' . $subHtml . '</td>
                        <td>' . $status . '</td>
                        <td>
                            ' . $edit . '
                        </td>
                    </tr>
                ';
            }
            return $this->response->setJSON(['status' => 'success', 'message' => 'Data Fetched Successfully!', 'data' => $HTML]);

        } catch (\Throwable $th) {
            //throw $th;
            return $this->response->setJSON(['status' => 'error', 'message' => $th->getMessage()]);
        }
    }



    # ======================== General Functions ========================
    public function generalSettingsIndex()
    {
        $header['title'] = 'General Settings';
        $settings = $this->generalSettingsModel->where('store_id', $this->admin)->first();

        return view('template/header', $header)
            . view('settings/general', compact('settings'))
            . view('template/footer');
    }

    public function saveGeneralSettings()
    {
        try {
            //code...
            $input = $this->request->getVar();

            $shop_name = $input['shop_name'] ?? '';
            $gst_number = $input['gst_number'] ?? '';
            $fssai_number = $input['fssai_number'] ?? '';

            $data = [
                'shop_name' => $shop_name,
                'gst_number' => $gst_number,
                'fssai_number' => $fssai_number,
            ];

            $settings = $this->generalSettingsModel
                ->where('store_id', $this->admin)
                ->first();

            // IMAGE UPLOAD
            $file = $this->request->getFile('shop_logo');
            if ($file && $file->isValid() && !$file->hasMoved()) {

                $uploadPath = FCPATH . 'uploads/settings/';

                // Delete old image
                if (!empty($settings) && !empty($settings->shop_logo)) {
                    $oldPath = $uploadPath . $settings->shop_logo;
                    if (is_file($oldPath)) {
                        unlink($oldPath);
                    }
                }

                $newName = $file->getRandomName();
                $file->move($uploadPath, $newName);
                $fullLocation = 'uploads/settings/' . $newName;
                $data['shop_logo'] = $fullLocation;
            }


            if (!empty($settings)) { # Update
                $check = $this->generalSettingsModel->update($settings->id, $data);
            } else { # Insert
                $data['store_id'] = $this->admin;
                $check = $this->generalSettingsModel->insert($data);
            }

            if ($check)
                return $this->response->setJSON(['status' => 'success', 'message' => 'Saved Successfully!']);
            else
                return $this->response->setJSON(['status' => 'error', 'message' => 'Unable to Save!!']);


        } catch (\Throwable $th) {
            //throw $th;
            return $this->response->setJSON(['status' => 'error', 'message' => $th->getMessage()]);
        }
    }

    public function deleteShopLogo()
    {
        try {
            $settings = $this->generalSettingsModel
                ->where('store_id', $this->admin)
                ->first();

            if (empty($settings->shop_logo)) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'No image to delete'
                ]);
            }

            $path = FCPATH . 'uploads/settings/' . $settings->shop_logo;
            if (is_file($path)) {
                unlink($path);
            }

            $this->generalSettingsModel
                ->update($settings->id, ['shop_logo' => '']);

            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Image deleted successfully'
            ]);

        } catch (\Throwable $th) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => $th->getMessage()
            ]);
        }
    }


}
