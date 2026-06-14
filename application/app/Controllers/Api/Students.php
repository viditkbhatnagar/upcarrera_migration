<?php
//File: app/Controllers/Api/Team.php

namespace App\Controllers\Api;

// use App\Controllers\Api\Students;
 
use App\Models\Users_model;
use App\Models\Enrol_model;
use App\Models\Course_model;
use App\Models\Subjects_model;

class Students extends Api
{
    private $users_model;
    public function __construct(){ 
        $this->users_model = new Users_model();
        $this->enrol_model = new Enrol_model();
        $this->course_model = new Course_model();
        $this->subjects_model = new Subjects_model();
    }
    
    public function index(){
        $this->is_valid_request(['GET']);
        
        $course_id = $this->request->getPost('course_id');
        $subject_id = $this->request->getPost('subject_id');
        $teacher_id = $this->request->getPost('teacher_id');
        
        if($course_id > 0 && $subject_id > 0 && $teacher_id > 0){
            $student_ids = $this->enrol_model->get([
                'course_id' => $course_id,
                'subject_id' => $subject_id,
                'teacher_id' => $teacher_id
            ], ['student_id'])->getResultArray();
            
            if (!empty($student_ids)) {
                $where = ['id' => $student_ids];
            } else {
                // If no student_ids are found, set a condition that will never be true to return an empty result.
                $where = ['id' => -1];
            }
        }
        
        $where = ['role_id' => 4];
        $select = ['id', 'name', 'code', 'phone', 'email', 'otp'];
        
        $students = $this->users_model->get($where, $select)->getResultArray();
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
                    'students' => $students ?? [],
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
                'role_id'   => 4,
                'password'  => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
                'created_at' => date('Y-m-d H:i:s'),
                'created_by' => $this->user_id,
            ];
             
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
    
    // enrolled subjects list of the student
    public function enrolled_subjects(){
        $this->is_valid_request(['GET']);
        $student_id = $this->request->getGet('student_id');
        $enrol_data = $this->enrol_model->get(['student_id' => $student_id],['id', 'student_id', 'teacher_id', 'course_id', 'subject_id', 'sessions'])->getResultArray();
        $user_name = array_column($this->users_model->get()->getResultArray(), 'name', 'id');
        $course_name = array_column($this->course_model->get()->getResultArray(), 'title', 'id');
        $subject_name = array_column($this->subjects_model->get()->getResultArray(), 'title', 'id');
        $user_enrolment = [];
        foreach ($enrol_data as $key => $enrol) {
            $user_enrolment[$key]['id'] = $enrol['id'];
            $user_enrolment[$key]['stuent_name'] = isset($user_name[$enrol['student_id']]) ? $user_name[$enrol['student_id']] : '';
            $user_enrolment[$key]['teacher_name'] = isset($user_name[$enrol['teacher_id']]) ? $user_name[$enrol['teacher_id']] : '';
            $user_enrolment[$key]['course_name'] = isset($course_name[$enrol['course_id']]) ? $course_name[$enrol['course_id']] : '';
            $user_enrolment[$key]['subject_name'] = isset($subject_name[$enrol['subject_id']]) ? $subject_name[$enrol['subject_id']] : '';
            $user_enrolment[$key]['sessions'] = $enrol['sessions'];
        }

        $this->response_data = [
            'status' => true,
            'message' => 'Success',
            'data' => [
                    'enrol_data' => $user_enrolment ?? [],
                ]
        ];
        return $this->set_response();
    }
    
    // enrol student to a subject
    public function enrol_subjects(){
        $this->is_valid_request(['POST']);
        
        $course_id  =   $this->request->getPost('course_id');
        $subject_id =   $this->request->getPost('subject_id');
        $student_id =   $this->request->getPost('student_id');
        $teacher_id =   $this->request->getPost('teacher_id');
        
        $already_enrolled = $this->enrol_model->get(['course_id' => $course_id, 'subject_id' => $subject_id, 'student_id' => $student_id])->getNumRows();
        if($already_enrolled == 0){
            $data = [
                'course_id'     => $course_id,
                'subject_id'    => $subject_id,
                'student_id'    => $student_id,
                'teacher_id'    => $teacher_id,
                'sessions'      => $this->request->getPost('sessions'),
                'created_at'    => date('Y-m-d H:i:s'),
                'created_by'    => $this->user_id,
            ];
             
            $response = $this->enrol_model->add($data);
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
                    'message' => 'Something Went Wrong!',
                    'data' => [
                        ]
                ];
            }
        }else{
            $this->response_data = [
                'status' => false,
                'message' => 'Already Enrolled!',
                'data' => [
                    ]
            ];
        }
            
        return $this->set_response();
    }
    
    // delete enrolled subject
    public function delete_enrolled_subject(){
        $this->is_valid_request(['POST']);
        $id = $this->request->getPost('id');
        if($id > 0){
            if($this->enrol_model->remove(['id' => $id])){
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
    
    // delete student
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