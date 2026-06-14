<?php
namespace App\Controllers\App;
use App\Models\Users_model;
use App\Models\University_model;
class Institutions extends AppBaseController
{
    private $users_model;
    public function __construct()
    {
        parent::__construct();
        $this->users_model = new Users_model();
        $this->university_model = new University_model();
    }

    public function index(){
        $search_key = $this->request->getGet('search_key');
        $where = ['role_id' => 5];
    
        if (!empty($search_key)) {
            // Use an array to build OR conditions
            $where = [
                'role_id' => 5,
                'OR' => [
                    'name LIKE' => "%$search_key%",
                    'phone LIKE' => "%$search_key%",
                    'email LIKE' => "%$search_key%"
                ]
            ];
        }
        $this->data['list_items'] = $this->users_model->get($where)->getResultArray();
        $this->data['page_title'] = 'Institutions';
        $this->data['page_name'] = 'Institutions/index';
        return view('App/index', $this->data);
    }
    
    public function ajax_add(){
        $this->data['universities'] = $this->university_model->get()->getResultArray();
        $this->data['country_code'] = get_country_code();
        echo view('App/Institutions/ajax_add', $this->data);
    }
    
    public function add(){
        if ($this->request->getMethod() === 'post'){
            
            $code = $this->request->getPost('code');
            $phone = $this->request->getPost('phone');
            $email = $this->request->getPost('email');
            $username = $this->request->getPost('username');
            $check_phone_duplication = $this->users_model->get(['code' => $code ,'phone' => $phone])->getNumRows();
            $check_email_duplication = $this->users_model->get(['email' => $email])->getNumRows();
            $check_username_duplication = $this->users_model->get(['username' => $username])->getNumRows();
            
            if($check_phone_duplication == 0 && $check_email_duplication == 0 && $check_username_duplication == 0) {
                
            $data = [
                'name'      => $this->request->getPost('name'),
                'university_id'      => $this->request->getPost('university_id'),
                'email'     => $email,
                'code'      => $code,
                'phone'     => $phone,
                'role_id'   => 5,
                'username'  => $this->request->getPost('username'),
                'password'  => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
                'created_at' => date('Y-m-d H:i:s'),
                'created_by' => get_user_id()
            ];
            
            $profile_picture = $this->upload_file('users/profile_picture','profile_picture');
            
            if($profile_picture && valid_file($profile_picture['file'])){
				$data['profile_picture'] = $profile_picture['file'];
			}  
            
            
            $team_manager_id = $this->users_model->add($data);
            
            
            if ($team_manager_id){
                session()->setFlashdata('message_success', "Institutions Added Successfully!");
            }else{
                session()->setFlashdata('message_danger', "Something went wrong! Try Again");
            } 
            
            }else{
                  session()->setFlashdata('message_danger', "user already exists"); 
            }
            

        }
        return redirect()->to(base_url('app/institutions/index'));
    }
    
    public function ajax_edit($id){
        $this->data['universities'] = $this->university_model->get()->getResultArray();
        $this->data['country_code'] = get_country_code();
        $this->data['edit_data'] = $this->users_model->get(['id' => $id])->getRowArray();
        echo view('App/Institutions/ajax_edit', $this->data);
    }

    public function edit($id){
        if ($this->request->getMethod() === 'post'){
            
            $code = $this->request->getPost('code');
            $phone = $this->request->getPost('phone');
            $email = $this->request->getPost('email');
            $check_phone_duplication = $this->users_model->get(['code' => $code ,'phone' => $phone,' id!= ' => $id])->getNumRows();
            $check_email_duplication = $this->users_model->get(['email' => $email,'id !=' => $id])->getNumRows();
            $data = [
                'name'      => $this->request->getPost('name'),
                'university_id'      => $this->request->getPost('university_id'),
                'email'     => $email,
                'code'      => $code,
                'phone'     => $phone,
                'updated_by' => get_user_id(),
                'updated_at' => date('Y-m-d H:i:s'),
            ];
            
            $profile_picture = $this->upload_file('users/profile_picture','profile_picture');
            
            if($profile_picture && valid_file($profile_picture['file'])){
				$data['profile_picture'] = $profile_picture['file'];
			}
			
            $response = $this->users_model->edit($data, ['id' => $id]);
            if ($response){
                session()->setFlashdata('message_success', "Institutions Updated Successfully!");
            }else{
                session()->setFlashdata('message_danger', "Something went wrong! Try Again");
            }
        }
        return redirect()->to(base_url('app/institutions/index'));
    }
    
    public function ajax_reset_password($id){
        $this->data['id'] = $id;
        $this->data['edit_data'] = $this->users_model->get(['id' => $id])->getRowArray();
        echo view('App/Institutions/ajax_reset_password', $this->data);
    }

    public function reset_password($id){
        if ($this->request->getMethod() === 'post'){
            $prev_password = $this->users_model->get(['id' => $id], ['password'])->getRow()->password;
            $username = $this->request->getPost('username');
            $check_username_duplication = $this->users_model->get(['username' => $username, 'id !=' => $id])->getNumRows();
            if($check_username_duplication == 0){
                $data = [
                    'username' =>  $username,
                    'prev_password'  => $prev_password,
                    'password'  => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
                    'updated_by' => get_user_id(),
                    'updated_at' => date('Y-m-d H:i:s'),
                ];
             
                $response = $this->users_model->edit($data, ['id' => $id]);
                if ($response){
                    session()->setFlashdata('message_success', "Password Updated Successfully!");
                }else{
                    session()->setFlashdata('message_danger', "Something went wrong! Try Again");
                }
            }else{
                session()->setFlashdata('message_danger', "Username Already Exists");
            }
        }
        return redirect()->to(base_url('app/institutions/index'));
    }

    public function ajax_view($id){
        $this->data['view_data'] = $this->users_model->get(['id' => $id])->getRowArray();
        echo view('App/Institutions/ajax_view', $this->data);
    }
    
    public function delete($id){
        if ($id > 0){
            if ($this->users_model->remove(['id' => $id])){
                session()->setFlashdata('message_success', "Institutions Deleted Successfully!");
            }else{
                session()->setFlashdata('message_danger', "Something went wrong! Try Again");
            }
        }else{
            session()->setFlashdata('message_danger', "Something went wrong! Try Again");
        }
        return redirect()->to(base_url('app/institutions/index'));
    }
    
   
}
