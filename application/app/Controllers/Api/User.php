<?php
//File: app/Controllers/Api/Team.php

namespace App\Controllers\Api;

use App\Controllers\Api\Lead;
 
use App\Models\Users_model;

class User extends Api
{
    private $users_model;
    public function __construct(){ 
        
        $this->users_model = new Users_model();
    }
    
    
    public function users_by_roleid(){
        $this->is_valid_request(['GET']);
        
        $select = ['id', 'name', 'code', 'phone', 'email', 'otp', 'profile_picture'];
        $where = [];
         
        if($this->request->getGet('role_id') > 0){
            $where['role_id'] = $this->request->getGet('role_id');
        }
        
        $user = $this->users_model->get($where,$select)->getResultArray();
        
        $this->response_data = [
            'status' => true,
            'message' => 'Success',
            'data' => [
                    'user' => $user,
                ]
        ];
        return $this->set_response();
        
    }
    
    public function add_user(){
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
                'code'      => $code,
                'phone'     => $phone,
                'role_id'   => $this->request->getPost('role_id'),
                'password'  => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
                'created_at'=> date('Y-m-d H:i:s'),
                'created_by'=> $this->user_id,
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
    
    public function edit_user(){
        $this->is_valid_request(['POST']);
        
        $code = $this->request->getPost('code');
        $phone = $this->request->getPost('phone');
        $email = $this->request->getPost('email');
        $id = $this->request->getPost('user_id');
        $check_phone_duplication = $this->users_model->get(['code' => $code ,'phone' => $phone,' id!= ' => $id])->getNumRows();
        $check_email_duplication = $this->users_model->get(['email' => $email,'id !=' => $id])->getNumRows();
        
        if($check_phone_duplication == 0 && $check_email_duplication == 0){
            
            $data = [
                'updated_at'=> date('Y-m-d H:i:s'),
                'updated_by'=> $this->user_id,
            ];
            
            if($this->request->getPost('role_id') != ''){
                $data['role_id'] = $this->request->getPost('role_id');
            }
            
            if($this->request->getPost('name') != ''){
                $data['name'] = $this->request->getPost('name');
            }
            
            if($this->request->getPost('email') != ''){
                $data['email'] = $this->request->getPost('email');
            }
            
            if($this->request->getPost('code') != ''){
                $data['code'] = $this->request->getPost('code');
            }
            
            if($this->request->getPost('phone') != ''){
                $data['phone'] = $this->request->getPost('phone');
            }
            
            if(isset($_FILES) && !empty($_FILES)){
                $profile_picture = $this->upload_file('users/profile_picture','profile_picture');
                
                if($profile_picture && valid_file($profile_picture['file'])){
    				$data['profile_picture'] = $profile_picture['file']; 
    			}
            }
            
            $user_id = $this->users_model->edit($data, ['id' => $id]);
            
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
    
    public function userdata(){
        $this->is_valid_request(['GET']);
        $user = $this->users_model->get(['id' => $this->user_id])->getRow();
        $userdata = $this->users_model->userdata($user);
        
        $this->response_data = [
            'status' => true,
            'message' => 'Success',
            'data' => [
                    'userdata' => $userdata,
                ]
        ];
        return $this->set_response();
    }
    
    public function update(){
        $this->is_valid_request(['POST']);
        $user_id = $this->user_id;
        $data = [
            'name' => $this->request->getPost('name'),
            'code' => $this->request->getPost('code'),
            'phone' => $this->request->getPost('phone'), 
            'email' => $this->request->getPost('email'), 
            'updated_by' => get_user_id(),
            'updated_at' => date('Y-m-d H:i:s'),
        ];
        
        $profile_picture = $this->upload_file('users/profile_picture','profile_picture');
        if($profile_picture && valid_file($profile_picture['file'])){
            $data['profile_picture'] = $profile_picture['file'];
        } 
            
        $response = $this->users_model->edit($data, ['id' => $user_id]);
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
        
        return $this->set_response();
    }

    public function switch_role(){
        $this->is_valid_request(['GET']);

        $current_role = $this->request->getGet('current_role');
        $this->users_model->edit([
            'current_role' => $current_role,
            'updated_by' => $this->user_id,
            'updated_at' => date('Y-m-d H:i:s'),
        ], ['id' => $this->user_id]);

        $user = $this->users_model->get(['id' => $this->user_id])->getRow();
        $userdata = $this->users_model->userdata($user);

        $this->response_data = [
            'status' => true,
            'message' => 'Success',
            'data' => [
                'userdata' => $userdata,
            ]
        ];
        return $this->set_response();

    }
    
}
