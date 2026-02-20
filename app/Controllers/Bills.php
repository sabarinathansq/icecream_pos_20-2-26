<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\BillItemModel;
use App\Models\BillModel;
use App\Models\BillPaymentItemModel;
use App\Models\BillPaymentModel;
use App\Models\CustomerModel;
use App\Models\DayEndReportModel;
use App\Models\GeneralSettingsModel;
use App\Models\InventoryLogsModel;
use App\Models\InventoryModel;
use App\Models\PaymentModeModel;
use App\Models\PermissionModel;
use App\Models\PosProductMappingModel;
use App\Models\PosProductsModel;
use App\Models\StaffModel;
use App\Models\StoresModel;
use App\Models\StoreTaxModel;
use App\Services\ProductService;
use CodeIgniter\HTTP\ResponseInterface;

class Bills extends BaseController
{

    private $MENU_CODE = 2;
    private $permissionModel;

    protected $db;
    protected $id, $name, $role, $admin, $storeId;

    private $noProductImage = 'assets/images/no-image.png';
    private $defaultProductImage = 'assets/images/no-image.png';

    private $storeModel, $posProductMappingModel, $staffModel;
    protected $generalSettingsModel, $storeTaxModel;
    private $billModel, $billItemModel;
    protected $productModel, $inventoryModel, $inventoryLogsModel, $customerModel;
    private $paymentModeModel, $billPaymentModel, $billPaymentItemModel;
    private $dayEndReportModel;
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
        $this->staffModel = new StaffModel();
        $this->posProductMappingModel = new PosProductMappingModel();
        $this->generalSettingsModel = new GeneralSettingsModel();
        $this->storeTaxModel = new StoreTaxModel();
        $this->billModel = new BillModel();
        $this->billItemModel = new BillItemModel();
        $this->productModel = new PosProductsModel();

        $this->inventoryModel = new InventoryModel();
        $this->inventoryLogsModel = new InventoryLogsModel();
        $this->customerModel = new CustomerModel();
        $this->paymentModeModel = new PaymentModeModel();

        $this->billPaymentModel = new BillPaymentModel();
        $this->billPaymentItemModel = new BillPaymentItemModel();
        $this->dayEndReportModel = new DayEndReportModel();

        /* ===== SERVICES ===== */
        $this->productService = new ProductService();


        /* ===== IMAGE SET ===== */
        $settings = $this->generalSettingsModel->where('store_id', $this->admin)->first();
        if (!empty($settings) && $settings->default_product_image) {
            $this->defaultProductImage = $settings->default_product_image;
        }


        /* ===== PERMISSIONS ===== */
        $this->permissionModel = new PermissionModel();

    }

    /* ===== BILLING ===== */
    public function index()
    {
        $header['title'] = 'Bills';

        $perm = $this->permissionModel->where('menu_code', $this->MENU_CODE)->first();
        $users = !empty($perm) && !empty($perm->users) ? explode(',', $perm->users) : [];

        if ($this->role == 'admin' || in_array($this->id, $users)) {
            return view('template/header', $header) . view('bills/index') . view('template/footer');
        } else {
            return redirect('profile');
        }
    }

    public function openBillingPage()
    {
        $data = $header = [];
        $header['title'] = 'Billing';

        $type = $this->request->getVar('TYPE') ?? null;

        # GET Products
        $products = $this->productService->fetchMenuCategoryProducts($this->menuApproved, $this->categoriesApproved);
        $data['noImage'] = $this->noProductImage;
        $data['defaultImage'] = $this->defaultProductImage;

        $adminTaxes = $storeTaxes = [];
        $adminTaxes = $this->storeModel->adminTaxes();
        if ($this->updateTaxDetails) {
            $storeTaxes = $this->storeModel->storeTaxes($this->admin);
        }
        $data['taxes'] = array_merge($adminTaxes, $storeTaxes);
        $customers = $this->storeModel->customers($this->storeId);
        $data['customers'] = $customers;

        $data['menuProducts'] = $products;

        $data['paymentModes'] = $this->paymentModeModel->where('status', 1)->findAll();

        $perm = $this->permissionModel->where('menu_code', $this->MENU_CODE)->first();
        $users = !empty($perm) && !empty($perm->users) ? explode(',', $perm->users) : [];

        if ($this->role == 'admin' || in_array($this->id, $users)) {
            if ($type) {
                $fullHeader = array_merge($header, $data);
                return view('bills/pages/full_billing', $fullHeader);
            } else {
                return view('template/header', $header) . view('bills/pages/billing', $data) . view('template/footer');
            }
        } else {
            return redirect('profile');
        }
    }

    # Save Bill
    public function saveBill()
    {
        try {
            //code...

            $input = $this->request->getJSON(true);

            // print_r($input);
            // exit;

            $closed = $this->dayEndReportModel
                ->where('store_id', $this->storeId)
                ->where('date', date('Y-m-d'))
                ->first();

            if ($closed) {
                return response()->setJSON([
                    'status' => 'error',
                    'message' => 'Day already closed.'
                ]);
            }

            $type = $input['bill_type'] ?? '';

            if ($type && $type == 'final') {
                $res = $this->saveNewBill($input, 1);
                return $res;
            }
            if ($type && $type == 'draft') {
                $res = $this->saveNewBill($input, 0);
                return $res;
            }


            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Invalid Bill Type!'
            ]);

        } catch (\Throwable $th) {
            //throw $th;
            return $this->response->setJSON([
                'status' => 'error',
                'message' => $th->getMessage()
            ]);
        }
    }

    # NEW BILL
    public function saveNewBillOLD($data, $status)
    {
        try {


            $this->db->transStart();

            /* ---------- SETTINGS ---------- */

            $settings = $this->generalSettingsModel->where('store_id', $this->admin)->first();

            if (empty($settings)) {
                $this->generalSettingsModel->insert([
                    'store_id' => $this->admin,
                    'bill_prefix' => 'BILL',
                    'bill_suffix' => 1,
                    'created_by' => $this->admin
                ]);

                $settings = $this->generalSettingsModel->where('store_id', $this->admin)->first();
            }

            $prefix = $settings->bill_prefix ?? '';
            $suffix = $settings->bill_suffix ?? 0;
            $orderType = $data['order_type'] ?? 1;
            if ($data['order_type'] == 'take_away') { // Take away
                $orderType = 2;
            } else { // Dine In
                $orderType = 1;
            }

            /* ---------- CUSTOMER ---------- */

            $customerId = $data['customerId'] ?? null;

            /* ---------- TOTALS ---------- */

            $totals = $data['totals'] ?? [];
            $subtotal = $totals['subtotal'] ?? 0;
            $tax = $totals['tax'] ?? 0;
            $grand_total = $totals['grand_total'] ?? 0;

            /* ---------- ITEMS ---------- */

            $items = $data['items'] ?? [];

            /* ---------- SAVE BILL ---------- */

            $billData = [
                'store_id' => $this->admin,
                'created_by' => $this->id,
                'is_staff_created' => $this->role == 'staff' ? 1 : 0,
                'status' => $status,
                'customer_id' => $customerId,
                'order_type' => $orderType,
                'prefix' => $prefix,
                'suffix' => $suffix,
                'subtotal' => $subtotal,
                'tax' => $tax,
                'grand_total' => $grand_total,
            ];

            $billID = $this->billModel->insert($billData, true);

            /* ---------- INVENTORY CHECK ---------- */

            $inventoryEnabled = ($this->inventoryType == 2);

            foreach ($items as $row) {

                $productID = $row['product_id'] ?? 0;
                $quantity = (float) ($row['quantity'] ?? 0);
                $isManualInventory = $row['is_manual_inventory'] ?? 0;

                if (!$productID || $quantity <= 0)
                    continue;

                $product = $this->productModel->find($productID);
                if (empty($product))
                    continue;

                /* ---------- SAVE BILL ITEM ---------- */

                $billItem = [
                    'bill_id' => $billID,
                    'product_id' => $productID,
                    'price' => $row['price'],
                    'quantity' => $quantity,
                    'base_amount' => $row['base_amount'],
                    'tax_id' => $row['tax_id'],
                    'tax_percentage' => $row['tax_percentage'],
                    'tax_amount' => $row['tax_amount'],
                    'line_total' => $row['line_total'],
                    'is_tax_inclusive' => $row['is_tax_inclusive'],
                    'is_manual_inventory' => $isManualInventory,
                ];


                $this->billItemModel->insert($billItem);

                /* =====================================================
                   INVENTORY REDUCTION LOGIC
                ===================================================== */

                if (!$inventoryEnabled)
                    continue;

                if ($isManualInventory == 1)
                    continue;

                /* ----- FETCH INVENTORY ----- */

                $inventory = $this->inventoryModel
                    ->where('store_id', $this->storeId)
                    ->where('product_id', $productID)
                    ->first();

                if (!empty($inventory)) {

                    $stockBefore = (float) $inventory->stock_qty;
                    $stockAfter = $stockBefore - $quantity;

                    // Prevent negative stock (optional safety)
                    if ($stockAfter < 0) {
                        $stockAfter = 0;
                    }

                    $this->inventoryModel->update($inventory->id, [
                        'stock_qty' => $stockAfter,
                        'updated_by' => $this->id
                    ]);

                } else {

                    // If inventory not exists, assume 0
                    $stockBefore = 0;
                    $stockAfter = 0;

                    $this->inventoryModel->insert([
                        'store_id' => $this->storeId,
                        'product_id' => $productID,
                        'stock_qty' => 0,
                        'created_by' => $this->id
                    ]);
                }

                /* ----- INVENTORY LOG ----- */

                $this->inventoryLogsModel->insert([
                    'store_id' => $this->storeId,
                    'product_id' => $productID,
                    'type' => 'SALE_OUT',
                    'qty_change' => $quantity,
                    'stock_before' => $stockBefore,
                    'stock_after' => $stockAfter,
                    'remarks' => 'POS Bill #' . $prefix . $suffix,
                    'created_by' => $this->id
                ]);
            }

            /* ---------- INCREMENT BILL SUFFIX ---------- */

            $this->generalSettingsModel->update($settings->id, [
                'bill_suffix' => $suffix + 1
            ]);

            $this->db->transComplete();

            if ($this->db->transStatus() === false) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Bill Failed to Save'
                ]);
            }

            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Bill Saved Successfully!',
                'bill_id' => $billID
            ]);

        } catch (\Throwable $th) {

            return $this->response->setJSON([
                'status' => 'error',
                'message' => $th->getMessage()
            ]);
        }
    }

    public function saveNewBill($data, $status)
    {
        try {

            $this->db->transStart();

            /* ---------- SETTINGS ---------- */

            $settings = $this->generalSettingsModel
                ->where('store_id', $this->admin)
                ->first();

            if (empty($settings)) {

                $this->generalSettingsModel->insert([
                    'store_id' => $this->admin,
                    'bill_prefix' => 'BILL',
                    'bill_suffix' => 1,
                    'created_by' => $this->admin
                ]);

                $settings = $this->generalSettingsModel
                    ->where('store_id', $this->admin)
                    ->first();
            }

            $prefix = $settings->bill_prefix ?? '';
            $suffix = $settings->bill_suffix ?? 0;

            /* ---------- ORDER TYPE ---------- */

            $orderType = ($data['order_type'] ?? 'dine_in') == 'take_away' ? 2 : 1;

            /* ---------- CUSTOMER ---------- */

            $customerId = $data['customerId'] ?? null;

            /* ---------- TOTALS ---------- */
            $totals = $data['totals'] ?? [];

            $subtotal = $totals['subtotal'] ?? 0;
            $tax = $totals['tax'] ?? 0;
            $grand_total = $totals['grand_total'] ?? 0;

            /* ---------- ITEMS ---------- */

            $items = $data['items'] ?? [];

            /* ---------- SAVE BILL ---------- */

            $billData = [
                'store_id' => $this->admin,
                'created_by' => $this->id,
                'is_staff_created' => $this->role == 'staff' ? 1 : 0,
                'status' => $status,
                'customer_id' => $customerId,
                'order_type' => $orderType,
                'prefix' => $prefix,
                'suffix' => $suffix,
                'subtotal' => $subtotal,
                'tax' => $tax,
                'grand_total' => $grand_total,
            ];

            $billID = $this->billModel->insert($billData, true);

            /* SAVE BILL ITEMS + INVENTORY */

            $inventoryEnabled = ($this->inventoryType == 2);

            foreach ($items as $row) {

                $productID = $row['product_id'] ?? 0;
                $quantity = (float) ($row['quantity'] ?? 0);
                $isManualInventory = $row['is_manual_inventory'] ?? 0;

                if (!$productID || $quantity <= 0)
                    continue;

                /* ----- SAVE BILL ITEM ----- */

                $this->billItemModel->insert([
                    'bill_id' => $billID,
                    'product_id' => $productID,
                    'price' => $row['price'],
                    'quantity' => $quantity,
                    'base_amount' => $row['base_amount'],
                    'tax_id' => $row['tax_id'],
                    'tax_percentage' => $row['tax_percentage'],
                    'tax_amount' => $row['tax_amount'],
                    'line_total' => $row['line_total'],
                    'is_tax_inclusive' => $row['is_tax_inclusive'],
                    'is_manual_inventory' => $isManualInventory,
                ]);

                /* ----- INVENTORY ----- */

                if (!$inventoryEnabled || $isManualInventory == 1)
                    continue;

                $inventory = $this->inventoryModel
                    ->where('store_id', $this->storeId)
                    ->where('product_id', $productID)
                    ->first();

                $stockBefore = (float) ($inventory->stock_qty ?? 0);
                $stockAfter = max(0, $stockBefore - $quantity);

                if ($inventory) {
                    $this->inventoryModel->update($inventory->id, [
                        'stock_qty' => $stockAfter,
                        'updated_by' => $this->id
                    ]);
                } else {
                    $this->inventoryModel->insert([
                        'store_id' => $this->storeId,
                        'product_id' => $productID,
                        'stock_qty' => 0,
                        'created_by' => $this->id
                    ]);
                }

                $this->inventoryLogsModel->insert([
                    'store_id' => $this->storeId,
                    'product_id' => $productID,
                    'type' => 'SALE_OUT',
                    'qty_change' => $quantity,
                    'stock_before' => $stockBefore,
                    'stock_after' => $stockAfter,
                    'remarks' => 'POS Bill #' . $prefix . $suffix,
                    'created_by' => $this->id
                ]);
            }

            /* SAVE PAYMENT (ONLY FINAL BILL) */

            if (!empty($data['payment'])) {

                $payment = $data['payment'];

                $paymentID = $this->billPaymentModel->insert([
                    'store_id' => $this->admin,
                    'bill_id' => $billID,
                    'payment_type' => $payment['payment_type'],
                    'total_paid' => $payment['total_paid'],
                    'balance' => $payment['balance'],
                    'created_by' => $this->id
                ], true);

                /* ----- PAYMENT ITEMS ----- */

                $paymentItems = [];

                foreach ($payment['payments'] as $p) {
                    $paymentItems[] = [
                        'store_id' => $this->admin,
                        'bill_payment_id' => $paymentID,
                        'bill_id' => $billID,
                        'payment_mode_id' => $p['mode'],
                        'paid_amount' => $p['amount'],
                        'cash_given' => $p['cash_given'] ?? null,
                        'change_amount' => $p['change'] ?? null
                    ];
                }

                if (!empty($paymentItems)) {
                    $this->billPaymentItemModel->insertBatch($paymentItems);
                }
            }

            /* ---------- UPDATE SUFFIX ---------- */

            $this->generalSettingsModel->update($settings->id, [
                'bill_suffix' => $suffix + 1
            ]);

            $this->db->transComplete();

            if (!$this->db->transStatus()) {
                throw new \Exception('Bill Save Failed');
            }

            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Bill Saved Successfully!',
                'bill_id' => $billID
            ]);

        } catch (\Throwable $th) {

            return $this->response->setJSON([
                'status' => 'error',
                'message' => $th->getMessage()
            ]);
        }
    }

    # FETCH PDF
    public function fetchBills()
    {
        try {
            //code...
            $input = $this->request->getVar();
            $dateRange = $input['dateRange'] ?? '';

            if (empty($dateRange)) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Date range required'
                ]);
            }

            // Split range
            $dates = explode(' - ', $dateRange);

            $startDate = date('Y-m-d', strtotime($dates[0]));
            $endDate = date('Y-m-d', strtotime($dates[1]));

            // Fetch bills by date range
            $bills = $this->billModel
                ->where('store_id', $this->admin)
                ->where("DATE(created_at) >=", $startDate)
                ->where("DATE(created_at) <=", $endDate)
                ->orderBy('id', 'DESC')
                ->findAll();

            if (empty($bills))
                return $this->response->setJSON(['status' => 'error', 'message' => 'Data Not Found!']);

            $HTML = '';
            foreach ($bills as $row) {
                $prefix = $row->prefix ?? '';
                $suffix = $row->suffix ?? '';
                $grand_total = $row->grand_total ?? 0;

                $customerName = '';
                if (!empty($row->customer_id)) {
                    $customer = $this->customerModel->find($row->customer_id);
                    if (!empty($customer)) {
                        $customerName = $customer->name ?: '';
                    }
                }

                $createdAt = strtotime($row->created_at);
                $currentTime = time();

                $diffInSeconds = $currentTime - $createdAt;
                $diffInHours = $diffInSeconds / 3600;

                $allowEdit = $diffInHours <= 2;

                $status = $row->status == 1 ? '<span class="fw-bold text-success">BILL</span>' : '<span class="fw-bold text-warning">DRAFT</span>';
                $edit = '
                    <a href="' . base_url('bills/edit-bill/') . $row->id . '" class="btn btn-primary btn-sm" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="EDIT">
                        <i class="far fa-edit"></i>
                    </a>
                ';
                $pdf = '
                    <a target="_blank" href="' . base_url('bills/print-bill/') . $row->id . '" class="btn btn-info btn-sm" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="PDF">
                        <i class="far fa-file-pdf"></i>
                    </a>
                ';
                $pdfKot = '
                    <a target="_blank" href="' . base_url('bills/print-bill-kot/') . $row->id . '" class="btn btn-warning btn-sm" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="KOT PDF">
                        <i class="far fa-file-pdf"></i>
                    </a>
                ';
                $view = '
                    <a href="' . base_url('bills/view-bill/') . $row->id . '" class="btn btn-secondary btn-sm" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="VIEW">
                        <i class="far fa-eye"></i>
                    </a>
                ';
                if (!$row->status == 1) {
                    $pdfKot = '';
                    $pdf = '';
                }

                if (!$allowEdit) {
                    $edit = '';
                }

                $HTML .= '
                    <tr>
                        <td>' . ($prefix . ' - ' . $suffix) . '</td>
                        <td>' . (date('Y-m-d h:i A', strtotime($row->created_at))) . '</td>
                        <td>' . ($customerName ?: '-') . '</td>
                        <td>' . number_format($grand_total, 2) . '</td>
                        <td>' . $status . '</td>
                        <td>
                            ' . $edit . '
                            ' . $view . '
                            ' . $pdf . '
                            ' . $pdfKot . '
                        </td>
                    </tr>
                ';

            }

            return $this->response->setJSON(['status' => 'success', 'message' => 'Data Fetched', 'data' => $HTML]);


        } catch (\Throwable $th) {
            //throw $th;
            return $this->response->setJSON([
                'status' => 'error',
                'message' => $th->getMessage()
            ]);
        }
    }

    # VIEW BILL
    public function viewBill($id)
    {
        $data = [];
        $title = 'View Bill';
        $bill = $this->billModel
            ->where('store_id', $this->admin)
            ->find($id);

        if (!$bill)
            return redirect('bills');

        $billItems = $this->billModel->items($bill->id);

        $data['bill'] = $bill;

        $billNo = ($bill->prefix ?? 'BILL') . '-' .
            str_pad($bill->suffix ?? $bill->id, 4, '0', STR_PAD_LEFT);

        $customerName = '';
        if (!empty($bill->customer_id)) {
            $customer = $this->customerModel->find($bill->customer_id);
            if (!empty($customer)) {
                $customerName = $customer->name ?: '';
            }
        }

        $billedBy = $billUpdatedBy = '';
        if ($bill->is_staff_created == 1) {
            $billedBy = $this->getUserName($this->staffModel, $bill->created_by, 'name');
        } else {
            $billedBy = $this->getUserNameArray($this->storeModel, $bill->created_by, 'display_name');
        }


        if (!empty($bill->updated_at)) {
            if ($bill->is_staff_updated == 1) {
                $name = $this->getUserName($this->staffModel, $bill->updated_by, 'name');
            } else {
                $name = $this->getUserNameArray($this->storeModel, $bill->updated_by, 'display_name');
            }

            $billUpdatedBy = '
                <tr>
                    <th>Bill Updated By</th>
                    <td>
                        ' . $name . ' ' . date('d-m-Y h:i A', strtotime($bill->updated_at)) . '
                    </td>
                </tr>
            ';
        }

        $orderType = '';
        if ($bill->order_type == 1) { // DINE IN
            $orderType = ' <span class="text-primary fw-bold">DINE IN</span> ';
        } else {
            $orderType = ' <span class="text-primary fw-bold">TAKE AWAY</span> ';
        }




        $data['billDetails'] = '
            <table class="table table-striped table-bordered">
                <tbody>
                    <tr>
                        <th width="50%">Bill ID</th>
                        <td width="50%">' . $billNo . '</td>
                    </tr>
                    <tr>
                        <th>Customer</th>
                        <td>' . ucfirst($customerName ?: '-') . '</td>
                    </tr>
                    <tr>
                        <th>Billed Date</th>
                        <td>' . date('d-m-Y h:i A', strtotime($bill->created_at)) . '</td>
                    </tr>
                    <tr>
                        <th>Order Type</th>
                        <td>' . $orderType . '</td>
                    </tr>


                    <tr>
                        <th>Billed By</th>
                        <td>' . $billedBy . '</td>
                    </tr>
                    ' . $billUpdatedBy . '
                </tbody>
            </table>
        ';

        $data['itemsDetails'] = $this->getBilledItems($id);

        $data['paymentDetails'] = $this->getPaymentDetails($id);


        $perm = $this->permissionModel->where('menu_code', $this->MENU_CODE)->first();
        $users = !empty($perm) && !empty($perm->users) ? explode(',', $perm->users) : [];

        if ($this->role == 'admin' || in_array($this->id, $users)) {
            return view('template/header', compact('title'))
                . view('bills/pages/view', $data)
                . view('template/footer');
        } else {
            return redirect('profile');
        }
    }

    public function getBilledItems($id)
    {
        $HTML = '';
        $items = $this->billModel->items($id);

        $subTotal = 0;
        $taxTotal = 0;
        $grandTotal = 0;

        if (!empty($items)) {

            $HTML .= '
            <div class="table-responsive">
                <table class="table table-sm table-bordered align-middle">
                    <thead>
                        <tr>
                            <th>Product </th>
                            <th class="text-center">Qty</th>
                            <th class="text-end">Rate</th>
                            <th class="text-end">Tax</th>
                            <th class="text-end">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
            ';
            $totalQty = 0;

            foreach ($items as $row) {

                $product = $this->productModel->find($row->product_id);
                if (empty($product))
                    continue;

                $pName = $product['name'] ?? 'Unknown';

                $qty = $row->quantity ?? 1;
                $price = $row->price ?? 0;
                $tax = $row->tax_amount ?? 0;
                $amount = ($row->line_total ?? 0) - $tax;

                $subTotal += $amount;
                $taxTotal += $tax;
                $grandTotal += $amount + $tax;

                $totalQty += $qty;

                $HTML .= '
                    <tr>
                        <td>' . esc($pName) . '</td>
                        <td class="text-center">' . $qty . '</td>
                        <td class="text-end">' . number_format($price, 2) . '</td>
                        <td class="text-end">' . number_format($tax, 2) . '</td>
                        <td class="text-end">' . number_format($row->line_total, 2) . '</td>
                    </tr>
                ';
            }

            $HTML .= '
                    </tbody>
                    <tfoot>
                        <tr>
                            <th class="text-end">Total Quantity</th>
                            <th class="text-center">' . $totalQty . '</th>
                            <th colspan="2" class="text-end">Sub Total</th>
                            <th class="text-end">' . number_format($subTotal, 2) . '</th>
                        </tr>
                        <tr>
                            <th colspan="4" class="text-end">Tax Total</th>
                            <th class="text-end">' . number_format($taxTotal, 2) . '</th>
                        </tr>
                        <tr class="bg-gray">
                            <th colspan="4" class="text-end">Grand Total ₹</th>
                            <th class="text-end">' . number_format($grandTotal, 2) . '</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
            ';
        } else {
            $HTML = '
                <div class="card">
                    <div class="card-body text-center">
                        <p class="mb-0">No Items Found</p>
                    </div>
                </div>
            ';
        }

        return $HTML;
    }

    public function getPaymentDetails($billID)
    {
        $payment = $this->billPaymentModel
            ->where('bill_id', $billID)
            ->first();

        if (empty($payment)) {
            return '';
        }

        $items = $this->billPaymentItemModel
            ->select('
                bill_payment_items.*,
                payment_modes.name AS mode_name
            ')
            ->join('payment_modes', 'payment_modes.id = bill_payment_items.payment_mode_id', 'left')
            ->where('bill_payment_items.bill_payment_id', $payment->id)
            ->findAll();

        /* ---------- BUILD HTML ---------- */

        $html = '
            <div class="card mt-3 border">
                <div class="card-header fw-bold">
                    Payment Details
                </div>
    
                <div class="card-body">
    
                    <div class="mb-2">
                        <strong>Payment Type :</strong> ' . ucfirst($payment->payment_type) . '
                    </div>
    
                    <div class="mb-2">
                        <strong>Total Paid :</strong> ₹' . number_format($payment->total_paid, 2) . '
                    </div>
    
                    <div class="mb-3 d-none">
                        <strong>Balance :</strong> ₹' . number_format($payment->balance, 2) . '
                    </div>
    
                    <table class="table table-sm table-bordered">
                        <thead>
                            <tr>
                                <th>Mode</th>
                                <th>Paid</th>
                            </tr>
                        </thead>
                        <tbody>
        ';

        foreach ($items as $item) {
            $html .= '
                <tr>
                    <td>' . ucfirst($item->mode_name) . '</td>
                    <td class="text-end">' . number_format($item->paid_amount, 2) . '</td>
                </tr>
            ';
        }
        $html .= '
            <tr>
                <th>Total ₹</th>
                <th class="text-end">' . number_format($payment->total_paid, 2) . '</th>
            </tr>
        ';

        $html .= '
                        </tbody>
                    </table>
    
                </div>
            </div>
        ';

        return $html;
    }



    # BILL PDF
    public function printBillPDF($id)
    {
        require_once FCPATH . 'vendor/autoload.php';

        $mpdf = new \Mpdf\Mpdf([
            'mode' => 'utf-8',
            'format' => [80, 200],
            'margin_top' => 4,
            'margin_bottom' => 4,
            'margin_left' => 4,
            'margin_right' => 4,
        ]);

        $store = $this->storeModel->find($this->admin);

        $storeName = '';
        if (!empty($store)) {
            $storeName = $store['name'];
        }

        $settings = $this->generalSettingsModel
            ->where('store_id', $this->admin)
            ->first();
        $gst = $fssai = $logo = '';
        if (!empty($settings)) {
            if (!empty($settings->shop_name)) {
                $storeName = $settings->shop_name ?? '';
            }
            if (!empty($settings->gst_number)) {
                $gst = '
                    <p class="mb-0">
                        GST - ' . ($settings->gst_number ?? '') . '
                    </p>
                ';
            }
            if (!empty($settings->fssai_number)) {
                $fssai = '
                    <p class="mb-0">
                        FSSAI - ' . ($settings->fssai_number ?? '') . '
                    </p>
                ';
            }
            if (!empty($settings->shop_logo)) {
                if (file_exists(FCPATH . $settings->shop_logo)) {
                    $file = base_url($settings->shop_logo);
                    $logo = '
                        <td width="25%">
                            <img src="' . $file . '" alt="LOGO" class="logo">
                        </td>
                    ';
                }
            }
        }


        /* ---------- FETCH BILL ---------- */

        $bill = $this->billModel
            ->where('store_id', $this->admin)
            ->find($id);

        if (!$bill)
            return;

        $billItems = $this->billModel->items($bill->id);

        /* ---------- CALCULATIONS ---------- */

        $taxSummary = [];
        $subTotal = 0;
        $totalTax = 0;
        $totalQty = 0;

        foreach ($billItems as $item) {

            $baseAmount = (float) ($item->base_amount ?? 0);
            $taxAmount = (float) ($item->tax_amount ?? 0);
            $lineTotal = (float) ($item->line_total ?? 0);

            $subTotal += $baseAmount;
            $totalTax += $taxAmount;
            $totalQty += $item->quantity;

            $taxId = $item->tax_id ?? 0;
            $taxPercent = $item->tax_percentage ?? 0;

            if ($taxId > 0) {

                if (!isset($taxSummary[$taxId])) {

                    $tax = $this->storeTaxModel->find($taxId);

                    $taxSummary[$taxId] = [
                        'name' => $tax['name'] ?? 'Tax',
                        'percent' => $taxPercent,
                        'amount' => 0
                    ];
                }

                $taxSummary[$taxId]['amount'] += $taxAmount;
            }


            // Store for print
            $item->lineAmount = $lineTotal;
            $item->taxAmount = $taxAmount;
        }

        $customerInfo = '';
        if (!empty($bill->customer_id)) {
            $customer = $this->customerModel->find($bill->customer_id);
            if (!empty($customer)) {
                $customerName = $customer->name ?: '';
                $customerInfo = 'Customer : ' . $customer->name . '<br>';
            }
        }


        /* ---------- BILL NUMBER ---------- */

        $billNo = ($bill->prefix ?? 'BILL') . '-' .
            str_pad($bill->suffix ?? $bill->id, 4, '0', STR_PAD_LEFT);

        /* ---------- HTML ---------- */

        $HTML = '
            <style>
                body{
                    font-family: monospace;
                    font-size: 10px;
                }

                .table{
                    width:100%;
                    border-collapse: collapse;
                }

                .table th{
                    border-bottom:1px solid #000;
                    text-align:left;
                    padding:2px 0;
                }

                .table td{
                    padding:2px 0;
                }

                .right{text-align:right;}
                .center{text-align:center;}
                .line{
                    border-top:1px solid #000;
                    margin:4px 0;
                }
                .logo {
                    width: auto;
                    max-height: 50px;
                }
                .mb-0{margin-bottom: 6px;}
            </style>

            <div> 
                <table class="table">
                    <tbody>
                        <tr>
                            ' . $logo . '
                            <td width="' . (!empty($logo) ? 75 : 100) . '%">
                                <p class="mb-0" style="font-size: 14px;">
                                    <b>' . (ucfirst($storeName)) . '</b>    
                                </p>
                                ' . $gst . '
                                ' . $fssai . '
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="line"></div>


            <div style="text-align:start;">
                ' . $customerInfo . '
                Bill No : ' . $billNo . '<br>
                Date : ' . date('d-m-Y h:i A', strtotime($bill->created_at)) . '
            </div>

            <div class="line"></div>

            <table class="table">
            <thead>
            <tr>
                <th width="50%">Item</th>
                <th width="35%" style="text-align:center;">Qty</th>
                <th width="25%" style="text-align:right;">Amount</th>
            </tr>
            </thead>
            <tbody>
        ';


        /* ---------- ITEMS ---------- */

        foreach ($billItems as $item) {

            $product = $this->productModel->find($item->product_id);
            $pName = !empty($product) && $product['name'] ? $product['name'] : 'Unknown Product';

            $HTML .= '
                <tr>
                    <td>' . esc($pName ?? '') . '</td>
                    <td class="center">' . $item->quantity . '</td>
                    <td class="right">' . number_format($item->lineAmount, 2) . '</td>
                </tr>
            ';
        }

        /* ---------- SUMMARY ---------- */

        $grandTotal = $subTotal + $totalTax;

        $HTML .= '
            </tbody>
            </table>

            <div class="line"></div>

            <table width="100%">
                <tr>
                    <td>Sub Total</td>
                    <td class="right">' . number_format($subTotal, 2) . '</td>
                </tr>
                <tr>
                    <td>Total Tax</td>
                    <td class="right">' . number_format($totalTax, 2) . '</td>
                </tr>
                <tr>
                    <td><b>Grand Total</b></td>
                    <td class="right"><b>' . number_format($grandTotal, 2) . '</b></td>
                </tr>
            </table>
        ';

        $HTML .= '
            <div class="line"></div>

            <b>Tax Summary</b><br>

            <table width="100%">';

        foreach ($taxSummary as $tax) {

            $HTML .= '
                    <tr>
                        <td>' . esc($tax['name']) . ' (' . $tax['percent'] . '%)</td>
                        <td class="right">' . number_format($tax['amount'], 2) . '</td>
                    </tr>
                ';
        }


        $HTML .= '</table>';



        $HTML .= '
            <div class="line"></div>

            <table width="100%">
                <tr>
                    <td>Sub Total</td>
                    <td class="right">' . number_format($subTotal, 2) . '</td>
                </tr>

                <tr>
                    <td>Tax</td>
                    <td class="right">' . number_format($totalTax, 2) . '</td>
                </tr>

                <tr>
                    <td><strong>Net Amount</strong></td>
                    <td class="right"><strong>' . number_format($grandTotal, 2) . '</strong></td>
                </tr>
            </table>

            <div class="line"></div>

            Total Qty : ' . number_format($totalQty ?? 0, 2) . '

            <div class="line"></div>

            <div class="center">
                Thank You! Visit Again
            </div>
        ';

        /* ---------- OUTPUT ---------- */

        $mpdf->WriteHTML($HTML);
        $mpdf->SetTitle('Bill PDF');

        if (ob_get_length())
            ob_end_clean();

        $fileName = $billNo . '.pdf';

        $mpdf->Output($fileName, 'I');
        exit;
    }

    # BILL KOT PDF
    public function printKOTPDF($id)
    {
        require_once FCPATH . 'vendor/autoload.php';

        $mpdf = new \Mpdf\Mpdf([
            'mode' => 'utf-8',
            'format' => [80, 200],
            'margin_top' => 4,
            'margin_bottom' => 4,
            'margin_left' => 4,
            'margin_right' => 4,
        ]);

        /* ---------- STORE ---------- */

        $store = $this->storeModel->find($this->admin);
        $storeName = $store['name'] ?? 'STORE';

        /* ---------- BILL ---------- */

        $bill = $this->billModel
            ->where('store_id', $this->admin)
            ->find($id);

        if (!$bill)
            return;

        $billItems = $this->billModel->items($bill->id);

        /* ---------- CALCULATE QTY ---------- */

        $totalQty = 0;
        foreach ($billItems as $item) {
            $totalQty += $item->quantity;
        }

        /* ---------- KOT NUMBER ---------- */

        $kotNo = 'KOT-' . str_pad($bill->id, 4, '0', STR_PAD_LEFT);

        /* ---------- CUSTOMER ---------- */

        $customerInfo = '';
        if (!empty($bill->customer_id)) {
            $customer = $this->customerModel->find($bill->customer_id);
            if (!empty($customer)) {
                $customerInfo = 'Customer : ' . $customer->name . '<br>';
            }
        }

        $settings = $this->generalSettingsModel
            ->where('store_id', $this->admin)
            ->first();

        $gst = $fssai = $logo = '';
        if (!empty($settings)) {
            if (!empty($settings->shop_name)) {
                $storeName = $settings->shop_name ?? '';
            }
            if (!empty($settings->gst_number)) {
                $gst = '
                    <p class="mb-0">
                        GST - ' . ($settings->gst_number ?? '') . '
                    </p>
                ';
            }
            if (!empty($settings->fssai_number)) {
                $fssai = '
                    <p class="mb-0">
                        FSSAI - ' . ($settings->fssai_number ?? '') . '
                    </p>
                ';
            }
            if (!empty($settings->shop_logo)) {
                if (file_exists(FCPATH . $settings->shop_logo)) {
                    $file = base_url($settings->shop_logo);
                    $logo = '
                        <td width="25%">
                            <img src="' . $file . '" alt="LOGO" class="logo">
                        </td>
                    ';
                }
            }
        }

        /* ---------- HTML ---------- */

        $HTML = '
            <style>
                body{
                    font-family: monospace;
                    font-size: 10px;
                }

                .center{text-align:center;}
                .right{text-align:right;}
                .line{
                    border-top:1px solid #000;
                    margin:5px 0;
                }

                table{
                    width:100%;
                    border-collapse: collapse;
                }

                th{
                    border-bottom:1px solid #000;
                    text-align:left;
                    padding:3px 0;
                }

                td{
                    padding:2px 0;
                    vertical-align:top;
                }
                .logo {
                    width: auto;
                    max-height: 50px;
                }
                .mb-0{margin-bottom: 6px;}
            </style>

            <div> 
                <table class="table">
                    <tbody>
                        <tr>
                            ' . $logo . '
                            <td width="' . (!empty($logo) ? 75 : 100) . '%">
                                <p class="mb-0" style="font-size: 14px;">
                                    <b>' . (ucfirst($storeName)) . '</b>    
                                </p>
                                ' . $gst . '
                                ' . $fssai . '
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="line"></div>

            Date : ' . date('d-m-Y h:i A', strtotime($bill->created_at)) . '<br>
            ' . $customerInfo . '

            <div class="line"></div>

            <table>
                <thead>
                    <tr>
                        <th width="15%">S.No</th>
                        <th width="60%">Item Name</th>
                        <th width="25%" class="right">Qty</th>
                    </tr>
                </thead>
            <tbody>
        ';


        /* ---------- ITEMS ---------- */

        $sl = 1;
        foreach ($billItems as $item) {

            $product = $this->productModel->find($item->product_id);
            $pName = !empty($product) ? $product['name'] : 'Unknown Item';

            $HTML .= '
                <tr>
                    <td>' . $sl++ . '</td>
                    <td>' . esc($pName) . '</td>
                    <td class="right">' . $item->quantity . '</td>
                </tr>
            ';
        }


        $HTML .= '
            </tbody>
            </table>

            <div class="line"></div>

            <div class="right">
                <strong>Total Items : ' . $totalQty . '</strong>
            </div>

            <div class="line"></div>
        ';


        /* ---------- OUTPUT ---------- */

        $mpdf->WriteHTML($HTML);
        $mpdf->SetTitle('KOT PDF');

        if (ob_get_length())
            ob_end_clean();

        $fileName = $kotNo . '.pdf';
        $mpdf->Output($fileName, 'I');
        exit;
    }

    # UPDATE BILL
    public function openEditBill($id)
    {
        $data = $header = [];
        $header['title'] = 'Edit Bill';

        $type = $this->request->getVar('TYPE') ?? null;

        # GET Products
        $products = $this->productService->fetchMenuCategoryProducts($this->menuApproved, $this->categoriesApproved);
        $data['noImage'] = $this->noProductImage;
        $data['defaultImage'] = $this->defaultProductImage;

        $adminTaxes = $storeTaxes = [];
        $adminTaxes = $this->storeModel->adminTaxes();
        if ($this->updateTaxDetails) {
            $storeTaxes = $this->storeModel->storeTaxes($this->admin);
        }
        $data['taxes'] = array_merge($adminTaxes, $storeTaxes);
        $customers = $this->storeModel->customers($this->storeId);
        $data['customers'] = $customers;

        $data['menuProducts'] = $products;

        $bill = $this->billModel->where('store_id', $this->admin)->find($id);

        if (empty($bill)) {
            return redirect('bills');
        }

        $createdAt = strtotime($bill->created_at);
        $currentTime = time();

        $diffInSeconds = $currentTime - $createdAt;
        $diffInHours = $diffInSeconds / 3600;

        $allowEdit = $diffInHours <= 2;
        if (!$allowEdit) {
            return redirect('bills');
        }


        $billItems = $this->billModel->items($bill->id);

        $formattedItems = array_map(function ($item) {

            $product = $this->productModel->find($item->product_id);
            $pName = !empty($product) && $product['name'] ? $product['name'] : 'Unknown Product';

            return [
                'id' => $item->product_id,
                'name' => $pName,
                'price' => (float) $item->price,
                'quantity' => (int) $item->quantity,
                'taxId' => (int) $item->tax_id,
                'isTaxInclusive' => (int) $item->is_tax_inclusive,
                'isManualInventory' => (int) $item->is_manual_inventory
            ];
        }, $billItems);



        $data['bill'] = $bill;
        $data['billItems'] = $formattedItems;
        $data['paymentModes'] = $this->paymentModeModel->where('status', 1)->findAll();
        $data['paymentDetails'] = $this->getPaymentDetailsRaw($bill->id);


        $perm = $this->permissionModel->where('menu_code', $this->MENU_CODE)->first();
        $users = !empty($perm) && !empty($perm->users) ? explode(',', $perm->users) : [];

        if ($this->role == 'admin' || in_array($this->id, $users)) {
            if ($type) {
                $fullHeader = array_merge($header, $data);
                return view('bills/pages/edit_full_billing', $fullHeader);
            } else {
                return view('template/header', $header) . view('bills/pages/edit_billing', $data) . view('template/footer');
            }
        } else {
            return redirect('profile');
        }
    }

    public function getPaymentDetailsRaw($billId)
    {
        $payments = $this->billPaymentModel
            ->where('bill_id', $billId)
            ->orderBy('id', 'DESC')
            ->findAll();

        if (empty($payments)) {
            return [];
        }

        $result = [];

        foreach ($payments as $payment) {

            $items = $this->billPaymentItemModel
                ->select('bill_payment_items.*, payment_modes.name as mode_name')
                ->join('payment_modes', 'payment_modes.id = bill_payment_items.payment_mode_id', 'left')
                ->where('bill_payment_id', $payment->id)
                ->findAll();

            $result[] = [
                'payment_id' => $payment->id,
                'payment_type' => $payment->payment_type,
                'total_paid' => (float) $payment->total_paid,
                'balance' => (float) $payment->balance,
                'created_at' => $payment->created_at,
                'items' => array_map(function ($item) {

                    return [
                        'mode_id' => $item->payment_mode_id,
                        'mode_name' => $item->mode_name,
                        'amount' => (float) $item->paid_amount,
                        'cash_given' => $item->cash_given ? (float) $item->cash_given : null,
                        'change' => $item->change_amount ? (float) $item->change_amount : 0,
                    ];

                }, $items)
            ];
        }

        return $result;
    }

    public function updateBill($id)
    {
        // UPDATE FUNCTIONALITY
        try {

            $input = $this->request->getJSON(true);

            // print_r($input);
            // exit;

            if (empty($input)) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Invalid input'
                ]);
            }

            $this->db->transStart();

            /* ---------- GET BILL ---------- */

            $bill = $this->billModel->find($id);

            if (!$bill) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Bill not found'
                ]);
            }

            $inventoryEnabled = ($this->inventoryType == 2);

            /* =====================================================
               1. RESTORE OLD INVENTORY
            ===================================================== */

            if ($inventoryEnabled) {

                $oldItems = $this->billItemModel
                    ->where('bill_id', $id)
                    ->findAll();

                foreach ($oldItems as $old) {

                    if ($old->is_manual_inventory == 1)
                        continue;

                    $inventory = $this->inventoryModel
                        ->where('store_id', $this->storeId)
                        ->where('product_id', $old->product_id)
                        ->first();

                    if ($inventory) {

                        $stockBefore = (float) $inventory->stock_qty;
                        $stockAfter = $stockBefore + $old->quantity;

                        $this->inventoryModel->update($inventory->id, [
                            'stock_qty' => $stockAfter,
                            'updated_by' => $this->id
                        ]);

                        // LOG
                        $this->inventoryLogsModel->insert([
                            'store_id' => $this->storeId,
                            'product_id' => $old->product_id,
                            'type' => 'BILL_UPDATE_RESTORE',
                            'qty_change' => $old->quantity,
                            'stock_before' => $stockBefore,
                            'stock_after' => $stockAfter,
                            'remarks' => 'Bill Update Restore #' . $bill->prefix . $bill->suffix,
                            'created_by' => $this->id
                        ]);
                    }
                }
            }

            /* =====================================================
               2. DELETE OLD BILL ITEMS
            ===================================================== */

            $this->billItemModel->where('bill_id', $id)->delete();

            /* =====================================================
               3. UPDATE BILL HEADER
            ===================================================== */

            $totals = $input['totals'] ?? [];

            $orderType = ($input['order_type'] == 'take_away') ? 2 : 1;

            $this->billModel->update($id, [
                'customer_id' => $input['customerId'] ?? null,
                'order_type' => $orderType,
                'subtotal' => $totals['subtotal'] ?? 0,
                'tax' => $totals['tax'] ?? 0,
                'grand_total' => $totals['grand_total'] ?? 0,
                'updated_by' => $this->id,
                'is_staff_updated' => $this->role == 'staff' ? 1 : 0,
            ]);

            /* =====================================================
               4. INSERT NEW ITEMS + REDUCE INVENTORY AGAIN
            ===================================================== */

            $items = $input['items'] ?? [];

            foreach ($items as $row) {

                $productID = $row['product_id'] ?? 0;
                $quantity = (float) ($row['quantity'] ?? 0);
                $isManualInventory = $row['is_manual_inventory'] ?? 0;

                if (!$productID || $quantity <= 0)
                    continue;

                /* ----- INSERT BILL ITEM ----- */

                $this->billItemModel->insert([
                    'bill_id' => $id,
                    'product_id' => $productID,
                    'price' => $row['price'],
                    'quantity' => $quantity,
                    'base_amount' => $row['base_amount'],
                    'tax_id' => $row['tax_id'],
                    'tax_percentage' => $row['tax_percentage'],
                    'tax_amount' => $row['tax_amount'],
                    'line_total' => $row['line_total'],
                    'is_tax_inclusive' => $row['is_tax_inclusive'],
                    'is_manual_inventory' => $isManualInventory,
                ]);

                /* ----- INVENTORY REDUCE AGAIN ----- */

                if (!$inventoryEnabled || $isManualInventory == 1)
                    continue;

                $inventory = $this->inventoryModel
                    ->where('store_id', $this->storeId)
                    ->where('product_id', $productID)
                    ->first();

                if ($inventory) {

                    $stockBefore = (float) $inventory->stock_qty;
                    $stockAfter = $stockBefore - $quantity;

                    if ($stockAfter < 0)
                        $stockAfter = 0;

                    $this->inventoryModel->update($inventory->id, [
                        'stock_qty' => $stockAfter,
                        'updated_by' => $this->id
                    ]);

                } else {

                    $stockBefore = 0;
                    $stockAfter = 0;

                    $this->inventoryModel->insert([
                        'store_id' => $this->storeId,
                        'product_id' => $productID,
                        'stock_qty' => 0,
                        'created_by' => $this->id
                    ]);
                }

                /* ----- INVENTORY LOG ----- */

                $this->inventoryLogsModel->insert([
                    'store_id' => $this->storeId,
                    'product_id' => $productID,
                    'type' => 'BILL_UPDATE_SALE',
                    'qty_change' => $quantity,
                    'stock_before' => $stockBefore,
                    'stock_after' => $stockAfter,
                    'remarks' => 'Bill Update #' . $bill->prefix . $bill->suffix,
                    'created_by' => $this->id
                ]);
            }


            /* =====================================================
            5. HANDLE BILL PAYMENTS (RESET + CREATE FINAL PAYMENT)
            ===================================================== */

            $paymentData = $input['payment'] ?? [];
            $payments = $paymentData['payments'] ?? [];

            $paidTotal = 0;

            /* ----- DELETE OLD PAYMENTS COMPLETELY ----- */

            $oldPayments = $this->billPaymentModel
                ->where('bill_id', $id)
                ->findAll();

            foreach ($oldPayments as $oldPay) {

                $this->billPaymentItemModel
                    ->where('bill_payment_id', $oldPay->id)
                    ->delete();
            }

            $this->billPaymentModel
                ->where('bill_id', $id)
                ->delete();

            /* ----- INSERT NEW PAYMENT (FULL BILL SETTLEMENT) ----- */

            if (!empty($payments)) {

                $paymentID = $this->billPaymentModel->insert([
                    'store_id' => $this->admin,
                    'bill_id' => $id,
                    'payment_type' => $paymentData['payment_type'],
                    'total_paid' => $paymentData['total_paid'],
                    'balance' => $paymentData['balance'],
                    'created_by' => $this->id
                ], true);

                foreach ($payments as $p) {

                    $amount = (float) ($p['amount'] ?? 0);

                    if ($amount <= 0)
                        continue;


                    $this->billPaymentItemModel->insert([
                        'store_id' => $this->admin,
                        'bill_payment_id' => $paymentID,
                        'bill_id' => $id,
                        'payment_mode_id' => $p['mode'],
                        'paid_amount' => $p['amount'],
                        'cash_given' => $p['cash_given'] ?? null,
                        'change_amount' => $p['change'] ?? null
                    ]);
                    $paidTotal += $amount;

                }
            }


            /* ----- UPDATE BILL PAYMENT SUMMARY ----- */

            $grandTotal = $totals['grand_total'] ?? 0;
            $balance = $grandTotal - $paidTotal;

            // $this->billModel->update($id, [
            //     'paid_amount' => $paidTotal,
            //     'balance_amount' => max($balance, 0),
            //     'payment_status' => ($balance <= 0) ? 'paid' : 'partial'
            // ]);

            /* ---------- COMMIT ---------- */

            $this->db->transComplete();

            if ($this->db->transStatus() === false) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Bill update failed'
                ]);
            }

            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Bill updated successfully',
                'bill_id' => $id
            ]);

        } catch (\Throwable $th) {

            return $this->response->setJSON([
                'status' => 'error',
                'message' => $th->getMessage()
            ]);
        }


    }

    public function showBillDetails($id)
    {
        $bill = $this->billModel->find($id);

        if (!$bill) {
            return '<div class="p-4 text-danger">Bill not found</div>';
        }

        $customer = null;
        if (!empty($bill->customer_id)) {
            $customer = $this->customerModel->find($bill->customer_id);
        }

        $itemsHtml = $this->getBilledItems($id);
        $billNo = ($bill->prefix ?? 'BILL') . '-' .
            str_pad($bill->suffix ?? $bill->id, 4, '0', STR_PAD_LEFT);

        $data = [
            'bill' => $bill,
            'customer' => $customer,
            'itemsHtml' => $itemsHtml,
            'bill_id' => $billNo
        ];

        return view('bills/pages/details', $data);
    }






    # HELPERS
    public function getUserName($builder, $user_id, $column_name)
    {
        $user = $builder->find($user_id);
        if (!empty($user)) {
            return $user->$column_name ?? '';
        }
        return '';
    }
    public function getUserNameArray($builder, $user_id, $column_name)
    {
        $user = $builder->find($user_id);
        if (!empty($user)) {
            return $user[$column_name] ?? '';
        }
        return '';
    }
}