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

class Report extends BaseController
{
    private $MENU_CODE = 5;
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

    public function reportsIndex()
    {
        $header['title'] = 'Reports';

        $perm = $this->permissionModel->where('menu_code', $this->MENU_CODE)->first();
        $users = !empty($perm) && !empty($perm->users) ? explode(',', $perm->users) : [];

        if ($this->role == 'admin' || in_array($this->id, $users)) {
            return view('template/header', $header)
                . view('reports/index')
                . view('template/footer');
        } else {
            return redirect('profile');
        }

    }

    public function fetchReports()
    {
        try {
            $input = $this->request->getPost();
            $dateRange = $input['dateRange'] ?? '';

            if (empty($dateRange)) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Date range required'
                ]);
            }

            // Split date range
            $dates = explode(' - ', $dateRange);

            $startDate = date('Y-m-d 00:00:00', strtotime($dates[0]));
            $endDate = date('Y-m-d 23:59:59', strtotime($dates[1]));

            // ===== GET SALES =====
            $bills = $this->billModel
                ->where('store_id', $this->storeId)
                ->where('created_at >=', $startDate)
                ->where('created_at <=', $endDate)
                ->where('status', 1)
                ->findAll();

            $totalBills = 0;
            $totalQty = 0;
            $subTotal = 0;
            $taxTotal = 0;
            $grandTotal = 0;

            foreach ($bills as $bill) {

                $items = $this->billItemModel
                    ->where('bill_id', $bill->id)
                    ->findAll();

                foreach ($items as $item) {

                    $qty = $item->quantity ?? 0;
                    $tax = $item->tax_amount ?? 0;
                    $lineTotal = $item->line_total ?? 0;

                    $amountWithoutTax = $lineTotal - $tax;

                    $totalQty += $qty;
                    $subTotal += $amountWithoutTax;
                    $taxTotal += $tax;
                    $grandTotal += $lineTotal;
                }

                $totalBills++;
            }

            // ===== PAYMENT SUMMARY =====
            $paymentSummary = [];

            $payments = $this->billPaymentItemModel
                ->select('payment_mode_id, SUM(paid_amount) as total')
                ->join('bill_payments', 'bill_payments.id = bill_payment_items.bill_payment_id')
                ->join('bills', 'bills.id = bill_payments.bill_id')
                ->where('bills.store_id', $this->storeId)
                ->where('bills.created_at >=', $startDate)
                ->where('bills.created_at <=', $endDate)
                ->groupBy('payment_mode_id')
                ->findAll();

            foreach ($payments as $pay) {
                $mode = $this->paymentModeModel->find($pay->payment_mode_id);

                $paymentSummary[] = [
                    'mode' => $mode->name ?? 'Unknown',
                    'total' => round((float) $pay->total, 2)
                ];
            }

            $data = [
                'totalBills' => $totalBills,
                'totalQty' => $totalQty,
                'subTotal' => round($subTotal, 2),
                'taxTotal' => round($taxTotal, 2),
                'grandTotal' => round($grandTotal, 2),
                'paymentSummary' => $paymentSummary
            ];

            return $this->response->setJSON([
                'status' => 'success',
                'data' => $data
            ]);

        } catch (\Throwable $e) {

            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Something went wrong',
                'error' => $e->getMessage() // remove in production
            ]);
        }
    }


    public function dayEndReportIndex()
    {
        $header['title'] = 'Day End Reports';

        $perm = $this->permissionModel->where('menu_code', $this->MENU_CODE)->first();
        $users = !empty($perm) && !empty($perm->users) ? explode(',', $perm->users) : [];

        if ($this->role == 'admin' || in_array($this->id, $users)) {
            return view('template/header', $header)
                . view('reports/dayend_index')
                . view('template/footer');
        } else {
            return redirect('profile');
        }
    }

    public function fetchDayEndReports()
    {
        try {

            $input = $this->request->getPost();
            $dateRange = $input['dateRange'] ?? '';

            $builder = $this->dayEndReportModel
                ->where('store_id', $this->storeId);

            // APPLY DATE FILTER IF EXISTS
            if (!empty($dateRange)) {

                $dates = explode(' - ', $dateRange);

                if (count($dates) == 2) {

                    $startDate = date('Y-m-d', strtotime($dates[0]));
                    $endDate = date('Y-m-d', strtotime($dates[1]));

                    $builder->where('date >=', $startDate)
                        ->where('date <=', $endDate);
                }
            }

            $reports = $builder
                ->orderBy('date', 'DESC')
                ->findAll();

            $data = [];

            foreach ($reports as $report) {
                if ($report->closed_role == 'admin') {
                    $closedBy = $this->getUserNameArray($this->storeModel, $report->closed_by, 'display_name');
                } else {
                    $closedBy = $this->getUserName($this->staffModel, $report->closed_by, 'name');
                }

                $data[] = [
                    'date' => date('d-m-Y', strtotime($report->date)),
                    'total_bills' => $report->total_bills,
                    'total_qty' => $report->total_qty,
                    'sub_total' => number_format($report->sub_total, 2),
                    'tax_total' => number_format($report->tax_total, 2),
                    'grand_total' => number_format($report->grand_total, 2),
                    'closed_by' => $closedBy ?? 'N/A',
                    'closed_at' => date('d-m-Y h:i A', strtotime($report->closed_at)),
                    'id' => $report->id
                ];
            }

            return $this->response->setJSON([
                'status' => 'success',
                'data' => $data
            ]);

        } catch (\Throwable $e) {

            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Something went wrong',
                'error' => $e->getMessage() // remove in production
            ]);
        }
    }

    public function closeDay()
    {
        // SHOW PAGE (GET)
        if ($_SERVER['REQUEST_METHOD'] == 'GET') {

            $today = date('Y-m-d');

            // Check already closed
            $alreadyClosed = $this->dayEndReportModel
                ->where('store_id', $this->storeId)
                ->where('date', $today)
                ->first();

            $header['title'] = 'Close Day';


            $perm = $this->permissionModel->where('menu_code', $this->MENU_CODE)->first();
            $users = !empty($perm) && !empty($perm->users) ? explode(',', $perm->users) : [];

            if ($this->role == 'admin' || in_array($this->id, $users)) {
                return view('template/header', $header)
                    . view('reports/pages/closeday', [
                        'alreadyClosed' => $alreadyClosed
                    ])
                    . view('template/footer');

            } else {
                return redirect('profile');
            }

        }

        // CLOSE DAY (POST - AJAX)


        try {

            $today = date('Y-m-d');

            // 1️⃣ Prevent double close
            $already = $this->dayEndReportModel
                ->where('store_id', $this->storeId)
                ->where('date', $today)
                ->first();

            if ($already) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Day already closed.'
                ]);
            }

            $start = $today . ' 00:00:00';
            $end = $today . ' 23:59:59';

            // START TRANSACTION
            $this->db->transStart();

            $totalBills = 0;
            $totalQty = 0;
            $subTotal = 0;
            $taxTotal = 0;
            $grandTotal = 0;

            $bills = $this->billModel
                ->where('store_id', $this->storeId)
                ->where('created_at >=', $start)
                ->where('created_at <=', $end)
                ->where('status', 1)
                ->findAll();

            foreach ($bills as $bill) {

                $items = $this->billItemModel
                    ->where('bill_id', $bill->id)
                    ->findAll();

                foreach ($items as $item) {

                    $qty = $item->quantity ?? 0;
                    $tax = $item->tax_amount ?? 0;
                    $lineTotal = $item->line_total ?? 0;

                    $totalQty += $qty;
                    $subTotal += ($lineTotal - $tax);
                    $taxTotal += $tax;
                    $grandTotal += $lineTotal;
                }

                $totalBills++;
            }

            // PAYMENT SUMMARY
            $payments = $this->billPaymentItemModel
                ->select('payment_mode_id, SUM(paid_amount) as total')
                ->join('bill_payments', 'bill_payments.id = bill_payment_items.bill_payment_id')
                ->join('bills', 'bills.id = bill_payments.bill_id')
                ->where('bills.store_id', $this->storeId)
                ->where('bills.created_at >=', $start)
                ->where('bills.created_at <=', $end)
                ->groupBy('payment_mode_id')
                ->findAll();

            $paymentSummary = [];

            foreach ($payments as $pay) {
                $mode = $this->paymentModeModel->find($pay->payment_mode_id);

                $paymentSummary[] = [
                    'mode' => $mode->name ?? 'Unknown',
                    'total' => (float) $pay->total
                ];
            }

            // INSERT SNAPSHOT
            $this->dayEndReportModel->insert([
                'store_id' => $this->storeId,
                'date' => $today,
                'total_bills' => $totalBills,
                'total_qty' => $totalQty,
                'sub_total' => $subTotal,
                'tax_total' => $taxTotal,
                'grand_total' => $grandTotal,
                'payment_json' => json_encode($paymentSummary),
                'closed_by' => $this->id,
                'closed_role' => $this->role,
                'closed_at' => date('Y-m-d H:i:s'),
            ]);

            $this->db->transComplete();

            if ($this->db->transStatus() === false) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Failed to close day. Try again.'
                ]);
            }

            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Day closed successfully.'
            ]);

        } catch (\Throwable $e) {

            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Something went wrong.',
                'error' => $e->getMessage()
            ]);
        }

    }

    public function dayEndReportView($id)
    {
        $header['title'] = 'View Day End Report';

        $report = $this->dayEndReportModel->find($id);

        if (!$report) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $startDate = date('Y-m-d 00:00:00', strtotime($report->date));
        $endDate = date('Y-m-d 23:59:59', strtotime($report->date));

        // ===== GET SALES =====
        $bills = $this->billModel
            ->where('store_id', $this->storeId)
            ->where('created_at >=', $startDate)
            ->where('created_at <=', $endDate)
            ->where('status', 1)
            ->findAll();

        // SAME calculation logic from fetchReports()
        $totalBills = 0;
        $totalQty = 0;
        $subTotal = 0;
        $taxTotal = 0;
        $grandTotal = 0;

        foreach ($bills as $bill) {

            $items = $this->billItemModel
                ->where('bill_id', $bill->id)
                ->findAll();

            foreach ($items as $item) {

                $qty = $item->quantity ?? 0;
                $tax = $item->tax_amount ?? 0;
                $lineTotal = $item->line_total ?? 0;

                $amountWithoutTax = $lineTotal - $tax;

                $totalQty += $qty;
                $subTotal += $amountWithoutTax;
                $taxTotal += $tax;
                $grandTotal += $lineTotal;
            }

            $totalBills++;
        }

        // ===== PAYMENT SUMMARY =====
        $payments = $this->billPaymentItemModel
            ->select('payment_mode_id, SUM(paid_amount) as total')
            ->join('bill_payments', 'bill_payments.id = bill_payment_items.bill_payment_id')
            ->join('bills', 'bills.id = bill_payments.bill_id')
            ->where('bills.store_id', $this->storeId)
            ->where('bills.created_at >=', $startDate)
            ->where('bills.created_at <=', $endDate)
            ->groupBy('payment_mode_id')
            ->findAll();

        $paymentSummary = [];

        foreach ($payments as $pay) {
            $mode = $this->paymentModeModel->find($pay->payment_mode_id);

            $paymentSummary[] = [
                'mode' => $mode->name ?? 'Unknown',
                'total' => $pay->total
            ];
        }

        // ===== PRODUCT WISE SUMMARY =====
        $productSummary = $this->billItemModel
            ->select('pos_products.name as product_name, 
              SUM(bill_items.quantity) as total_qty, 
              SUM(bill_items.line_total) as total_amount')
            ->join('bills', 'bills.id = bill_items.bill_id')
            ->join('pos_products', 'pos_products.id = bill_items.product_id')
            ->where('bills.store_id', $this->storeId)
            ->where('bills.created_at >=', $startDate)
            ->where('bills.created_at <=', $endDate)
            ->where('bills.status', 1)
            ->groupBy('bill_items.product_id')
            ->findAll();
        $productHtml = $this->getProductsSummary($productSummary);

        $data = [
            'report' => $report,
            'totalBills' => $totalBills,
            'totalQty' => $totalQty,
            'subTotal' => $subTotal,
            'taxTotal' => $taxTotal,
            'grandTotal' => $grandTotal,
            'paymentSummary' => $paymentSummary,
            'productHtml' => $productHtml
        ];



        $perm = $this->permissionModel->where('menu_code', $this->MENU_CODE)->first();
        $users = !empty($perm) && !empty($perm->users) ? explode(',', $perm->users) : [];

        if ($this->role == 'admin' || in_array($this->id, $users)) {
            return view('template/header', $header)
                . view('reports/pages/dayend_view', $data)
                . view('template/footer');
        } else {
            return redirect('profile');
        }

    }

    private function getProductsSummary($data)
    {
        if (empty($data)) {
            return '
                <div class="card">
                    <div class="card-body text-center">
                        <p class="mb-0">No Product Sales Found</p>
                    </div>
                </div>
            ';
        }

        $HTML = '
            <div class="card shadow-sm mb-4 border">
                <div class="card-header bg-light fw-bold">
                    Product Wise Sales Summary
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered align-middle">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th class="text-center">Total Qty</th>
                                    <th class="text-end">Total Amount</th>
                                </tr>
                            </thead>
                            <tbody>
            ';

        $grandQty = 0;
        $grandAmount = 0;

        foreach ($data as $row) {

            $pName = $row->product_name;

            $qty = $row->total_qty ?? 0;
            $amount = $row->total_amount ?? 0;

            $grandQty += $qty;
            $grandAmount += $amount;

            $HTML .= '
                <tr>
                    <td>' . esc($pName) . '</td>
                    <td class="text-center">' . $qty . '</td>
                    <td class="text-end">' . number_format($amount, 2) . '</td>
                </tr>
            ';
        }

        $HTML .= '
                        </tbody>
                        <tfoot>
                            <tr class="bg-light fw-bold">
                                <th class="text-end">Total</th>
                                <th class="text-center">' . $grandQty . '</th>
                                <th class="text-end">₹' . number_format($grandAmount, 2) . '</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
        ';

        return $HTML;
    }

    public function dayEndReportPDF($id)
    {
        require_once FCPATH . 'vendor/autoload.php';

        $mpdf = new \Mpdf\Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4',
            'margin_top' => 10,
            'margin_bottom' => 10,
            'margin_left' => 10,
            'margin_right' => 10,
        ]);

        $report = $this->dayEndReportModel->find($id);

        if (!$report) {
            return;
        }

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
                        <img src="' . $file . '" alt="LOGO" class="logo">
                    ';
                }
            }
        }


        $startDate = date('Y-m-d 00:00:00', strtotime($report->date));
        $endDate = date('Y-m-d 23:59:59', strtotime($report->date));

        /* ================= SALES ================= */

        $bills = $this->billModel
            ->where('store_id', $this->storeId)
            ->where('created_at >=', $startDate)
            ->where('created_at <=', $endDate)
            ->where('status', 1)
            ->findAll();

        $totalBills = 0;
        $totalQty = 0;
        $subTotal = 0;
        $taxTotal = 0;
        $grandTotal = 0;

        foreach ($bills as $bill) {

            $items = $this->billItemModel
                ->where('bill_id', $bill->id)
                ->findAll();

            foreach ($items as $item) {

                $qty = $item->quantity ?? 0;
                $tax = $item->tax_amount ?? 0;
                $lineTotal = $item->line_total ?? 0;

                $amountWithoutTax = $lineTotal - $tax;

                $totalQty += $qty;
                $subTotal += $amountWithoutTax;
                $taxTotal += $tax;
                $grandTotal += $lineTotal;
            }

            $totalBills++;
        }

        /* ================= PAYMENT SUMMARY ================= */

        $payments = $this->billPaymentItemModel
            ->select('payment_mode_id, SUM(paid_amount) as total')
            ->join('bill_payments', 'bill_payments.id = bill_payment_items.bill_payment_id')
            ->join('bills', 'bills.id = bill_payments.bill_id')
            ->where('bills.store_id', $this->storeId)
            ->where('bills.created_at >=', $startDate)
            ->where('bills.created_at <=', $endDate)
            ->groupBy('payment_mode_id')
            ->findAll();

        $paymentSummary = [];

        foreach ($payments as $pay) {
            $mode = $this->paymentModeModel->find($pay->payment_mode_id);

            $paymentSummary[] = [
                'mode' => $mode->name ?? 'Unknown',
                'total' => $pay->total
            ];
        }

        /* ================= PRODUCT SUMMARY ================= */

        $productSummary = $this->billItemModel
            ->select('pos_products.name as product_name,
                  SUM(bill_items.quantity) as total_qty,
                  SUM(bill_items.line_total) as total_amount')
            ->join('bills', 'bills.id = bill_items.bill_id')
            ->join('pos_products', 'pos_products.id = bill_items.product_id')
            ->where('bills.store_id', $this->storeId)
            ->where('bills.created_at >=', $startDate)
            ->where('bills.created_at <=', $endDate)
            ->where('bills.status', 1)
            ->groupBy('bill_items.product_id')
            ->findAll();

        /* ================= HTML ================= */

        if ($report->closed_role == 'admin') {
            $closedBy = $this->getUserNameArray($this->storeModel, $report->closed_by, 'display_name');
        } else {
            $closedBy = $this->getUserName($this->staffModel, $report->closed_by, 'name');
        }

        $HTML = '
            <style>
                body { font-family: sans-serif; font-size: 12px; }
                h2 { margin-bottom: 0; }
                .line { border-top:1px solid #000; margin:10px 0; }
                table { width:100%; border-collapse: collapse; margin-bottom:10px; }
                th { background:#f2f2f2; padding:6px; border:1px solid #ddd; text-align:left; }
                td { padding:6px; border:1px solid #ddd; }
                .right { text-align:right; }
                .center { text-align:center; }
                .logo {
                    width: auto;
                    max-height: 60px;
                }
                .mb-0{margin-bottom: 6px;}
            </style>

                            
            <h2 style="margin-bottom: 3px;">' . (ucfirst($storeName)) . '</h2>
            <h3 style="margin-bottom: 2px;">Day End Report</h3>
            <div>
                <span>
                    <strong>Date :</strong> ' . date('d-m-Y', strtotime($report->date)) . ' 
                </span> |
                <span class="right">
                    <strong>Closed By :</strong> ' . ($closedBy ?: 'Unknown') . '
                </span>
            </div>

            <div class="line"></div>

            <h3>Sales Summary</h3>

            <table>
                <tr><td>Total Bills</td><td class="right">' . $totalBills . '</td></tr>
                <tr><td>Total Qty Sold</td><td class="right">' . $totalQty . '</td></tr>
                <tr><td>Sub Total</td><td class="right">' . number_format($subTotal, 2) . '</td></tr>
                <tr><td>Total Tax</td><td class="right">' . number_format($taxTotal, 2) . '</td></tr>
                <tr><th><strong>Grand Total</strong></th><th class="right"><strong>' . number_format($grandTotal, 2) . '</strong></th></tr>
            </table>

            <div class="line"></div>

            <h3>Payment Summary</h3>

            <table>
                <thead>
                    <tr>
                        <th>Payment Mode</th>
                        <th class="right">Amount</th>
                    </tr>
                </thead>
                <tbody>
        ';

        $totalPaymenetAmount = 0;
        foreach ($paymentSummary as $pay) {
            $totalPaymenetAmount += $pay['total'];
            $HTML .= '
                <tr>
                    <td>' . esc($pay['mode']) . '</td>
                    <td class="right">' . number_format($pay['total'], 2) . '</td>
                </tr>
            ';
        }

        $HTML .= '
                </tbody>
                <tfoot>
                    <tr>
                        <th>Total Payment</th>
                        <th class="right">' . number_format($totalPaymenetAmount, 2) . '</th>
                    </tr>
                </tfoot>
            </table>
        ';

        /* ================= PRODUCT TABLE ================= */

        $HTML .= '
            <div class="line"></div>

            <h3>Product Wise Summary</h3>

            <table>
                <thead>
                    <tr>
                        <th>Product</th>
                        <th class="center">Qty</th>
                        <th class="right">Amount</th>
                    </tr>
                </thead>
                <tbody>
        ';

        $pGrandQty = 0;
        $pGrandAmount = 0;

        foreach ($productSummary as $row) {

            $pGrandQty += $row->total_qty;
            $pGrandAmount += $row->total_amount;

            $HTML .= '
                <tr>
                    <td>' . esc($row->product_name) . '</td>
                    <td class="center">' . $row->total_qty . '</td>
                    <td class="right">' . number_format($row->total_amount, 2) . '</td>
                </tr>
            ';
        }

        $HTML .= '
                </tbody>
                <tfoot>
                    <tr>
                        <th class="right">Total</th>
                        <th class="center">' . $pGrandQty . '</th>
                        <th class="right">' . number_format($pGrandAmount, 2) . '</th>
                    </tr>
                </tfoot>
            </table>
        ';

        /* ================= OUTPUT ================= */

        $mpdf->WriteHTML($HTML);
        $mpdf->SetTitle('Day End Report');

        if (ob_get_length())
            ob_end_clean();

        $fileName = 'Day-End-Report-' . date('d-m-Y', strtotime($report->date)) . '.pdf';

        $mpdf->Output($fileName, 'I');
        exit;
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
