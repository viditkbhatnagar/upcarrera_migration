<?php
namespace App\Controllers\Api;
 
use App\Models\Users_model;
use App\Models\Demo_sessions_model;
use App\Models\Course_model;
use App\Models\Subjects_model;
use App\Models\Leads_model;
use CodeIgniter\Controller;

class Demo_session extends Api
{
    private $users_model;
    private $demo_sessions_model;
    private $course_model;
    private $subjects_model;
    private $leads_model;
    public function __construct(){ 
        $this->users_model = new Users_model();
        $this->demo_sessions_model = new Demo_sessions_model();
        $this->course_model = new Course_model();
        $this->subjects_model = new Subjects_model();
        $this->leads_model = new Leads_model();
    }

    public function index(){
        $this->is_valid_request(['GET']);
        
        $user_name = array_column($this->users_model->get()->getResultArray(),'name','id');
        $lead_name = array_column($this->leads_model->get()->getResultArray(),'title','id');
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
        if($this->request->getGet('lead_id')!=NULL){
            $filter_where['lead_id'] = $this->request->getGet('lead_id');
        }
        if($this->request->getGet('course_id')!=NULL){
            $filter_where['course_id'] = $this->request->getGet('course_id');
        }
        if($this->request->getGet('subject_id')!=NULL){
            $filter_where['subject_id'] = $this->request->getGet('subject_id');
        }
        
        if($this->role_id == 2){
            $leads_id = array_column($this->leads_model->get(['education_manager_id' => $this->user_id, 'is_converted' => 0])->getResultArray(), 'id');
            if (!empty($leads_id)) {
                $filter_where['lead_id'] = $leads_id;
            }else{
                $filter_where['lead_id'] = '-1';
            }
        }else{
            $leads_id = array_column($this->leads_model->get(['is_converted' => 0])->getResultArray(), 'id');
            if (!empty($leads_id)) {
                $filter_where['lead_id'] = $leads_id;
            }else{
                $filter_where['lead_id'] = '-1';
            }
        }
        
        $session_details = $this->demo_sessions_model->get($filter_where)->getResultArray();
        
        $sessions = [];
        foreach($session_details as $key => $session){
            $sessions[$key]['id'] = $session['id'];
            $sessions[$key]['session_no'] = $session['session_no'];
            $sessions[$key]['session_title'] = $session['session_title'] ?? '';
            $sessions[$key]['lead_name'] = isset($lead_name[$session['lead_id']]) ? $lead_name[$session['lead_id']] : '';
            $sessions[$key]['lead_id'] = $session['lead_id'] ? $session['lead_id'] : '';
            $sessions[$key]['teacher_name'] = isset($user_name[$session['teacher_id']]) ? $user_name[$session['teacher_id']] : '';
            $sessions[$key]['teacher_id'] = $session['teacher_id'] ? $session['teacher_id'] : '';
            $sessions[$key]['course_name'] = isset($course_name[$session['course_id']]) ? $course_name[$session['course_id']] : '';
            $sessions[$key]['course_id'] = $session['course_id'] ? $session['course_id'] : '';
            $sessions[$key]['subject_name'] = isset($subject_name[$session['subject_id']]) ? $subject_name[$session['subject_id']] : '';
            $sessions[$key]['subject_id'] = $session['subject_id'] ? $session['subject_id'] : '';
            $sessions[$key]['scheduled_date'] = $session['scheduled_date'] ? date('d-m-Y', strtotime($session['scheduled_date'])): '';
            $sessions[$key]['from_time'] = $session['from_time'] ? date('h:i A', strtotime($session['from_time'])): '';
            $sessions[$key]['to_time'] = $session['to_time'] ? date('h:i A', strtotime($session['to_time'])): '';
            $sessions[$key]['status'] = ($session['teacher_status'] == 1) ? 'Completed' : 'Pending';
            // $sessions[$key]['lead_remarks'] = $session['lead_remarks'] ? $session['lead_remarks'] : '';
            $sessions[$key]['teacher_remarks'] = $session['teacher_remarks'] ? $session['teacher_remarks'] : '';
            $sessions[$key]['meeting_link'] = $this->users_model->get(['id' => $session['teacher_id']], ['meeting_link'])->getRow()->meeting_link;
        }
        
        $session_exist = $this->demo_sessions_model->get(null,null,['id', 'desc']);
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
            'lead_id' => $this->request->getPost('lead_id'),
            'course_id' => $this->request->getPost('course_id'),
            'subject_id' => $this->request->getPost('subject_id'),
            'teacher_id' => $this->request->getPost('teacher_id'),
            'scheduled_date' => date('Y-m-d', strtotime($this->request->getPost('scheduled_date'))),
            'from_time' => date('H:i:s', strtotime($this->request->getPost('from_time'))),
            'to_time' => date('H:i:s', strtotime($this->request->getPost('to_time'))),
            'created_by' => $this->user_id, // assuming you store user_id in session
            'created_at' => date('Y-m-d H:i:s')
        ];
            
        $response = $this->demo_sessions_model->add($data);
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
            'lead_id' => $this->request->getPost('lead_id'),
            'subject_id' => $this->request->getPost('subject_id'),
            'course_id' => $this->request->getPost('course_id'),
            'teacher_id' => $this->request->getPost('teacher_id'),
            'scheduled_date' => date('Y-m-d', strtotime($this->request->getPost('scheduled_date'))),
            'from_time' => date('H:i:s', strtotime($this->request->getPost('from_time'))),
            'to_time' => date('H:i:s', strtotime($this->request->getPost('to_time'))),
            'updated_by' => $this->user_id, // assuming you store user_id in session
            'updated_at' => date('Y-m-d H:i:s')
        ];
            
        $response = $this->demo_sessions_model->edit($data, ['id' => $id]);
        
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
        
        $response = $this->demo_sessions_model->edit($data, ['id' => $id]);
            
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
            if($this->demo_sessions_model->remove(['id' => $id])){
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
