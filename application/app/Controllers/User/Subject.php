<?php

namespace App\Controllers\App;
use App\Controllers\App\UserBaseController;
use App\Models\Lesson_model;
use App\Models\Lesson_file_model;
use App\Models\Subject_model;

class Subject extends UserBaseController
{
    private $lesson_model;
    private $lesson_file_model;
    private $subject_model;
    
    public function __construct()
    {
        parent::__construct();
        $this->lesson_model = new Lesson_model();
        $this->lesson_file_model = new Lesson_file_model();
        $this->subject_model = new Subject_model();
    }

    public function index($subject_id=0)
    {
        $this->data['lesson_data'] = $this->lesson_model->get(['subject_id' => $subject_id])->getResultArray();
        $this->data['subject'] = $this->subject_model->get(['id' => $subject_id])->getRowArray();
        $this->data['practice_link'] = base_url('exam/practice_web_view/'.$this->user_id);
        foreach($this->data['lesson_data'] as $key => $lesson){
            $this->data['lesson_data'][$key]['lesson_count'] = $this->lesson_file_model->get_video_count(['lesson_id' => $lesson['id']]);
        }
        // echo '<pre>';
        // print_r($this->data['lesson_data']);die();
        $this->data['page_title'] = 'Subjects';
        $this->data['page_name'] = 'Subject/index';
        return view('App/index', $this->data);
    }
}
