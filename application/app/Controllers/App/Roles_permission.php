<?php
namespace App\Controllers\App;
use App\Models\Role_permissions_model;
use App\Models\User_role_model;
use App\Models\Permissions_model;

class Roles_permission extends AppBaseController
{
    private $role_permissions_model;
    public function __construct()
    {
        parent::__construct();
        $this->role_permissions_model = new Role_permissions_model();
        $this->user_role_model = new User_role_model();
        $this->permissions_model = new Permissions_model();
    }

    public function index($role_id = 1){
        $this->data['list_items'] = $this->role_permissions_model->get_join([
                                                                                ['user_role', 'user_role.id = role_permissions.role_id'], 
                                                                                ['permissions', 'permissions.id = role_permissions.permission_id']
                                                                            ],
                                                                            ['role_id' => $role_id],
                                                                            ['role_permissions.id','role_permissions.role_id','permissions.slug as value','user_role.title as role_name', 'permissions.title as permission_name']
                                                                        )->getResultArray();
        $this->data['page_title'] = 'Roles & Permissions';
        $this->data['page_name'] = 'Roles_permission/index';
  
        return view('App/index', $this->data);
    }
    
    public function get_permissions_by_role($role_id)
    {
        $data['list_items'] = $this->role_permissions_model->get_join(
            [
                ['user_role', 'user_role.id = role_permissions.role_id'],
                ['permissions', 'permissions.id = role_permissions.permission_id']
            ],
            ['role_id' => $role_id],
            [
                'role_permissions.id', 
                'role_permissions.role_id',
                'permissions.slug as value',
                'user_role.title as role_name',
                'permissions.title as permission_name'
            ]
        )->getResultArray();
    
        return view('App/Roles_permission/permission_list', $data);
    }
    
    public function ajax_add(){
        $this->data['roles'] = $this->user_role_model->get()->getResultArray();
        $this->data['permissions'] = $this->permissions_model->get()->getResultArray();
        
        echo view('App/Roles_permission/ajax_add', $this->data);
    }
    
    public function get_unassigned_permissions()
    {
        $role_id = $this->request->getGet('role_id'); // Get role ID from AJAX request

        if (!$role_id) {
            return $this->response->setJSON(['error' => 'Invalid role ID']);
        }

        $permissions = $this->permissions_model->get_join([
                                                            ['role_permissions', 'permissions.id = role_permissions.permission_id AND role_permissions.role_id = ' . $role_id]
                                                        ],
                                                        ['role_permissions.permission_id' => null], // get only unassigned permissions
                                                        ['permissions.id', 'permissions.slug', 'permissions.title'] 
                                                    )->getResultArray();
                                                    
        return $this->response->setJSON($permissions);
    }
    
    public function add()
    {
        if ($this->request->getMethod() === 'post'){
            
            $role_id = $this->request->getPost('role_id');
            $submitted_permissions = $this->request->getPost('permissions') ?? [];
            
            $all_permissions = $this->permissions_model->get()->getResultArray();
            
            $permission_lookup = [];
            foreach ($all_permissions as $perm) {
                $permission_lookup[$perm['slug']] = $perm['id']; 
            }
            
            $insert_data = [];
            
            if(!empty($submitted_permissions)){
                $this->role_permissions_model->remove(['role_id' => $role_id]);
                foreach ($submitted_permissions as $perm_name) {
                    if (isset($permission_lookup[$perm_name])) {
                        $insert_data = [
                            'role_id' => $role_id,
                            'permission_id' => $permission_lookup[$perm_name],
                            'created_by' => get_user_id(),
                            'created_on' => date('Y-m-d H:i:s'),
                        ];
                        
                        $this->role_permissions_model->add($insert_data);
                    }
                }
            }
            
            return $this->response->setJSON(['status' => 'Permissions Updated Successfully!']);
        }
    }
    
    public function load_form()
    {
        $role_id = $this->request->getPost('role_id');
    
        $data['role_id'] = $role_id;
        $data['list_items'] = $this->role_permissions_model->getPermissionsByRole($role_id)->getResultArray();
    
        return view('App/Roles_permission/permission_form_partial', $data); // Your form view
    }
    
    // public function delete($id){
    //     if ($id > 0){
    //         if ($this->role_permissions_model->remove(['id' => $id])){
    //             session()->setFlashdata('message_success', "Deleted Successfully!");
    //         }else{
    //             session()->setFlashdata('message_danger', "Something went wrong! Try Again");
    //         }
    //     }else{
    //         session()->setFlashdata('message_danger', "Something went wrong! Try Again");
    //     }
    //     return redirect()->to(base_url('app/Roles_permission/index'));
    // }
}