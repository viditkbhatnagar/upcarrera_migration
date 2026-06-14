<?php

namespace App\Controllers;

use App\Models\Users_model;
use App\Models\User_role_model;
use App\Entities\User;

class Login extends PublicBaseController
{
    private $users_model;
    private $user_role_model;
    private $user;

    public function __construct()
    {
        parent::__construct();

        $this->users_model = new Users_model();
        $this->user_role_model = new User_role_model();
        $this->user = new User();
    }

    public function index()
    {
        if ($this->request->getMethod() === 'post') {
            $this->_action_login();
        }
        if (is_logged_in()) {
           
            if(is_student())
            {  
                return redirect()->to(base_url('app/profile/index/').get_user_id());
            } elseif(is_client())
            {  
                // return redirect()->to(base_url('app/students/referred_students/').get_user_id());
                return redirect()->to(base_url('app/application/index'));
            } else {
                return redirect()->to(base_url('app/dashboard/index'));
            }
        }

        return view('Frontend/Login/index', $this->data);
    }
    
    public function students_login()
    {
        if (is_logged_in()) {
            if(is_student()){
                return redirect()->to(base_url('user/dashboard/index'));
            }else{
                return redirect()->to(base_url('app/dashboard/index'));
            }
        }
                
        if ($this->request->getMethod() === 'post') {
            $username = $this->request->getPost('username');
            $password = $this->request->getPost('password');
            $login = $this->users_model->login_username($username, $password);
            
            if($login['status'] == 1){
                $user = $login['user'];
                $user_role = $this->user_role_model->get(['id' => $user['role_id']])->getRow()->title ?? '';
                //set session
                $session = session();
                $session->set([
                    'user_id' => $user['user_id'],
                    'role_id' => $user['role_id'],
                    'role_title' => $user_role,
                    'user_name' => $user['user_name'],
                    'user_email' => $user['user_email'],
                    'user_phone' => $user['phone_code'].$user['user_phone'],
                    'user_profile' => $user['profile_picture'],
                    'is_logged_in' => true,
                    'logged_in_at' => time(),
                    'site_title' => get_site_title(),
                    'site_logo' => get_site_logo(),
                ]);
                $session->setFlashdata('message_success', "Welcome back! <b>{$user['user_name']}</b>");
                return redirect()->to(base_url('user/dashboard/index'));
            }else{
                $this->data['error'] = $login['message'];
            }
        }

        return view('Frontend/Login/student_login', $this->data);
    }
    
    // public function students_login_old()
    // {
    //     if (is_logged_in()) {
    //         if(is_student()){
    //             return redirect()->to(base_url('user/dashboard/index'));
    //         }else if(is_teacher()){
    //             return redirect()->to(base_url('teacher/dashboard/index'));
    //         }else{
    //             return redirect()->to(base_url('app/dashboard/index'));
    //         }
    //     }
                
    //     if ($this->request->getMethod() === 'post') {
    //         $country_code = $this->request->getPost('country_code');
    //         $phone = $this->request->getPost('phone');
    //         $email = $this->request->getPost('email');
    //         $type = $this->request->getPost('type');
    //         if($type == 2){
    //             $login = $this->users_model->login_email($email);
    //         }else{
    //             $login = $this->users_model->login_phone($country_code, $phone);
    //         }
    //         if($login['status'] == 1){
    //             $session = session();
    //             $session->setFlashdata('message_success', "Otp Sent Successfully!</b>");
    //             return redirect()->to(base_url('login/otp/'.$login['user_id']));
    //         }else{
    //             $this->data['error'] = $login['message'];
    //         }
    //     }

    //     return view('Frontend/Login/student_login', $this->data);
    // }
    
    public function otp($user_id)
    {
        if (is_logged_in()) {
            if(is_student()){
                return redirect()->to(base_url('user/dashboard/index'));
            }else{
                return redirect()->to(base_url('app/dashboard/index'));
            }
        }
        
        if ($this->request->getMethod() === 'post') {
            $otp = $this->request->getPost('otp');
            $login = $this->users_model->verify_otp_login($user_id, $otp);
            
            if ($login['status'] == 1){
                $user = $login['user'];
                
                $user_role = $this->user_role_model->get(['id' => $user->role_id])->getRow()->title ?? '';
                //set session
                $session = session();
                $session->set([
                    'user_id' => $user->id,
                    'role_id' => $user->role_id,
                    'role_title' => $user_role,
                    'user_name' => $user->name,
                    'user_profile' => $user->profile_picture,
                    'user_phone' => $user->code.$user->phone,
                    'user_email' => $user->email,
                    'is_logged_in' => true,
                    'logged_in_at' => time(),
                    'site_title' => get_site_title(),
                ]);
                $session->setFlashdata('message_success', "Welcome back! <b>{$user->name}</b>");
                
                if (is_logged_in()) {
                    if(is_student()){
                        return redirect()->to(base_url('user/dashboard/index'));
                    }else{
                        return redirect()->to(base_url('admin/dashboard/index'));
                    }
                }
        
            }else{
                $this->data['error'] = $login['message'];
            }
        }
        

        return view('Frontend/Login/student_otp', $this->data);
    }

    private function _action_login()
    {
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');
        $login = $this->users_model->login($username, $password);

        if ($login['status'] == 1){
            $user = $login['user'];
            $user_role = $this->user_role_model->get(['id' => $user->role_id])->getRow()->title ?? '';
            //set session
            $session = session();
            $session->set([
                'user_id' => $user->id,
                'role_id' => $user->role_id,
                'role_title' => $user_role,
                'user_name' => $user->name,
                'user_email' => $user->email,
                'user_phone' => $user->code.$user->phone,
                'user_profile' => $user->profile_picture,
                'is_logged_in' => true,
                'logged_in_at' => time(),
                'site_title' => get_site_title(),
                'site_logo' => get_site_logo(),
            ]);
            $session->setFlashdata('message_success', "Welcome back! <b>{$user->name}</b>");
        }else{
            $this->data['error'] = $login['message'];
        }
    }

    // Logout the session
    public function logout()
    {
        session()->remove([
            'user_id',
            'role_id',
            'is_team_lead',
            'is_team_manager',
            'role_title',
            'name',
            'email',
            'is_logged_in',
            'logged_in_at',
            'site_title',
            'site_logo',
        ]);
        return redirect()->to(base_url('login/index'));
    }
}
