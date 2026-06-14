<?php
namespace App\Controllers\Api;
use App\Controllers\Api\Lead;

use App\Models\Lead_status_model;
use App\Models\Lead_source_model;
use App\Models\Leads_model;
use App\Models\Country_model;
use App\Models\University_model;
use App\Models\Lead_activity_model;
use App\Models\Users_model;

class Reports extends Api
{
    private $users_model;
    private $lead_status_model;
    private $lead_source_model;
    private $leads_model;
    private $country_model;
    private $lead_activity_model;
    private $university_model;
    public function __construct()
    {
        parent::__construct(); 
        $this->lead_status_model = new Lead_status_model();
        $this->lead_source_model = new Lead_source_model();
        $this->leads_model = new Leads_model();
        $this->country_model = new Country_model();
        $this->university_model = new University_model();
        $this->lead_activity_model = new Lead_activity_model();
        $this->users_model = new Users_model();
    }

    public function lead_report(){
        $this->is_valid_request(['GET']);
        
        // Calculate the date 7 days ago
        $sevenDaysAgo = strtotime(date('Y-m-d')) - (7 * 24 * 60 * 60); // Subtract 7 days in seconds

        $from_date = date('Y-m-d', $sevenDaysAgo);
        $to_date = date('Y-m-d');
        
        $filter_where = []; // Initialize the $filter_where array

        if (!empty($this->request->getGet('from_date'))) {
            $filter_where['date(created_at) >='] = $this->request->getGet('from_date');
        } else {
            $filter_where['date(created_at) >='] = $from_date;
        }
        
        if (!empty($this->request->getGet('to_date'))) {
            $filter_where['date(created_at) <='] = $this->request->getGet('to_date');
        } else {
            $filter_where['date(created_at) <='] = $to_date;
        }

            
        if($this->request->getGet('lead_status') > 0){
            $filter_where['lead_status_id'] = $this->request->getGet('lead_status');
        }
        
        if($this->request->getGet('lead_source') > 0){
            $filter_where['lead_source_id'] = $this->request->getGet('lead_source');
        } 
        
        if($this->request->getGet('country_id') > 0){
            $filter_where['country_id'] = $this->request->getGet('country_id');
        } 
        
        if($this->request->getGet('university_id') > 0){
            $filter_where['university_id'] = $this->request->getGet('university_id');
        } 
        
         if($this->request->getGet('telecaller_id') > 0){
                $filter_where['telecaller_id'] = $this->request->getGet('telecaller_id');
            } 
        
        $leads = $this->leads_model->get($filter_where,null,['id','desc'])->getResultArray();
        // log_last_query();

        $lead_source = $this->lead_source_model->get()->getResultArray();
        $lead_status = $this->lead_status_model->get()->getResultArray();
        $country = $this->country_model->get()->getResultArray();
        $university = $this->university_model->get()->getResultArray();
        $tell_caller = $this->users_model->get(['role_id'=> 6])->getResultArray();

        $leadStatuses = [];
        foreach ($lead_status as $status) {
            $leadStatuses[$status['id']] = [
                'status_name' => $status['title'],
                'count' => 0 
            ]; 
        }
        
        foreach ($leads as $lead) {
            $statusId = $lead['lead_status_id'];
            if (array_key_exists($statusId, $leadStatuses)) {
                $leadStatuses[$statusId]['count']++;
            }
        }
        
        $this->response_data = [
            'status' => true,
            'message' => 'Success',
            'data' => [
                'status_count' => $leadStatuses,
                'total_count' => count($leads),
                'leads' => $leads,
                'lead_source' => $lead_source,
                'lead_status' => $lead_status,
                'country' => $country,
                'university' => $university,
                'tell_caller' => $tell_caller,
            ]
        ];
        return $this->set_response();
    }

    public function index(){
        $this->is_valid_request(['GET']);
        
        // Calculate the date 7 days ago
        $sevenDaysAgo = strtotime(date('Y-m-d')) - (7 * 24 * 60 * 60); // Subtract 7 days in seconds

        $from_date = date('Y-m-d', $sevenDaysAgo);
        $to_date = date('Y-m-d');
        
        $filter_where = []; // Initialize the $filter_where array

        if (!empty($this->request->getGet('from_date'))) {
            $filter_where['date(created_at) >='] = $this->request->getGet('from_date');
        } else {
            $filter_where['date(created_at) >='] = $from_date;
        }
        
        if (!empty($this->request->getGet('to_date'))) {
            $filter_where['date(created_at) <='] = $this->request->getGet('to_date');
        } else {
            $filter_where['date(created_at) <='] = $to_date;
        }

        if($this->request->getGet('lead_source') > 0){
            $filter_where['lead_source_id'] = $this->request->getGet('lead_source');
        } 
        
        if($this->request->getGet('telecaller_id') > 0){
                $filter_where['telecaller_id'] = $this->request->getGet('telecaller_id');
            } 
        
        // if($this->request->getGet('country_id') > 0){
        //     $filter_where['country_id'] = $this->request->getGet('country_id');
        // } 
        
        // if($this->request->getGet('university_id') > 0){
        //     $filter_where['university_id'] = $this->request->getGet('university_id');
        // } 
        
        $leads = $this->leads_model->get($filter_where,null,['id','desc'])->getResultArray();
        // log_last_query();
   
    
        
        $country = $this->country_model->get()->getResultArray();
        $lead_source = $this->lead_source_model->get()->getResultArray();
        $lead_status = $this->lead_status_model->get()->getResultArray();
        $university = $this->university_model->get()->getResultArray();
        $tell_caller = $this->users_model->get(['role_id'=> 6])->getResultArray();
        
        $leadStatuses = [];
        foreach ($lead_status as $status) {
            $leadStatuses[$status['id']] = [
                'status_name' => $status['title'],
                'count' => 0 
            ]; 
        }
        
        foreach ($leads as $lead) {
            $statusId = $lead['lead_status_id'];
            if (array_key_exists($statusId, $leadStatuses)) {
                $leadStatuses[$statusId]['count']++;
            }
        }
        
        $this->response_data = [
            'status' => true,
            'message' => 'Success',
            'data' => [
                'status_count' => $leadStatuses,
                'total_count' => count($leads),
                'leads' => $leads,
                'lead_source' => $lead_source,
                'lead_status' => $lead_status,
                'country' => $country,
                'university' => $university,
                'tell_caller' => $tell_caller,
            ]
        ];
        return $this->set_response();
    }
    
}
