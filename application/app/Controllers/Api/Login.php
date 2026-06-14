<?php
//File: app/Controllers/Api/Login.php

namespace App\Controllers\Api;

use App\Controllers\Api\Api;

use App\Models\Users_model;
use App\Models\User_role_model;


class Login extends Api
{
    private $users_model;
    public function __construct(){
        $this->users_model = new Users_model();
    }

    // login
    public function index()
    {
        $this->is_valid_request(['GET']);

        $phone = $this->request->getGet('phone');
        $code = $this->request->getGet('code');

        $this->response_data = $this->users_model->login_phone($code,$phone);
        return $this->set_response();
    }

    // verify OTP
    public function verify_otp(){
        $this->is_valid_request(['GET']);

        $phone = $this->request->getGet('phone');
        $code = $this->request->getGet('code');
        $otp = $this->request->getGet('otp');
        $device_id = $this->request->getGet('device_id');

        $this->response_data = $this->users_model->verify_otp($code,$phone, $otp);
        return $this->set_response();
    }
    
    public function login_username()
    {
        $this->is_valid_request(['POST']);

        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $this->response_data = $this->users_model->login_username_app($username, $password);
        return $this->set_response();
    }

    // register
    public function register()
    {
        $this->is_valid_request(['GET']);

        $phone = $this->request->getGet('phone');
        $code = $this->request->getGet('code');

        $this->response_data = $this->users_model->login_phone($code,$phone);
        return $this->set_response();
    }


    public function other()
    {
        $this->is_valid_request(['POST']);

        if (!$this->user_data){
            $this->response_data = [
                'status' => true,
                'message' => 'success',
                'data' => ['user_id' => 456, 'user_name' => 'User name']
            ];
        }else{
            $this->response_data = [
                'status' => false,
                'message' => 'Login failed!',
                'data' => ['user_id' => 123]
            ];
        }
        return $this->set_response();
    }

}
