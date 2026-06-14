<?php
namespace App\Controllers\Api\Student;

use App\Controllers\Api\Api;
use App\Models\Users_model;
use App\Models\Assessment_model;
use App\Models\Course_model;
use App\Models\Subjects_model;
use App\Models\Homework_model;
use CodeIgniter\Controller;

class Performance extends Api
{
    private $users_model;
    private $assessment_model;
    private $course_model;
    private $subjects_model;
    private $homework_model;
    public function __construct(){ 
        $this->users_model = new Users_model();
        $this->assessment_model = new Assessment_model();
        $this->course_model = new Course_model();
        $this->subjects_model = new Subjects_model();
        $this->homework_model = new Homework_model();
    }
    
    public function index(){
        // $logger = service('logger');
        $this->is_valid_request(['GET']);
        
        $course_id = $this->request->getGet('course_id');
        $performance = $this->users_model->get_user_performance_by_course($this->user_id, $course_id);
        
        $this->response_data = [
            'status' => true,
            'message' => 'Success',
            'data' => [
                    'performance' => $performance,
                ]
        ];
        return $this->set_response();
    }
    
}
