<?php
namespace App\Controllers\App;
use App\Models\Users_model;

use App\Libraries\Zoom;

class Zoom_users extends AppBaseController
{
    private $users_model;
    public function __construct()
    {
        parent::__construct();
        $this->users_model = new Users_model();
    }

    public function index(){
  
        $zoom = new Zoom();
        $users = $zoom->listUsers();
        
     
        $this->data['list_items'] = $users;
      
        $this->data['page_title'] = 'Zoom users';
        $this->data['page_name'] = 'Zoom_users/index';
        return view('App/index', $this->data);
    }
    
    public function pending()
    {
        $zoom = new Zoom();
        $users = $zoom->listPendingUsers();
        
     
        
        $this->data['list_items'] = $users;
        $this->data['page_title'] = 'Zoom users';
        $this->data['page_name'] = 'Zoom_users/pending';
        return view('App/index', $this->data);
    }
    
    
    public function ajax_add(){
        echo view('App/Zoom_users/ajax_add', $this->data);
    }
    
    
    public function add()
    {
        if ($this->request->getMethod() === 'post')
        {
            $zoom = new Zoom();

            $email = $this->request->getPost('email');
            $firstName = $this->request->getPost('first_name');
            $lastName = $this->request->getPost('last_name');
    
            $zoomResponse = $zoom->addUser($email, $firstName, $lastName);
    
            if (isset($zoomResponse['id'])) {

                $zoomId = $zoomResponse['id'];
                session()->setFlashdata('message_success', "Invited to Zoom successfully!");
            }  
            else 
            {
                // Handle the error
                $errorMessage = $zoomResponse['message'] ?? 'Failed to add instructor to Zoom';
                session()->setFlashdata('message_danger', $errorMessage);
            }
            
        }
        return redirect()->to(base_url('app/zoom_users/pending'));
    }


       
    public function delete_user($userId)
    {
        $zoom = new Zoom();
        $result = $zoom->deleteUser($userId); // Pass the user ID or email to delete
        
        session()->setFlashdata('message_success', "User removed successfully!");
        
        return redirect()->to(base_url('app/zoom_users/index'));
    }
    
    // public function teacher_bulk_request() {
    //     $zoom = new Zoom();
    //     $user_data = $this->users_model->get(['role_id' => 3])->getResultArray();
    
    //     // Check if user_data is not empty
    //     if (!empty($user_data)) {
    //         foreach ($user_data as $user) {
    //             // Check if zoom_email exists and is not empty
    //             if (!empty($user['zoom_email'])) {
    //                 $zoomResponse = $zoom->addUser($user['zoom_email'], $user['name'], '');
    
    //                 if (isset($zoomResponse['id'])) {
    //                     $zoomId = $zoomResponse['id'];
    //                     echo 'Success';
    //                 } else {
    //                     // Handle the error
    //                     $errorMessage = $zoomResponse['message'] ?? 'Failed to add instructor to Zoom';
    //                     echo $errorMessage;
    //                 }
    //             } else {
    //                 // Optional: handle case where zoom_email is empty
    //                 session()->setFlashdata('message_warning', "No Zoom email for user {$user['name']}");
    //             }
    //         }
    //     } else {
    //         echo 'No users found with role_id 3.';
    //     }
    // }


    
}
