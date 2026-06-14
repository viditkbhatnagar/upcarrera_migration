<?php
namespace App\Controllers\App;
use App\Models\Users_model;
use App\Models\Course_model;
use App\Models\Subjects_model;
use App\Models\Teachers_subjects_model;
use App\Models\Teacher_salary_model;
use App\Models\Enrol_model;
use App\Models\Teachers_schedules_model;
use App\Models\University_model;

use App\Libraries\ZoomService;
use App\Models\ZoomModel;


use App\Libraries\Zoom;


class Teachers extends AppBaseController
{
    private $users_model;
    private $course_model;
    private $subjects_model;
    private $teachers_subjects_model;
    private $teacher_salary_model;
    private $enrol_model;
    private $teachers_schedules_model;
    private $ZoomModel;
    public function __construct()
    {
        parent::__construct();
        $this->users_model = new Users_model();
        $this->course_model = new Course_model();
        $this->subjects_model = new Subjects_model();
        $this->teachers_subjects_model = new Teachers_subjects_model();
        $this->teacher_salary_model = new Teacher_salary_model();
        $this->enrol_model = new Enrol_model();
        $this->teachers_schedules_model = new Teachers_schedules_model();
        $this->zoomService = new ZoomService();
        $this->zoomModel = new ZoomModel();
        $this->university_model = new University_model();
    }

    public function index() {
        $search_key = $this->request->getGet('search_key');
        $where = ['role_id' => 3];
    
        if (!empty($search_key)) {
            // Use an array to build OR conditions
            $where = [
                'role_id' => 3,
                'OR' => [
                    'name LIKE' => "%$search_key%",
                    'phone LIKE' => "%$search_key%",
                    'email LIKE' => "%$search_key%"
                ]
            ];
        }
    
        $this->data['list_items'] = $this->users_model->get($where)->getResultArray();
    
        $this->data['page_title'] = 'Individuals';
        $this->data['page_name'] = 'Teachers/index';
        return view('App/index', $this->data);
    }
    
    public function ajax_add(){
        $this->data['country_code'] = get_country_code();
        echo view('App/Teachers/ajax_add', $this->data);
    }
    
    public function add(){
        if ($this->request->getMethod() === 'post'){
            
            $code = $this->request->getPost('code');
            $phone = $this->request->getPost('phone');
            $email = $this->request->getPost('email');
            $name = $this->request->getPost('name');
            $username = $this->request->getPost('username');
            // $register_number = $this->request->getPost('register_number');
            $check_phone_duplication = $this->users_model->get(['code' => $code ,'phone' => $phone])->getNumRows();
            $check_email_duplication = $this->users_model->get(['email' => $email])->getNumRows();
            $check_username_duplication = $this->users_model->get(['username' => $username])->getNumRows();
            // $check_register_number_duplication = $this->users_model->get(['register_number' => $register_number])->getNumRows();
            
            // if($check_phone_duplication == 0 && $check_email_duplication == 0 && $check_username_duplication == 0 && $check_register_number_duplication == 0){
            if($check_phone_duplication == 0 && $check_email_duplication == 0 && $check_username_duplication == 0){
                $data = [
                    'name'              => $this->request->getPost('name'),
                    // 'register_number'   => $register_number,
                    'username'          => $username,
                    'email'             => $email,
                    'code'              => $code,
                    'phone'             => $phone,
                    'role_id'           => 3,
                    // 'zoom_id'           => $this->request->getPost('zoom_id'),
                    // 'zoom_email'        => $this->request->getPost('zoom_email'),
                    // 'zoom_password'     => $this->request->getPost('zoom_password'),
                    // 'meeting_link'      => $this->request->getPost('meeting_link'),
                    'password'          => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
                    'created_at'        => date('Y-m-d H:i:s'),
                    'created_by'        => get_user_id()
                ];
                
                 $profile_picture = $this->upload_file('users/profile_picture','profile_picture');
                
                if($profile_picture && valid_file($profile_picture['file'])){
    				$data['profile_picture'] = $profile_picture['file'];
    			}
                 
                $admin_id = $this->users_model->add($data);
                if ($admin_id){
                    
                    $zoom = new Zoom();
                    // Add instructor to Zoom
                    $zoomResponse = $zoom->addUser($email, $name, '');
                    
                    session()->setFlashdata('message_success', "Teacher Added Successfully!");
                }else{
                    session()->setFlashdata('message_danger', "Something went wrong! Try Again");
                }
            }else{
                session()->setFlashdata('message_danger', "User Already Exists");
            }
            
        }
        return redirect()->to(base_url('app/teachers/index'));
    }
    
    public function ajax_edit($id){
        $this->data['country_code'] = get_country_code();
        $this->data['edit_data'] = $this->users_model->get(['id' => $id])->getRowArray();
        echo view('App/Teachers/ajax_edit', $this->data);
    }

    public function edit($id){
        if ($this->request->getMethod() === 'post'){
            
            $code = $this->request->getPost('code');
            $phone = $this->request->getPost('phone');
            $email = $this->request->getPost('email');
            // $register_number = $this->request->getPost('register_number');
            
            $check_phone_duplication = $this->users_model->get(['code' => $code , 'phone' => $phone, 'id !=' => $id])->getNumRows();
            $check_email_duplication = $this->users_model->get(['email' => $email, 'id !=' => $id])->getNumRows();
            $check_register_number_duplication = $this->users_model->get(['register_number' => $register_number, 'id !=' => $id])->getNumRows();
            // if($check_phone_duplication == 0 && $check_email_duplication == 0 && $check_register_number_duplication == 0){
            if($check_phone_duplication == 0 && $check_email_duplication == 0){
                $data = [
                    'name'      => $this->request->getPost('name'),
                    'email'     => $this->request->getPost('email'),
                    // 'register_number'   => $register_number,
                    'code'     => $this->request->getPost('code'),
                    'phone'     => $this->request->getPost('phone'),
                    // 'zoom_id'   => $this->request->getPost('zoom_id'),
                    // 'zoom_email'   => $this->request->getPost('zoom_email'),
                    // 'meeting_link'   => $this->request->getPost('meeting_link'),
                    // 'zoom_password'   => $this->request->getPost('zoom_password'),
                    'updated_by' => get_user_id(),
                    'updated_at' => date('Y-m-d H:i:s'),
                ];
                $profile_picture = $this->upload_file('users/profile_picture','profile_picture');
                
                if($profile_picture && valid_file($profile_picture['file'])){
                    $data['profile_picture'] = $profile_picture['file'];
                } 
                 
                $response = $this->users_model->edit($data, ['id' => $id]);
                if ($response){
                    session()->setFlashdata('message_success', "Teacher Updated Successfully!");
                }else{
                    session()->setFlashdata('message_danger', "Something went wrong! Try Again");
                }
            }else{
                session()->setFlashdata('message_danger', "User Already Exists");
            }
            
        }
        return redirect()->to(base_url('app/teachers/index'));
    }
    
    public function teachers_student($id){
        
        $this->data['teacher_name'] = $this->users_model->get(['id' => $id])->getRow()->name;
        $this->data['list_items'] = $this->enrol_model->get_students_by_teacher($id);
        // echo '<pre>';print_r($this->data['list_items']);die();
        
        $this->data['page_title'] = 'Students';
        $this->data['page_name'] = 'Teachers/students';
        return view('App/index', $this->data);
    }
    
    public function teachers_schedules($id){
        
        $this->data['teacher_name'] = $this->users_model->get(['id' => $id])->getRow()->name;
        $this->data['schedules'] = $this->teachers_schedules_model->get(['teacher_id' => $id])->getResultArray();
        
        // Convert the dynamic schedules into FullCalendar event format
        $this->data['events'] = array_map(function($schedule) {
            return [
                'id' => $schedule['id'],  // Unique identifier for each schedule
                'title' => 'Available',   // Title displayed on the calendar
                'start' => $schedule['date'] . 'T' . $schedule['start_time'], 
                'end' => $schedule['date'] . 'T' . $schedule['end_time'],
                // 'editable' => true        // Enable the slot to be edited
            ];
        }, $this->data['schedules']);
    
        $this->data['page_title'] = 'Schedules';
        $this->data['page_name'] = 'Teachers/schedules';
        return view('App/index', $this->data);
    }
    
    public function ajax_reset_password($id){
        $this->data['id'] = $id;
        $this->data['edit_data'] = $this->users_model->get(['id' => $id])->getRowArray();
        echo view('App/Teachers/ajax_reset_password', $this->data);
    }

    public function reset_password($id){
        if ($this->request->getMethod() === 'post'){
            $prev_password = $this->users_model->get(['id' => $id], ['password'])->getRow()->password;
            $username = $this->request->getPost('username');
            $check_username_duplication = $this->users_model->get(['username' => $username, 'id !=' => $id])->getNumRows();
            if($check_username_duplication == 0){
                $data = [
                    'username' =>  $username,
                    'prev_password'  => $prev_password,
                    'password'  => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
                    'updated_by' => get_user_id(),
                    'updated_at' => date('Y-m-d H:i:s'),
                ];
             
                $response = $this->users_model->edit($data, ['id' => $id]);
                if ($response){
                    session()->setFlashdata('message_success', "Password Updated Successfully!");
                }else{
                    session()->setFlashdata('message_danger', "Something went wrong! Try Again");
                }
            }else{
                session()->setFlashdata('message_danger', "Username Already Exists");
            }
        }
        return redirect()->to(base_url('app/teachers/index'));
    }
    
    public function ajax_assign_subject($id){
        $this->data['id'] = $id;
        $this->data['course_list'] = $this->course_model->get()->getResultArray();
        $this->data['universities'] = $this->university_model->get()->getResultArray();
        echo view('App/Teachers/ajax_assign_subject', $this->data);
    }

    public function ajax_view($id){
        $this->data['view_data'] = $this->users_model->get(['id' => $id])->getRowArray();
        echo view('App/Teachers/ajax_view', $this->data);
    }
    
    public function delete($id){
        if ($id > 0){
            if ($this->users_model->remove(['id' => $id])){
                session()->setFlashdata('message_success', "Teacher Deleted Successfully!");
            }else{
                session()->setFlashdata('message_danger', "Something went wrong! Try Again");
            }
        }else{
            session()->setFlashdata('message_danger', "Something went wrong! Try Again");
        }
        return redirect()->to(base_url('app/teachers/index'));
    }
    
    public function get_teacher_by_course() {
        
        $course_id = $this->request->getPost('course_id');
        
        $teacher_ids = array_column($this->teachers_subjects_model->get(['course_id' => $course_id])->getResultArray(),'user_id');
        $teacher_names = [];
        if (!empty($teacher_ids)) {
            $teacher_names = $this->users_model->get(['id' => $teacher_ids])->getResultArray();
        }
        
        // log_message('error','$teacher_names: '.print_r($teacher_names, true));
        
        $options = '<option value="">Choose Individual</option>';
        if (!empty($teacher_names)) {
            foreach ($teacher_names as $teacher) {
                $options .= '<option value="' . $teacher['id'] . '">' . $teacher['name'] . '</option>';
            }
        }
        echo $options;
    }

    public function assign_teacher() {
        if ($this->request->getMethod() === 'post') {
            // Collect form data
            $user_id = $this->request->getPost('user_id');
            $course_id = $this->request->getPost('course_id');
    
            // Check for existing assignments
            $existing = $this->teachers_subjects_model->get([
                'user_id' => $user_id,
                'course_id' => $course_id
            ])->getNumRows();
    
    
            if ($existing == 0) {
                $data = [
                    'user_id'       => $user_id,
                    'course_id'     => $course_id,
                    'created_by'    => get_user_id(),
                    'created_at'    => date('Y-m-d H:i:s'),
                ];
    
                $this->teachers_subjects_model->add($data);
                session()->setFlashdata('message_success', "Assigned Successfully!");
                return redirect()->to(base_url('app/teachers/assigned_subjects/' . $user_id));
            }else{
                session()->setFlashdata('message_danger', "Already Assigned!");
                return redirect()->to(base_url('app/teachers/assigned_subjects/' . $user_id));
            }
    
        }
    }
    
    public function assigned_subjects($user_id = 0){
        
        $this->data['list_items'] = $this->teachers_subjects_model->get_join
                                                                            (
                                                                                [
                                                                                    ['course','course.id = teachers_subjects.course_id'],
                                                                                ],
                                                                                ['teachers_subjects.user_id' => $user_id],
                                                                                ['teachers_subjects.*','course.title as course']
                                                                            )->getResultArray();
        
        // $user_names = $this->user_model->get(['id' => $user_id])->getRowArray();
        // $this->data['user_name'] = array_column($user_names, 'name', 'id');
        
        // $course = $this->course_model->get()->getResultArray();
        // $this->data['course_name'] = array_column($course, 'title', 'id');
       
       
        $this->data['user_id'] = $user_id;
        $this->data['page_title'] = 'Course';
        $this->data['page_name'] = 'Assigned_subjects/index';
        return view('App/index', $this->data);
    }
    
    public function delete_teacher_subject($id){
        if ($id > 0){
            if ($this->teachers_subjects_model->remove(['id' => $id])){
                session()->setFlashdata('message_success', "Subject Deleted Successfully!");
            }else{
                session()->setFlashdata('message_danger', "Something went wrong! Try Again");
            }
        }else{
            session()->setFlashdata('message_danger', "Something went wrong! Try Again");
        }
        return redirect()->to(base_url('app/teachers/index/'));
    }
    
    public function ajax_edit_password($id){
        $this->data['edit_data'] = $this->users_model->get(['id' => $id])->getRowArray();
        return view('App/Students/ajax_edit_password', $this->data);
    }
    
    public function edit_password($id){
        if ($this->request->getMethod() === 'post'){
            $username = $this->request->getPost('username');
            $check_username_duplication = $this->users_model->get(['username' => $username, 'id !=' => $id])->getNumRows();
            if($check_username_duplication == 0){
                $data = [
                    'username' =>  $username,
                    'password'=> $this->users_model->password_hash($this->request->getPost('password')),
                    'updated_by' => get_user_id(),
                    'updated_at' => date('Y-m-d H:i:s'),
                ];
                $response = $this->users_model->edit($data, ['id' => $id]);
                if ($response){
                    session()->setFlashdata('message_success', "Username and password updated Successfully!");
                }else{
                    session()->setFlashdata('message_danger', "Something went wrong! Try Again");
                }
            }else{
                session()->setFlashdata('message_danger', "Username Already Exists");
            }
        }
        return redirect()->to(base_url('app/students/index'));   
    }
    
    public function ajax_add_zoom_email($id){
        $this->data['tecaher_id'] = $id;
        $this->data['edit_data'] =  $this->users_model->get(['id' => $id ])->getRowArray();
        return view('App/Teachers/ajax_add_zoom_email', $this->data);
    }
    
    public function add_zoom_email($id){
        if ($this->request->getMethod() === 'post'){
            $data = [
                'zoom_email'   => $this->request->getPost('zoom_email'),
            ];
                 
            $admin_id = $this->users_model->edit($data, ['id' => $id]);
            if ($admin_id){
                session()->setFlashdata('message_success', "Zoom email Added Successfully!");
            }else{
                session()->setFlashdata('message_danger', "Something went wrong! Try Again");
            }
        }
        return redirect()->to(base_url('app/teachers/index'));
    }
    
    
    
    
    
    
    
    
 ////////////////////////////////////////////////zoom oct 26 2024 ---shilpa /////////////////////////////////////////////////////////  
    
    
        
    public function addInstructor()
    {
        $zoom = new Zoom();

        // Collect instructor details from form
        $email = 'php.trogon@gmail.com';
        $firstName = 'Testing';
        $lastName = 'Zoom';

        // Add instructor to Zoom
        $zoomResponse = $zoom->addUser($email, $firstName, $lastName);

        // Check if the user was successfully added
        if (isset($zoomResponse['id'])) {
            // User added successfully, save Zoom details
            $zoomId = $zoomResponse['id'];
            // Save $zoomId, $email, etc., to your database

            return json_encode([
                'status' => 'success',
                'message' => 'Instructor added to Zoom successfully.',
                'zoom_id' => $zoomId
            ]);
        } else {
            // Handle the error
            $errorMessage = $zoomResponse['message'] ?? 'Failed to add instructor to Zoom';
            return json_encode([
                'status' => 'error',
                'message' => $errorMessage
            ]);
        }
    }
    
    public function listUsers()
    {
        $zoom = new Zoom();
        $users = $zoom->listUsers();
        
        echo "<pre>";
        print_r($users);
        exit();

        // Load your view and pass the users data
        return view('users/index', ['users' => $users]);
    }
    
    public function removeUser()
    {
        $userId = '__KpraVZTTuizghnYXGbKg';
        $zoom = new Zoom();
        $result = $zoom->deleteUser($userId); // Pass the user ID or email to delete
    
        // if (isset($result['status']) && $result['status'] === 'success') {
        //     return redirect()->to('/users')->with('message', 'User removed successfully.');
        // } else {
        //     return redirect()->to('/users')->with('error', 'Failed to remove user: ' . ($result['message'] ?? 'Unknown error.'));
        // }
    }
    
    

    public function test_zoom_user(){
        // $response = $this->zoomModel->addUser('php.trogon@gmail.com', 'PHP', 'Trogon');
        
        try {
            $response = $this->zoomModel->createUser(
                'php.trogon@gmail.com', 
                'PHP', 
                'Trogon', 
                'PHP Trogon', 
                'if42!LfH@'
            );
            echo '<pre>';
            print_r($response);
            echo '</pre>';
        } catch (\Exception $e) {
            echo 'Error: ' . $e->getMessage();
        }
    }
}
