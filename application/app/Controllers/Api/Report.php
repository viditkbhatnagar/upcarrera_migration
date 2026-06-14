<?php
//File: app/Controllers/Api/Home.php

namespace App\Controllers\Api;

use App\Controllers\Api\Api;

use App\Models\Users_model;
use App\Models\User_role_model;
use App\Models\Leads_model;
use App\Models\Lead_status_model;
use App\Models\Lead_source_model;
use App\Models\Teams_model;
use App\Models\Call_log_model;

class Report extends Api
{
    private $users_model;
    public function __construct(){ 
        $this->users_model = new Users_model();
        $this->leads_model = new Leads_model();
        $this->lead_status_model = new Lead_status_model();
        $this->lead_source_model = new Lead_source_model();
        $this->teams_model = new Teams_model();
        $this->call_log_model = new Call_log_model();
    }
    public function index()
    {
        $this->is_valid_request(['GET']);
        $from_date = $this->request->getGet('from_date');
        $to_date = $this->request->getGet('to_date');
        $status = $this->request->getGet('status');
        $team = $this->request->getGet('team');
        $source = $this->request->getGet('source');
        
        $current_role = $this->users_model->get(['id' => $this->user_id])->getRow()->current_role;
        
        if($this->role_id == 6 && $current_role=="academic_counsellor"){
            $lead_overview = $this->leads_model->telecaller_status_with_count($this->user_id);
        }else{
            $lead_overview = $this->leads_model->status_with_count();
        }
        
        $accounts['total_revenue'] = 1500; 
        $accounts['pending_amount'] = 1200;
        
        $filter_where = [];

        if($this->role_id == 6){
            if($this->request->getGet('member_id')>0){
                $filter_where['telecaller_id'] = $this->request->getGet('member_id');
            }else{
                $filter_where['telecaller_id'] = $this->user_id;
            }
        }
        
        if($this->request->getGet('from_date')!=NULL){
            $filter_where['DATE(date) >='] = date('Y-m-d', strtotime($this->request->getGet('from_date')));
        }
        
        if ($this->request->getGet('to_date')!=NULL){
            $filter_where['DATE(date) <='] = date('Y-m-d', strtotime($this->request->getGet('to_date')));
        }

        if($this->request->getGet('telecaller') > 0){
            $filter_where['telecaller_id'] = $this->request->getGet('telecaller');
        } 
        
        $incoming_filter_where = $filter_where;
        $incoming_filter_where['type'] = 1;
        $total_incoming = $this->call_log_model->get($incoming_filter_where)->getNumRows();
        
        $ougoing_filter_where = $filter_where;
        $ougoing_filter_where['type'] = 2;
        $total_outgoing = $this->call_log_model->get($ougoing_filter_where)->getNumRows();
        
        $missed_filter_where = $filter_where;
        $missed_filter_where['type'] = 3;
        $total_missed  = $this->call_log_model->get($missed_filter_where)->getNumRows();

        $declined_filter_where = $filter_where;
        $declined_filter_where['type'] = 0;
        $total_declined = $this->call_log_model->get($declined_filter_where)->getNumRows();
        
        $contacts = $this->call_log_model->get($filter_where,NULL,NULL,NULL,['lead_phone'])->getNumRows();
        
        $call_overview = [
                'Incoming' => $total_incoming,
                'Outgoing' => $total_outgoing,
                'Missed'   => $total_missed,
                'contacts' => $contacts,
                'Declined' => $total_declined
            ];
            
        $lead_sourses = $this->lead_source_model->lead_source_with_count();
        $lead_makers = $this->leads_model->lead_makers();
        $emigration_countries = $this->leads_model->emigration_countries();
        
        $this->response_data = [
            'status' => true,
            'message' => 'Success',
            'data' => [
                'teams' => $this->teams_model->get(NULL,['id','title','team_lead_id','status'])->getResultArray(),
                'sources' => $this->lead_source_model->get(NULL,['id','title'])->getResultArray(),
                'statuses' => $this->lead_status_model->get(NULL,['id','title'])->getResultArray(),
                'lead_overview' => $lead_overview,
                'call_overview' => $call_overview,
                'accounts' => $accounts,
                'lead_sources' => $lead_sourses,
                'lead_makers' => $lead_makers,
                'emigration_countries' => $emigration_countries
            ]
        ];
        return $this->set_response();
    }

}
