<?php
namespace App\Controllers\Api;
 
use App\Models\Lead_source_model;

class Lead_source extends Api
{
    private $lead_source_model;
    public function __construct(){ 
        $this->lead_source_model = new Lead_source_model();
    }

    public function index(){
        $this->is_valid_request(['GET']);
        $where = [];
        $select = ['id', 'title'];
        
        $lead_sources = $this->lead_source_model->get($where, $select)->getResultArray();
        $this->response_data = [
            'status' => true,
            'message' => 'Success',
            'data' => [
                    'lead_sources' => $lead_sources ?? [],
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
            
        $lead_source = $this->lead_source_model->add($data);
        if ($lead_source){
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
            
        $response = $this->lead_source_model->edit($data, ['id' => $id]);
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
            if($this->lead_source_model->remove(['id' => $id])){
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
