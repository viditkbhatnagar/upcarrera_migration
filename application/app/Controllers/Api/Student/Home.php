<?php
namespace App\Controllers\Api\Student;

use App\Controllers\Api\Api;
use App\Models\Users_model;
use App\Models\Sessions_model;
use App\Models\Course_model;
use App\Models\Subjects_model;
use App\Models\Assessment_model;
use CodeIgniter\Controller;

class Home extends Api
{
    private $users_model;
    private $sessions_model;
    private $course_model;
    private $subjects_model;
    private $assessment_model;
    public function __construct(){ 
        $this->users_model = new Users_model();
        $this->sessions_model = new Sessions_model();
        $this->course_model = new Course_model();
        $this->subjects_model = new Subjects_model();
        $this->assessment_model = new Assessment_model();
    }
    
    public function index()
    {
        $this->is_valid_request(['GET']);
        $logger = service('logger');
        $user = $this->users_model->get(['id' => $this->user_id])->getRow();   
        $userdata = $this->users_model->userdata($user);
        $user_name = array_column($this->users_model->get()->getResultArray(),'name','id');
        
        $current_day_session = $this->sessions_model->get_student_session_of_current_day($this->user_id) ?? [];
        $incomplete_assessments = $this->assessment_model->get(['student_id' => $this->user_id, 'student_status' => 0])->getResultArray() ?? [];
        $incompleted_data = [];
        foreach($incomplete_assessments as $key => $assessment){
            $incompleted_data[$key]['title'] = $assessment['title'] ? $assessment['title'] : '';
            $incompleted_data[$key]['description'] = $assessment['description'] ? $assessment['description'] : '';
            $incompleted_data[$key]['student_status'] = $assessment['student_status'] == 1 ? 'Completed' : 'Pending';
            $incompleted_data[$key]['teacher_status'] = $assessment['teacher_status'] == 1 ? 'Completed' : 'Pending';
            $incompleted_data[$key]['mark'] = $assessment['mark'] ? $assessment['mark'] : '';
            $incompleted_data[$key]['due_date'] = $assessment['due_date'] ? date('d-m-Y', strtotime($assessment['due_date'])) : '';
            $incompleted_data[$key]['teacher_remarks'] = $assessment['teacher_remarks'] ? $assessment['teacher_remarks'] : '';
            $incompleted_data[$key]['teacher_name'] = isset($user_name[$assessment['teacher_id']]) ? $user_name[$assessment['teacher_id']] : '';
        }
        
        // $logger->error('$incomplete_assessments Database Error: ' . db_connect()->getLastQuery());
        $this->response_data = [
            'status' => true,
            'message' => 'Success',
            'data' => [
                    'userdata' => $userdata,
                    'current_day_session' => $current_day_session,
                    'incomplete_assessments' => $incompleted_data,
                ]
        ];
        return $this->set_response();
    }
}
