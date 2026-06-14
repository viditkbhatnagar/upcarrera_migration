<?php
namespace App\Controllers\Api;
 
use App\Models\Country_model;

class Country extends Api
{
    private $country_model;
    public function __construct(){ 
        $this->country_model = new Country_model();
    }

    public function index(){
        $this->is_valid_request(['GET']);
        $where = [];
        $select = ['id', 'title', 'short_description'];
        
        $countries = $this->country_model->get($where, $select)->getResultArray();
        $this->response_data = [
            'status' => true,
            'message' => 'Success',
            'data' => [
                    'countries' => $countries ?? [],
                ]
        ];
        return $this->set_response();
    }
    
    public function add(){
        $this->is_valid_request(['POST']);
        
        $data = [
            'title'      => $this->request->getPost('title'),
            'short_description'      => $this->request->getPost('short_description'),
            'created_at' => date('Y-m-d H:i:s'),
            'created_by' => $this->user_id,
        ];
            
        $countries = $this->country_model->add($data);
        if ($countries){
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
            'short_description'      => $this->request->getPost('short_description'),
            'updated_at' => date('Y-m-d H:i:s'),
            'updated_by' => $this->user_id,
        ];
            
        $response = $this->country_model->edit($data, ['id' => $id]);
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
            if($this->country_model->remove(['id' => $id])){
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
