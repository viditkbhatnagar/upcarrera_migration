<?php
//File: app/Controllers/Api/Home.php

namespace App\Controllers\Api;

use App\Controllers\Api\Api;

use App\Models\Leads_model;
use App\Models\Users_model;

class Home extends Api
{
    private $users_model;
    public function __construct(){
        $this->users_model = new Users_model();
        $this->leads_model = new Leads_model();
    }
    
    public function index()
    {
        $this->is_valid_request(['GET']);
        
        $user = $this->users_model->get(['id' => $this->user_id])->getRow();   
        if($this->role_id == 2){
            $lead_overview = $this->leads_model->education_manager_status_with_count($this->user_id);
        }else{
            $lead_overview = $this->leads_model->status_with_count();
        }
        
        
        $userdata = $this->users_model->userdata($user);


        $permissions = has_permission_app($userdata['role_id']);

        $this->response_data = [
            'status' => true,
            'message' => 'Success',
            'data' => [
                    'userdata' => $userdata,
                    'permissions' => $permissions,
                    'lead_overview' => $lead_overview,
                ]
        ];
        return $this->set_response();
    }
    
}
