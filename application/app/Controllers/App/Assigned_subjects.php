<?php
namespace App\Controllers\App;
use App\Models\Teachers_subjects_model;
use App\Models\Course_model;
use App\Models\Subjects_model;

class Assigned_subjects extends AppBaseController
{

    private $teachers_subjects;
    private $course_model;
    private $subjects_model;
    public function __construct()
    {
        parent::__construct();
        $this->course_model = new Course_model();
        $this->subjects_model = new Subjects_model();
        $this->teachers_subjects_model = new Teachers_subjects_model();
    }

    public function index($user_id = 0){
        $this->data['list_items'] = $this->teachers_subjects_model->get(['user_id' => $user_id])->getResultArray();
        
        $course = $this->course_model->get()->getResultArray();
        $this->data['course_name'] = array_column($course, 'title', 'id');
       
        $subjects = $this->subjects_model->get()->getResultArray();
        $this->data['subject_name'] = array_column($subjects, 'title', 'id');
       
        //   echo "<pre>";
        // print_r($this->data['list_items'] );die();
        $this->data['page_title'] = 'Subjects';
        $this->data['page_name'] = 'Assigned_subjects/index';
        return view('App/index', $this->data);
    }

    
}
