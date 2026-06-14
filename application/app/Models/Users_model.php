<?php namespace App\Models;

use CodeIgniter\Model;
use App\Models\Enrol_model;
use App\Models\User_logs_model;
use App\Services\Otp_service;

class Users_model extends Base_model
{
    protected $table         = 'users';      // Database table name
    protected $primaryKey    = 'id';         // Primary key of the table
    protected $returnType    = 'App\Entities\User';  // Entity class name
    protected $useTimestamps = true;         // Auto handle timestamps
    protected $allowedFields = ['name', 'email', 'phone', 'role_id', 'otp', 'password'];  // Fields that can be manipulated

    // Optional: Define validation rules
    protected $validationRules    = [
        'name' => 'required|min_length[5]',
        'email'    => 'required|valid_email|is_unique[users.email]',
        'password' => 'required|min_length[8]',
    ];

    protected $validationMessages = [
        'email' => [
            'is_unique' => 'This email address is already registered. Please use a different email.'
        ]
    ];

    // Optional: Define before insert/update methods to hash password
    protected $beforeInsert = ['password_hash_model'];
    protected $beforeUpdate = ['password_hash_model'];

    protected function password_hash_model(array $data)
    {
        if (isset($data['password'])) {
            $data['password'] = $this->password_hash($data['password']);
        }
        return $data;
    }


    // Login
    public function login($username, $password){
        $this->user_logs_model = new User_logs_model();
        $user_check = $this->get(['username' => $username]);
        if ($user_check->getNumRows() > 0){
            // if($user_check->getRow()->role_id != 4){
                $user = $user_check->getRow();
                if (password_verify($password, $user->password)){
                    $user_logs = $this->user_logs_model->add_user_logs($user->id, $user->role_id, 1);
                    $response = ['status' => 1, 'message' => 'Login successful!', 'user' => $user];
                }else{
                    $user_logs = $this->user_logs_model->add_user_logs($user->id, $user->role_id, 0);
                    $response = ['status' => 0, 'message' => 'Invalid password!'];
                }
            // }else{
            //     $response = ['status' => 0, 'message' => 'Invalid!'];
            // }
        }else{
            $response = ['status' => 0, 'message' => 'User not found!'];
        }
        return $response;
    }
    
    public function login_username($username, $password){
        $this->user_logs_model = new User_logs_model();
        $user_check = $this->get(['username' => $username]);
        if ($user_check->getNumRows() > 0){
            if($user_check->getRow()->role_id == 4){
                $user = $user_check->getRow();
                $user_data = $this->userdata($user_check->getRow());
                $user_data['auth_token'] = generate_auth_token($user_data);
                if (password_verify($password, $user->password)){
                    $user_logs = $this->user_logs_model->add_user_logs($user->id, $user->role_id, 1);
                    $response = ['status' => 1, 'message' => 'Login successful!', 'user' => $user_data];
                }else{
                    $user_logs = $this->user_logs_model->add_user_logs($user->id, $user->role_id, 0);
                    $response = ['status' => 0, 'message' => 'Invalid password!'];
                }
            }else{
                $response = ['status' => 0, 'message' => 'Invalid!'];
            }
        }else{
            $response = ['status' => 0, 'message' => 'User not found!'];
        }
        return $response;
    }
    
    // username password login in app
    public function login_username_app($username, $password){
        $this->user_logs_model = new User_logs_model();
        $user_check = $this->get(['username' => $username]);
        if ($user_check->getNumRows() > 0){
            $user = $user_check->getRow();
            $user_data = $this->userdata($user_check->getRow());
            $user_data['auth_token'] = generate_auth_token($user_data);
            if (password_verify($password, $user->password)){
                $user_logs = $this->user_logs_model->add_user_logs($user->id, $user->role_id, 1);
                $response = ['status' => 1, 'message' => 'Login successful!', 'user' => $user_data];
            }else{
                $user_logs = $this->user_logs_model->add_user_logs($user->id, $user->role_id, 0);
                $response = ['status' => 0, 'message' => 'Invalid password!'];
            }
        }else{
            $response = ['status' => 0, 'message' => 'User not found!'];
        }
        return $response;
    }

    // Login using phone
    public function login_phone($code,$phone){
        $user_check = $this->get(['code' =>$code, 'phone' => $phone]);
        $full_phone = $code.$phone;
        if ($user_check->getNumRows() > 0){
            if($user_check->getRow()->role_id != 3){
                if($user_check->getRow()->status == 1){
                    $this->otp_service = new Otp_service();
                    $user_data = $user_check->getRow();
                    $otp = $this->otp_service->generate_otp($full_phone, $user_data->id);
                    
                    $this->otp_service->send_sms_otp($full_phone, $otp);
                    if($user_data->email != ''){
                        $this->send_email_otp($user_data->email, $otp, $user_data->name);
                    }
        
                    $response = ['status' => 1, 'message' => 'OTP Send Successfully!', 'user_id' => $user_check->getRow()->id];
                }else{
                    $response = ['status' => 0, 'message' => 'Inactive User!'];
                }
            }else{
                $response = ['status' => 0, 'message' => 'Use web login!'];
            }
        }else{
            $response = ['status' => 0, 'message' => 'Phone number not found!'];
        }
        return $response;
    }
    
    // Login using phone
    public function login_email($email){
        $user_check = $this->get(['email' =>$email]);
        if ($user_check->getNumRows() > 0){
            if($user_check->getRow()->role_id != 3){
                if($user_check->getRow()->status == 1){
                    $this->otp_service = new Otp_service();
                    $user_data = $user_check->getRow();
                    $otp = $this->otp_service->generate_otp($email, $user_data->id);
                    
                    if($user_data->email != ''){
                        $this->send_email_otp($user_data->email, $otp, $user_data->name);
                    }
        
                    $response = ['status' => 1, 'message' => 'OTP Send Successfully!', 'user_id' => $user_check->getRow()->id];
                }else{
                    $response = ['status' => 0, 'message' => 'Inactive User!'];
                }
            }else{
                $response = ['status' => 0, 'message' => 'Use web login!'];
            }
        }else{
            $response = ['status' => 0, 'message' => 'Email not found!'];
        }
        return $response;
    }
    
    public function send_email_otp($email, $otp, $name){
        if($otp == '1234'){
            return false;
        }
        $subject = "Your Tuit Online Login OTP";
        $body = "<html>
                    <head>
                        <style>
                            body {
                                font-family: 'Arial', sans-serif;
                                background-color: #f5f5f5;
                                color: #333;
                                margin: 20px;
                            }
                            .container {
                                max-width: 600px;
                                margin: 0 auto;
                                padding: 20px;
                                background-color: #fff;
                                border-radius: 8px;
                                box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
                            }
                            h1 {
                                color: #3498db;
                            }
                            p {
                                line-height: 1.6;
                            }
                            .otp-code {
                                background-color: #ecf0f1;
                                padding: 15px;
                                font-size: 24px;
                                text-align: center;
                                letter-spacing: 5px;
                                font-weight: bold;
                                border-radius: 5px;
                                margin: 20px 0;
                            }
                            .note {
                                background-color: #ecf0f1;
                                padding: 10px;
                                border-radius: 5px;
                                margin-top: 20px;
                            }
                        </style>
                    </head>
                    <body>
                        <div class='container'>
                            <h1>Your Tuit Online Login OTP</h1>
                            <p>Dear $name,</p>
                            <p>To log in to your Tuit Online account, please use the following One-Time Password (OTP):</p>
                            <div class='otp-code'>$otp</div>
                            <p>Please do not share it with anyone.</p>
                            <div class='note'>
                                <p><strong>Note:</strong> If you did not request this OTP, please ignore this email or contact our support team for assistance.</p>
                            </div>
                            <br>
                            <p>Best regards,</p>
                            <p>Tuit Online</p>
                        </div>
                    </body>
                </html>";
        send_email($email, $name, $subject, $body);
    }

    // verify otp
    public function verify_otp($code, $phone, $otp){
        $user_check = $this->get(['code' => $code, 'phone' => $phone, 'otp' => $otp]);
        if($user_check->getNumRows() > 0){
            $user_data = $this->userdata($user_check->getRow());
            $user_data['auth_token'] = generate_auth_token($user_data);
            $response = ['status' => 1, 'message' => 'OTP Verified Successfully!', 'userdata' => $user_data, 'validity' => 1];
        }else{
            $response = ['status' => 0, 'message' => 'Invalid OTP!', 'userdata' => [], 'validity' => 0];
        }
        return $response;
    }
    
    // Login
    public function verify_otp_login($user_id, $otp){
        $user_check = $this->get(['id' => $user_id, 'otp' => $otp]);
        
        if ($user_check->getNumRows() > 0){
            $user = $user_check->getRow();
            if ($user){
                $response = ['status' => true, 'message' => 'Login successful!', 'user' => $user];
            }else{
                $response = ['status' => false, 'message' => 'Invalid otp!'];
            }
        }else{
            $response = ['status' => 0, 'message' => 'User not found!'];
        }
        return $response;
    }

    // userdata
    public function userdata($user){
        $this->user_role_model = new User_role_model();
        if ($user->role_id > 0){
            $user_role = $this->user_role_model->get(['id' => $user->role_id])->getRow()->title;
        }else{
            $user_role = '';
        }

        $userdata = [
            'user_id' => $user->id,
            'user_name' => $user->name,
            'phone_code' => $user->code,
            'user_phone' => $user->phone,
            'user_email' => $user->email,
            'profile_picture' => valid_file($user->profile_picture) ? base_url(get_file($user->profile_picture)) : '',
            'role_id' => $user->role_id,
            'zoom_key' => $user->zoom_id,
            'zoom_secret' => $user->zoom_password,
            'role_title' => $user_role,
            'whatsapp_link' => 'https://wa.me/+919746694098',
            'telegram_link' => 'https://t.me/trogonmediapvtltd',
        ];

        return $userdata;
    }
    
    public function get_students_by_teacher($teacher_id){
        $this->enrol_model = new Enrol_model();
        
        $student_ids = array_column($this->enrol_model->get(['teacher_id' => $teacher_id], ['student_id'])->getResultArray(),'student_id');
        if($student_ids != null){
            $query = $this->get(['id' => $student_ids, 'role_id' => 4])->getResultArray();
        }else{
            $query = [];
        }
        return $query;
    }
    
    public function get_single_student_details($student_id){
        $this->enrol_model = new Enrol_model();
        if($student_id != null){
            $query = $this->get(['id' => $student_id])->getRowArray();
        }else{
            $query = [];
        }
        return $query;
    }

    public function get_user_performance_by_course($user_id, $course_id){
        $data = [
            'overall_progress' => '80',
            'course_payment' => [
                    'total_amount' => 1000,
                    'paid_amount' => 800,
                    'pending_amount' => 200,
                ],
            'subjects' => [
                [
                    'id' => 1, 
                    'title' => 'Mathematics',
                    'total_amount' => 1000,
                    'paid_amount' => 800,
                    'pending_amount' => 200,
                    'total_assessment' => 10,
                    'completed_assessment' => 7,
                    'total_sessions' => 100,
                    'completed_sessions' => 27,
                    'total_home_work' => 10,
                    'completed_home_work' => 7,
                ],
                [
                    'id' => 2, 
                    'title' => 'Science',
                    'total_amount' => 3500,
                    'paid_amount' => 2000,
                    'pending_amount' => 1000,
                    'total_assessment' => 15,
                    'completed_assessment' => 8,
                    'total_sessions' => 15,
                    'completed_sessions' => 10,
                    'total_home_work' => 20,
                    'completed_home_work' => 15,
                ],
                [
                    'id' => 3, 
                    'title' => 'History',
                    'total_amount' => 2000,
                    'paid_amount' => 1500,
                    'pending_amount' => 500,
                    'total_assessment' => 10,
                    'completed_assessment' => 4,
                    'total_sessions' => 10,
                    'completed_sessions' => 6,
                    'total_home_work' => 10,
                    'completed_home_work' => 5,
                ]
            ]
        ];
    
        return $data;
    }
    
    
    public function get_users_by_university(){
        return $this->db->query("
            SELECT 
                COALESCE(u.title, 'Others (No University)') as university_name,
                COUNT(us.id) as student_count
            FROM users us
            LEFT JOIN university u ON us.university_id = u.id
            WHERE us.status = 1 
                AND us.deleted_at IS NULL
            GROUP BY COALESCE(u.id, 0), COALESCE(u.title, 'Others (No University)')
            HAVING student_count > 0
            ORDER BY student_count DESC
        ")->getResultArray();
    }
}
