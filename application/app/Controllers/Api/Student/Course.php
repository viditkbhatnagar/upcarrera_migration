<?php
namespace App\Controllers\Api\Student;

use App\Controllers\Api\Api;
use App\Models\Enrol_model;
use App\Models\Course_model;

class Course extends Api
{
    private $course_model;
    public function __construct(){ 
        $this->enrol_model = new Enrol_model();
        $this->course_model = new Course_model();
    }

    public function index(){
        $this->is_valid_request(['GET']);
        $where = [];
        $select = ['id', 'title'];
        $course_ids = array_column($this->enrol_model->get([
            'student_id' => $this->user_id
        ], ['course_id'])->getResultArray(),'course_id');
        
        $where['id'] = $course_ids;
        $courses = $this->course_model->get($where, $select)->getResultArray();
        $this->response_data = [
            'status' => true,
            'message' => 'Success',
            'data' => [
                    'courses' => $courses ?? [],
                ]
        ];
        return $this->set_response();
    }
}