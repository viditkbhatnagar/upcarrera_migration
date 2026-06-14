<?php
namespace App\Controllers\Api;
 
use App\Models\Lead_status_model;

class Lead_status extends Api
{
    private $lead_status_model;
    public function __construct(){ 
        $this->lead_status_model = new Lead_status_model();
    }

    public function index(){
        $this->is_valid_request(['GET']);
        $where = [];
        $select = ['id', 'title'];
        
        $lead_status = $this->lead_status_model->get($where, $select)->getResultArray();
        
        foreach($lead_status as $key => $status){
            $lead_status[$key]['edit'] = ($status['id'] == 1 || $status['id'] == 4) ? 0 : 1;
            $lead_status[$key]['delete'] = 0;
        }
        
        $this->response_data = [
            'status' => true,
            'message' => 'Success',
            'data' => [
                    'lead_status' => $lead_status ?? [],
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
            
        $lead_status = $this->lead_status_model->add($data);
        if ($lead_status){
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
            
        $response = $this->lead_status_model->edit($data, ['id' => $id]);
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
            if($this->lead_status_model->remove(['id' => $id])){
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
