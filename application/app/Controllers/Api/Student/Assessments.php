<?php
namespace App\Controllers\Api\Student;

use App\Controllers\Api\Api;
use App\Models\Users_model;
use App\Models\Assessment_model;
use App\Models\Course_model;
use App\Models\Subjects_model;
use App\Models\Homework_model;
use CodeIgniter\Controller;

class Assessments extends Api
{
    private $users_model;
    private $assessment_model;
    private $course_model;
    private $subjects_model;
    private $homework_model;
    public function __construct(){ 
        $this->users_model = new Users_model();
        $this->assessment_model = new Assessment_model();
        $this->course_model = new Course_model();
        $this->subjects_model = new Subjects_model();
        $this->homework_model = new Homework_model();
    }
    
    public function index(){
        // $logger = service('logger');
        $this->is_valid_request(['GET']);
        
        $user_name = array_column($this->users_model->get()->getResultArray(),'name','id');
        
        $filter_where = [];
        
        $filter_where['student_id'] = $this->user_id;
        $assessment_details = $this->assessment_model->get($filter_where)->getResultArray();
        // $logger->error('current day sessions Database Error: ' . db_connect()->getLastQuery());
        
        $assessment = [];
        foreach($assessment_details as $key => $detail){
            $assessment_answer_files = isset($detail['answer_file']) ? json_decode($detail['answer_file'], true) : [];
            $assessment_formatted_files = [];
            $file_types = [];
        
            foreach ($assessment_answer_files as $file) {
                $assesment_items = [];
                $assesment_items['file'] = base_url(get_file($file));
        
                // Get the file extension
                $file_extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                $assesment_items['type'] = get_file_type($file_extension);
                $assessment_formatted_files[] = $assesment_items;
            }
            
            $assessment[$key]['id'] = $detail['id'];
            $assessment[$key]['title'] = $detail['title'];
            $assessment[$key]['description'] = $detail['description'] ?? '';
            $assessment[$key]['teacher_name'] = isset($user_name[$detail['teacher_id']]) ? $user_name[$detail['teacher_id']] : '';
            $assessment[$key]['due_date'] = $detail['due_date'] ? date('d-m-Y', strtotime($detail['due_date'])) : '';
            $assessment[$key]['teacher_status'] = ($detail['teacher_status'] == 1) ? 'Completed' : 'Pending';
            $assessment[$key]['student_status'] = ($detail['student_status'] == 1) ? 'Completed' : 'Pending';
            $assessment[$key]['teacher_remarks'] = $detail['teacher_remarks'] ? $detail['teacher_remarks'] : '';
            $assessment[$key]['answer'] = $detail['answer'] ? $detail['answer'] : '';
            $assessment[$key]['mark'] = $detail['mark'] ? $detail['mark'] : '';
            $assessment[$key]['answer_files'] = $assessment_formatted_files;
        }

        
        $homework_details = $this->homework_model->get($filter_where)->getResultArray();
        // $logger->error('current day sessions Database Error: ' . db_connect()->getLastQuery());
        
        $homework = [];
        foreach($homework_details as $key => $detail) {
            $homework_answer_files = isset($detail['answer_file']) ? json_decode($detail['answer_file'], true) : [];
            $homework_formatted_files = [];
            $homework_file_types = [];
        
            foreach ($homework_answer_files as $file) {
                $homework_items = [];
                $homework_items['file'] = base_url(get_file($file));
        
                // Get the file extension
                $file_extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                $homework_items['type'] = get_file_type($file_extension); // get the file type by the extention
                $homework_formatted_files[] = $homework_items;
            }
            
            $homework[$key]['id'] = $detail['id'];
            $homework[$key]['title'] = $detail['title'];
            $homework[$key]['description'] = $detail['description'] ?? '';
            $homework[$key]['teacher_name'] = isset($user_name[$detail['teacher_id']]) ? $user_name[$detail['teacher_id']] : '';
            $homework[$key]['due_date'] = $detail['due_date'] ? date('d-m-Y', strtotime($detail['due_date'])) : '';
            $homework[$key]['teacher_status'] = ($detail['teacher_status'] == 1) ? 'Completed' : 'Pending';
            $homework[$key]['student_status'] = ($detail['student_status'] == 1) ? 'Completed' : 'Pending';
            $homework[$key]['teacher_remarks'] = $detail['teacher_remarks'] ? $detail['teacher_remarks'] : '';
            $homework[$key]['answer'] = $detail['answer'] ? $detail['answer'] : '';
            $homework[$key]['mark'] = $detail['mark'] ? $detail['mark'] : '';
            $homework[$key]['answer_files'] = $homework_formatted_files;
        }

        
        $this->response_data = [
            'status' => true,
            'message' => 'Success',
            'data' => [
                    'assessment' => $assessment,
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
        
        $response = $this->assessment_model->edit($data, ['id' => $id]);
        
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
