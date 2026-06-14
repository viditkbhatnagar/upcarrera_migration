<?php

namespace App\Controllers\User;
use App\Controllers\User\UserBaseController;

class Progress extends UserBaseController
{
    
    public function __construct()
    {
        parent::__construct();
    }

    public function index()
    {
        $this->data['page_title'] = 'Progress';
        $this->data['page_name'] = 'Progress/index';
        return view('User/index', $this->data);
    }
}
