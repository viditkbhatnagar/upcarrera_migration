<?php
namespace App\Controllers\App;
use App\Models\Leads_model;
use App\Models\Users_model;
use App\Models\Lead_status_model;
use App\Models\Lead_source_model;
use App\Models\Lead_activity_model;
use App\Models\Country_model;
use App\Models\Student_activity_model;
use App\Models\Course_model;
use App\Models\Subjects_model;
use App\Models\Teachers_subjects_model;
use App\Models\Enrol_model;
use App\Models\Lead_upload_model;
use App\Models\University_model;
use App\Models\Semester_model;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class Leads extends AppBaseController
{
    private $users_model;
    private $leads_model;
    private $lead_status_model;
    private $lead_source_model;
    private $lead_activity_model;
    private $country_model;
    private $student_activity_model;
    private $course_model;
    private $subjects_model;
    private $lead_upload_model;
    private $teachers_subjects_model;
    private $enrol_model;
    public function __construct()
    {
        parent::__construct();
        $this->users_model = new Users_model();
        $this->leads_model = new Leads_model();
        $this->lead_status_model = new Lead_status_model();
        $this->lead_source_model = new Lead_source_model();
        $this->lead_activity_model = new Lead_activity_model();
        $this->country_model = new Country_model();
        $this->student_activity_model = new Student_activity_model();
        $this->course_model = new Course_model();
        $this->subjects_model = new Subjects_model();
        $this->lead_upload_model = new Lead_upload_model();
        $this->teachers_subjects_model = new Teachers_subjects_model();
        $this->enrol_model = new Enrol_model();
        $this->university_model = new University_model();
        $this->semester_model = new Semester_model();
        
    }

    public function index(){
        $this->data['lead_status'] = $this->lead_status_model->get()->getResultArray();
        $this->data['lead_source'] = $this->lead_source_model->get()->getResultArray();
        $this->data['countrys'] = $this->country_model->get()->getResultArray();
        $this->data['course_list'] = $this->course_model->get()->getResultArray();

        $this->data['telecallers'] = $this->users_model->get(['role_id'=> 2])->getResultArray();
        
        if (!empty($this->request->getGet('from_date')) && !empty($this->request->getGet('to_date'))) {
            $filter_where = [
                'created_at >=' => $this->request->getGet('from_date') . ' 00:00:00',
                'created_at <=' => $this->request->getGet('to_date') . ' 23:59:59'
            ];
        } else {
            $filter_where = [];
        }
        
        if ($this->request->getGet('lead_status') > 0) {
            $filter_where['lead_status_id'] = $this->request->getGet('lead_status');
        }
        
        if ($this->request->getGet('lead_source') > 0) {
            $filter_where['lead_source_id'] = $this->request->getGet('lead_source');
        }
        
        if ($this->request->getGet('country_id') > 0) {
            $filter_where['country_id'] = $this->request->getGet('country_id');
        }
        
        // if ($this->request->getGet('university_id') > 0) {
        //     $filter_where['university_id'] = $this->request->getGet('university_id');
        // }
        
        if ($this->request->getGet('course_id') > 0) {
            $filter_where['course_id'] = $this->request->getGet('course_id');
        }
        if(is_admin()){
            if ($this->request->getGet('telecaller_id') > 0) {
                $filter_where['telecaller_id'] = $this->request->getGet('telecaller_id');
            }
        }else{
            $filter_where['created_by'] = get_user_id();
        }
        
        $filter_where['is_converted'] = 0;
        if(is_telecallers()){
            $filter_where['telecaller_id'] = get_user_id();
        }
        $this->data['list_items'] = $this->leads_model->get($filter_where, null, ['id', 'desc'])->getResultArray();
        
        $country = $this->country_model->get()->getResultArray();
        $this->data['country_name'] = array_column($country, 'title', 'id');
        
        $lead_source = $this->lead_source_model->get()->getResultArray();
        $this->data['lead_source_list'] = array_column($lead_source,'title','id');
        
        $lead_status = $this->lead_status_model->get()->getResultArray();
        $this->data['lead_status_list'] = array_column($lead_status,'title','id');
        
        $tell_caller = $this->users_model->get(['role_id'=> 2])->getResultArray();
        $this->data['telecaller_list'] = array_column($tell_caller,'name','id');
        
        $course = $this->course_model->get()->getResultArray();
        $this->data['course_name'] = array_column($course, 'title', 'id');
       $leadStatuses = [];
        foreach ($this->data['lead_status'] as $status) {
            $leadStatuses[$status['id']] = [
                'status_name' => $status['title'],
                'count' => 0 
            ]; 
        }
        $this->data['leads'] = $this->leads_model->get($filter_where,null,['id','desc'])->getResultArray();
        foreach ($this->data['leads'] as $lead) {
            $statusId = $lead['lead_status_id'];
            if (array_key_exists($statusId, $leadStatuses)) {
                $leadStatuses[$statusId]['count']++;
            }
        }
        
        $this->data['status_count'] = $leadStatuses;
        $this->data['total_count'] = count($this->data['leads']);

        $this->data['page_title'] = 'Leads';
        $this->data['page_name'] = 'Leads/index';
        return view('App/index', $this->data);
    }
    
    public function ajax_add(){
        if(is_telecallers() || is_teacher() || is_institutions()){
            $where['id'] = get_user_id();
        }
        $where['role_id'] = 2;
        $this->data['telecallers'] = $this->users_model->get($where)->getResultArray();
        $this->data['lead_status'] = $this->lead_status_model->get()->getResultArray();
        $this->data['lead_source'] = $this->lead_source_model->get()->getResultArray();
        $this->data['country_list'] = $this->country_model->get()->getResultArray();
        $this->data['country_code'] = get_country_code();
        $this->data['course_list'] = $this->course_model->get()->getResultArray();
        
        $this->data['universities'] = $this->university_model->get()->getResultArray();
        $this->data['institutions'] = $this->users_model->get(['role_id' => 5])->getResultArray();
        
        echo view('App/Leads/ajax_add', $this->data);
    }

    public function add(){
        
        if ($this->request->getMethod() === 'post'){
            
            $code = $this->request->getPost('code');
            $phone = $this->request->getPost('phone');
            $email = $this->request->getPost('email');
            
            $check_phone_dublication = $this->leads_model->get(['code'=>$code,'phone'=>$phone])->getNumRows();
            // $check_email_dublication = $this->leads_model->get(['email'=>$email])->getNumRows();
            $lead_status_id = $this->request->getPost('lead_status_id');
            // if($check_phone_dublication == 0 && $check_email_dublication == 0){
            if($check_phone_dublication == 0){
                // $subjects= json_encode($this->request->getPost('subject_id'));
                // print_r($subjects);die();
                
                $data = 
                    [
                        'title' => $this->request->getPost('title'),
                        'gender' => $this->request->getPost('gender') == 'male' ? 'male' : 'female', 
                        // 'age' => $this->request->getPost('age'), 
                        'code' => $code,
                        'phone' => $phone,
                        'whatsapp_code' => $this->request->getPost('whatsapp_code'),
                        'whatsapp' => $this->request->getPost('whatsapp'),
                        // 'syllabus' => $this->request->getPost('syllabus'),
                        // 'class' => $this->request->getPost('class'),
                        'email' => $email, 
                        'qualification' => $this->request->getPost('qualification'), 
                        'followup_date' => !empty($this->request->getPost('followup_date')) ? date('Y-m-d', strtotime($this->request->getPost('followup_date'))) : null,
                        'country_id' => $this->request->getPost('country_list'),
                        'remarks' => $this->request->getPost('remarks'), 
                        'interest_status' => $this->request->getPost('interest_status'), 
                        'lead_status_id' => $lead_status_id, 
                        'lead_source_id' => $this->request->getPost('lead_source_id'), 
                        'is_converted' => 0, 
                        'is_verified' => 0, 
                        'address' => $this->request->getPost('address'),
                        'telecaller_id' => $this->request->getPost('telecaller_id'), 
                        'course_id'     => $this->request->getPost('course_id'), 
                        'university_id' => $this->request->getPost('university_id'), 
                        'institution_id' => $this->request->getPost('institution_id'), 
                        'subject_id' => json_encode($this->request->getPost('subject_id')), 
                        // 'place' => $this->request->getPost('place'), 
                        'created_by' => get_user_id(),
                        'created_at' => date('Y-m-d H:i:s'),
                        'updated_by' => get_user_id(),
                        'updated_at' => date('Y-m-d H:i:s')
                    ];

                
                $Leads_id = $this->leads_model->add($data);
                if($Leads_id){
                    $lead_activity_data = [
                        'lead_status_id' => $this->request->getPost('lead_status_id'),
                        'followup_date' => !empty($this->request->getPost('followup_date')) ? date('Y-m-d', strtotime($this->request->getPost('followup_date'))) : null,
                        'lead_id' => $Leads_id, 
                        'remarks' => $this->request->getPost('remarks'), 
                        'created_by' => get_user_id(),
                        'updated_by' => get_user_id(),
                        'created_at' => date('Y-m-d H:i:s'),
                        'updated_at' => date('Y-m-d H:i:s'),
                    ];
                    $lead_activity_id = $this->lead_activity_model->add($lead_activity_data);
                } 
                
                if ($Leads_id){
                    session()->setFlashdata('message_success', "Lead Added Successfully!");
                }else{
                    session()->setFlashdata('message_danger', "Something went wrong! Try Again");
                }
                    
                }else{
                    session()->setFlashdata('message_danger', "Lead Already Exists");
                }
            }
        
        return redirect()->to(base_url('app/leads/index'));
    }
    
    public function ajax_edit($id){
        
        $this->data['telecallers'] = $this->users_model->get(['role_id'=> 2])->getResultArray();
        $this->data['lead_status'] = $this->lead_status_model->get()->getResultArray();
        $this->data['lead_source'] = $this->lead_source_model->get()->getResultArray();
        $this->data['country_list'] = $this->country_model->get()->getResultArray();
        $this->data['country_code'] = get_country_code();
        $this->data['course_list'] = $this->course_model->get()->getResultArray();
        $this->data['universities'] = $this->university_model->get()->getResultArray();
        $this->data['institutions'] = $this->users_model->get(['role_id' => 5])->getResultArray();
        
        $this->data['edit_data']    = $this->leads_model->get(['id' => $id])->getRowArray();
        $this->data['subjects']     = $this->subjects_model->get(['course_id' => $this->data['edit_data']['course_id']])->getResultArray();
        // $this->data['users_data']   = $this->users_model->get(['id' => $this->data['edit_data']['course_id']])->getResultArray();
        // echo "<pre>";print_r($this->data);die();
        echo view('App/Leads/ajax_edit', $this->data);
    }

    public function edit($id){
        
        if ($this->request->getMethod() === 'post'){
            
            $code = $this->request->getPost('code');
            $phone = $this->request->getPost('phone');
            $email = $this->request->getPost('email');
            
             $check_phone_dublication = $this->leads_model->get(['code' => $code,'phone' => $phone ,'id !=' => $id])->getNumRows();
             $check_email_dublication = $this->leads_model->get(['email' => $email,'id !=' => $id])->getNumRows();
             $lead_status_id = $this->request->getPost('lead_status_id');
            //  if($check_phone_dublication ==0 && $check_email_dublication ==0) {
             if($check_phone_dublication ==0) {
                $data = [
                    
                    'title' => $this->request->getPost('title'),
                    'gender' => $this->request->getPost('gender') == 'male' ? 'male' : 'female', 
                    // 'age' => $this->request->getPost('age'), 
                    'code' => $code,
                    'phone' => $phone,
                    'whatsapp_code' => $this->request->getPost('whatsapp_code'),
                    'whatsapp' => $this->request->getPost('whatsapp'), 
                    // 'syllabus' => $this->request->getPost('syllabus'),
                    // 'class' => $this->request->getPost('class'),
                    'email' => $email,
                    'qualification' => $this->request->getPost('qualification'), 
                    'country_id' => $this->request->getPost('country_id'),
                    // 'university_id' => $this->request->getPost('university_id'),
                    'interest_status' => $this->request->getPost('interest_status'), 
                    'lead_status_id' => $lead_status_id, 
                    'lead_source_id' => $this->request->getPost('lead_source_id'), 
                    'is_converted' => 0, 
                    'address' => $this->request->getPost('address'), 
                    'telecaller_id' => $this->request->getPost('telecaller_id'), 
                    'course_id' => $this->request->getPost('course_id'), 
                    // 'place' => $this->request->getPost('place'), 
                    'remarks' => $this->request->getPost('remarks'), 
                    'university_id' => $this->request->getPost('university_id'), 
                    'institution_id' => $this->request->getPost('institution_id'), 
                    'updated_by' => get_user_id(),
                    'updated_at' => date('Y-m-d H:i:s')
                ];
            
            $response = $this->leads_model->edit($data, ['id' => $id]);
            if ($response){
                session()->setFlashdata('message_success', "Lead Updated Successfully!");
            }else{
                session()->setFlashdata('message_danger', "Something went wrong! Try Again");
            }
        }else{
            session()->setFlashdata('message_danger', "Lead Already Exists"); 
        }
            

        }
        return redirect()->to(base_url('app/leads/index'));
    }

    public function ajax_bulk_upload(){
        $this->data['telecallers'] = $this->users_model->get(['role_id' => 2])->getResultArray();
        $this->data['lead_status'] = $this->lead_status_model->get()->getResultArray();
        $this->data['lead_source'] = $this->lead_source_model->get()->getResultArray();
        $this->data['country_list'] = $this->country_model->get()->getResultArray();
        $this->data['country_code'] = get_country_code();
        $this->data['course_list'] = $this->course_model->get()->getResultArray();

        echo view('App/Leads/ajax_bulk_upload', $this->data);
    }
    
    public function bulk_upload_add()
    {
        if ($this->request->getMethod() === 'post') {
            // if ($this->request->getPost('assign_all_team_lead') == 1) {
            //     $all_telecaller_id = $this->users_model->get(['role_id' => 6], ['id'])->getResultArray();
            // } else {
                $all_telecallers_ids = $this->request->getPost('telecaller');
                $all_telecaller_id = $this->users_model->get(['role_id' => 2, 'id' => $all_telecallers_ids], ['id'])->getResultArray();
            // }
    
            $data2 = [];
            $data2['title'] = $this->request->getPost('excel_title');
            $data2['lead_source_id'] = $this->request->getPost('lead_source_id');
            $data2['created_at'] = date('Y-m-d H:i:s');
    
            $excel_file = $this->bulk_upload_file('excel_file', 'excel_file');
    
            if (isset($excel_file['error'])) {
                session()->setFlashdata('message_danger', $excel_file['error']);
                return redirect()->to(base_url('app/leads/index'));
            }
    
            if ($excel_file) {
                $data2['file'] = $excel_file['file'];
            }
    
            $excel_file_id = $this->lead_upload_model->add($data2);
    
            $path = WRITEPATH . '/' . $excel_file['file'];
            $spreadsheet = IOFactory::load($path);
    
            // Get the first row of the spreadsheet (assuming it contains column headings)
            $firstRow = $spreadsheet->getActiveSheet()->getRowIterator()->current();
            $actualHeadings = [];
            foreach ($firstRow->getCellIterator() as $cell) {
                $actualHeadings[] = $cell->getValue();
            }
    
                // Trim the actual headings to match the number of expected headings
            $actualHeadings = array_slice($actualHeadings, 0, 5);
    
            // Define expected column headings
            $expectedHeadings = ['Student name', 'Country code', 'Phone', 'Place', 'Remarks'];
    
            // Log actual headings for debugging
            $arrayString = print_r($actualHeadings, true);
            log_message('error', $arrayString);

            // Check if actual headings match expected headings
            if (array_slice($actualHeadings, 0, 5) !== $expectedHeadings) {
                
                session()->setFlashdata('message_danger', "Invalid Excel Format. Download the template from the form and try again..!");
                return redirect()->to(base_url('app/leads/index'));
            }
    
            // Check if sheet contains data other than header
            $worksheet = $spreadsheet->getActiveSheet();
            $dataRowCount = $worksheet->getHighestRow() - 1; // Exclude header row
            if ($dataRowCount == 0) {
                session()->setFlashdata('message_danger', "No data found in the uploaded sheet. Please ensure the sheet contains data below the header row.");
                return redirect()->to(base_url('app/leads/index'));
            }
    
            $scount = 0;
            $existCount = 0;
            $telecallersCount = count($all_telecaller_id);
            $telecallerIndex = 0;
    
            foreach ($spreadsheet->getWorksheetIterator() as $worksheet) {
                $highestRow = $worksheet->getHighestRow();
                $highestColumn = $worksheet->getHighestColumn();
    
                for ($row = 2; $row <= $highestRow; $row++) {
                    $data = [];
                    $lead_source_id = $this->request->getPost('lead_source_id');
                    $course_id = $this->request->getPost('course_id');
    
                    $data['title'] = remove_excel_icon($worksheet->getCellByColumnAndRow(1, $row)->getValue());
                    $code = remove_excel_icon($worksheet->getCellByColumnAndRow(2, $row)->getValue());
                    $phone_number = remove_excel_icon($worksheet->getCellByColumnAndRow(3, $row)->getValue());
    
                    if ($phone_number == "") {
                        continue;
                    }
    
                    // $phone_number = get_phone_code($phone_number);
                    $data['phone'] = $phone_number;

                    // $data['phone'] = $phone_number;
                    $data['place'] = remove_excel_icon($worksheet->getCellByColumnAndRow(4, $row)->getValue());
                    $data['remarks'] = remove_excel_icon($worksheet->getCellByColumnAndRow(5, $row)->getValue());
                    //commenting on aug 7
                    // Check if code and phone are integers
                    if (!is_numeric($code) || !is_numeric($phone_number)) {
                        session()->setFlashdata('message_danger', "Please check row " . $row . " Code " . $code . " and Phone " . $phone_number . " must be integers. Please check your data and try again.");
                        return redirect()->to(base_url('app/leads/index'));
                    }
    
                    // Check if phone number already exists
                    // $code = $phone_number['code'];
                    $data['code'] = $code;
                    
              
                    // if (!is_numeric($phone_number)) {
                    //     session()->setFlashdata('message_danger', "Please check row " . $row . "Phone " . $phone_number['phone'] . " must be integers. Please check your data and try again.");
                    //     return redirect()->to(base_url('app/leads/index'));
                    // }
    
                    // Check if phone number already exists
                    // $code = '91';
                    // $data['code'] = $code;
                    
                    $phone = $data['phone'];
                    $existingLead = $this->leads_model->get(['phone' => $phone, 'code' => $code])->getRow();
                    $existingUser = $this->users_model->get(['phone' => $phone, 'code' => $code])->getRow();
    
                    if ($existingLead || $existingUser) {
                        // Skip this row if phone number already exists
                        $existCount++;
                        continue;
                    }
    
                    // Assign the lead to the current telecaller
                    $data['telecaller_id'] = $all_telecaller_id[$telecallerIndex]['id'];
    
                    // Increment the telecaller index in a round-robin manner
                    $telecallerIndex = ($telecallerIndex + 1) % $telecallersCount;
    
                    $data['is_converted'] = 0;
                    $data['excel_file_id'] = $excel_file_id;
                    $data['lead_source_id'] = $lead_source_id;
                    $data['course_id'] = $course_id;
                    $data['lead_status_id'] = 1;
                    $data['created_by'] = get_user_id();
                    $data['updated_by'] = get_user_id();
                    $data['created_at'] = date('Y-m-d H:i:s');
                    $data['updated_at'] = date('Y-m-d H:i:s');
                    
                    $Leads = $this->leads_model->add($data);
    
                    if ($Leads) {
                        $scount++;
                    } else {
                        session()->setFlashdata('message_danger', "Something went wrong! Try Again");
                    }
                }
            }
    
            if ($scount > 0) {
                if($existCount > 0){
                    session()->setFlashdata('message_success', $scount . " Leads Added Successfully! " .$existCount. " Leads Already Exist.");
                }else{
                    session()->setFlashdata('message_success', $scount . " Leads Added Successfully!");
                }
            }
            return redirect()->to(base_url('app/leads/index'));
        }
    }
    
    public function ajax_lead_status($id){
        $this->data['edit_data'] = $this->leads_model->get(['id' => $id])->getRowArray();
        $this->data['lead_status'] = $this->lead_status_model->get()->getResultArray();
        $this->data['lead_id'] = $id;
        
        echo view('App/Leads/ajax_lead_status', $this->data);
    }
    
    public function update_lead_status(){
        if ($this->request->getMethod() === 'post'){
            
            $lead_id = $this->request->getPost('lead_id');
            $lead_status_id = $this->request->getPost('lead_status_id');
            // log_message('error','lead_status_id'.print_r($lead_status_id,true));
            $data = [
                'lead_status_id' => $lead_status_id,
                'followup_date' => date('Y-m-d',strtotime($this->request->getPost('followup_date'))),
                'lead_id' => $lead_id, 
                'remarks' => $this->request->getPost('remarks'), 
                'created_by' => get_user_id(),
                'updated_by' => get_user_id(),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ];
            $response = $this->lead_activity_model->add($data);
            
            $lead_data = [
                'followup_date' => date('Y-m-d',strtotime($this->request->getPost('followup_date'))),
                'lead_status_id' => $lead_status_id,
                'remarks' => $this->request->getPost('remarks'), 
                'updated_by' => get_user_id(),
                'updated_at' => date('Y-m-d H:i:s'),
            ];
            $this->leads_model->edit($lead_data, ['id' => $lead_id]);
            
            if ($response){
                session()->setFlashdata('message_success', "Lead Status Updated Successfully!");
            }else{
                session()->setFlashdata('message_danger', "Something went wrong! Try Again");
            }
        }
        return redirect()->to(base_url('app/leads/index'));
    }
    
    public function ajax_convert_lead_to_student($lead_id) {
        // Load necessary data
        $this->data['universities'] = $this->university_model->get()->getResultArray();
        $this->data['institutions'] = $this->users_model->get(['role_id' => 5])->getResultArray();
        $this->data['country_code'] = get_country_code();
        $this->data['course_list'] = $this->course_model->get()->getResultArray();
        $this->data['edit_data'] = $this->leads_model->get(['id' => $lead_id])->getRowArray();

        // Load the view with data
        echo view('App/Leads/ajax_convert_lead_to_student', $this->data);
    }
    
    private function get_subject_teacher_data($subject_ids) {
        $subjects_teachers = [];
        foreach ($subject_ids as $subject_id) {
            $subject = $this->subjects_model->get(['id' => $subject_id])->getRowArray();
            $teachers = $this->teachers_subjects_model->get(['subject_id' => $subject_id])->getResultArray();
            
            // Fetch teacher names using user_model
            foreach ($teachers as &$teacher) {
                $teacher_data = $this->users_model->get(['id' => $teacher['user_id']])->getRowArray();
                $teacher['name'] = $teacher_data['name'] ?? 'Unknown'; // Fallback to 'Unknown' if name is not available
            }
            
            $subjects_teachers[] = [
                'subject' => $subject,
                'teachers' => $teachers
            ];
        }
        return $subjects_teachers;
    }



    // convert lead to student
    public function convert_lead_to_student($lead_id) {
        $name = $this->request->getPost('name');
        $code = $this->request->getPost('code');
        $phone = $this->request->getPost('phone');
        $email = $this->request->getPost('email');
        $register_number = $this->request->getPost('register_number');
        $course_id = $this->request->getPost('course_id');
        $university_id = $this->request->getPost('university_id');
        $subjects = $this->request->getPost('subjects'); // Array of subjects with subject_id and teacher_id
        $user_id = get_user_id();
        $check_phone_duplication = $this->users_model->get(['code' => $code, 'phone' => $phone])->getNumRows();
        $check_register_number_duplication = $this->users_model->get(['register_number' => $register_number])->getNumRows();
        
        if ($check_phone_duplication > 0) {
            session()->setFlashdata('message_danger', "Phone number already exists, Try Again!");
            return redirect()->to(base_url('app/leads/index'));
        }
        // if ($check_register_number_duplication > 0) {
        //     session()->setFlashdata('message_danger', "Register number already exists, Try Again!");
        //     return redirect()->to(base_url('app/leads/index'));
        // }
            // print_r($subjects);die();
        $semesters = $this->semester_model->get(['university_id' => $university_id])->getResultArray();    
        $response = $this->leads_model->convert_lead_to_student($lead_id, $name, $code, $phone, $email, $course_id, $subjects, $user_id,$university_id,$semesters);
        $lead_data = [
            'lead_status_id' => 5
            ];
        $this->leads_model->edit($lead_data, ['id' => $lead_id]);
        if ($response) {
            session()->setFlashdata('message_success', "Converted Successfully!");
        } else {
            session()->setFlashdata('message_danger', "Something went wrong! Try Again");
        }
        
        return redirect()->to(base_url('app/leads/index'));
    }
    
    public function ajax_view($id){

        $country = $this->country_model->get()->getResultArray();
        $this->data['country_name'] = array_column($country, 'title', 'id');
        
        $leads = $this->leads_model->get()->getResultArray();
        $this->data['leads_name'] = array_column($leads, 'title', 'id');
        
        $lead_source = $this->lead_source_model->get()->getResultArray();
        $this->data['lead_source_list'] = array_column($lead_source,'title','id');
        
        $lead_status = $this->lead_status_model->get()->getResultArray();
        $this->data['lead_status_list'] = array_column($lead_status,'title','id');
        
        $tell_caller = $this->users_model->get(['role_id'=> 6])->getResultArray();
        $this->data['telcaller_list'] = array_column($tell_caller,'name','id');
        
        $course = $this->course_model->get()->getResultArray();
        $this->data['course_name'] = array_column($course, 'title', 'id');
        
        
        $this->data['view_data'] = $this->leads_model->get(['id' => $id])->getRowArray();
        $this->data['lead_history'] = $this->lead_activity_model->get(['lead_id' => $id])->getResultArray();
        echo view('App/Leads/ajax_view', $this->data);
    }

    public function delete($id){
        if ($id > 0){
            if ($this->leads_model->remove(['id' => $id])){
                $this->lead_activity_model->remove(['lead_id' => $id]);
                session()->setFlashdata('message_success', "Lead Deleted Successfully!");
            }else{
                session()->setFlashdata('message_danger', "Something went wrong! Try Again");
            }
        }else{
            session()->setFlashdata('message_danger', "Something went wrong! Try Again");
        }
        return redirect()->to(base_url('app/leads/index'));
    }
    
    public function get_subjects_teachers_students_by_subjects()
    {
        $subject_ids = $this->request->getPost('subject_ids');

        // Convert JSON array to PHP array if needed
        if (is_string($subject_ids)) {
            $subject_ids = json_decode($subject_ids, true);
        }
        
        $subjects_data = [];
        foreach ($subject_ids as $subject_id) {
            // Get subject details
            $subject = $this->subjects_model->get(['id' => $subject_id])->getRowArray();

            // Get teachers for the subject
            $teacher_ids = array_column($this->teachers_subjects_model->get(['subject_id' => $subject_id], ['user_id'])->getResultArray(), 'user_id');

            $teachers = [];
            if (!empty($teacher_ids)) {
                $teachers = $this->users_model->get(['id' => $teacher_ids, 'role_id' => 3])->getResultArray();
            }

            $subjects_data[] = [
                'subject' => $subject,
                'teachers' => $teachers,
            ];
        }
        
        echo json_encode(['subjects' => $subjects_data]);
    }

    // Functions for multiple selecting subject through ajax_convert_lead_to_student_old
    public function get_subjects_teachers_students_by_course()
    {
        $course_id = $this->request->getPost('course_id');

        // Get subjects
        $subjects = $this->subjects_model->get(['course_id' => $course_id])->getResultArray();

        $subjects_data = [];
        foreach ($subjects as $subject) {
            // Get teachers for the subject
            $teacher_ids = array_column($this->teachers_subjects_model->get(['course_id' => $course_id, 'subject_id' => $subject['id']], ['user_id'])->getResultArray(), 'user_id');

            $teachers = [];
            if (!empty($teacher_ids)) {
                $teachers = $this->users_model->get(['id' => $teacher_ids, 'role_id' => 3])->getResultArray();
            }

            $subjects_data[] = [
                'subject' => $subject,
                'teachers' => $teachers,
            ];
        }
    
        echo json_encode(['subjects' => $subjects_data]);
    }
    
    
    public function ajax_assign_telecaller($lead_id){
        $this->data['edit_data'] = $this->leads_model->get(['id' => $lead_id])->getRowArray();
        $this->data['telecallers'] = $this->users_model->get(['role_id'=> 2])->getResultArray();
        $this->data['lead_id'] = $lead_id;
        echo view('App/Leads/ajax_assign_telecaller', $this->data);
    }
    
    
    public function update_telecaller(){
        if ($this->request->getMethod() === 'post'){
            
            $lead_id = $this->request->getPost('lead_id');
            $telecaller_id = $this->request->getPost('telecaller_id');
            // log_message('error','lead_status_id'.print_r($lead_status_id,true));
            $data = [
                'telecaller_id' => $telecaller_id,
                'updated_by' => get_user_id(),
                'updated_at' => date('Y-m-d H:i:s'),
            ];
            $response = $this->leads_model->edit($data, ['id' => $lead_id]);

            if ($response){
                session()->setFlashdata('message_success', "Updated Successfully!");
            }else{
                session()->setFlashdata('message_danger', "Something went wrong! Try Again");
            }
        }
        return redirect()->to(base_url('app/leads/index'));
    }
    
    
    public function ajax_lead_history($id){
        $country = $this->country_model->get()->getResultArray();
        $this->data['country_name'] = array_column($country, 'title', 'id');
        
        $leads = $this->leads_model->get()->getResultArray();
        $this->data['leads_name'] = array_column($leads, 'title', 'id');
        
        $lead_source = $this->lead_source_model->get()->getResultArray();
        $this->data['lead_source_list'] = array_column($lead_source,'title','id');
        
        $lead_status = $this->lead_status_model->get()->getResultArray();
        $this->data['lead_status_list'] = array_column($lead_status,'title','id');
        
        $tell_caller = $this->users_model->get(['role_id'=> 2])->getResultArray();
        $this->data['telcaller_list'] = array_column($tell_caller,'name','id');
        
        $course = $this->course_model->get()->getResultArray();
        $this->data['course_name'] = array_column($course, 'title', 'id');
        
        $this->data['view_data'] = $this->leads_model->get(['id' => $id])->getRowArray();
        $this->data['lead_history'] = $this->lead_activity_model->get(['lead_id' => $id])->getResultArray();
        echo view('App/Leads/ajax_lead_history', $this->data);
    }

    public function ajax_verify_lead($id){
        $this->data['country_code'] = get_country_code();
        $this->data['course_list'] = $this->course_model->get()->getResultArray();
        $this->data['edit_data'] = $this->leads_model->get(['id' => $id])->getRowArray();
        $this->data['lead_history'] = $this->lead_activity_model->get(['lead_id' => $id])->getResultArray();
        echo view('App/Leads/ajax_verify_lead', $this->data);
    }        
    
     public function verify_lead($lead_id) {
        $data =
            [
                'title' => $this->request->getPost('name'),
                'code' => $this->request->getPost('code'),
                'phone' => $this->request->getPost('phone'),
                'email' => $this->request->getPost('email'), 
                'remarks' => $this->request->getPost('remarks'), 
                'is_verified' => 1, 
                'course_id' => $this->request->getPost('course2_id'), 
                'verified_by' => get_user_id(),
                'verified_at' => date('Y-m-d H:i:s'),
                'updated_by' => get_user_id(),
                'updated_at' => date('Y-m-d H:i:s')
            ];
         
        $response = $this->leads_model->edit($data,['id' => $lead_id]);
        if($response) {
            session()->setFlashdata('message_success', "Verified Successfully!");
        } else {
            session()->setFlashdata('message_danger', "Something went wrong! Try Again");
        }
        
        return redirect()->to(base_url('app/leads/index'));
    }
    
    
    public function fetch_course() {
        
        $university_id      = $this->request->getPost('university_id');
        $selected_course_id = $this->request->getPost('selected_course_id');
        
        $courses = $this->course_model->get([  'university_id' => $university_id])->getResultArray();
        
        // Generate HTML options for the courses
        $options = '<option value="">Select Course</option>';
        foreach ($courses as $course) {
            // Check if $selected_course_id is set and matches the course id
            $selected = (!empty($selected_course_id) && $course['id'] == $selected_course_id) ? ' selected' : '';
            $options .= '<option value="' . $course['id'] . '"' . $selected . '>' . $course['title'] . '</option>';
        }
        
        // Return the options as response
        echo $options;
    }
}
