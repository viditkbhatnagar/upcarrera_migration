<?php

namespace App\Controllers\App;
use App\Controllers\App\UserBaseController;
use App\Models\Lesson_model;
use App\Models\Lesson_file_model;

class Lessons extends UserBaseController
{
    private $lesson_model;
    private $lesson_file_model;
    
    public function __construct()
    {
        $this->lesson_file_model = new Lesson_file_model();
        $this->lesson_model = new Lesson_model();
        parent::__construct();
    }
// old index function backup
    public function index_old($lesson_id)
    {
        $this->data['video_data'] = $this->lesson_file_model->get(['lesson_id' => $lesson_id])->getResultArray();
        $this->data['lesson_id'] = $lesson_id;
        // echo "<pre>";
        // print_r($this->data['video_data']);die();
        $this->data['page_title'] = 'Lessons';
        $this->data['page_name'] = 'Lessons/index_old';
        return view('App/index', $this->data);
    }
    public function index($lesson_id = 0)
    {
        // $this->data['video_data'] = $this->lesson_file_model->get(['lesson_id' => $lesson_id, 'lesson_type' => 'video'])->getResultArray();
        // $this->data['lesson_id'] = $lesson_id;
        // $this->data['dout_number'] = 9447597134;
        
        // echo "<pre>";
        // print_r($this->data['video_data']);die();
        $this->data['page_title'] = 'Lessons';
        $this->data['page_name'] = 'Lessons/index';
        return view('App/index', $this->data);
    }
}
