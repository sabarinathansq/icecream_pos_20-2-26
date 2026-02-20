<?php

namespace App\Filters;

use App\Models\PosStorePermissionModel;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class StorePermissionFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();
        $login = $session->get('login');

        if (!$login) {
            return redirect()->to('/login');
        }

        $storeId = $login['admin'];


        $permissionModel = new PosStorePermissionModel();
        $permission = $permissionModel
            ->where('store_id', $storeId)
            ->first();

        if (!$permission || $permission->status == 0) {
            return redirect()->to('/unauthorized');
        }

        $session->set('store_permission', $permission);
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
