<?php
namespace App\Controllers\App;
use App\Models\Teachers_subjects_model;
use App\Models\Course_model;
use App\Models\Users_model;
use App\Models\Subjects_model;
use App\Models\Homework_model;

class Homework extends AppBaseController
{

    private $teachers_subjects;
    private $course_model;
    private $users_model;
    private $subjects_model;
    private $homework_model;
    public function __construct()
    {
        parent::__construct();
        $this->users_model = new Users_model();
        $this->course_model = new Course_model();
        $this->subjects_model = new Subjects_model();
        $this->homework_model = new Homework_model();
    }

    public function index(){
        
        $student_details = $this->users_model->get(['role_id' => 4])->getResultArray();
        $this->data['student_details'] = array_column($student_details, 'name', 'id');
        
        $teacher_details = $this->users_model->get(['role_id' => 3])->getResultArray();
        $this->data['teacher_details'] = array_column($teacher_details, 'name', 'id');
        
        $this->data['list_items'] = $this->homework_model->get()->getResultArray();
        // echo "<pre>";
        // print_r($this->data['list_item']);die();
        $this->data['page_title'] = 'Homework';
        $this->data['page_name'] = 'Homework/index';
        return view('App/index', $this->data);
    }
    
    public function ajax_add()
        {
            $this->data['teacher_details'] = $this->users_model->get(['role_id' => 3])->getResultArray();
            $this->data['course_list'] = $this->course_model->get()->getResultArray();
            $this->data['list_items'] = $this->homework_model->get()->getResultArray();
            return view('App/Homework/ajax_add', $this->data);
        }
        
       public function add()
        {
            // Get the input data from the form
             if ($this->request->getMethod() === 'post'){
                $data = [
                    'title' => $this->request->getPost('title'),
                    'description' => $this->request->getPost('description'),
                    'course_id' => $this->request->getPost('course_id'),
                    'subject_id' => $this->request->getPost('subject_id'),
                    'student_id' => $this->request->getPost('student_id'),
                    'teacher_id' => $this->request->getPost('teacher_id'),
                    'due_date' => $this->request->getPost('due_date'),
                    'teacher_status' => 0,
                    'student_status' => 0,
                    'created_by' => get_user_id(), 
                    'created_at' => date('Y-m-d H:i:s')
                ];
            
               $response = $this->homework_model->add($data);
                // Save the data
                if ($response) {
                    session()->setFlashdata('message_success', "Homework Added Successfully!");
                } else {
                    session()->setFlashdata('message_danger', "Failed to add Homework");
                }
           }
          return redirect()->to(base_url('app/homework/index'));
        }
         public function ajax_edit($id = 0)
        {
            
            $this->data['session_detail'] = $this->homework_model->get(['id' => $id])->getRowArray();
            $this->data['selected_course'] = $this->course_model->get(['id' => $this->data['session_detail']['course_id']])->getRowArray();
            $this->data['selected_subject'] = $this->subjects_model->get(['id' => $this->data['session_detail']['subject_id']])->getRowArray();
            $this->data['selected_user'] = $this->users_model->get(['role_id' => 4, 'id' => $this->data['session_detail']['student_id']])->getRowArray();
            
            $this->data['course_list'] = $this->course_model->get()->getResultArray();
            $this->data['subjects_list'] = $this->subjects_model->get()->getResultArray();
            
            $this->data['teachers_list'] = $this->users_model->get(['role_id' => 3])->getResultArray();
            $this->data['users_list'] = $this->users_model->get(['role_id' => 4])->getResultArray();
            $this->data['edit_item'] = $this->homework_model->get(['id' => $id])->getRowArray();
            return view('App/Homework/ajax_edit', $this->data);
        }
    
        public function edit($id = 0)
        {
            // Get the input data from the form
           if ($this->request->getMethod() === 'post'){
                $data = [
                    'title' => $this->request->getPost('title'),
                    'description' => $this->request->getPost('description'),
                    'course_id' => $this->request->getPost('course_id'),
                    'subject_id' => $this->request->getPost('subject_id'),
                    'student_id' => $this->request->getPost('student_id'),
                    'teacher_id' => $this->request->getPost('teacher_id'),
                    'due_date' => $this->request->getPost('due_date'),
                    'teacher_status' => 0,
                    'student_status' => 0,
                    'updated_by' => get_user_id(), // assuming you store user_id in session
                    'updated_at' => date('Y-m-d H:i:s')
                ];
            
               
                // Save the data
               $response = $this->homework_model->edit($data, ['id' => $id]);
                if ($response) {
                    // Redirect to sessions list with success message
                    session()->setFlashdata('message_success', "Homework Updated Successfully!");
                } else {
                    // Redirect back with input and error message
                    session()->setFlashdata('message_danger', "Failed to edit Homework");
                }
            }
           return redirect()->to(base_url('app/homework/index'));
        }
        
        public function delete($id){
            if ($id > 0){
                if ($this->homework_model->remove(['id' => $id])){
                    session()->setFlashdata('message_success', "Homework Deleted Successfully!");
                }else{
                    session()->setFlashdata('message_danger', "Something went wrong! Try Again");
                }
            }else{
                session()->setFlashdata('message_danger', "Something went wrong! Try Again");
            }
            return redirect()->to(base_url('app/homework/index'));
        }
        
        public function get_students_by_teacher(){
            $teacher_id = $this->request->getPost('teacher_id');
            $students = $this->users_model->get_students_by_teacher($teacher_id);
            $options = '<option value="">Select Student</option>';
            foreach ($students as $student) {
                $options .= '<option value="' . $student['id'] . '">' . $student['name'] . '</option>';
            }
    
            echo $options;
        }
    
}
