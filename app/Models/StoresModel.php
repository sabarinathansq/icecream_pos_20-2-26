<?php

namespace App\Models;

use CodeIgniter\Model;

class StoresModel extends Model
{
    protected $table = 'stores';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'com_id',
        'prefix',
        'suffix',
        'name',
        'display_name',
        'store_code',
        'owner_name',
        'type',
        'store_admin_id',
        'role',
        'mobile_number',
        'email',
        'landline_number',
        'pricing_category',
        'password',
        'status',
        'packing_details',
        'company_name',
        'pan',
        'gstin',
        'discount',
        'store_balance',
        'store_max_credit',
        'store_offer',
        'store_portal_message',
        'bank_details',
        'bank_name',
        'branch_name',
        'account_name',
        'account_number',
        'ifsc_code',
        'outstanding_bal',
        'other_charges',
        'tax_active',
        'tax_percentage',
        'upi_qr_file_name',
        'upi_qr_file_location',
        'transportation_details'
    ];

    protected $useTimestamps = false;


    public function getStaffs($storeId)
    {
        $staffModel = new StaffModel();
        return $staffModel
            ->where('store_id', $storeId)
            ->orderBy('id', 'DESC')
            ->findAll();
    }

    # ============ TAX FETCH ============
    public function adminTaxes()
    {
        $storeTaxModel = new StoreTaxModel();
        return $storeTaxModel->where('status', 1)->where('store_id', null)->orderBy('id', 'desc')->findAll();
    }

    public function storeTaxes($storeId)
    {
        $storeTaxModel = new StoreTaxModel();
        return $storeTaxModel->where('status', 1)->where('store_id', $storeId)->orderBy('id', 'desc')->findAll();
    }

    # ============ INVENTORY FETCH ============
    public function fetchInventory($storeId)
    {
        $inventoryModel = new InventoryModel();
        return $inventoryModel->where('store_id', $storeId)->orderBy('id', 'desc')->findAll();
    }

    public function fetchInventoryLogs($storeId)
    {
        $inventoryLogsModel = new InventoryLogsModel();
        return $inventoryLogsModel->where('store_id', $storeId)->orderBy('id', 'desc')->findAll();
    }

    public function fetchInventoryLogsProduct($storeId, $product_id)
    {
        $inventoryLogsModel = new InventoryLogsModel();
        return $inventoryLogsModel->where('store_id', $storeId)->where('product_id', $product_id)->orderBy('id', 'desc')->findAll();
    }

    # ============ CUSTOMER FETCH ============
    public function customers($storeId)
    {
        $customerModel = new CustomerModel();

        return $customerModel->where('store_id', $storeId)->orderBy('id', 'desc')->findAll();

    }

    # ============ BILLS FETCH ============
    public function allBills($storeId)
    {
        return (new BillModel())->where('store_id', $storeId)->findAll();
    }

    public function bills($storeId)
    {
        return (new BillModel())->where('store_id', $storeId)->where('status', 1)->findAll();
    }

    public function draftBills($storeId)
    {
        return (new BillModel())->where('store_id', $storeId)->where('status', 0)->findAll();
    }

    public function billItems($billId)
    {
        return (new BillItemModel())->where('bill_id', $billId)->findAll();
    }

}
