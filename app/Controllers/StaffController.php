<?php

namespace App\Controllers;

use App\Models\PermissionModel;
use App\Models\StaffModel;
use App\Controllers\BaseController;
use App\Models\StoresModel;
use CodeIgniter\HTTP\ResponseInterface;

class StaffController extends BaseController
{
    private $MENU_CODE = 4;
    private $permissionModel;
    
    protected $id, $name, $role, $admin;
    private $storeModel, $staffModel;
    public function __construct()
    {
        // SESSIONS
        $session = session();

        if (!$session->has('login')) {
            redirect()->to('/login')->send();
            exit;
        }

        $this->name = $session->get('login')['name'];
        $this->id = $session->get('login')['id'];
        $this->role = $session->get('login')['role'];
        $this->admin = $session->get('login')['admin'];

        // DB & Tables
        $this->db = \Config\Database::connect();

        // Models
        $this->storeModel = new StoresModel();
        $this->staffModel = new StaffModel();


        /* ===== PERMISSIONS ===== */
        $this->permissionModel = new PermissionModel();

    }

    public function index()
    {
        $header['title'] = 'Staffs';
        $perm = $this->permissionModel->where('menu_code', $this->MENU_CODE)->first();
        $users = !empty($perm) && !empty($perm->users) ? explode(',', $perm->users) : [];

        if ($this->role == 'admin' || in_array($this->id, $users)) {
            return view('template/header', $header) . view('staffs/index') . view('template/footer');
        } else {
            return redirect('profile');
        }
    }

    # Staffs Fetch
    public function fetchStaffs()
    {
        try {
            //code...

            $store = $this->storeModel->find($this->admin);

            if (empty($store))
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'No Data Found!'
                ]);


            $staffs = $this->storeModel->getStaffs($this->admin);
            if (empty($staffs))
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'No Staffs Found!'
                ]);


            $HTML = '';
            foreach ($staffs as $i => $row) {
                $status = '<span class="text-primary fw-bolder">Active</span>';
                if ($row->status == 0) {
                    $status = '<span class="text-danger fw-bolder">In-Active</span>';
                }

                $editUrl = "showMdModal('" . base_url('staffs/save-staff/') . $row->id . "','UPDATE Store')";
                $edit = '
                    <a onclick="' . $editUrl . '" class="btn btn-info btn-sm" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Edit">
                        <i class="fas fa-edit"></i>
                    </a>
                ';
                $permUrl = "showMdModal('" . base_url('staffs/permission/') . $row->id . "','UPDATE PERMISSION')";
                $perm = '
                    <a onclick="' . $permUrl . '" class="btn btn-success btn-sm" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Permission">
                        <i class="fas fa-user-cog"></i>
                    </a>
                ';

                $HTML .= '
                    <tr>
                        <td>' . ($i + 1) . '</td>
                        <td>' . ucfirst($row->name ?: '-') . '</td>
                        <td>' . $status . '</td>
                        <td>
                            ' . $edit . '
                            ' . $perm . '
                        </td>
                    </tr>
                ';
            }

            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Staffs Data Fetched!',
                'data' => $HTML
            ]);
        } catch (\Throwable $th) {
            //throw $th;
            return $this->response->setJSON([
                'status' => 'error',
                'message' => $th->getMessage()
            ]);
        }
    }

    # Staffs Operations
    public function staffOperations($id)
    {
        if ($_SERVER['REQUEST_METHOD'] == 'GET') {
            if (empty($id)) {
                return view('staffs/models/add');
            } else {
                $edit = $this->staffModel->find($id);
                return view('staffs/models/edit', compact('edit'));
            }
        } else {
            try {
                //code...
                $input = $this->request->getVar();

                $password = $input['password'] ?? '';
                if (!empty($password)) {
                    $password = md5($password);
                }

                $data = [
                    'store_id' => $this->admin,
                    'name' => $input['name'] ?? '',
                    'username' => $input['username'] ?? '',
                    'status' => isset($input['status']) ? 1 : 0,
                ];

                if (empty($id)) {
                    $data['created_by'] = $this->admin;
                    $data['password'] = $password;

                    $isExist = $this->staffModel
                        ->groupStart()
                        ->where('name', $input['name'])
                        ->orWhere('username', $input['username'])
                        ->groupEnd()
                        ->countAllResults();

                    if ($isExist > 0) {
                        return $this->response->setJSON([
                            'status' => 'error',
                            'message' => 'Staff already with this Name/Username!'
                        ]);
                    }
                    $this->staffModel->insert($data);
                    return $this->response->setJSON([
                        'status' => 'success',
                        'message' => 'Staff Saved Successfully!'
                    ]);
                } else {

                    $staff = $this->staffModel->find($id);
                    if (!$staff) {
                        return $this->response->setJSON([
                            'status' => 'error',
                            'message' => 'Staff Not Found!'
                        ]);
                    }

                    $data['updated_by'] = $this->admin;
                    if ($password) {
                        $data['password'] = $password;
                    } else {
                        $data['password'] = $staff->password;
                    }

                    $isExist = $this->staffModel
                        ->where('id !=', $id)
                        ->groupStart()
                        ->where('name', $input['name'])
                        ->orWhere('username', $input['username'])
                        ->groupEnd()
                        ->countAllResults();

                    if ($isExist > 0) {
                        return $this->response->setJSON([
                            'status' => 'error',
                            'message' => 'Staff already with this Name/Username!'
                        ]);
                    }

                    $this->staffModel->update($id, $data);
                    return $this->response->setJSON([
                        'status' => 'success',
                        'message' => 'Staff Updated Successfully!'
                    ]);
                }

            } catch (\Throwable $th) {
                //throw $th;
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => $th->getMessage()
                ]);
            }
        }
    }

    # Staff Permission
    public function savePermission($id)
    {
        $permissions = $this->permissionModel->where('status', 1)->findAll();
        if ($_SERVER['REQUEST_METHOD'] == 'GET') {
            $user = $this->staffModel->find($id);
            return view(
                'staffs/models/permission',
                compact('permissions', 'user')
            );
        }
        try {
            //code...
            $input = $this->request->getVar();
            foreach ($permissions as $perm) {
                $newUsers = [];
                $users = explode(',', $perm->users);
                if (isset($input[$perm->menu_code])) {
                    $newUsers = array_merge($users, [$id]);
                } else {
                    $users = array_filter($users, function ($item) use ($id) {
                        return $item !== $id;
                    });
                }
                $newUsers = array_unique($newUsers);
                $data = [
                    'users' => implode(',', $newUsers)
                ];
                $this->permissionModel->update(
                    $perm->id,
                    $data
                );
            }
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Permission Updated Successfully!',
            ]);
        } catch (\Throwable $th) {
            //throw $th;
            return $this->response->setJSON([
                'status' => 'error',
                'message' => $th->getMessage()
            ]);
        }

    }

}
