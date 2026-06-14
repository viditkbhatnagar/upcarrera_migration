<?php
namespace App\Controllers\Api;
 
use App\Models\Course_model;

class Course extends Api
{
    private $course_model;
    public function __construct(){ 
        $this->course_model = new Course_model();
    }

    public function index(){
        $this->is_valid_request(['GET']);
        $where = [];
        $select = ['id', 'title'];
        
        $courses = $this->course_model->get($where, $select)->getResultArray();
        $this->response_data = [
            'status' => true,
            'message' => 'Success',
            'data' => [
                    'courses' => $courses ?? [],
                ]
        ];
        return $this->set_response();
    }
    
    public function add(){
        $this->is_valid_request(['POST']);
        
        $data = [
            'title'      => $this->request->getPost('title'),
            'created_at' => date('Y-m-d H:i:s'),
            'created_by' => $this->user_id,
        ];
            
        $courses = $this->course_model->add($data);
        if ($courses){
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
            'updated_at' => date('Y-m-d H:i:s'),
            'updated_by' => $this->user_id,
        ];
            
        $response = $this->course_model->edit($data, ['id' => $id]);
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
            if($this->course_model->remove(['id' => $id])){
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
