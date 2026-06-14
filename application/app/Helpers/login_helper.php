<?php
// Private helper function
if (!function_exists('_get_session_value')){
    function _get_session_value($session_key) {
        $session = session();
        return $session->get($session_key);
    }
}

if (!function_exists('get_user_id')){
    function get_user_id() {
        return _get_session_value('user_id');
    }
}

if (!function_exists('get_role_id')){
    function get_role_id() {
        return _get_session_value('role_id');
    }
}

if (!function_exists('get_role_title')){
    function get_role_title() {
        return _get_session_value('role_title');
    }
}

if (!function_exists('get_user_name')){
    function get_user_name() {
        return _get_session_value('user_name');
    }
}

if (!function_exists('get_user_phone')){
    function get_user_phone() {
        return _get_session_value('user_phone');
    }
}

if (!function_exists('get_user_email')){
    function get_user_email() {
        return _get_session_value('user_email');
    }
}

if (!function_exists('is_logged_in')){
    function is_logged_in() {
        $is_logged_in = _get_session_value('is_logged_in');
        $is_user_id = _get_session_value('user_id') > 0;
        return $is_user_id && $is_logged_in;
    }
}

if (!function_exists('check_login')){
    function check_login() {
        if (!is_logged_in()){
            session()->setFlashdata('message', 'Session expired, Login Again!');
            return redirect()->to(base_url('login'));
        }
    }
}

if (!function_exists('login_redirect')){
    function login_redirect() {
         return redirect()->to(base_url('login'));
    }
}


if (!function_exists('get_user_profile')){
    function get_user_profile() {
        return _get_session_value('user_profile');
    }
}

if (!function_exists('is_admin')){
    function is_admin() {
        return get_role_id()==1;
    }
}

if (!function_exists('is_sub_admin')){
    function is_sub_admin() {
        return get_role_id()==7;
    }
}
//telecaller
if (!function_exists('is_education_manager')){
    function is_education_manager() {
        return get_role_id()==2;
    }
}

if (!function_exists('is_teacher')){
    function is_teacher() {
        return get_role_id()==3;
    }
}

if (!function_exists('is_student')){
    function is_student() {
        return get_role_id()==4;
    }
}

if (!function_exists('is_accountant')){
    function is_accountant() {
        return get_role_id()==5;
    }
}

if (!function_exists('is_consultant')){
    function is_consultant() {
        return get_role_id()==6;
    }
}

if (!function_exists('is_co_ordinator')){
    function is_co_ordinator() {
        return get_role_id()==11;
    }
}

if (!function_exists('is_client')){
    function is_client() {
        return get_role_id()==8;
    }
}

if (!function_exists('is_operation_executive')){
    function is_operation_executive() {
        return get_role_id()==9;
    }
}

if (!function_exists('is_quality_department')){
    function is_quality_department() {
        return get_role_id()==10;
    }
}

if (!function_exists('is_telecallers')){
    function is_telecallers() {
        return get_role_id()==2;
    }
}

if (!function_exists('is_institutions')){
    function is_institutions() {
        return get_role_id()==2;
    }
}
if (!function_exists('is_client')){
    function is_client() {
        return get_role_id()==8;
    }
}

if (!function_exists('get_ip_address')) {
    function get_ip_address()
    {
        $request = \Config\Services::request();
        
        // Check for the 'X-Forwarded-For' header
        $ip = $request->getHeaderLine('X-Forwarded-For');
        if ($ip) {
            // Multiple IP addresses might be listed in 'X-Forwarded-For', take the first one
            $ip = explode(',', $ip)[0];
        } else {
            // Fallback to REMOTE_ADDR
            $ip = $request->getIPAddress();
        }

        return $ip;
    }
}
