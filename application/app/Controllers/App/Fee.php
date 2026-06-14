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
use App\Models\Lead_upload_model;
use App\Models\University_model;
use App\Models\Semester_model;
use App\Models\Invoice_model;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use App\Models\Sessions_model;
use App\Models\Students_model;
use App\Models\Finance_model;
use App\Models\Commission_plan_model;
use App\Models\University_commision_model;
use DateTime;

class Fee extends AppBaseController
{
    private $users_model;
    private $course_model;
    private $subjects_model;
    private $sessions_model;
    private $lead_upload_model;
    private $students_model;
    private $finance_model;
    private $university_model;
    private $semester_model;
    private $invoice_model;
    private $commission_plan_model;

    public function __construct()
    {
        parent::__construct();
        $this->users_model = new Users_model();
        $this->course_model = new Course_model();
        $this->subjects_model = new Subjects_model();
        $this->lead_upload_model = new Lead_upload_model();
        $this->sessions_model = new Sessions_model();
        $this->university_model = new University_model();
        $this->semester_model = new Semester_model();
        $this->invoice_model = new Invoice_model();
        $this->students_model = new Students_model();
        $this->finance_model = new Finance_model();
        $this->commission_plan_model = new Commission_plan_model();
        $this->university_commision_model = new University_commision_model();
    }

    public function fee_status($id) {
        
        $where = [
            'users.role_id' => 4,
            'students.referred_by' => $id
        ];
        
        if (!empty($this->request->getGet('from_date')) && !empty($this->request->getGet('to_date'))) {
            $where += [
                'users.created_at >=' => $this->request->getGet('from_date') . ' 00:00:00',
                'users.created_at <=' => $this->request->getGet('to_date') . ' 23:59:59'
            ];
        }
        if ($this->request->getGet('university_id') != null) {
            $where += [
                'users.university_id' => (int)$this->request->getGet('university_id') 
            ];
            
        }
    
        $this->data['students'] = $this->users_model->get_join(
            [
                ['finance', 'finance.student_id = users.id'],
                ['students', 'students.student_id = users.id'],
            ],
            $where,
            [
                'users.*', 'finance.id as finance_id', 'finance.tuitionFees','finance.examFees','finance.miscFees','finance.scholarship_details','finance.payment_status'
            ]
        )->getResultArray();
        
    //   echo "<pre>"; print_r($this->data['students']); exit;
        $university = $this->university_model->get()->getResultArray();
        $this->data['universities'] = array_column($this->university_model->get()->getResultArray(),'title','id');
        $this->data['page_title'] = 'Finance';
        $this->data['page_name'] = 'Fee/fee_status';
        
        return view('App/index', $this->data);
    }
    
    public function list_commission_plan($student_id){
        $where = ['student_id' => $student_id];
        if (!empty($this->request->getGet('expected_date'))) {
            $where += [
                'expected_date' => $this->request->getGet('expected_date'),
            ];
        }
        if (!empty($this->request->getGet('amount_received_date'))) {
            $where += [
                'amount_received_date' => $this->request->getGet('amount_received_date'),
            ];
        }
        $this->data['list_items'] = $this->commission_plan_model->get($where)->getResultArray();
        $this->data['student_id'] = $student_id;
        $this->data['page_title'] = 'Finance (Commission plan)';
        $this->data['page_name'] = 'Fee/list_commission_plan';
        return view('App/index', $this->data);
    }
    public function ajax_add_commission_plan($student_id){
        $this->data['student_id'] = $student_id;
        $expected_commission_amount = $this->commission_plan_model->get(['student_id' => $student_id], ['sum(expected_commission_amount) as expected_commission_amount'])->getRow()->expected_commission_amount;
        $upcarrera_commission = $this->students_model->get(['student_id' => $student_id])->getRow()->upcarrera_commission ?? 0;
        
        $this->data['upcarrera_commission'] = $upcarrera_commission ?? 0;
        $this->data['expected_commission_amount'] = $expected_commission_amount ?? 0;
        $this->data['balance_commission'] = $upcarrera_commission - $expected_commission_amount;
        // echo "<pre>"; print_r($this->data); exit;
        echo view('App/Fee/ajax_add_commission_plan', $this->data);
    }
    
    public function add_commission_plan($id){
        if ($this->request->getMethod() === 'post'){
            
            $data = [
                'expected_commission_amount' => $this->request->getPost('expected_commission_amount'),
                'expected_date' => $this->request->getPost('expected_date'),
                'student_id' => $id,
                'updated_by' => get_user_id(),
                'updated_at' => date('Y-m-d H:i:s'),
                'created_by' => get_user_id(),
                'created_at' => date('Y-m-d H:i:s'),
            ];
             
            $response = $this->commission_plan_model->add($data);
            if ($response){
                session()->setFlashdata('message_success', "Commission Plan added Successfully!");
            }else{
                session()->setFlashdata('message_danger', "Something went wrong! Try Again");
            }
            
        }
        return redirect()->to($_SERVER['HTTP_REFERER']);
    }
    public function ajax_edit_commission_plan($id){
        $edit_data = $this->commission_plan_model->get(['id' => $id])->getRowArray();
        $this->data['edit_data'] = $edit_data;
        $this->data['id'] = $id;
        
        $expected_commission_amount = $this->commission_plan_model->get(['student_id' => $edit_data['student_id']], ['sum(expected_commission_amount) as expected_commission_amount'])->getRow()->expected_commission_amount;
        $upcarrera_commission = $this->students_model->get(['student_id' => $edit_data['student_id']])->getRow()->upcarrera_commission ?? 0;
        
        $this->data['upcarrera_commission'] = $upcarrera_commission ?? 0;
        $this->data['expected_commission_amount'] = $expected_commission_amount ?? 0;
        $this->data['balance_commission'] = $upcarrera_commission - $expected_commission_amount;
       
        // echo "<pre>"; print_r($this->data); exit;
        echo view('App/Fee/ajax_edit_commission_plan', $this->data);
    }
    
    public function edit_commission_plan($id){
        if ($this->request->getMethod() === 'post'){
            
            $data = [
                'expected_commission_amount' => $this->request->getPost('expected_commission_amount'),
                'expected_date' => $this->request->getPost('expected_date'),
                'updated_by' => get_user_id(),
                'updated_at' => date('Y-m-d H:i:s'),
            ];
             
            $response = $this->commission_plan_model->edit($data, ['id' => $id]);
            if ($response){
                session()->setFlashdata('message_success', "Commission Plan updated Successfully!");
            }else{
                session()->setFlashdata('message_danger', "Something went wrong! Try Again");
            }
            
        }
        return redirect()->to($_SERVER['HTTP_REFERER']);
    }
    public function ajax_edit_amount_received($id){
        $edit_data = $this->commission_plan_model->get(['id' => $id])->getRowArray();
        $this->data['edit_data'] = $edit_data;
        $this->data['id'] = $id;
        
        $expected_commission_amount = $edit_data['expected_commission_amount'];
        $amount_received = $edit_data['amount_received'];
        
        $this->data['expected_commission_amount'] = $expected_commission_amount ?? 0;
        $this->data['amount_received'] = $amount_received ?? 0;
        $this->data['balance_amount'] = $expected_commission_amount - $amount_received;
        // echo "<pre>"; print_r($this->data); exit;
        echo view('App/Fee/ajax_edit_amount_received', $this->data);
    }
    
    public function edit_amount_received($id){
        if ($this->request->getMethod() === 'post'){
            
            $data = [
                'amount_received' => $this->request->getPost('amount_received'),
                'amount_received_date' => $this->request->getPost('amount_received_date'),
                'updated_by' => get_user_id(),
                'updated_at' => date('Y-m-d H:i:s'),
            ];
             
            $response = $this->commission_plan_model->edit($data, ['id' => $id]);
            if ($response){
                session()->setFlashdata('message_success', "Commission Plan updated Successfully!");
            }else{
                session()->setFlashdata('message_danger', "Something went wrong! Try Again");
            }
            
        }
        return redirect()->to($_SERVER['HTTP_REFERER']);
    }
    
    public function delete_commission_plan($id){
        if ($id > 0){
            if ($this->commission_plan_model->remove(['id' => $id])){
                session()->setFlashdata('message_success', "Commission Plan Deleted Successfully!");
            }else{
                session()->setFlashdata('message_danger', "Something went wrong! Try Again");
            }
        }else{
            session()->setFlashdata('message_danger', "Something went wrong! Try Again");
        }
        return redirect()->to($_SERVER['HTTP_REFERER']);
    }
    
    public function student_fee_commission() {
        
        $where = [
            'users.role_id' => 4,
            // 'students.upcarrera_commission' => null
        ];
        
        if (!empty($this->request->getGet('from_date')) && !empty($this->request->getGet('to_date'))) {
            $where += [
                'users.created_at >=' => $this->request->getGet('from_date') . ' 00:00:00',
                'users.created_at <=' => $this->request->getGet('to_date') . ' 23:59:59'
            ];
        }
        if ($this->request->getGet('university_id') != null) {
            $where += [
                'users.university_id' => (int)$this->request->getGet('university_id') 
            ];
            
        }
        if ($this->request->getGet('commission_status') != null) {
            if((int)$this->request->getGet('commission_status') > 0){
                $where += [
                    'students.upcarrera_commission !=' =>  null
                ];
            }else{
                $where += [
                    'students.upcarrera_commission' =>  null
                ];
            }
            
        }
    
        $students = $this->users_model->get_join(
            [
                ['students', 'students.student_id = users.id'],
                ['course', 'course.id = students.course_id'],
                ['university', 'university.id = users.university_id'],
            ],
            $where,
            [
                'users.id as user_id', 'users.name as student_name', 'university.title as university_title', 'course.title as course_title', 'students.student_id', 'students.upcarrera_commission'
            ]
        )->getResultArray();
        
        foreach($students as $key=> $student){
            $total_commission_received = $this->commission_plan_model->get(['student_id' => $student['user_id']], ['sum(amount_received) as total_commission_received'])->getRow()-> total_commission_received;
            $students[$key]['commission_received'] = $total_commission_received;
            $students[$key]['balance_commission'] = $student['upcarrera_commission'] - $total_commission_received;
        }
        
        $this->data['added_count'] = count(array_filter($students, function ($student) {
            return $student['upcarrera_commission'] != NULL;
        }));
        
        $this->data['not_added_count'] = count(array_filter($students, function ($student) {
            return $student['upcarrera_commission'] == NULL;
        }));
        $this->data['students']  = $students;
    //   echo "<pre>"; print_r($this->data['students']); exit;
        $university = $this->university_model->get()->getResultArray();
        $this->data['universities'] = array_column($this->university_model->get()->getResultArray(),'title','id');
        $this->data['total_students'] = $this->users_model->get_join(
            [
                ['students', 'students.student_id = users.id'],
            ],
            ['users.role_id' => 4]
             
        )->getNumRows();
        $this->data['commission_pending'] = $this->users_model->get_join(
            [
                ['students', 'students.student_id = users.id'],
            ],
            ['users.role_id' => 4, 'upcarrera_commission' => null]
             
        )->getNumRows();
        $this->data['commission_added'] = $this->users_model->get_join(
            [
                ['students', 'students.student_id = users.id'],
            ],
            ['users.role_id' => 4, 'upcarrera_commission !=' => null]
             
        )->getNumRows();
        $this->data['page_title'] = 'Finance';
        $this->data['page_name'] = 'Fee/student_fee_commission';
        
        return view('App/index', $this->data);
    }
    
    public function ajax_edit_commission($id){
        $this->data['edit_data'] = $this->students_model->get(['student_id' => $id])->getRowArray();
        // echo "<pre>"; print_r($this->data); exit;
        echo view('App/Fee/ajax_edit_commission', $this->data);
    }
    
    public function edit_commission($id){
        if ($this->request->getMethod() === 'post'){
            
            $data = [
                'upcarrera_commission' => $this->request->getPost('upcarrera_commission'),
                'updated_by' => get_user_id(),
                'updated_at' => date('Y-m-d H:i:s'),
            ];
             
            $response = $this->students_model->edit($data, ['id' => $id]);
            if ($response){
                session()->setFlashdata('message_success', "Commission Updated Successfully!");
            }else{
                session()->setFlashdata('message_danger', "Something went wrong! Try Again");
            }
            
        }
        return redirect()->to($_SERVER['HTTP_REFERER']);
    }
    
    public function view($id)
    {
        $this->data['universities'] = array_column($this->university_model->get()->getResultArray(),'title','id');
        $this->data['country_code'] = get_country_code();
        $this->data['consultants'] = array_column($this->users_model->get(['role_id' => 6], ['id', 'name'])->getResultArray(),'name','id');
        $this->data['view_data'] = $this->users_model->get_join(
            [
                ['students', 'students.student_id = users.id'],
            ],
            ['users.id' => $id],
            [
                'users.*', 'students.student_id','students.fee','students.courses','students.course_status','students.paymentStatus'
            ]
        )->getRowArray();
        
        $this->data['courses'] = array_column(
            $this->course_model->get([], ['fee_structure', 'title', 'id'])->getResultArray(),
            null,
            'id'
        );
        
        return view('App/Finance/view', $this->data);
    }
    
    public function commission_status()
    {
        return $this->construction_page();
    }
    
    
    public function university_fee_commission() {
        $where_conditions = [];
        $where_params = [];
        
        // Base condition
        $where_conditions[] = "users.role_id = ?";
        $where_params[] = 4;
    
        // Date filter
        if (!empty($this->request->getGet('from_date')) && !empty($this->request->getGet('to_date'))) {
            $where_conditions[] = "users.created_at >= ?";
            $where_conditions[] = "users.created_at <= ?";
            $where_params[] = $this->request->getGet('from_date') . ' 00:00:00';
            $where_params[] = $this->request->getGet('to_date') . ' 23:59:59';
        }
    
        // University filter
        if ($this->request->getGet('university_id') != null) {
            $where_conditions[] = "users.university_id = ?";
            $where_params[] = (int)$this->request->getGet('university_id');
        }
    
        // Commission status filter
        $commission_filter = "";
        if ($this->request->getGet('commission_status') != null) {
            if((int)$this->request->getGet('commission_status') > 0){
                $commission_filter = "HAVING commission_added_students > 0";
            } else {
                $commission_filter = "HAVING commission_pending_students > 0";
            }
        }
    
        $where_clause = implode(' AND ', $where_conditions);
    
        $universities_data = $this->university_commision_model->get_commission_by_university($where_params, $commission_filter, $where_clause);
        
        // Calculate totals
        $this->data['universities_data'] = $universities_data;
        $this->data['total_universities'] = count($universities_data);
        $this->data['total_students'] = array_sum(array_column($universities_data, 'total_students'));
        $this->data['total_commission_added'] = array_sum(array_column($universities_data, 'commission_added_students'));
        $this->data['total_commission_pending'] = array_sum(array_column($universities_data, 'commission_pending_students'));
        $this->data['grand_total_commission'] = array_sum(array_column($universities_data, 'total_commission_amount'));
        $this->data['grand_total_received'] = array_sum(array_column($universities_data, 'total_commission_received'));
        $this->data['grand_total_balance'] = array_sum(array_column($universities_data, 'total_balance_commission'));
    
        // Filter counts for tabs
        $this->data['added_count'] = count(array_filter($universities_data, function($u) { 
            return $u['commission_added_students'] > 0; 
        }));
        $this->data['not_added_count'] = count(array_filter($universities_data, function($u) { 
            return $u['commission_pending_students'] > 0; 
        }));
        
        // Get universities for filter dropdown
        $this->data['universities'] = array_column(
            $this->university_model->get()->getResultArray(),
            'title',
            'id'
        );
        
        $this->data['page_title'] = 'University Commission Finance';
        $this->data['page_name'] = 'Fee/university_fee_commission';
        
        return view('App/index', $this->data);
    }
}
