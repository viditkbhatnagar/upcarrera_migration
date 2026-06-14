<?php
namespace App\Controllers\Api\Student;

use App\Controllers\Api\Api;
use App\Models\Users_model;
use App\Models\Homework_model;
use App\Models\Course_model;
use App\Models\Subjects_model;
use CodeIgniter\Controller;

class Home_work extends Api
{
    private $users_model;
    private $homework_model;
    private $course_model;
    private $subjects_model;
    public function __construct(){ 
        $this->users_model = new Users_model();
        $this->homework_model = new Homework_model();
        $this->course_model = new Course_model();
        $this->subjects_model = new Subjects_model();
    }
    
    public function index(){
        // $logger = service('logger');
        $this->is_valid_request(['GET']);
        
        $user_name = array_column($this->users_model->get()->getResultArray(),'name','id');
        
        $filter_where = [];
        // if($this->request->getGet('from_date')!=NULL){
        //     $filter_where['scheduled_date >='] = date('Y-m-d', strtotime($this->request->getGet('from_date')));
        // }
        // if($this->request->getGet('to_date')!=NULL){
        //     $filter_where['scheduled_date <='] = date('Y-m-d', strtotime($this->request->getGet('to_date')));
        // }
        // if($this->request->getGet('teacher_id')!=NULL){
        //     $filter_where['teacher_id'] = $this->request->getGet('teacher_id');
        // }
        // if($this->request->getGet('course_id')!=NULL){
        //     $filter_where['course_id'] = $this->request->getGet('course_id');
        // }
        // if($this->request->getGet('subject_id')!=NULL){
        //     $filter_where['subject_id'] = $this->request->getGet('subject_id');
        // }
        
        $filter_where['student_id'] = $this->user_id;
        $homework_details = $this->homework_model->get($filter_where)->getResultArray();
        // $logger->error('current day sessions Database Error: ' . db_connect()->getLastQuery());
        
        $homework = [];
        foreach($homework_details as $key => $detail){
            
            $homework[$key]['id'] = $detail['id'];
            $homework[$key]['title'] = $detail['title'];
            $homework[$key]['description'] = $detail['description'] ?? '';
            $homework[$key]['teacher_name'] = isset($user_name[$detail['teacher_id']]) ? $user_name[$detail['teacher_id']] : '';
            $homework[$key]['due_date'] = $detail['due_date'] ? date('d-m-Y', strtotime($detail['due_date'])): '';
            $homework[$key]['teacher_status'] = ($detail['teacher_status'] == 1) ? 'Completed' : 'Pending';
            $homework[$key]['student_status'] = ($detail['student_status'] == 1) ? 'Completed' : 'Pending';
            $homework[$key]['teacher_remarks'] = $detail['teacher_remarks'] ? $detail['teacher_remarks'] : '';
            $homework[$key]['mark'] = $detail['mark'] ? $detail['mark'] : '';
        }
        
        $this->response_data = [
            'status' => true,
            'message' => 'Success',
            'data' => [
                    'homework' => $homework,
                ]
        ];
        return $this->set_response();
    }
    
    public function submit_feedback(){
        $this->is_valid_request(['POST']);
        
        $id = $this->request->getPost('id');
        
        $data = [
            'student_status' => 1,
            'answer' => $this->request->getPost('answer'),
            'updated_by' => $this->user_id,
            'updated_at' => date('Y-m-d H:i:s'),
        ];
        
        if (isset($_FILES) && !empty($_FILES)) {
            // log_message('error','files : '.print_r($_FILES,true));
            $answer_files = $this->upload_file_multiple('assesment/answer_file', 'answer_files');
            // log_message('error','$answer_files : '.print_r($answer_files,true));
            $valid_files = [];
            foreach ($answer_files as $file) {
                if ($file['status'] && valid_file($file['file'])) {
                    $valid_files[] = $file['file'];
                }
            }

            if (!empty($valid_files)) {
                $data['answer_file'] = json_encode($valid_files);
            }
        }
        
        $response = $this->homework_model->edit($data, ['id' => $id]);
        
        if ($response){
            $this->response_data = [
                'status' => true,
                'message' => 'Success',
                'data' => [
                    ]
            ];
        }else{
            $this->response_data = [
                'status' => false,
                'message' => 'Something Went Wrong',
                'data' => [
                    ]
            ];
        }
        return $this->set_response();
    }
}
