<?php
namespace App\Controllers\Api\Student;

use App\Controllers\Api\Api;
use App\Models\Users_model;
use App\Models\Sessions_model;
use App\Models\Course_model;
use App\Models\Subjects_model;
use App\Models\Session_attendance_model;
use App\Models\Session_requests_model;
use App\Models\Teacher_change_request_model;
use CodeIgniter\Controller;

class Sessions extends Api
{
    private $users_model;
    private $sessions_model;
    private $course_model;
    private $subjects_model;
    private $session_attendance_model;
    private $session_requests_model;
    private $teacher_change_request_model;
    public function __construct(){ 
        $this->users_model = new Users_model();
        $this->sessions_model = new Sessions_model();
        $this->course_model = new Course_model();
        $this->subjects_model = new Subjects_model();
        $this->session_attendance_model = new Session_attendance_model();
        $this->session_requests_model = new Session_requests_model();
        $this->teacher_change_request_model = new Teacher_change_request_model();
    }
    
    public function generate_jwt_token(){
        $this->is_valid_request(['GET']);
        
        $key = env('zoom.sdkKey', '');
        $secret = env('zoom.sdkSecret', '');
        
        $meeting_number = $this->request->getGet('meeting_number');

        $jwt = call_jwt_api($meeting_number, $key, $secret);
        
        $this->response_data = [
            'status' => true,
            'message' => 'Success',
            'data' => $jwt['data']
        ];
        return $this->set_response();
    }

    public function index(){
        // $logger = service('logger');
        $this->is_valid_request(['GET']);
        
        $zoom_key = env('zoom.sdkKey', '');
        $zoom_secret = env('zoom.sdkSecret', '');
        
        $user_name = array_column($this->users_model->get()->getResultArray(),'name','id');
        $course_name = array_column($this->course_model->get()->getResultArray(),'title','id');
        $subject_name = array_column($this->subjects_model->get()->getResultArray(),'title','id');
        
        $filter_where = [];
        // if($this->request->getGet('from_date')!=NULL){
        //     $filter_where['scheduled_date >='] = date('Y-m-d', strtotime($this->request->getGet('from_date')));
        // }
        // if($this->request->getGet('to_date')!=NULL){
        //     $filter_where['scheduled_date <='] = date('Y-m-d', strtotime($this->request->getGet('to_date')));
        // }
        // if($this->request->getGet('teacher_id')!=NULL){
        //     $filter_where['teacher_id'] = $this->request->getGet('teacher_id');
        // }
        // if($this->request->getGet('course_id')!=NULL){
        //     $filter_where['course_id'] = $this->request->getGet('course_id');
        // }
        // if($this->request->getGet('subject_id')!=NULL){
        //     $filter_where['subject_id'] = $this->request->getGet('subject_id');
        // }
        
        $filter_where['student_id'] = $this->user_id;
        $session_details = $this->sessions_model->get($filter_where)->getResultArray();
        // $logger->error('current day sessions Database Error: ' . db_connect()->getLastQuery());
        
        $sessions = [];
        foreach($session_details as $key => $session){
            $session_attendance = $this->session_attendance_model->get(['student_id' => $this->user_id, 'session_id' => $session['id']])->getNumRows();
            $zoom_details = $this->users_model->get(['id' => $session['teacher_id']], ['zoom_id', 'zoom_password'])->getRow();
            
            $date_from = strtotime($session["scheduled_date"].$session["from_time"]);
            $date_to = strtotime($session["scheduled_date"].$session["to_time"]);
            $currentDate = date("Y-m-d");
            $currentTime = date("H:i:s");
            $date_now=strtotime($currentDate . $currentTime);
            $time=$date_from-$date_now;
            $time_a=$date_to-$date_now;
            if($time>0){
                $status="upcoming";
            }else if($time_a<0){
                $status="expired";
            }else{
                $status="active";
            }
            $sessions[$key]['id'] = $session['id'];
            $sessions[$key]['session_no'] = $session['session_no'];
            $sessions[$key]['session_title'] = $session['session_title'] ?? '';
            // $sessions[$key]['student_name'] = isset($user_name[$session['student_id']]) ? $user_name[$session['student_id']] : '';
            $sessions[$key]['teacher_name'] = isset($user_name[$session['teacher_id']]) ? $user_name[$session['teacher_id']] : '';
            $sessions[$key]['teacher_id'] = $session['teacher_id'] ? $session['teacher_id'] : '';
            $sessions[$key]['course_name'] = isset($course_name[$session['course_id']]) ? $course_name[$session['course_id']] : '';
            $sessions[$key]['course_id'] = $session['course_id'] ? $session['course_id'] : '';
            $sessions[$key]['subject_name'] = isset($subject_name[$session['subject_id']]) ? $subject_name[$session['subject_id']] : '';
            $sessions[$key]['subject_id'] = $session['subject_id'] ? $session['subject_id'] : '';
            $sessions[$key]['scheduled_date'] = $session['scheduled_date'] ? date('d-m-Y', strtotime($session['scheduled_date'])): '';
            $sessions[$key]['from_time'] = $session['from_time'] ? date('h:i A', strtotime($session['from_time'])): '';
            $sessions[$key]['to_time'] = $session['to_time'] ? date('h:i A', strtotime($session['to_time'])): '';
            $sessions[$key]['teacher_status'] = ($session['teacher_status'] == 1) ? 'Completed' : 'Pending';
            $sessions[$key]['students_status'] = ($session['students_status'] == 1) ? 'Completed' : 'Pending';
            $sessions[$key]['status'] = $status;
            $sessions[$key]['student_rating'] = $session['student_rating'] ? $session['student_rating'] : '';
            $sessions[$key]['student_remarks'] = $session['student_remarks'] ? $session['student_remarks'] : '';
            $sessions[$key]['teacher_remarks'] = $session['teacher_remarks'] ? $session['teacher_remarks'] : '';
            $sessions[$key]['zoom_id'] = $zoom_details->zoom_id ?? '';
            $sessions[$key]['zoom_password'] = $zoom_details->zoom_password ?? '';
            $sessions[$key]['session_status'] = $session_attendance > 0 ? 'Completed' : 'Not Attended';
            $sessions[$key]['zoom_key'] = $zoom_key;
            $sessions[$key]['zoom_secret'] = $zoom_secret;
        }
        
        $this->response_data = [
            'status' => true,
            'message' => 'Success',
            'data' => [
                    'sessions' => $sessions,
                ]
        ];
        return $this->set_response();
    }
    
    public function submit_feedback(){
        $this->is_valid_request(['GET']);
        
        $id = $this->request->getGet('id');
        $data = [
            'students_status' => 1,
            'student_rating' => $this->request->getGet('student_rating'),
            'student_remarks' => $this->request->getGet('student_remarks'),
            'updated_by' => $this->user_id,
            'updated_at' => date('Y-m-d H:i:s'),
        ];
        
        $response = $this->sessions_model->edit($data, ['id' => $id]);
        
        if ($response) {
            if($this->request->getGet('is_change_teacher') == 1) {
                $already_exist = $this->teacher_change_request_model->get(['student_id' => $this->user_id, 'session_id' => $response]);
                
                $data = [
                    'teacher_id' => $this->request->getGet('teacher_id'),
                    'updated_by' => $this->user_id,
                    'updated_at' => date('Y-m-d H:i:s'),
                ];
                
                if($already_exist->getNumRows() == 0) {
                    $data += [
                        'student_id' => $this->user_id,
                        'session_id' => $response,
                        'status' => 0,
                        'created_by' => $this->user_id,
                        'created_at' => date('Y-m-d H:i:s'),
                    ];
                    $teacher_change_response = $this->teacher_change_request_model->add($data);
                } else {
                    $teacher_change_response = $this->teacher_change_request_model->edit($data, ['id' => $already_exist->getRow()->id]);
                }
            }
            $this->response_data = ['status' => true, 'message' => 'Success'];
        } else {
            $this->response_data = ['status' => false, 'message' => 'Something Went Wrong'];
        }
        return $this->set_response();
    }
    
    public function session_attendance(){
        $this->is_valid_request(['GET']);
        
        $session_id = $this->request->getGet('session_id');
        $already_taken = $this->session_attendance_model->get(['student_id' => $this->user_id, 'session_id' => $session_id])->getNumRows();
        if($already_taken == 0){
            $data = [
                'student_id' => $this->user_id,
                'session_id' => $session_id,
                'date' => date('Y-m-d'),
                'start_time' => date('H:i:s'),
                'created_by' => $this->user_id,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_by' => $this->user_id,
                'updated_at' => date('Y-m-d H:i:s'),
            ];
            
            $response = $this->session_attendance_model->add($data);
            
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
                'message' => 'Already Taken',
                'data' => [
                    ]
            ];
        }
        return $this->set_response();
    }
    
    public function session_attendance_update(){
        $this->is_valid_request(['GET']);
        
        $session_id = $this->request->getGet('session_id');
        $already_taken = $this->session_attendance_model->get(['student_id' => $this->user_id, 'session_id' => $session_id])->getNumRows();
        $current_time = date('H:i:s');
        $data = [
            'end_time' => $current_time,
            'updated_at'  => date('Y-m-d H:i:s'),
            'updated_by'  => $this->user_id,
        ];
        
        $response = $this->session_attendance_model->edit($data, ['session_id' => $session_id, 'student_id' => $this->user_id]);
        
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
    
    public function request_sessions(){
        $this->is_valid_request(['GET']);
        
        $course_id = $this->request->getGet('course_id');
        $subject_id = $this->request->getGet('subject_id');
        $already_exist = $this->session_requests_model->get(['student_id' => $this->user_id, 'course_id' => $course_id, 'subject_id' => $subject_id])->getNumRows();
        if($already_exist == 0) {
            $data = [
                'student_id' => $this->user_id,
                'course_id' => $course_id,
                'subject_id' => $subject_id,
                'created_by' => $this->user_id,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_by' => $this->user_id,
                'updated_at' => date('Y-m-d H:i:s'),
            ];
            
            $response = $this->session_requests_model->add($data);
            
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
                'message' => 'Already Requested',
                'data' => [
                    ]
            ];
        }
        return $this->set_response();
    }
    
}
