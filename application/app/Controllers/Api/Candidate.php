<?php
//File: app/Controllers/Api/Team.php

namespace App\Controllers\Api;

use App\Controllers\Api\Lead;
 
use App\Models\Leads_model;
use App\Models\Candidate_status_model;
use App\Models\Candidate_activity_model;
use App\Models\Lead_source_model;
use App\Models\Country_model;
use App\Models\Users_model;
use App\Models\Teams_model;
use App\Models\University_model;

class Candidate extends Api
{
    private $users_model;
    public function __construct(){ 
        $this->leads_model = new Leads_model();
        $this->users_model = new Users_model();
        $this->lead_source_model = new Lead_source_model();
        $this->candidate_status_model = new Candidate_status_model();
        $this->candidate_activity_model = new Candidate_activity_model();
        $this->country_model = new Country_model();
        $this->teams_model = new Teams_model();
        $this->university_model = new University_model();
    }

    
    public function index(){
        $logger = service('logger');
        $this->is_valid_request(['GET']);

        $country = $this->country_model->get(NULL,['id','title'])->getResultArray();
        $country_name = array_column($country, 'title', 'id');
        
        $university = $this->university_model->get(NULL,['id','title'])->getResultArray();
        $university_name = array_column($university, 'title', 'id');
        
        $team = $this->teams_model->get(NULL,['id','title','team_lead_id'])->getResultArray();
        $team_name = array_column($team,'title','id');
         
        $candidate_status = $this->candidate_status_model->get(NULL,['id','title'])->getResultArray();
        $candidate_status_name = array_column($candidate_status,'title','id');
        
        $lead_source = $this->lead_source_model->get(NULL,['id','title'])->getResultArray();
        $lead_source_name = array_column($lead_source,'title','id');
        
        $filter_where = [];
        $limit =NULL;
        
        // if($this->role_id == 6){
        //     if($this->request->getGet('member_id')!=NULL){
        //         $filter_where['telecaller_id'] = $this->request->getGet('member_id');
        //     }else{
        //         $filter_where['telecaller_id'] = $this->user_id;
        //     }
        // }
        
        $current_role = $this->users_model->get(['id' => $this->user_id])->getRow()->current_role;;
        if($this->role_id == 6 && $current_role=="academic_counsellor"){
            $filter_where['telecaller_id'] = $this->user_id;
        }
        
        if($this->role_id == 1 && $this->request->getGet('member_id')>1){
            $filter_where['telecaller_id'] = $this->request->getGet('member_id');
        }
        
        if($current_role == "team_lead" && $this->request->getGet('member_id')!= $this->user_id){
            $filter_where['telecaller_id'] = $this->request->getGet('member_id');
        }
        
         
        if($this->request->getGet('from_date')!=NULL){
            $filter_where['DATE(created_at) >='] = date('Y-m-d', strtotime($this->request->getGet('from_date')));
        }else{
             $limit =50;  
        }
        
        if ($this->request->getGet('to_date')!=NULL){
            $filter_where['DATE(created_at) <='] = date('Y-m-d', strtotime($this->request->getGet('to_date')));
        }else{
             $limit =50;  
        }
        
        if($this->request->getGet('status_id')!=NULL){
            $filter_where['candidate_status_id'] = $this->request->getGet('status_id');
        }
        
        if($this->request->getGet('source_id')!=NULL){
            $filter_where['lead_source_id'] = $this->request->getGet('source_id');
        } 
        
        if($this->request->getGet('country_id')!=NULL){
            $filter_where['country_id'] = $this->request->getGet('country_id');
        } 
        
        if($this->request->getGet('university_id')!=NULL){
            $filter_where['university_id'] = $this->request->getGet('university_id');
        } 
        
        $filter_where['is_converted'] = 1;
        $filter_where['lead_status_id'] = 4;
        
        $candidate_array = $this->leads_model->get($filter_where,null,['id','desc'],$limit)->getResultArray();
        $logger->error('Database Error: ' . db_connect()->getLastQuery() . ' | productive User Apps: ' . print_r($candidate_array, true));
        
        $candidates = [];
        foreach($candidate_array as $candidate){
            $items = [];
            $items['id'] = $candidate['id'];
            $items['title'] = $candidate['title'];
            $items['gender'] = $candidate['gender'];
            $items['age'] = $candidate['age'];
            $items['code'] = $candidate['code'];
            $items['phone'] = $candidate['phone'];
            $items['whatsapp'] = $candidate['whatsapp'];
            $items['email'] = $candidate['email'];
            $items['qualification'] = $candidate['qualification'];
            $items['country_id'] = $candidate['country_id'];
            // $items['country'] = $country_name[$candidate['country_id']] !=NULL ? $country_name[$candidate['country_id']] : '';
            $items['country'] = '';
            $items['university_id'] = $candidate['university_id'];
            // $items['university'] = $university_name[$candidate['university_id']] !=NULL ? $university_name[$candidate['university_id']] : '';
            $items['university'] = '';
            $items['interest_status'] = $candidate['interest_status'];
            $items['candidate_status_id'] = $candidate['candidate_status_id'];
            // $items['candidate_status'] = $candidate_status_name[$candidate['candidate_status_id']] !=NULL ? $lead_status_name[$candidate['candidate_status_id']] : '';
            $items['candidate_status'] = '';
            $items['remarks'] = $candidate['remarks'];
            $items['followup_date'] = $candidate['followup_date'];
            $items['lead_source_id'] = $candidate['lead_source_id'];
            // $items['lead_source'] = $lead_source_name[$candidate['lead_source_id']] !=NULL ? $lead_source_name[$candidate['lead_source_id']] : '';
            $items['lead_source'] = '';
            $items['address'] = $candidate['address'];
            $items['telecaller_id'] = $candidate['telecaller_id'];
            // $items['telecaller'] = $telecaller_name[$candidate['telecaller_id']] !=NULL ? $telecaller_name[$candidate['telecaller_id']] : '';
            $items['telecaller'] = '';
            $items['place'] = $candidate['place'];
            $items['created_at'] = $candidate['created_at'];
            $items['updated_at'] = $candidate['updated_at'];
            $candidates[] = $items;
        }
        
        $this->response_data = [
            'status' => true,
            'message' => 'Success',
            'data' => [
                    'candidates' => $candidates,
                    'country' => $country,
                    'university' => $university,
                    'team' => $team,
                    'candidate_status' => $candidate_status,
                    'lead_source' => $lead_source,
                ]
        ];
        return $this->set_response();
    }
    
    
    public function add(){
        $this->is_valid_request(['POST']);
            
        $data = [
            'title' => $this->request->getPost('title'),
            'gender' => $this->request->getPost('gender') ? 'male' : 'female', 
            'age' => $this->request->getPost('age'), 
            'code' => $this->request->getPost('code'),
            'phone' => $this->request->getPost('phone'), 
            'whatsapp' => $this->request->getPost('whatsapp'),
            'email' => $this->request->getPost('email'), 
            'qualification' => $this->request->getPost('qualification'), 
            'country_id' => $this->request->getPost('country_id'),
            'university_id' => $this->request->getPost('university_id'),
            'interest_status' => $this->request->getPost('interest_status'), 
            'lead_status_id' => $this->request->getPost('lead_status_id'),
            'is_converted' => 1,
            'remarks' => $this->request->getPost('remarks'),
            'followup_date' => $this->request->getPost('followup_date'),
            'lead_source_id' => $this->request->getPost('lead_source_id'), 
            'address' => $this->request->getPost('address'),
            'telecaller_id' => $this->request->getPost('telecaller_id'), 
            'place' => $this->request->getPost('place'), 
            'created_by' => $this->user_id,
            'updated_by' => $this->user_id,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];
        $Leads_id = $this->leads_model->add($data);
        
        if($Leads_id>0){ 
            $this->response_data = [
                'status' => true,
                'message' => 'Success',
                'data' => [
                        'lead_id' => $Leads_id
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
    
    public function update(){
        $this->is_valid_request(['POST']);
        $id = $this->request->getPost('candidate_id');
        $status_edit = $this->request->getPost('status_edit');
        
        if($status_edit == 1){
            $data = [
                'candidate_status_id' => $this->request->getPost('candidate_status_id'),
                'candidate_id' => $this->request->getPost('candidate_id'), 
                'remarks' => $this->request->getPost('remarks'), 
                'created_by' => $this->user_id,
                'created_at' => date('Y-m-d H:i:s'),
            ];
            $candidate_activity_id = $this->candidate_activity_model->add($data);
            
            $lead_data = [
                'candidate_status_id' => $this->request->getPost('candidate_status_id'), 
                'remarks' => $this->request->getPost('remarks'),
                'followup_date' => $this->request->getPost('followup_date'),
                'updated_by' => $this->user_id,
                'updated_at' => date('Y-m-d H:i:s'),
            ];
            $response = $this->leads_model->edit($lead_data, ['id' => $id]);
            
        }else {
            $data = [
                'title' => $this->request->getPost('title'),
                'gender' => $this->request->getPost('gender') ? 'male' : 'female', 
                'age' => $this->request->getPost('age'), 
                'code' => $this->request->getPost('code'),
                'phone' => $this->request->getPost('phone'), 
                'whatsapp' => $this->request->getPost('whatsapp'), 
                'email' => $this->request->getPost('email'), 
                'qualification' => $this->request->getPost('qualification'), 
                'country_id' => $this->request->getPost('country_id'),
                'university_id' => $this->request->getPost('university_id'),
                'interest_status' => $this->request->getPost('interest_status'), 
                'candidate_status_id' => $this->request->getPost('candidate_status_id'), 
                'remarks' => $this->request->getPost('remarks'),
                'followup_date' => $this->request->getPost('followup_date'),
                'lead_source_id' => $this->request->getPost('lead_source_id'), 
                'address' => $this->request->getPost('address'), 
                'telecaller_id' => $this->request->getPost('telecaller_id'), 
                'place' => $this->request->getPost('place'), 
                'updated_by' => $this->user_id,
                'updated_at' => date('Y-m-d H:i:s'),
            ];
            $response = $this->leads_model->edit($data, ['id' => $id]);
        }
        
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
        $this->is_valid_request(['GET']);
        $id = $this->request->getGet('candidate_id');
        if($id > 0){
            if($this->leads_model->remove(['id' => $id])){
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
    
    public function history(){
        $this->is_valid_request(['GET']);
        $id = $this->request->getGet('candidate_id');
        
        $lead_data = $this->candidate_activity_model->get_join(
            [
                ['candidate_status', 'candidate_status.id = candidate_activity.candidate_status_id'],
            ],
            ['lead_activity.lead_id' => $id],
            [
                'lead_activity.*', 'lead_status.title as lead_status'
            ]
            
        )->getResultArray();
        
        $this->response_data = [
            'status' => true,
            'message' => 'Success',
            'data' => [
                    'history' => $lead_data
                ]
        ];
        return $this->set_response();
    }
    
    
    public function candidate_status(){
        $this->is_valid_request(['GET']);
        
        $this->response_data = [
            'status' => true,
            'message' => 'Success',
            'data' => [
                    'candidate_status' => $this->candidate_status_model->get(NULL,['id','title'])->getResultArray(),
                ]
        ];
        return $this->set_response();
    }



}
