<?php
namespace App\Controllers\Api;
 
use App\Models\Subjects_model;
use App\Models\Course_model;

class Subjects extends Api
{
    private $subjects_model;
    private $course_model;
    public function __construct(){ 
        $this->subjects_model = new Subjects_model();
        $this->course_model = new Course_model();
    }

    public function index(){
        $this->is_valid_request(['GET']);
        $where = [];
        $select = ['id', 'title', 'session_amount', 'course_id'];
        if($this->request->getGet('course_id') > 0){
            $where = [
                'course_id' => $this->request->getGet('course_id')
            ];
        }
        
        $subjects = $this->subjects_model->get($where, $select)->getResultArray();
        $coure_name = array_column($this->course_model->get()->getResultArray(),'title', 'id');
        foreach($subjects as $key => $subject){
            $subjects[$key]['course_name'] = $coure_name[$subject['course_id']];
        }
        $this->response_data = [
            'status' => true,
            'message' => 'Success',
            'data' => [
                    'subjects' => $subjects ?? [],
                ]
        ];
        return $this->set_response();
    }
    
    public function add(){
        $this->is_valid_request(['POST']);
        
        $data = [
            'title'      => $this->request->getPost('title'),
            'course_id'     => $this->request->getPost('course_id'),
            'session_amount'     => $this->request->getPost('session_amount'),
            'created_at' => date('Y-m-d H:i:s'),
            'created_by' => $this->user_id,
        ];
            
        $subjects = $this->subjects_model->add($data);
        if ($subjects){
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
    
    public function edit(){
        
        $this->is_valid_request(['POST']);
        
        $id = $this->request->getPost('id');
            
        $data = [
            'title'      => $this->request->getPost('title'),
            'course_id'     => $this->request->getPost('course_id'),
            'session_amount'     => $this->request->getPost('session_amount'),
            'updated_at' => date('Y-m-d H:i:s'),
            'updated_by' => $this->user_id,
        ];
            
        $response = $this->subjects_model->edit($data, ['id' => $id]);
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
    
    public function delete(){
        $this->is_valid_request(['POST']);
        $id = $this->request->getPost('id');
        if($id > 0){
            if($this->subjects_model->remove(['id' => $id])){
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
