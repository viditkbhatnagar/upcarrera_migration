<?php
namespace App\Controllers\App;

use App\Models\Users_model;
use App\Models\Leads_model;
use App\Models\Demo_sessions_model;
use App\Models\Course_model;
use App\Models\Subjects_model;
use App\Models\Teachers_subjects_model;
use App\Models\Enrol_model;
use App\Models\Teachers_schedules_model;
use CodeIgniter\Controller;

class Demo_sessions extends AppBaseController
{
    private $users_model;
    private $leads_model;
    private $demo_sessions_model;
    private $course_model;
    private $subjects_model;
    private $teachers_subjects_model;
    private $enrol_model;
    private $teachers_schedules_model;
    
    public function __construct()
    {
        parent::__construct();
        $this->users_model = new Users_model();
        $this->leads_model = new Leads_model();
        $this->demo_sessions_model = new Demo_sessions_model();
        $this->course_model = new Course_model();
        $this->subjects_model = new Subjects_model();
        $this->teachers_subjects_model = new Teachers_subjects_model();
        $this->enrol_model = new Enrol_model();
        $this->teachers_schedules_model = new Teachers_schedules_model();
    }

    public function index()
    {
        $user_id = get_user_id(); // Adjust based on how you store user info in the session
        $where = [];
    
        if (is_education_manager()) {
            // Retrieve student IDs associated with the manager
            $lead_id_results = $this->leads_model->get(['education_manager_id' => $user_id], ['id'])->getResultArray();
    
            // Extract student IDs into a flat array
            $lead_ids = array_column($lead_id_results, 'id');
            if (!empty($lead_ids)) {
                $where = ['lead_id' => $lead_ids];
            }
        }
        $this->data['session_details'] = $this->demo_sessions_model->get()->getResultArray();
        foreach($this->data['session_details'] as $key => $session){
            $this->data['session_details'][$key]['meeting_link'] = $this->users_model->get(['id' => $session['teacher_id']],['meeting_link'])->getRow()->meeting_link ?? '';
        }
        $this->data['user_name'] = array_column($this->users_model->get()->getResultArray(),'name','id');
        $this->data['lead_name'] = array_column($this->leads_model->get()->getResultArray(),'title','id');
        $this->data['course_name'] = array_column($this->course_model->get()->getResultArray(),'title','id');
        $this->data['subject_name'] = array_column($this->subjects_model->get()->getResultArray(),'title','id');
        
        $this->data['page_title'] = 'Demo Sessions';
        $this->data['page_name'] = 'Demo_sessions/index';
        return view('App/index', $this->data);
    }
    
    public function ajax_add_multiple()
    {
        $session_exist = $this->demo_sessions_model->get(null,null,['id', 'desc']);
        if($session_exist->getNumRows() > 0){
            $this->data['session_no'] = $session_exist->getRow()->session_no+1;
        }else{
            $this->data['session_no'] = 1;
        }
        $this->data['course_list'] = $this->course_model->get()->getResultArray();
        // print_r($this->data['course_list']);die();
        $this->data['leads_list'] = $this->leads_model->get()->getResultArray();
        return view('App/Demo_sessions/ajax_add_multiple', $this->data);
    }
    
    public function ajax_add()
    {
        $session_exist = $this->demo_sessions_model->get(null,null,['id', 'desc']);
        if($session_exist->getNumRows() > 0){
            $this->data['session_no'] = $session_exist->getRow()->session_no+1;
        }else{
            $this->data['session_no'] = 1;
        }
        $this->data['course_list'] = $this->course_model->get()->getResultArray();
        // print_r($this->data['course_list']);die();
        $this->data['leads_list'] = $this->leads_model->get()->getResultArray();
        return view('App/Demo_sessions/ajax_add', $this->data);
    }
    
    public function add()
    {
        // Get the input data from the form
       if ($this->request->getMethod() === 'post'){
            $schedule_data = $this->teachers_schedules_model->get(['id' => $this->request->getPost('schedule_id')], ['start_time', 'end_time'])->getRow();
            $data = [
            'session_no' => $this->request->getPost('session_no'),
            'session_title' => $this->request->getPost('session_title'),
            'lead_id' => $this->request->getPost('lead_id'),
            'subject_id' => $this->request->getPost('subject_id'),
            'course_id' => $this->request->getPost('course_id'),
            'teacher_id' => $this->request->getPost('teacher_id'),
            'schedule_id' => $this->request->getPost('schedule_id'),
            'scheduled_date' => $this->request->getPost('scheduled_date'),
            'from_time' => $schedule_data->start_time,
            'to_time' => $schedule_data->end_time,
            'created_by' => get_user_id(), // assuming you store user_id in session
            'created_at' => date('Y-m-d H:i:s')
        ];
    
       $response = $this->demo_sessions_model->add($data);
        // Save the data
        if ($response) {
            // Redirect to sessions list with success message
            session()->setFlashdata('message_success', "Demo Session Added Successfully!");
        } else {
            // Redirect back with input and error message
            session()->setFlashdata('message_danger', "Failed to add Demo session");
        }
       }
       return redirect()->to(base_url('app/demo_sessions/index'));
    }
    
    // public function ajax_edit($session_id = 0)
    // {
    //     $this->data['course_list'] = $this->course_model->get()->getResultArray();
    //     $this->data['leads_list'] = $this->leads_model->get()->getResultArray();
    //     $this->data['edit_data'] = $this->demo_sessions_model->get(['id' => $session_id])->getRowArray();
        
    //     return view('App/Demo_sessions/ajax_edit', $this->data);
    // }
    public function ajax_edit($session_id = 0)
    {
        $this->data['edit_data'] = $this->demo_sessions_model->get(['id' => $session_id])->getRowArray();
        $this->data['selected_course'] = $this->course_model->get(['id' => $this->data['edit_data']['course_id']])->getRowArray();
        $this->data['selected_subject'] = $this->subjects_model->get(['id' => $this->data['edit_data']['subject_id']])->getRowArray();
        $this->data['selected_lead'] = $this->leads_model->get(['id' => $this->data['edit_data']['lead_id']])->getRowArray();
        // echo "<pre>";
        // print_r($this->data['selected_course']);die();
        $this->data['course_list'] = $this->course_model->get()->getResultArray();
        $this->data['subjects_list'] = $this->subjects_model->get()->getResultArray();
        $this->data['leads_list'] = $this->leads_model->get()->getResultArray();
        $this->data['teachers_list'] = $this->users_model->get(['role_id' => 3])->getResultArray();
        
        return view('App/Demo_sessions/ajax_edit', $this->data);
    }

    public function edit($demo_session_id = 0){
        // Get the input data from the form
       if ($this->request->getMethod() === 'post'){
            $schedule_data = $this->teachers_schedules_model->get(['id' => $this->request->getPost('schedule_id')], ['start_time', 'end_time'])->getRow();
            $data = [
                'session_no' => $this->request->getPost('session_no'),
                'session_title' => $this->request->getPost('session_title'),
                'lead_id' => $this->request->getPost('lead_id'),
                'subject_id' => $this->request->getPost('subject_id'),
                'course_id' => $this->request->getPost('course_id'),
                'teacher_id' => $this->request->getPost('teacher_id'),
                'schedule_id' => $this->request->getPost('schedule_id'),
                'scheduled_date' => $this->request->getPost('scheduled_date'),
                'from_time' => $schedule_data->start_time,
                'to_time' => $schedule_data->end_time,
                'created_by' => get_user_id(), // assuming you store user_id in session
                'created_at' => date('Y-m-d H:i:s')
            ];
    
       
            // Save the data
           $response = $this->demo_sessions_model->edit($data, ['id' => $demo_session_id]);
            if ($response) {
                // Redirect to sessions list with success message
                session()->setFlashdata('message_success', "Demo Session Updated Successfully!");
            } else {
                // Redirect back with input and error message
                session()->setFlashdata('message_danger', "Failed to Update demo session");
            }
        }
        return redirect()->to(base_url('app/demo_sessions/index'));
    }
    
    public function delete($id){
        if ($id > 0){
            if ($this->demo_sessions_model->remove(['id' => $id])){
                session()->setFlashdata('message_success', "Session Deleted Successfully!");
            }else{
                session()->setFlashdata('message_danger', "Something went wrong! Try Again");
            }
        }else{
            session()->setFlashdata('message_danger', "Something went wrong! Try Again");
        }
        return redirect()->to(base_url('app/sessions/index'));
    }
    
    public function get_subject_by_course()
    {
        $course_id = $this->request->getPost('course_id');
        $subjects = $this->subjects_model->get(['course_id' => $course_id])->getResultArray();

        $options = '<option value="">Select Subject</option>';
        foreach ($subjects as $subject) {
            $options .= '<option value="' . $subject['id'] . '">' . $subject['title'] . '</option>';
        }
        echo $options;
    }

    public function get_teacher_by_course()
    {
        $course_id = $this->request->getPost('course_id');
        $teachers = $this->users_model->get(['course_id' => $course_id, 'role_id' => 3])->getResultArray();

        $options = '<option value="">Select Teacher</option>';
        foreach ($teachers as $teacher) {
            $options .= '<option value="' . $teacher['id'] . '">' . $teacher['name'] . '</option>';
        }
        echo $options;
    }

    public function get_teacher_by_course_and_subject()
    {
        $course_id = $this->request->getPost('course_id');
        $subject_id = $this->request->getPost('subject_id');

        $teacher_ids = array_column($this->teachers_subjects_model->get(['course_id' => $course_id, 'subject_id' => $subject_id], ['user_id'])->getResultArray(), 'user_id');
        $teacher_names = [];
        if (!empty($teacher_ids)) {
            $teacher_names = $this->users_model->get(['id' => $teacher_ids, 'role_id' => 3])->getResultArray();
        }

        $options = '<option value="">Choose Teacher</option>';
        if (!empty($teacher_names)) {
            foreach ($teacher_names as $teacher) {
                $options .= '<option value="' . $teacher['id'] . '">' . $teacher['name'] . '</option>';
            }
        }
        echo $options;
    }

    public function get_students_by_course_subject_teacher()
    {
        $course_id = $this->request->getPost('course_id');
        $subject_id = $this->request->getPost('subject_id');
        $teacher_id = $this->request->getPost('teacher_id');

        $students = $this->students_model->get(['course_id' => $course_id, 'subject_id' => $subject_id, 'teacher_id' => $teacher_id])->getResultArray();

        $options = '<option value="">Select Student</option>';
        foreach ($students as $student) {
            $options .= '<option value="' . $student['id'] . '">' . $student['name'] . '</option>';
        }
        echo $options;
    }
    
    public function get_subjects_teachers_students_by_course()
    {
        $course_id = $this->request->getPost('course_id');
        
        $subjects = $this->subjects_model->get(['course_id' => $course_id])->getResultArray();
        $data = [];
    
        foreach ($subjects as $subject) {
            $teachers = $this->teachers_subjects_model->get(['course_id' => $course_id, 'subject_id' => $subject['id']], ['user_id'])->getResultArray();
            $teacher_ids = array_column($teachers, 'user_id');
            $teacher_names = !empty($teacher_ids) ? $this->users_model->get(['id' => $teacher_ids, 'role_id' => 3])->getResultArray() : [];
            
            $students = $this->enrol_model->get(['course_id' => $course_id, 'subject_id' => $subject['id']], ['student_id'])->getResultArray();
            $student_ids = array_column($students, 'student_id');
            $student_names = !empty($student_ids) ? $this->users_model->get(['id' => $student_ids, 'role_id' => 4])->getResultArray() : [];
    
            $data[] = [
                'subject' => $subject,
                'teachers' => $teacher_names,
                'students' => $student_names,
            ];
        }
    
        echo json_encode($data);
    }
    
    public function ajax_share($session_id){
        $this->data['session_id'] = $session_id;
        $lead_id = $this->demo_sessions_model->get(['id' => $session_id],['lead_id'])->getRow()->lead_id;
        $this->data['lead_data'] = $this->leads_model->get(['id' => $lead_id], ['title', 'whatsapp_code', 'whatsapp', 'email'])->getRowArray();
        $this->data['country_code'] = get_country_code();
        echo view('App/Demo_sessions/ajax_share', $this->data);
    }
    
    public function share_link(){
        if ($this->request->getMethod() === 'post'){
            
            $lead_name = $this->request->getPost('lead_name');
            $id = $this->request->getPost('session_id');
            $email = $this->request->getPost('email');
            $whatsapp_code = $this->request->getPost('whatsapp_code');
            $whatsapp = $this->request->getPost('whatsapp');
            $session_data = $this->demo_sessions_model->get(['id' => $id])->getRowArray();
            $session_date = $session_data['scheduled_date'];
            $session_time = $session_data['from_time'] . " " . $session_data['to_time'];
            $meeting_link = $this->users_model->get(['id' => $session_data['teacher_id']],['meeting_link'])->getRow()->meeting_link;
            $email_share = $this->request->getPost('email_share') ? 1 : 0;
            $whatsapp_share = $this->request->getPost('whatsapp_share') ? 1 : 0;
            if($email_share == 1){
                $body = "<html>
                            <head>
                                <style>
                                    body {
                                        font-family: 'Arial', sans-serif;
                                        background-color: #f5f5f5;
                                        color: #333;
                                        margin: 0;
                                        padding: 20px;
                                    }
                                    .container {
                                        max-width: 600px;
                                        margin: 0 auto;
                                        padding: 30px;
                                        background-color: #fff;
                                        border-radius: 10px;
                                        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
                                        text-align: center;
                                    }
                                    h1 {
                                        color: #2c3e50;
                                        font-size: 28px;
                                        margin-bottom: 20px;
                                    }
                                    p {
                                        line-height: 1.6;
                                        font-size: 16px;
                                        margin: 10px 0;
                                    }
                                    .details {
                                        background-color: #ecf0f1;
                                        padding: 20px;
                                        border-radius: 10px;
                                        margin: 20px 0;
                                        font-size: 16px;
                                        text-align: left;
                                    }
                                    .button {
                                        display: inline-block;
                                        padding: 10px 20px;
                                        font-size: 18px;
                                        color: #fff;
                                        background-color: #145bb8;
                                        border-radius: 5px;
                                        text-decoration: none;
                                        margin: 10px 0;
                                        transition: background-color 0.3s;
                                    }
                                    .button:hover {
                                        background-color: #0d438a;
                                    }
                                    .footer {
                                        font-size: 14px;
                                        color: #aaa;
                                        margin-top: 20px;
                                    }
                                    .note {
                                        background-color: #fdf5e6;
                                        padding: 15px;
                                        border-radius: 5px;
                                        font-size: 14px;
                                        margin-top: 20px;
                                    }
                                </style>
                            </head>
                            <body>
                                <div class='container'>
                                    <h1>Welcome to Tuit Online!</h1>
                                    <p>Dear $lead_name,</p>
                                    <p>We are excited to invite you to our upcoming demo session. Here are the details:</p>
                                    <div class='details'>
                                        <p><strong>Date:</strong> $session_date</p>
                                        <p><strong>Time:</strong> $session_time</p>
                                    </div>
                                    <p>To join the session, please click the link below:</p>
                                    <a href='$meeting_link' class='button' style='color:#fff !important;'>Join Now</a>
                                    <div class='note'>
                                        If you have any questions or need further assistance, please feel free to reach out to us.
                                    </div>
                                    <div class='footer'>
                                        &copy; 2024 Tuit Online. All rights reserved.
                                    </div>
                                </div>
                            </body>
                        </html>";


            send_email($email, $lead_name, 'Join Our Demo Session!', $body); 
        }
        if($whatsapp_share == 1){
            // to share link to whatsapp
            $whatsapp_number = $whatsapp_code . $whatsapp;
            $whatsapp_url = "https://api.whatsapp.com/send?phone=" . $whatsapp_number . "&text=" . urlencode("To join the session, please click the link: " . $meeting_link);
            return redirect()->to($whatsapp_url);
        }
            
       }
       return redirect()->to(base_url('app/demo_sessions/index'));
    }
    
}