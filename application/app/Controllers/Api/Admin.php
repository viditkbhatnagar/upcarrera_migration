<?php
//File: app/Controllers/Api/Team.php

namespace App\Controllers\Api;

// use App\Controllers\Api\Admin;
 
use App\Models\Users_model;

class Admin extends Api
{
    private $users_model;
    public function __construct(){ 
        $this->users_model = new Users_model();
    }

    public function index(){
        $this->is_valid_request(['GET']);
        $where = ['role_id' => 1];
        $select = ['id', 'name', 'code', 'phone', 'email', 'otp', 'profile_picture'];
        
        $users = $this->users_model->get($where, $select)->getResultArray();
        
        foreach($users as $key => $user){
            $users[$key]['profile_picture'] = valid_file($user['profile_picture']) ? base_url(get_file($user['profile_picture'])) : '';
        }
        $permission = [
            'add' => 1,
            'edit' => 1,
            'delete' => 1,
        ];
        $this->response_data = [
            'status' => true,
            'message' => 'Success',
            'data' => [
                    'permission' => $permission,
                    'user' => $users ?? [],
                ]
        ];
        return $this->set_response();
    }
    
    public function add(){
        $this->is_valid_request(['POST']);
        
        $code = $this->request->getPost('code');
        $phone = $this->request->getPost('phone');
        $email = $this->request->getPost('email');
        $check_phone_duplication = $this->users_model->get(['code' => $code ,'phone' => $phone])->getNumRows();
        $check_email_duplication = $this->users_model->get(['email' => $email])->getNumRows();
        
        if($check_phone_duplication == 0 && $check_email_duplication == 0){
            $data = [
                'name'      => $this->request->getPost('name'),
                'email'     => $email,
                'code'     => $code,
                'phone'     => $phone,
                'role_id'   => 1,
                'password'  => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
                'created_at' => date('Y-m-d H:i:s'),
                'created_by' => $this->user_id,
            ];
            
            if(isset($_FILES) && !empty($_FILES)){
                $profile_picture = $this->upload_file('users/profile_picture','profile_picture');
                
                if($profile_picture && valid_file($profile_picture['file'])){
    				$data['profile_picture'] = $profile_picture['file'];
    			}
            }
             
            $user_id = $this->users_model->add($data);
            if ($user_id){
                $this->response_data = [
                    'status' => true,
                    'message' => 'Success',
                    'data' => [
                            'user_id' => $user_id
                        ]
                ];
            }else{
                $this->response_data = [
                    'status' => false,
                    'message' => 'Something Went Wrong',
                    'data' => [
                        ]
                ];
            }
        }else{
            $this->response_data = [
                'status' => false,
                'message' => 'User Already Exists',
                'data' => [
                    ]
            ];
        }
            
        return $this->set_response();
    }
    
    public function edit(){
        
        $this->is_valid_request(['POST']);
        
        $code = $this->request->getPost('code');
        $phone = $this->request->getPost('phone');
        $email = $this->request->getPost('email');
        $id = $this->request->getPost('user_id');
            
        $check_phone_duplication = $this->users_model->get(['code' => $code , 'phone' => $phone, 'id !=' => $id])->getNumRows();
        $check_email_duplication = $this->users_model->get(['email' => $email, 'id !=' => $id])->getNumRows();
        if($check_phone_duplication == 0 && $check_email_duplication == 0){
            $data = [
                'name'      => $this->request->getPost('name'),
                'email'     => $email,
                'code'     => $code,
                'phone'     => $phone,
                'updated_at' => date('Y-m-d H:i:s'),
                'updated_by' => $this->user_id,
            ];
            if(isset($_FILES) && !empty($_FILES)){
                $profile_picture = $this->upload_file('users/profile_picture','profile_picture');
                
                if($profile_picture && valid_file($profile_picture['file'])){
    				$data['profile_picture'] = $profile_picture['file'];
    			}
            }
             
            $response = $this->users_model->edit($data, ['id' => $id]);
            if ($response){
                $this->response_data = [
                    'status' => true,
                    'message' => 'Success',
                    'data' => [
                        ]
                ];
            }else{
                $this->response_data = [
                    'status' => false,
                    'message' => 'Something Went Wrong',
                    'data' => [
                        ]
                ];
            }
        }else{
            $this->response_data = [
                'status' => false,
                'message' => 'User Already Exists',
                'data' => [
                    ]
            ];
        }
            
        return $this->set_response();
    }
    
    public function delete(){
        $this->is_valid_request(['POST']);
        $id = $this->request->getPost('user_id');
        if($id > 0){
            if($this->users_model->remove(['id' => $id])){
                $this->response_data = [
                    'status' => true,
                    'message' => 'Success',
                    'data' => [
                        ]
                ];
            }else{
                $this->response_data = [
                    'status' => false,
                    'message' => 'Something Went Wrong',
                    'data' => [
                        ]
                ];
            }
        }else{
            $this->response_data = [
                'status' => false,
                'message' => 'Something Went Wrong',
                'data' => [
                    ]
            ];
        }
        return $this->set_response();
    }
    
}
