<?php
//File: app/Controllers/Api/Team.php

namespace App\Controllers\Api;

use App\Models\Users_model;
use App\Models\Teachers_subjects_model;
use App\Models\Course_model;
use App\Models\Subjects_model;

class Teachers extends Api
{
    private $users_model;
    private $teachers_subjects_model;
    private $course_model;
    private $subjects_model;
    public function __construct(){ 
        $this->users_model = new Users_model();
        $this->teachers_subjects_model = new Teachers_subjects_model();
        $this->course_model = new Course_model();
        $this->subjects_model = new Subjects_model();
    }

    
    
    public function index() {
        $this->is_valid_request(['GET']);
        $where = ['role_id' => 3];
        $select = ['id', 'name', 'code', 'phone', 'email', 'otp', 'zoom_id', 'zoom_password', 'meeting_link', 'profile_picture'];
        $course_id = $this->request->getGet('course_id');
        $subject_id = $this->request->getGet('subject_id');
    
        if ($course_id > 0 && $subject_id > 0) {
            $teacher_ids = array_column($this->teachers_subjects_model->get(['course_id' => $course_id, 'subject_id' => $subject_id], ['user_id'])->getResultArray(), 'user_id');
            if (!empty($teacher_ids)) {
                $where = ['id' => $teacher_ids];
            } else {
                // If no teacher_ids are found, set a condition that will never be true to return an empty result.
                $where = ['id' => -1];
            }
        }
    
        $users = $this->users_model->get($where, $select)->getResultArray();
    
        foreach ($users as $key => $user) {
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
    
    public function assigned_subjects(){
        $this->is_valid_request(['GET']);
        $teacher_id = $this->request->getGet('teacher_id');
        $assigned_data = $this->teachers_subjects_model->get_teacher_enrolments($teacher_id);
        
        $this->response_data = [
            'status' => true,
            'message' => 'Success',
            'data' => [
                    'assigned_data' => $assigned_data ?? [],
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
                'zoom_id'      => $this->request->getPost('zoom_id'),
                'zoom_password'      => $this->request->getPost('zoom_password'),
                'meeting_link'      => $this->request->getPost('meeting_link'),
                'role_id'   => 3,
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
                'zoom_id'      => $this->request->getPost('zoom_id'),
                'zoom_password'      => $this->request->getPost('zoom_password'),
                'meeting_link'      => $this->request->getPost('meeting_link'),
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
    
    public function assign_subjects(){
        $this->is_valid_request(['POST']);
        
        $course_id  =   $this->request->getPost('course_id');
        $subject_id =   $this->request->getPost('subject_id');
        $teacher_id =   $this->request->getPost('teacher_id');
        
        $already_assigned = $this->teachers_subjects_model->get(['course_id' => $course_id, 'subject_id' => $subject_id, 'user_id' => $teacher_id])->getNumRows();
        if($already_assigned == 0){
            $data = [
                'course_id'     => $course_id,
                'subject_id'    => $subject_id,
                'user_id'       => $teacher_id,
                'created_at'    => date('Y-m-d H:i:s'),
                'created_by'    => $this->user_id,
            ];
             
            $user_id = $this->teachers_subjects_model->add($data);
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
                    'message' => 'Something Went Wrong!',
                    'data' => [
                        ]
                ];
            }
        }else{
            $this->response_data = [
                'status' => false,
                'message' => 'Already Assigned!',
                'data' => [
                    ]
            ];
        }
            
        return $this->set_response();
    }
    
    public function delete_assigned_subject(){
        $this->is_valid_request(['POST']);
        $id = $this->request->getPost('id');
        if($id > 0){
            if($this->teachers_subjects_model->remove(['id' => $id])){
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
