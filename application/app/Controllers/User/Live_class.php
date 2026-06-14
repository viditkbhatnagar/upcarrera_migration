<?php

namespace App\Controllers\User;

use App\Controllers\User\UserBaseController;

class Live_class extends UserBaseController
{

    public function __construct()
    {
        parent::__construct();
    }

    public function index($course_id = 0)
    {
        // $this->data['live_classes'] = $this->live_class_model->get_live_classes($this->user_id, $this->course_id);
        // $this->data['user_id']      = $this->user_id;
        $this->data['page_title'] = 'Live Class';
        $this->data['page_name'] = 'Live_class/index';

        // Load the view
        return view('User/index', $this->data);
    }
}
