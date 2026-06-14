<?php
namespace App\Controllers\Api\Student;

use App\Controllers\Api\Api;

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
        $select = ['id', 'name'];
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
        
        $this->response_data = [
            'status' => true,
            'message' => 'Success',
            'data' => [
                'user' => $users ?? [],
            ]
        ];
        return $this->set_response();
    }
    
}
