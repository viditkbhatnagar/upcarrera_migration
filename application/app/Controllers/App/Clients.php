<?php
namespace App\Controllers\App;
use App\Models\Users_model;
use App\Models\Country_model;
use App\Models\University_model;
use App\Models\Course_model;
use App\Models\Client_model;

class Clients extends AppBaseController
{
    private $users_model;
    private $university_model;
    private $course_model;
    private $client_model;
    
    public function __construct()
    {
        parent::__construct();
        $this->users_model = new Users_model();
        $this->country_model = new Country_model();
        $this->university_model = new University_model();
        $this->course_model = new Course_model();
        $this->client_model = new Client_model();
    }

    public function index(){
        $partnership_status = $this->request->getGet('partnership_status');
        $country_id = $this->request->getGet('country_id');
        $where = ['users.role_id' => 8];
        
        if(!empty($partnership_status)){
            $where['users.partnership_status'] = $partnership_status;
        }
        if(!empty($country_id)){
            $where['users.country_id'] = $country_id;
        }
        
        $this->data['countries'] = $this->country_model->get([],['country_id','country'])->getResultArray();
        $this->data['list_items'] = $this->users_model->get_join(
                [
                    ['countries', 'countries.country_id = users.country_id']
                ],
                $where,
                ['users.*','countries.country']
            )->getResultArray();
        $this->data['page_title'] = 'Client';
        $this->data['page_name'] = 'Client/index';
        return view('App/index', $this->data);
    }
    
    public function add(){
        if ($this->request->getMethod() === 'post'){
            // echo"<pre>";print_r($this->request->getPost());die();
            $code = $this->request->getPost('code');
            $phone = $this->request->getPost('phone');
            $email = $this->request->getPost('email');
            $username = $this->request->getPost('username');
            $check_phone_duplication = $this->users_model->get(['code' => $code ,'phone' => $phone])->getNumRows();
            $check_email_duplication = $this->users_model->get(['email' => $email])->getNumRows();
            
            if($check_phone_duplication == 0 && $check_email_duplication == 0){
                $data = [
                    'name'      => $this->request->getPost('name'),
                    'email'     => $email,
                    'code'     => $code,
                    'phone'     => $phone,
                    'country_id'     => $this->request->getPost('country'),
                    'username'     => $username,
                    'role_id'   => 8,
                    'password'  => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
                    'created_at' => date('Y-m-d H:i:s'),
                    'created_by' => get_user_id()
                ];
                
                 $image = $this->upload_file('client', 'profile_picture');
                if ($image && valid_file($image['file'])) {
                    $data['profile_picture'] = $image['file'];
                }
                 
                $user_id = $this->users_model->add($data);
                if ($user_id){
                    $client_data = [
                        'user_id' => $user_id,
                        'business_name'      => $this->request->getPost('business_name'),
                        'consultant_type'      => $this->request->getPost('consultant_type'),
                        'business_category'      => $this->request->getPost('business_category'),
                        'city'      => $this->request->getPost('city'),
                        'state'      => $this->request->getPost('state'),
                        'address'      => $this->request->getPost('address'),
                        'languages'      => $this->request->getPost('languages'),
                        'whatsapp'      => $this->request->getPost('whatsapp'),
                        'website'      => $this->request->getPost('website'),
                        'commission_model'      => $this->request->getPost('commission_model'),
                        'university'      => json_encode($this->request->getPost('university')),
                        'course'      => json_encode($this->request->getPost('course')),
                        'start_date'    => $this->request->getPost('start_date'),
                        'end_date'      => $this->request->getPost('end_date'),
                        'created_at' => date('Y-m-d H:i:s'),
                        'created_by' => get_user_id()
                    ];
                    
                    $image = $this->upload_file('client_agreement', 'agreement');
                    if ($image && valid_file($image['file'])) {
                        $client_data['agreement'] = $image['file'];
                    }
                    
                    $result = $this->client_model->add($client_data);
                    if ($result){
                        session()->setFlashdata('message_success', "Client Added Successfully!");
                    } else {
                        session()->setFlashdata('message_danger', "Something went wrong! Try Again");
                    }
                }else{
                    session()->setFlashdata('message_danger', "Something went wrong! Try Again");
                }
            }else{
                session()->setFlashdata('message_danger', "User Already Exists");
            }
            return redirect()->to(base_url('app/clients/index'));
        } else {
            $this->data['countries'] = $this->country_model->get([],['country_id','country'])->getResultArray();
            $this->data['country_code'] = get_country_code();
            $this->data['universities'] = $this->university_model->get()->getResultArray();
            $this->data['courses'] = $this->course_model->get()->getResultArray();
            echo view('App/Client/add', $this->data);
        }
        
    }

    public function edit($id){
        if ($this->request->getMethod() === 'post'){
            
            $code = $this->request->getPost('code');
            $phone = $this->request->getPost('phone');
            $email = $this->request->getPost('email');
            
            $check_phone_duplication = $this->users_model->get(['code' => $code , 'phone' => $phone, 'id !=' => $id])->getNumRows();
            $check_email_duplication = $this->users_model->get(['email' => $email, 'id !=' => $id])->getNumRows();
            if($check_phone_duplication == 0 && $check_email_duplication == 0){
                $data = [
                    'name'      => $this->request->getPost('name'),
                    'email'     => $email,
                    'code'     => $code,
                    'phone'     => $phone,
                    'country_id'     => $this->request->getPost('country'),
                    'updated_by' => get_user_id(),
                    'updated_at' => date('Y-m-d H:i:s'),
                ];
                $profile_picture = $this->upload_file('users/profile_picture','profile_picture');
                
                if($profile_picture && valid_file($profile_picture['file'])){
                    $data['profile_picture'] = $profile_picture['file'];
                } 
                 
                $user_id = $this->users_model->edit($data, ['id' => $id]);
                if ($user_id){
                    $client_data = [
                        'business_name'      => $this->request->getPost('business_name'),
                        'consultant_type'      => $this->request->getPost('consultant_type'),
                        'business_category'      => $this->request->getPost('business_category'),
                        'city'      => $this->request->getPost('city'),
                        'state'      => $this->request->getPost('state'),
                        'address'      => $this->request->getPost('address'),
                        'languages'      => $this->request->getPost('languages'),
                        'whatsapp'      => $this->request->getPost('whatsapp'),
                        'website'      => $this->request->getPost('website'),
                        'commission_model'      => $this->request->getPost('commission_model'),
                        'university'      => json_encode($this->request->getPost('university')),
                        'course'      => json_encode($this->request->getPost('course')),
                        'start_date'    => $this->request->getPost('start_date'),
                        'end_date'      => $this->request->getPost('end_date'),
                        'updated_by' => get_user_id(),
                        'updated_at' => date('Y-m-d H:i:s'),
                    ];
                    
                    $image = $this->upload_file('client_agreement', 'agreement');
                    if ($image && valid_file($image['file'])) {
                        $client_data['agreement'] = $image['file'];
                    }
                    
                    $result = $this->client_model->edit($client_data,['user_id' => $id]);
                    if ($result){
                        session()->setFlashdata('message_success', "Client Updated Successfully!");
                    } else {
                        session()->setFlashdata('message_danger', "Something went wrong! Try Again");
                    }
                }else{
                    session()->setFlashdata('message_danger', "Something went wrong! Try Again");
                }
            }else{
                session()->setFlashdata('message_danger', "Client Already Exists");
            }
            return redirect()->to(base_url('app/clients/index'));
        } else {
            $this->data['countries'] = $this->country_model->get([],['country_id','country'])->getResultArray();
            $this->data['country_code'] = get_country_code();
            $this->data['courses'] = $this->course_model->get()->getResultArray();
            $this->data['edit_data'] = $this->users_model->get_join(
                [
                    ['countries', 'countries.country_id = users.country_id'],
                    ['clients', 'clients.user_id = users.id']
                ],
                ['users.id' => $id],
                ['clients.*','users.*','countries.country']
            )->getRowArray();
            //  echo"<pre>";print_r($this->data['edit_data']);die();
            $this->data['universities'] = $this->university_model->get()->getResultArray();
            echo view('App/Client/edit', $this->data);
        }
        
    }

    public function view($id){
        $this->data['universities'] = $this->university_model->get()->getResultArray();
        $this->data['view_data'] = $this->users_model->get_join(
                [
                    ['countries', 'countries.country_id = users.country_id'],
                    ['clients', 'clients.user_id = users.id']
                ],
                ['users.id' => $id],
                ['clients.*','users.*','countries.country']
            )->getRowArray();
        
        $this->data['courses'] = $this->course_model->get()->getResultArray();
        // echo "<pre>"; print_r($this->data); exit;
        echo view('App/Client/view', $this->data);
    }
    
    public function delete($id){
        if ($id > 0){
            if ($this->users_model->remove(['id' => $id])){
                session()->setFlashdata('message_success', "Client Deleted Successfully!");
            }else{
                session()->setFlashdata('message_danger', "Something went wrong! Try Again");
            }
        }else{
            session()->setFlashdata('message_danger', "Something went wrong! Try Again");
        }
        return redirect()->to(base_url('app/clients/index'));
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
            return redirect()->to(base_url('app/clients/index'));
        } else {
            $this->data['id'] = $id;
            $this->data['edit_data'] = $this->users_model->get(['id' => $id])->getRowArray();
            echo view('App/Client/reset_password', $this->data);
        }
        
    }
}
