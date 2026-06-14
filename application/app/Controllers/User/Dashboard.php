<?php
namespace App\Controllers\User;
use App\Controllers\User\UserBaseController;
use App\Models\Users_model;

class Dashboard extends UserBaseController
{
    private $users_model;
    public function __construct()
    {
        parent::__construct();
        $this->users_model = new Users_model();
    }

    public function index()
    {
        
        $this->data['page_title'] = 'Home';
        $this->data['page_name'] = 'Dashboard/index';
        return view('User/index', $this->data);
    }
    
}
