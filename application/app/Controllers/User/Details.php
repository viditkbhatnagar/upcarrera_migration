<?php

namespace App\Controllers\User;
use App\Controllers\User\UserBaseController;

class Details extends UserBaseController
{
    public function __construct()
    {
        parent::__construct();
    }
    
    
    public function index($course_id=0)
    {
        // echo "<pre>";
        // print_r($this->data['course_details']);die();
        $this->data['page_title'] = 'Course Details';
        $this->data['page_name'] = 'Details/index';
        return view('User/index', $this->data);
    }
    
}
