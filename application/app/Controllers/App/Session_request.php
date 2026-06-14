<?php
namespace App\Controllers\App;

use App\Models\Users_model;
use App\Models\Sessions_model;
use App\Models\Course_model;
use App\Models\Subjects_model;
use App\Models\Teachers_subjects_model;
use App\Models\Session_requests_model;
use CodeIgniter\Controller;

class Session_request extends AppBaseController
{
    private $users_model;
    private $sessions_model;
    private $course_model;
    private $subjects_model;
    private $teachers_subjects_model;
    private $session_requests_model;
    
    public function __construct()
    {
        parent::__construct();
        $this->users_model = new Users_model();
        $this->sessions_model = new Sessions_model();
        $this->course_model = new Course_model();
        $this->subjects_model = new Subjects_model();
        $this->teachers_subjects_model = new Teachers_subjects_model();
        $this->session_requests_model = new Session_requests_model();
    }

    public function index()
    {
        $this->data['session_requests'] = $this->session_requests_model->get()->getResultArray();
        
        $this->data['user_name'] = array_column($this->users_model->get()->getResultArray(),'name','id');
        $this->data['course_name'] = array_column($this->course_model->get()->getResultArray(),'title','id');
        $this->data['subject_name'] = array_column($this->subjects_model->get()->getResultArray(),'title','id');
        
        $this->data['page_title'] = 'Extra Session Request';
        $this->data['page_name'] = 'Session_request/index';
        return view('App/index', $this->data);
    }
    
    public function ajax_approve($session_id = 0)
    {
        
        return view('App/Session_request/ajax_edit', $this->data);
    }

    public function edit($session_id = 0)
    {
        // Get the input data from the form
       if ($this->request->getMethod() === 'post'){
            $data = [
                // 'session_no' => $this->request->getPost('session_no'),
                'session_title' => $this->request->getPost('session_title'),
                'student_id' => $this->request->getPost('student_id'),
                'subject_id' => $this->request->getPost('subject_id'),
                'course_id' => $this->request->getPost('course_id'),
                'teacher_id' => $this->request->getPost('teacher_id'),
                'scheduled_date' => $this->request->getPost('scheduled_date'),
                'from_time' => $this->request->getPost('from_time'),
                'to_time' => $this->request->getPost('to_time'),
                'updated_by' => get_user_id(), // assuming you store user_id in session
                'updated_at' => date('Y-m-d H:i:s')
            ];
    
       
        // Save the data
       $response = $this->sessions_model->edit($data, ['id' => $session_id]);
        if ($response) {
            // Redirect to sessions list with success message
            return redirect()->to(base_url('app/sessions/index'))->with('success', 'Session edited successfully');
        } else {
            // Redirect back with input and error message
            return redirect()->back()->withInput()->with('error', 'Failed to edit session');
        }
       }
       return redirect()->to(base_url('app/sessions/index'));
    }
    
    public function delete($id)
    {
        if ($id > 0){
            if ($this->sessions_model->remove(['id' => $id])){
                session()->setFlashdata('message_success', "Session Deleted Successfully!");
            }else{
                session()->setFlashdata('message_danger', "Something went wrong! Try Again");
            }
        }else{
            session()->setFlashdata('message_danger', "Something went wrong! Try Again");
        }
        return redirect()->to(base_url('app/sessions/index'));
    }

}
