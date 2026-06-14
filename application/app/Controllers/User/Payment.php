<?php

namespace App\Controllers\User;
use App\Controllers\User\UserBaseController;

class Payment extends UserBaseController
{
    
    public function __construct()
    {
        parent::__construct();
    }

    public function index()
    {
        $this->data['page_title'] = 'Payment';
        $this->data['page_name'] = 'Payment/index';
        return view('User/index', $this->data);
    }
}