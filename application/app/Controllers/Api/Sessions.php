<?php
namespace App\Controllers\Api;
 
use App\Models\Users_model;
use App\Models\Sessions_model;
use App\Models\Course_model;
use App\Models\Subjects_model;
use CodeIgniter\Controller;

class Sessions extends Api
{
    private $users_model;
    private $sessions_model;
    private $course_model;
    private $subjects_model;
    public function __construct(){ 
        $this->users_model = new Users_model();
        $this->sessions_model = new Sessions_model();
        $this->course_model = new Course_model();
        $this->subjects_model = new Subjects_model();
    }

    public function index(){
        $this->is_valid_request(['GET']);
        
        $user_name = array_column($this->users_model->get()->getResultArray(),'name','id');
        $course_name = array_column($this->course_model->get()->getResultArray(),'title','id');
        $subject_name = array_column($this->subjects_model->get()->getResultArray(),'title','id');
        
        $filter_where = [];
        if($this->request->getGet('from_date')!=NULL){
            $filter_where['scheduled_date >='] = date('Y-m-d', strtotime($this->request->getGet('from_date')));
        }
        if($this->request->getGet('to_date')!=NULL){
            $filter_where['scheduled_date <='] = date('Y-m-d', strtotime($this->request->getGet('to_date')));
        }
        if($this->request->getGet('teacher_id')!=NULL){
            $filter_where['teacher_id'] = $this->request->getGet('teacher_id');
        }
        if($this->request->getGet('student_id')!=NULL){
            $filter_where['student_id'] = $this->request->getGet('student_id');
        }
        if($this->request->getGet('course_id')!=NULL){
            $filter_where['course_id'] = $this->request->getGet('course_id');
        }
        if($this->request->getGet('subject_id')!=NULL){
            $filter_where['subject_id'] = $this->request->getGet('subject_id');
        }
        
        $session_details = $this->sessions_model->get($filter_where)->getResultArray();
        
        $sessions = [];
        foreach($session_details as $key => $session){
            $sessions[$key]['id'] = $session['id'];
            $sessions[$key]['session_no'] = $session['session_no'];
            $sessions[$key]['session_title'] = $session['session_title'] ?? '';
            $sessions[$key]['student_name'] = isset($user_name[$session['student_id']]) ? $user_name[$session['student_id']] : '';
            $sessions[$key]['student_id'] = $session['student_id'] ? $session['student_id'] : '';
            $sessions[$key]['teacher_name'] = isset($user_name[$session['teacher_id']]) ? $user_name[$session['teacher_id']] : '';
            $sessions[$key]['teacher_id'] = $session['teacher_id'] ? $session['teacher_id'] : '';
            $sessions[$key]['course_name'] = isset($course_name[$session['course_id']]) ? $course_name[$session['course_id']] : '';
            $sessions[$key]['course_id'] = $session['course_id'] ? $session['course_id'] : '';
            $sessions[$key]['subject_name'] = isset($subject_name[$session['subject_id']]) ? $subject_name[$session['subject_id']] : '';
            $sessions[$key]['subject_id'] = $session['subject_id'] ? $session['subject_id'] : '';
            $sessions[$key]['scheduled_date'] = $session['scheduled_date'] ? date('d-m-Y', strtotime($session['scheduled_date'])): '';
            $sessions[$key]['from_time'] = $session['from_time'] ? date('h:i A', strtotime($session['from_time'])): '';
            $sessions[$key]['to_time'] = $session['to_time'] ? date('h:i A', strtotime($session['to_time'])): '';
            $sessions[$key]['status'] = ($session['teacher_status'] == 1 && $session['students_status'] == 1) ? 'Completed' : 'Pending';
            $sessions[$key]['student_rating'] = $session['student_rating'] ? $session['student_rating'] : '';
            $sessions[$key]['student_remarks'] = $session['student_remarks'] ? $session['student_remarks'] : '';
            $sessions[$key]['teacher_remarks'] = $session['teacher_remarks'] ? $session['teacher_remarks'] : '';
        }
        
        $session_exist = $this->sessions_model->get(null,null,['id', 'desc']);
        if($session_exist->getNumRows() > 0){
            $next_session_no = $session_exist->getRow()->session_no+1;
        }else{
            $next_session_no = 1;
        }
        
        $this->response_data = [
            'status' => true,
            'message' => 'Success',
            'data' => [
                    'sessions' => $sessions,
                    'next_session_no' => $next_session_no,
                ]
        ];
        return $this->set_response();
    }
    
    public function add(){
        $this->is_valid_request(['POST']);
        
        $data = [
            'session_no' => $this->request->getPost('session_no'),
            'session_title' => $this->request->getPost('session_title'),
            'student_id' => $this->request->getPost('student_id'),
            'course_id' => $this->request->getPost('course_id'),
            'subject_id' => $this->request->getPost('subject_id'),
            'teacher_id' => $this->request->getPost('teacher_id'),
            'scheduled_date' => date('Y-m-d', strtotime($this->request->getPost('scheduled_date'))),
            'from_time' => date('H:i:s', strtotime($this->request->getPost('from_time'))),
            'to_time' => date('H:i:s', strtotime($this->request->getPost('to_time'))),
            'created_by' => $this->user_id, // assuming you store user_id in session
            'created_at' => date('Y-m-d H:i:s')
        ];
            
        $response = $this->sessions_model->add($data);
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
    
    public function edit(){
        
        $this->is_valid_request(['POST']);
        
        $id = $this->request->getPost('id');
            
        $data = [
            // 'session_no' => $this->request->getPost('session_no'),
            'session_title' => $this->request->getPost('session_title'),
            'student_id' => $this->request->getPost('student_id'),
            'subject_id' => $this->request->getPost('subject_id'),
            'course_id' => $this->request->getPost('course_id'),
            'teacher_id' => $this->request->getPost('teacher_id'),
            'scheduled_date' => date('Y-m-d', strtotime($this->request->getPost('scheduled_date'))),
            'from_time' => date('H:i:s', strtotime($this->request->getPost('from_time'))),
            'to_time' => date('H:i:s', strtotime($this->request->getPost('to_time'))),
            'updated_by' => $this->user_id, // assuming you store user_id in session
            'updated_at' => date('Y-m-d H:i:s')
        ];
            
        $response = $this->sessions_model->edit($data, ['id' => $id]);
        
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
    
    public function reschedule(){
        
        $this->is_valid_request(['POST']);
        
        $id = $this->request->getPost('id');
            
        $data = [
            'scheduled_date' => date('Y-m-d', strtotime($this->request->getPost('scheduled_date'))),
            'from_time' => date('H:i:s', strtotime($this->request->getPost('from_time'))),
            'to_time' => date('H:i:s', strtotime($this->request->getPost('to_time')))
        ];
        
        $response = $this->sessions_model->edit($data, ['id' => $id]);
            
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
    
    public function delete(){
        $this->is_valid_request(['POST']);
        $id = $this->request->getPost('id');
        if($id > 0){
            if($this->sessions_model->remove(['id' => $id])){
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
