<?php

namespace App\Controllers\User;
use App\Controllers\User\UserBaseController;
// use App\Models\Course_model;
// use App\Models\Category_model;

class Assignment extends UserBaseController
{
    // private $course_model;
    // private $category_model;
    public function __construct()
    {
        parent::__construct();
        // $this->course_model = new Course_model();
        // $this->category_model = new Category_model();
    }

    public function index($category_id = 0)
    {
        // $this->data['courses'] = $this->course_model->get(['category_id' => $category_id])->getResultArray();
        // $this->data['category_data'] = $this-> category_model->get(['id' => $category_id])->getRowArray();
        // echo("<pre>");
        // print_r($this->data['category_data']);die();
        $this->data['page_title'] = 'Assignment';
        $this->data['page_name'] = 'Assignment/index';
        return view('User/index', $this->data);
    }
    public function details($category_id = 0)
    {
        // $this->data['courses'] = $this->course_model->get(['category_id' => $category_id])->getResultArray();
        // $this->data['category_data'] = $this-> category_model->get(['id' => $category_id])->getRowArray();
        // echo("<pre>");
        // print_r($this->data['category_data']);die();
        $this->data['page_title'] = 'Assignment';
        $this->data['page_name'] = 'Assignment/details';
        return view('User/index', $this->data);
    }
    
    
}
