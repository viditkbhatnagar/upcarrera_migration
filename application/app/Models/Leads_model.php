<?php namespace App\Models;

use CodeIgniter\Model;
use App\Models\Users_model;
use App\Models\Enrol_model;
use App\Models\Invoice_model;

class Leads_model extends Base_model
{
    protected $table         = 'leads';      // Database table name
    protected $primaryKey    = 'id';         // Primary key of the table
    protected $returnType    = 'App\Entities\Leads';  // Entity class name
    protected $useTimestamps = true;         // Auto handle timestamps
    protected $allowedFields = ['title','gender','age','phone','whatsapp','email','qualification','country_id','interest_status','lead_status_id','lead_source_id','address','telecaller_id','place','created_by','updated_by'];  // Fields that can be manipulated

    // Optional: Define validation rules
    protected $validationRules    = [
        'title' => 'required|min_length[2]',
        'email'    => 'required|valid_email|is_unique[users.email]',
    ];

    protected $validationMessages = [
        'email' => [
            'is_unique' => 'This email address is already registered. Please use a different email.'
        ],
        'phone' => [
            'is_unique' => 'This phone number is already registered. Please use a different phone number.'
        ]
    ];
    
    public function convert_lead_to_student($lead_id, $name, $code, $phone, $email, $course_id, $subjects, $user_id,$university_id,$semesters) {
        $this->users_model = new Users_model();
        $this->enrol_model = new Enrol_model();
        $this->invoice_model = new Invoice_model();
        
        $lead = $this->get(['id' => $lead_id])->getRowArray();
        
        $student_id = $this->create_student($lead, $name, $code, $phone, $email, $user_id,$university_id);
        if ($student_id) {
            $this->mark_lead_as_converted($lead_id, $user_id);
            // if(!empty($subjects)){
                // foreach ($subjects as $subject) {
                    // $this->enrol_student($student_id, $subject['teacher_id'], $course_id, $subject['id'], $subject['session'], $user_id);
                    $this->enrol_student($student_id, $course_id, $user_id,$university_id);
                    $this->invoice_model->generate_invoice($student_id,$course_id,$user_id,$university_id,$semesters);
                // }
            // }
            
            return true;
        }
        
        return false;
    }

    
    private function create_student($lead, $name, $code, $phone, $email, $user_id,$university_id) {
        $user_data = [
            'name' => $name,
            'code' => $code,
            'lead_id' => $lead['id'],
            'phone' => $phone,
            'email' => $email,
            'telecaller_id' => $lead['telecaller_id'],
            'university_id' => $university_id,
            'syllabus' => $lead['syllabus'],
            'class' => $lead['class'],
            'role_id' => 4,
            'password' => password_hash($phone, PASSWORD_DEFAULT),
            'created_at' => date('Y-m-d H:i:s'),
            'created_by' => $user_id,
            'updated_at' => date('Y-m-d H:i:s'),
            'updated_by' => $user_id,
        ];
        return $this->users_model->add($user_data);
    }
    
    private function mark_lead_as_converted($lead_id, $user_id) {
        $lead_data = [
            'is_converted' => 1,
            'coverted_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
            'updated_by' => $user_id,
        ];
        $this->edit($lead_data, ['id' => $lead_id]);
    }
    
    // private function enrol_student($student_id, $teacher_id, $course_id, $subject_id, $sessions, $user_id) {
    //     $enrol_data = [
    //         'student_id' => $student_id,
    //         'teacher_id' => $teacher_id,
    //         'course_id' => $course_id,
    //         'subject_id' => $subject_id,
    //         'sessions' => $sessions,
    //         'created_at' => date('Y-m-d H:i:s'),
    //         'created_by' => $user_id,
    //         'updated_at' => date('Y-m-d H:i:s'),
    //         'updated_by' => $user_id,
    //     ];
    //     $this->enrol_model->add($enrol_data);
    // }
    private function enrol_student($student_id,$course_id, $user_id,$university_id) {
        $enrol_data = [
            'student_id' => $student_id,
            'course_id' => $course_id,
            'university_id' => $university_id,
            'created_at' => date('Y-m-d H:i:s'),
            'created_by' => $user_id,
            'updated_at' => date('Y-m-d H:i:s'),
            'updated_by' => $user_id,
        ];
        $this->enrol_model->add($enrol_data);
    }
    
    public function status_with_count(){ 
        $this->lead_status_model = new Lead_status_model();
        $leads = $this->get(['is_converted' => 0])->getResultArray();
        $lead_status = $this->lead_status_model->get()->getResultArray();
        
        $leadStatuses = [];
        foreach ($lead_status as $status) {
            $leadStatuses[$status['id']] = [
                'id' => $status['id'],
                'title' => $status['title'],
                'count' => 0 
            ];
        }
        
        foreach($leads as $lead) {
            $statusId = $lead['lead_status_id'];
            if (array_key_exists($statusId, $leadStatuses)) {
                $leadStatuses[$statusId]['count']++;
            }
        }
        
        return array_values($leadStatuses);
    }
    
    public function telecaller_status_with_count($telecaller_id){ 
        $this->lead_status_model = new Lead_status_model();
        $leads = $this->get(['telecaller_id' => $telecaller_id, 'is_converted' => 0])->getResultArray();
        $lead_status = $this->lead_status_model->get()->getResultArray();
        
        $leadStatuses = [];
        foreach ($lead_status as $status) {
            $leadStatuses[$status['id']] = [
                'id' => $status['id'],
                'title' => $status['title'],
                'count' => 0 
            ];
        }
        
        foreach($leads as $lead) {
            $statusId = $lead['lead_status_id'];
            if (array_key_exists($statusId, $leadStatuses)) {
                $leadStatuses[$statusId]['count']++;
            }
        }
        
        return array_values($leadStatuses);
    }
    
    public function lead_makers(){ 
        $this->users_model = new Users_model();
        $leads = $this->get()->getResultArray();
        $telecallers = $this->users_model->get(['role_id' => 6])->getResultArray();
        
        $leadsByStaff = [];
        foreach ($telecallers as $telecaller) {
            $leadsByStaff[$telecaller['id']] = [
                'id' => $telecaller['id'],
                'profile_picture' => $telecaller['profile_picture'] ?? '',
                'name' => $telecaller['name'],
                'phone' => $telecaller['phone'],
                'count' => 0 
            ];
        }
        
        foreach($leads as $lead) {
            $telecallerId = $lead['telecaller_id'];
            if (array_key_exists($telecallerId, $leadsByStaff)) {
                $leadsByStaff[$telecallerId]['count']++;
            }
        }

        $data = array_values($leadsByStaff);
        
        // Filter out entries with count <= 0
        $dataFiltered = array_filter($data, function($value) {
            return $value['count'] > 0;
        });
        
        // Sort the filtered array based on the 'count' field in descending order
        usort($dataFiltered, function($a, $b) {
            return $b['count'] <=> $a['count'];
        });
        
        // Select the first 5 elements
        $topFive = array_slice($dataFiltered, 0, 5);
        
        return $topFive;
    }
    
    public function emigration_countries(){ 
        $this->country_model = new Country_model();
        $leads = $this->get()->getResultArray();
        $countries = $this->country_model->get()->getResultArray();
        
        $leadCountries = [];
        foreach($countries as $country) {
            $leadCountries[$country['id']] = [
                'id' => $country['id'],
                'title' => $country['title'],
                'count' => 0 
            ];
        }
        
        foreach($leads as $lead) {
            $countryId = $lead['country_id'];
            if (array_key_exists($countryId, $leadCountries)) {
                $leadCountries[$countryId]['count']++;
            }
        }
        
        $data = array_values($leadCountries);
        
        // Filter out entries with count <= 0
        $dataFiltered = array_filter($data, function($value) {
            return $value['count'] > 0;
        });
        
        // Sort the filtered array based on the 'count' field in descending order
        usort($dataFiltered, function($a, $b) {
            return $b['count'] <=> $a['count'];
        });
        
        // Select the first 5 elements
        $topFive = array_slice($dataFiltered, 0, 5);
         
        return $topFive;
    }
   
    public function get_lead_by_phone($phone){
        $query = $this->db->table('leads')
            ->where('CONCAT(code, phone)', $phone)
            ->get();
        return $query->getRowArray();
    }
     
}
