<?php

namespace App\Controllers\User;
use App\Controllers\User\UserBaseController;

class Exams extends UserBaseController
{
    
    public function __construct()
    {
        parent::__construct();
    }

    public function index($course_id = 0)
    {
        // $this->data['exams'] = $this->exam_model->get(['course_id' => $course_id])->getResultArray();
        $this->data['page_title'] = 'Exams';
        $this->data['page_name'] = 'Exams/index';
        return view('User/index', $this->data);
    }
    
    public function calendar(){
        $this->data['page_title'] = 'Exams';
        $this->data['page_name'] = 'Exams/calendar';
        return view('User/index', $this->data);
    }
    
    public function exam(){
        $this->data['page_title'] = 'Exams';
        $this->data['page_name'] = 'Exams/exam';
        return view('User/index', $this->data);
    }
    // public function subject_exam($subject_id = 0)
    // {
    //     $this->data['exams'] = $this->exam_model->get(['subject_id' => $subject_id])->getResultArray();
    //     $this->data['page_title'] = 'Exams';
    //     $this->data['page_name'] = 'Exams/index';
    //     return view('App/index', $this->data);
    // }
}
