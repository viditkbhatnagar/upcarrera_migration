<?php

namespace App\Controllers\User;
use App\Controllers\User\UserBaseController;

class Events extends UserBaseController
{
    
    public function __construct()
    {
        parent::__construct();
    }

    public function index()
    {
        $this->data['page_title'] = 'Events';
        $this->data['page_name'] = 'Events/index';
        return view('User/index', $this->data);
    }
}
