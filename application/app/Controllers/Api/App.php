<?php
//File: app/Controllers/Api/App.php

namespace App\Controllers\Api;

use App\Models\Leads_model;
use App\Models\Users_model;


class App extends Api
{
    private $users_model;
    public function __construct()
    {
        $this->leads_model = new Leads_model();
        $this->users_model = new Users_model();
    }

    public function app_version()
    {
        $this->is_valid_request(['GET']);

        $data = [
            'ios_version' => get_settings('ios_version'),
            'android_version' => get_settings('android_version'),
            'ios_register_show' => get_settings('ios_register'),

        ];

        $this->response_data = [
            'status' => true,
            'message' => 'success',
            'data' => $data
        ];

        return $this->set_response();
    }

}
