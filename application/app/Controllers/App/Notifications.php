<?php
namespace App\Controllers\App;
use App\Models\Notifications_model;
use App\Models\User_role_model;
use App\Models\Users_model ;

class Notifications extends AppBaseController
{

    private $notifications_model;
    private $user_role_model;
    private $users_model ;
    public function __construct()
    {
        parent::__construct();
        $this->notifications_model = new Notifications_model();
        $this->user_role_model = new User_role_model();
        $this->users_model  = new Users_model ();
    }

    public function index() {
        $join = [
            ['users', 'users.id = notifications.user_id', 'left'],  // Using left join to handle cases where user_id might be null
            ['user_role', 'user_role.id = notifications.role_id']
        ];
        $where = [];
        $select = ['notifications.*', 'IF(notifications.user_id = 0, "All Users", users.name) as user_name', 'user_role.title as role'];
        $order_by = ['key' => 'notifications.id', 'direction' => 'desc'];
        
        $this->data['list_items'] = $this->notifications_model->get_join($join, $where, $select, $order_by)->getResultArray();
        $this->data['page_title'] = 'Notifications';
        $this->data['page_name'] = 'Notifications/index';
    
        return view('App/index', $this->data);
    }

    
    public function ajax_add()
    {
        $this->data['user_role'] = $this->user_role_model->get()->getResultArray();
        $this->data['list_items'] = $this->notifications_model->get()->getResultArray();
        return view('App/Notifications/ajax_add', $this->data);
    }
    
   public function add()
    {
        // Get the input data from the form
         if ($this->request->getMethod() === 'post'){
            $data = [
                'title' => $this->request->getPost('title'),
                'description' => $this->request->getPost('description'),
                'role_id' => $this->request->getPost('role_id'),
                'user_id' => $this->request->getPost('user_id'),
                'created_by' => get_user_id(), 
                'created_at' => date('Y-m-d H:i:s')
            ];
        
           $response = $this->notifications_model->add($data);
            // Save the data
            if ($response) {
                session()->setFlashdata('message_success', "Notification Added Successfully!");
            } else {
                session()->setFlashdata('message_danger', "Failed to add Notification");
            }
       }
      return redirect()->to(base_url('app/notifications/index'));
    }
     public function ajax_edit($id = 0)
    {
        $this->data['user_role'] = $this->user_role_model->get()->getResultArray();
        $this->data['edit_item'] = $this->notifications_model->get(['id' => $id])->getRowArray();
        $this->data['users'] = $this->users_model->get(['role_id' => $this->data['edit_item']['role_id']])->getResultArray();
        return view('App/Notifications/ajax_edit', $this->data);
    }

    public function edit($id = 0)
    {
        // Get the input data from the form
       if ($this->request->getMethod() === 'post'){
            $data = [
                'title' => $this->request->getPost('title'),
                'description' => $this->request->getPost('description'),
                'role_id' => $this->request->getPost('role_id'),
                'user_id' => $this->request->getPost('user_id'),
                'updated_by' => get_user_id(), // assuming you store user_id in session
                'updated_at' => date('Y-m-d H:i:s')
            ];
        
           
            // Save the data
           $response = $this->notifications_model->edit($data, ['id' => $id]);
            if ($response) {
                // Redirect to sessions list with success message
                session()->setFlashdata('message_success', "Notification Updated Successfully!");
            } else {
                // Redirect back with input and error message
                session()->setFlashdata('message_danger', "Failed to edit Notification");
            }
        }
       return redirect()->to(base_url('app/notifications/index'));
    }
    
    public function delete($id){
        if ($id > 0){
            if ($this->notifications_model->remove(['id' => $id])){
                session()->setFlashdata('message_success', "Notification Deleted Successfully!");
            }else{
                session()->setFlashdata('message_danger', "Something went wrong! Try Again");
            }
        }else{
            session()->setFlashdata('message_danger', "Something went wrong! Try Again");
        }
        return redirect()->to(base_url('app/notifications/index'));
    }
    
    public function get_users_by_role(){
        $role_id = $this->request->getPost('role_id');
        $users = $this->users_model->get(['role_id' => $role_id])->getResultArray();
        $options = '<option value="0">All Users</option>';
        foreach ($users as $user) {
            $options .= '<option value="' . $user['id'] . '">' . $user['name'] . '</option>';
        }

        echo $options;
    }
    
}
