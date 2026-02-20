<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PaymentModeModel;
use App\Models\PosMenuCategoryModel;
use App\Models\PosMenuModel;
use App\Models\PosProductsModel;
use App\Models\StoreTaxModel;
use App\Services\ProductService;
use CodeIgniter\HTTP\ResponseInterface;

class AdminController extends BaseController
{
    private $noProductImage = 'assets/images/no-image.png';

    protected $db, $id, $name;
    private $company;
    private $productModel;
    private $menuModel;
    private $categoryModel;
    private $taxModel;
    private $productService;
    private $paymentModeModel;

    public function __construct()
    {
        // SESSIONS
        $session = session();

        if (!$session->has('admin')) {
            redirect()->to('/admin')->send();
            exit;
        }

        $this->name = $session->get('admin')['name'];
        $this->id = $session->get('admin')['id'];

        // DB & Tables
        $this->db = \Config\Database::connect();
        $this->company = $this->db->table('company');

        // MODELS
        $this->productModel = new PosProductsModel();
        $this->menuModel = new PosMenuModel();
        $this->categoryModel = new PosMenuCategoryModel();
        $this->taxModel = new StoreTaxModel();
        $this->paymentModeModel = new PaymentModeModel();

        // SERVICES
        $this->productService = new ProductService();

    }


    # Admin Dashboard
    public function dashboard()
    {
        $header['title'] = 'Dashboard';

        return view('admin/template/header', $header) . view('admin/dashboard') . view('admin/template/footer');
    }


    # ==================== PRODUCTS OPERATION ====================
    public function productsIndex()
    {
        $header['title'] = 'Products';

        $menus = $this->menuModel->findAll();
        $categories = $this->categoryModel->findAll();

        return view('admin/template/header', $header) . view('admin/products/index', compact('menus', 'categories')) . view('admin/template/footer');
    }

    public function fetchProducts()
    {
        try {
            //code...
            $menus = $this->menuModel->findAll();
            $categories = $this->categoryModel->findAll();

            $input = $this->request->getVar();

            $menuId = $input['menu'] ?? '';
            $cateId = $input['category'] ?? '';

            $menuIds = !empty($menuId) ? [$menuId] : [];
            $cateIds = !empty($cateId) ? [$cateId] : [];

            if (empty($menuIds)) {
                $menuIds = array_column($menus, 'id');
            }

            if (empty($cateIds)) {
                $cateIds = array_column($categories, 'id');
            }

            $products = $this->productService->fetchProducts($menuIds, $cateIds);

            if (empty($products))
                return $this->response->setJSON(['status' => 'error', 'message' => 'Data Not Found!']);


            $HTML = '';
            foreach ($products as $row) {

                $imageUrl = base_url($this->noProductImage);
                $file = $row['image_file'] ?? ''; // 'uploads/products/file.jpg'
                if ($file) {
                    $imageUrl = base_url($file);
                }

                $editUrl = "showMdModal('" . base_url('admin/products/update-product/') . $row['id'] . "','UPDATE PRODUCT')";
                $edit = '
                    <a onclick="' . $editUrl . '" class="btn btn-info btn-sm" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Edit">
                        <i class="fas fa-edit"></i>
                    </a>
                ';

                $status = $row['status'] == 1 ? '<span class="text-primary fw-bolder">Active</span>' : '<span class="text-danger fw-bolder">In-Active</span>';

                $HTML .= '
                    <tr>
                        <td>
                            <img src="' . $imageUrl . '" alt="' . ($row['name'] ?: '-') . '" class="img-fluid" style="max-height: 55px;">
                        </td>
                        <td>' . (ucfirst($row['name'] ?: '-')) . '</td>
                        <td>' . ($row['selling_price'] != 0 ? number_format($row['selling_price'], 2) : '-') . '</td>
                        <td>
                            ' . $status . '
                        </td>
                        <td>
                            ' . $edit . '
                        </td>
                    </tr>
                ';
            }

            return $this->response->setJSON(['status' => 'success', 'message' => 'Data Fetched!', 'data' => $HTML]);


        } catch (\Throwable $th) {
            //throw $th;
            return $this->response->setJSON(['status' => 'error', 'message' => $th->getMessage()]);
        }
    }

    public function updateProduct($id)
    {
        if ($this->request->getMethod() === 'GET') { // Open Modal

            $product = $this->productModel->find($id);
            $taxes = $this->taxModel
                ->where('status', 1)
                ->where('store_id', null)
                ->findAll();

            return view('admin/products/update_product', compact('product', 'taxes'));
        }

        try {

            $product = $this->productModel->find($id);

            if (!$product) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Product not found'
                ]);
            }

            if (
                !$this->validate([
                    'name' => 'required',
                    'selling_price' => 'required|decimal'
                ])
            ) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => implode(', ', $this->validator->getErrors())
                ]);
            }


            /* ---------------- FORM INPUTS ---------------- */

            $data = [
                'name' => $this->request->getPost('name'),
                'selling_price' => $this->request->getPost('selling_price'),
                'tax_id' => $this->request->getPost('tax_id'),
                // checkbox 
                'is_tax_inclusive' => $this->request->getPost('is_tax_inclusive') ? 1 : 0,
                'is_manual_inventory' => $this->request->getPost('is_manual_inventory') ? 1 : 0,
                'status' => $this->request->getPost('status') ? 1 : 0,
            ];

            /* ---------------- IMAGE UPLOAD ---------------- */

            $file = $this->request->getFile('productImage');

            if ($file && $file->getName() != '') {
                if ($file->isValid() && !$file->hasMoved()) {

                    $uploadPath = FCPATH . 'uploads/products/';

                    if (!is_dir($uploadPath)) {
                        mkdir($uploadPath, 0777, true);
                    }

                    $newName = $file->getRandomName();
                    $file->move($uploadPath, $newName);

                    // delete old image
                    if (!empty($product['image_file']) && file_exists(FCPATH . $product['image_file'])) {
                        unlink(FCPATH . $product['image_file']);
                    }

                    $data['image_file'] = 'uploads/products/' . $newName;
                }
            }


            /* ---------------- UPDATE PRODUCT ---------------- */

            $this->productModel->update($product['id'], $data);

            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Product updated successfully'
            ]);

        } catch (\Throwable $th) {

            return $this->response->setJSON([
                'status' => 'error',
                'message' => $th->getMessage()
            ]);
        }
    }

    # ==================== PAYMENT MODE OPERATION ====================
    public function paymentModeIndex()
    {
        $header['title'] = 'Payment Modes';

        return view('admin/template/header', $header)
            . view('admin/payment/modes/index')
            . view('admin/template/footer');
    }

    public function paymentModeOperations($id)
    {
        if ($_SERVER['REQUEST_METHOD'] == 'GET') {
            if (empty($id)) {
                return view('admin/payment/modes/add');
            } else {
                $edit = $this->paymentModeModel->find($id);
                return view('admin/payment/modes/edit', compact('edit'));
            }
        }

        try {
            //code...
            $input = $this->request->getVar();

            $name = $input['name'] ?? '';
            $status = isset($input['status']) ? 1 : 0;

            $data = [
                'name' => $name,
                'status' => $status
            ];

            if (empty($id)) {
                $isExist = $this->paymentModeModel->where('name', $name)->countAllResults();
                if ($isExist > 0) {
                    return $this->response->setJSON(['status' => 'error', 'message' => 'Payment Mode Already Exist!']);
                }
                $data['created_by'] = $this->id;
                $this->paymentModeModel->insert($data);
                return $this->response->setJSON(['status' => 'success', 'message' => 'Payment Mode Saved Successfully!']);
            }


            $isExist = $this->paymentModeModel->where('id !=', $id)->where('name', $name)->countAllResults();
            if ($isExist > 0) {
                return $this->response->setJSON(['status' => 'error', 'message' => 'Payment Mode Already Exist!']);
            }
            $data['updated_by'] = $this->id;
            $this->paymentModeModel->update($id, $data);

            return $this->response->setJSON(['status' => 'success', 'message' => 'Payment Mode Saved Successfully!']);


        } catch (\Throwable $th) {
            //throw $th;
            return $this->response->setJSON(['status' => 'error', 'message' => $th->getMessage()]);
        }

    }

    public function fetchPaymentModes()
    {
        try {
            //code...
            $modes = $this->paymentModeModel->orderBy('id', 'desc')->findAll();

            if (empty($modes))
                return $this->response->setJSON(['status' => 'error', 'message' => 'Data Not Found!']);


            $HTML = '';
            foreach ($modes as $i => $row) {

                $editUrl = "showMdModal('" . base_url('admin/payments/modes/save-mode/') . $row->id . "','UPDATE PAYMENT MODE')";
                $edit = '
                    <a onclick="' . $editUrl . '" class="btn btn-info btn-sm" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Edit">
                        <i class="fas fa-edit"></i>
                    </a>
                ';

                $status = $row->status == 1 ? '<span class="text-primary fw-bolder">Active</span>' : '<span class="text-danger fw-bolder">In-Active</span>';
                $addedBy = $row->is_store ? '<span class="text-primary fw-bolder">STORE</span>' : '<span class="text-info fw-bolder">ADMIN</span>';

                $HTML .= '
                    <tr>
                        <td>' . ($i + 1) . '</td>
                        <td>' . (ucfirst($row->name ?: '-')) . '</td>
                        <td>' . $addedBy . '</td>
                        <td>' . $status . '</td>
                        <td>
                            ' . $edit . '
                        </td>
                    </tr>
                ';
            }

            return $this->response->setJSON(['status' => 'success', 'message' => 'Data Fetched!', 'data' => $HTML]);


        } catch (\Throwable $th) {
            //throw $th;
            return $this->response->setJSON(['status' => 'error', 'message' => $th->getMessage()]);
        }
    }

    # ======================== TAX Functions ========================
    public function taxIndex()
    {
        $header['title'] = 'Taxes';

        return view('admin/template/header', $header)
            . view('admin/tax/index')
            . view('admin/template/footer');
    }
    
    public function taxOperations($id)
    {
        if ($_SERVER['REQUEST_METHOD'] == 'GET') {
            $data = [];
            if (empty($id)) {
                return view('admin/tax/modal/add_tax', $data);
            } else {
                $data['edit'] = $this->taxModel->find($id);
                return view('admin/tax/modal/edit_tax', $data);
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
                    'name' => $name,
                    'percentage' => $percentage,
                    'status' => $status,
                    'sub_divisions' => json_encode($subDivisions, JSON_UNESCAPED_UNICODE)
                ];

                // CREATE
                if (empty($id)) {

                    $data['created_by'] = $this->id;

                    $isExist = $this->taxModel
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
    public function fetchTaxes()
    {
        try {
            //code...
            $data = $this->taxModel->findAll();
            if (empty($data))
                return $this->response->setJSON(['status' => 'error', 'message' => 'Data Not Found!']);

            $HTML = '';
            foreach ($data as $index => $row) {
                $createdBy = '';
                $user = $this->company->getWhere(['id' => $row['created_by']])->getRow();
                if (!empty($user)) {
                    $name = !empty($user->diaply_name) ? $user->display_name : $user->name ?? '';
                    $createdBy = '<p class="mb-0">Created By ' . ucfirst($name) . '</p>';
                }
                $updatedBy = '';
                $user = $this->company->getWhere(['id' => $row['updated_by']])->getRow();
                if (!empty($user)) {
                    $name = !empty($user->diaply_name) ? $user->display_name : $user->name ?? '';
                    $updatedBy = '<p class="mb-0">Updated By ' . ucfirst($name) . '</p>';
                }

                $editUrl = "showMdModal('" . base_url('admin/tax/save-tax/') . $row['id'] . "','UPDATE TAX')";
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
                        <small>' . $createdBy . $updatedBy . '</small>
                        </td>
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

    # ======================== HELPERS ========================
    public function fetchMenuCategory()
    {
        try {

            $id = $this->request->getVar('menu') ?? [];

            if (empty($id)) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Menu id missing'
                ]);
            }

            $categories = $this->categoryModel->where('menu_id', $id)->findAll();

            return $this->response->setJSON([
                'status' => 'success',
                'data' => $categories
            ]);
        } catch (\Throwable $th) {

            return $this->response->setJSON([
                'status' => 'error',
                'message' => $th->getMessage()
            ]);
        }
    }


}
 