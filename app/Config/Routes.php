<?php

use App\Controllers\AdminController;
use App\Controllers\Auth;
use App\Controllers\Bills;
use App\Controllers\Customer;
use App\Controllers\Home;
use App\Controllers\Inventory;
use App\Controllers\Product;
use App\Controllers\Profile;
use App\Controllers\Report;
use App\Controllers\Settings;
use App\Controllers\StaffController;
use App\Controllers\SyncController;
use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Auth');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
$routes->setAutoRoute(true);


// ==================================== API ROUTES ====================================
$routes->group('api', ['namespace' => 'App\Controllers'], function ($routes) {
    // POS Access
    $routes->post('update-access', [SyncController::class, 'saveStoreAccess']);
    // Bulk Products Add
    $routes->post('sync-mapping', [SyncController::class, 'syncMapping']);
    $routes->post('sync-mapped-product', [SyncController::class, 'syncMappedProduct']);
    // Menu and Category
    $routes->post('sync-menu', [SyncController::class, 'syncMenu']);
    $routes->post('sync-menu-category', [SyncController::class, 'syncMenuCategory']);
    // Store Tax
    $routes->post('sync-store-tax', [SyncController::class, 'syncStoreTax']);
    // Save Invoice with inventory
    $routes->post('save-invoice', [SyncController::class, 'saveInvoice']);

    $routes->post('sync-company', [SyncController::class, 'syncCompany']);
    $routes->post('sync-store', [SyncController::class, 'syncStore']);
    $routes->post('sync-store-data', [SyncController::class, 'syncStoreData']);
    $routes->post('sync-pricing-category', [SyncController::class, 'syncPricingCategory']);
    $routes->post('sync-category', [SyncController::class, 'syncCategory']);
    $routes->post('sync-product', [SyncController::class, 'syncProduct']);
    $routes->post('sync-product-details', [SyncController::class, 'syncProductDetails']);
});

// ==================================== SUPER ADMIN ROUTES ====================================
$routes->get('/admin', [Auth::class, 'adminIndex']);
$routes->post('/check-admin', [Auth::class, 'checkAdminUser']);

$routes->group('admin', ['namespace' => 'App\Controllers'], function ($routes) {
    // Dashboard
    $routes->get('dashboard', [AdminController::class, 'dashboard']);

    // Products
    $routes->group('products', ['namespace' => 'App\Controllers'], static function ($routes) {
        $routes->get('/', [AdminController::class, 'productsIndex']);
        $routes->post('fetch-products', [AdminController::class, 'fetchProducts']);
        $routes->match(['get', 'post'], 'update-product/(:num)', [AdminController::class, 'updateProduct/$1']);
        $routes->get('fetch-menu-categories', [AdminController::class, 'fetchMenuCategory']);
    });

    $routes->group('tax', ['namespace' => 'App\Controllers'], static function ($routes) {
        $routes->get('/', [AdminController::class, 'taxIndex']);
        $routes->match(['get', 'post'], 'save-tax/(:num)', [AdminController::class, 'taxOperations/$1']);
        $routes->get('fetch-taxes', [AdminController::class, 'fetchTaxes']);
    });

    // Products
    $routes->group('payments', ['namespace' => 'App\Controllers'], static function ($routes) {
        $routes->get('/', [AdminController::class, 'productsIndex']);


        $routes->group('modes', ['namespace' => 'App\Controllers'], static function ($routes) {
            $routes->get('/', [AdminController::class, 'paymentModeIndex']);
            $routes->match(['get', 'post'], 'save-mode/(:num)', [AdminController::class, 'paymentModeOperations/$1']);
            $routes->get('fetch-modes', [AdminController::class, 'fetchPaymentModes']);
        });
    });


});


// ==================================== AUTH ROUTES ====================================
$routes->get('/login', [Auth::class, 'index']);
$routes->post('/check-user', [Auth::class, 'checkUser']);
$routes->get('/logout', [Auth::class, 'logoutUser']);
$routes->get('/unauthorized', [Auth::class, 'unauthorizedUser']);



// ==================================== STORE & STAFF ROUTES ====================================
$routes->group('', ['filter' => ['auth', 'storePermission']], function ($routes) {

    // DASHBOARD
    $routes->get('/dashboard', [Home::class, 'index']);

    // PRODUCTS
    $routes->group('products', ['namespace' => 'App\Controllers'], static function ($routes) {
        $routes->get('/', [Product::class, 'index']);
        $routes->post('fetch-products', [Product::class, 'fetchProducts']);
        $routes->match(['get', 'post'], 'update-product/(:num)', [Product::class, 'updateProduct/$1']);
        $routes->match(['get', 'post'], 'add-product', [Product::class, 'addProduct']);
    });

    // Staffs
    $routes->group('staffs', ['namespace' => 'App\Controllers'], static function ($routes) {
        $routes->get('/', [StaffController::class, 'index']);
        $routes->get('fetch-staffs', [StaffController::class, 'fetchStaffs']);
        $routes->match(['get', 'post'], 'save-staff/(:num)', [StaffController::class, 'staffOperations/$1']);
        $routes->match(['get', 'post'], 'permission/(:num)', [StaffController::class, 'savePermission/$1']);
    });

    // BILLS
    $routes->group('bills', ['namespace' => 'App\Controllers'], static function ($routes) {
        $routes->get('/', [Bills::class, 'index']);
        $routes->get('new-bill', [Bills::class, 'openBillingPage']);
        $routes->post('save-bill', [Bills::class, 'saveBill']);
        $routes->post('fetch-bills', [Bills::class, 'fetchBills']);
        $routes->get('print-bill/(:num)', [Bills::class, 'printBillPDF/$1']);
        $routes->get('print-bill-kot/(:num)', [Bills::class, 'printKOTPDF/$1']);
        $routes->get('edit-bill/(:num)', [Bills::class, 'openEditBill/$1']);
        $routes->post('update-bill/(:num)', [Bills::class, 'updateBill/$1']);
        $routes->get('view-bill/(:num)', [Bills::class, 'viewBill/$1']);
        $routes->get('show-bill/(:num)', [Bills::class, 'showBillDetails/$1']);
    });

    // Reports
    $routes->group('reports', ['namespace' => 'App\Controllers'], static function ($routes) {
        $routes->get('/', [Report::class, 'reportsIndex']);
        $routes->post('fetch-reports', [Report::class, 'fetchReports']);
        $routes->get('day-end-report', [Report::class, 'dayEndReportIndex']);
        $routes->post('fetch-day-end-reports', [Report::class, 'fetchDayEndReports']);
        $routes->match(['get', 'post'], 'close-day', [Report::class, 'closeDay']);
        $routes->get('day-end-report/(:num)', [Report::class, 'dayEndReportView/$1']);
        $routes->get('day-end-report-pdf/(:num)', [Report::class, 'dayEndReportPDF/$1']);
    });

    // CUSTOMERS
    $routes->group('customers', ['namespace' => 'App\Controllers'], static function ($routes) {
        $routes->post('save-customer', [Customer::class, 'saveCustomer']);

    });



    // INVENTORY
    $routes->group('inventory', ['namespace' => 'App\Controllers'], static function ($routes) {
        $routes->get('/', [Inventory::class, 'index']);
        $routes->post('fetch-inventory', [Inventory::class, 'fetchInventory']);
        $routes->get('view-logs', [Inventory::class, 'viewLogs']);
        $routes->get('view-inventory/(:num)', [Inventory::class, 'viewInventory/$1']);
        $routes->post('fetch-logs/(:num)', [Inventory::class, 'fetchLogs/$1']);

    });

    // SETTINGS
    $routes->group('settings', ['namespace' => 'App\Controllers'], static function ($routes) {
        $routes->get('/', [Settings::class, 'index']);

        # General Settings
        $routes->get('general', [Settings::class, 'generalSettingsIndex']);
        $routes->post('save-general-settings', [Settings::class, 'saveGeneralSettings']);
        $routes->post('delete-shop-image', [Settings::class, 'deleteShopLogo']);

        # Bills
        $routes->get('bills', [Settings::class, 'billsSettingsIndex']);
        $routes->post('bills-general-settings', [Settings::class, 'saveBillsGeneralSettings']);

        # Products
        $routes->get('products', [Settings::class, 'productSettingsIndex']);
        $routes->post('products-general-settings', [Settings::class, 'saveProductsGeneralSettings']);
        $routes->post('delete-default-product-image', [Settings::class, 'deleteDefaultProductImage']);

        # Taxes
        $routes->get('tax', [Settings::class, 'taxSettingsIndex']);
        $routes->group('tax', ['namespace' => 'App\Controllers'], static function ($routes) {
            $routes->match(['get', 'post'], 'save-tax/(:num)', [Settings::class, 'saveTaxOperationsSettings/$1']);
            $routes->get('fetch-taxes', [Settings::class, 'fetchStoreTaxes']);
        });

    });

    // PROFILE
    $routes->get('profile', [Profile::class, 'index']);
    $routes->post('save-profile', [Profile::class, 'saveProfileData']);
    $routes->match(['get', 'post'], 'change-staff-password', [Profile::class, 'changePasswordStaff']);

});