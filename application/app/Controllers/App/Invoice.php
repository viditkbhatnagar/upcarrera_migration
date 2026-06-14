<?php
namespace App\Controllers\App;
use App\Models\Invoice_model;
use App\Models\Course_model;
use App\Models\Payment_model;
use App\Models\Leads_model;
use App\Models\Users_model;
use App\Models\Fee_type_model;
use App\Models\Invoice_crone_job_model;
use App\Models\University_model;



class Invoice extends AppBaseController
{
    private $invoice_model;
    private $course_model;
    private $leads_model;
    private $users_model;
    private $payment_model;
    private $fee_type_model;
    private $invoice_crone_job_model;



    public function __construct()
    {
        parent::__construct();
        $this->invoice_model = new Invoice_model();
        $this->course_model = new Course_model();
        $this->users_model = new Users_model();
        $this->leads_model = new Leads_model();
        $this->fee_type_model = new Fee_type_model();
        $this->payment_model = new Payment_model();
        $this->invoice_crone_job_model = new Invoice_crone_job_model();
        $this->university_model = new University_model();


    }

    public function index(){
       
        $from = $this->request->getGet('from_date');
        $to = $this->request->getGet('to_date');
        
        $where = [];
        
        if(($from != '') && ($to != '') )
        {
            $where = [
                'invoice.date >=' => date('Y-m-d', strtotime($from)),
                'invoice.date <=' => date('Y-m-d', strtotime($to)),
            ];
        }
        
        if($this->request->getGet('course_id')){
            $where['invoice.course_id'] = $this->request->getGet('course_id');
        }
        
        if($this->request->getGet('student_id')){
            $where['invoice.student_id'] = $this->request->getGet('student_id');
        }
        
        if(is_teacher()){
            $student_ids = array_column($this->enrol_model->get(['teacher_id' => $this->user_id], ['student_id'])->getResultArray(), 'student_id');
            if(!empty($student_ids)){
                $where['student_id'] = $student_ids;
            }else{
                $where['student_id'] = ['0'];
            }
        }
        
        $joins = [
            ['users', 'users.id = invoice.student_id'],
            ['course','course.id = invoice.course_id'],
            ['semester','semester.id = invoice.semester_id']
        ];
            
        $select = ['invoice.id',
            'users.name','invoice.total_amount','invoice.payable_amount','invoice.discount_amount',
            'invoice.date', 'invoice.due_date','course.title as course','semester.title as semester','invoice.course_id'
        ];
            
        $group_by = ['invoice.id'];
        
        $invoices = $this->invoice_model->get_join($joins, $where, $select, NULL, NULL, $group_by)->getResultArray();
        
        if(!empty($invoices))
        {
            foreach($invoices as $key => $val)
            {
                $paid = 0;
                $payments = $this->payment_model->get(['invoice_id' => $val['id']])->getResultArray();
                
                if(!empty($payments))
                {
                    foreach($payments as $pay)
                    { 
                        $paid += $pay['paid_amount'];
                    }
                }
                $invoices[$key]['payment_count'] = sizeof($payments);
                $invoices[$key]['total_paid'] = $paid;
            }
        }
        
        $this->data['list_items']   = $invoices;
        $this->data['courses'] = $this->course_model->get()->getResultArray();
        $this->data['students'] = $this->users_model->get(['role_id' => 4])->getResultArray();
        $this->data['page_title'] = 'Invoice';
        $this->data['page_name'] = 'Invoice/index';
        return view('App/index', $this->data);
    }
    
    public function ajax_add(){
        
        $this->data['course_list'] = $this->course_model->get()->getResultArray();
        $this->data['type_list'] = $this->fee_type_model->get()->getResultArray();
        $this->data['students']   = $this->users_model->get(['role_id' => 4])->getResultArray();
        
        echo view('App/Invoice/ajax_add', $this->data);
    }
    
    public function getStudentsbycourse()
    {
        $logger = service('logger');
        $course = $_POST['course'];
        $users =  $this->leads_model->get(['is_converted' => 1,'course_id'=>$course])->getResultArray();
        $course = $this->course_model->get(['id' => $course])->getRowArray();
        if (!empty($users))
        {
            $data = array('status' => 1,'users' => $users,'amount'=>$course['amount']);
		}
		else
		{
		     $data = array('status' => 0);
		}
		
		echo json_encode($data);
    }
    
    public function add() {
        if ($this->request->getMethod() === 'post') {
            
            $total = $this->request->getPost('total_amount');
            $discount = $this->request->getPost('discount_amount');
            $payable = $total - $discount;
            $student_id = $this->request->getPost('student_id');
            $course_id = $this->request->getPost('course_id');
            $semester_id = $this->request->getPost('semester_id');
            $date = $this->request->getPost('date') ?? date('Y-m-d');
            $due_date = $this->request->getPost('due_date');
            
            
            $if_taken = $this->invoice_model->get(['student_id' => $student_id,'course_id' => $course_id,'semester_id' => $semester_id])->getNumRows();
            if($if_taken==0){
                $data = [
                    'student_id' => $student_id,
                    'total_amount' => $total,
                    'payable_amount'=> $payable,
                    'discount_amount'=> $discount,
                    'course_id'=> $course_id,
                    'semester_id'=> $semester_id,
                    'date' => $date,
                    'due_date' => $due_date,
                    'remarks' => $this->request->getPost('remarks'),
                    'created_by' => get_user_id(),
                    'created_at' => date('Y-m-d H:i:s'),
                ];
                
                $inv_id = $this->invoice_model->add($data);
                
                if ($inv_id) {
                    // Insert into invoice_crone_job_model
                    $this->addInvoiceCroneJob($inv_id, $due_date);
        
                    session()->setFlashdata('message_success', "Invoice Added Successfully!");
                } else {
                    session()->setFlashdata('message_danger', "Something went wrong! Try Again");
                }
            }else{
                session()->setFlashdata('message_danger', "Already!! generated Invoice");   
            }
        }
        return redirect()->to(base_url('app/invoice/index'));
    }
    
    public function ajax_update_due($id){
        $this->data['edit_data'] = $this->invoice_model->get(['invoice.id' => $id], ['id', 'due_date'])->getRowArray();
        echo view('App/Invoice/ajax_update_due', $this->data);
    }
    
    public function update_due($id){
        
        if ($this->request->getMethod() === 'post'){
            $due_date = $this->request->getPost('due_date');
            $data = [
                'due_date' => $due_date,
                'updated_by' => get_user_id(),
                'updated_at' => date('Y-m-d H:i:s'),
            ];
            
            $response = $this->invoice_model->edit($data, ['id' => $id]);
            if ($response){
                $this->addInvoiceCroneJob($id, $due_date);
                session()->setFlashdata('message_success', "Due Updated Successfully!");
            }else{
                session()->setFlashdata('message_danger', "Something went wrong! Try Again");
            }
        }
        return redirect()->to(base_url('app/invoice/index'));
    }
    
    private function addInvoiceCroneJob($invoice_id, $due_date) {
        // Calculate 3 days before due date
        $three_days_before_due_date = date('Y-m-d', strtotime('-3 days', strtotime($due_date)));
        
        // Check if the cron job for this invoice already exists
        $already_exist = $this->invoice_crone_job_model->get(['invoice_id' => $invoice_id])->getNumRows();
        
        // Prepare data for 3 days before due date
        $data_before_due = [
            'invoice_id' => $invoice_id,
            'due_date' => $three_days_before_due_date,
            'type' => 'reminder',  // assuming type is 'reminder'
            'created_by' => get_user_id(),
            'created_at' => date('Y-m-d H:i:s'),
        ];
        
        // Prepare data for the due date itself
        $data_on_due = [
            'invoice_id' => $invoice_id,
            'due_date' => $due_date,
            'type' => 'due',  // assuming type is 'due'
            'created_by' => get_user_id(),
            'created_at' => date('Y-m-d H:i:s'),
        ];
        
        // If cron jobs already exist, update the existing entries
        if ($already_exist > 0) {
            // Update reminder 3 days before due date
            $response = $this->invoice_crone_job_model->edit($data_before_due, ['invoice_id' => $invoice_id, 'type' => 'reminder']);
            $response = $this->invoice_crone_job_model->edit($data_on_due, ['invoice_id' => $invoice_id, 'type' => 'due']);
        } else {
            // If no existing cron jobs, insert new ones
            $this->invoice_crone_job_model->add($data_before_due);
            $this->invoice_crone_job_model->add($data_on_due);
        }
    }
    
    public function canditate($id){
        
        $this->data['user_id'] = $id;
        $invoices = $this->invoice_model->get(['user_id'=> $id])->getResultArray();
        

        if(!empty($invoices))
        {
            
            foreach($invoices as $key => $val)
            {
                $paid = 0;
                $payments = $this->payment_model->get(['invoice_id' => $val['id']])->getResultArray();
                
                if(!empty($payments))
                {
                    foreach($payments as $pay)
                    { 
                        $paid += $pay['paid_amount'];
                    }
                }
                $invoices[$key]['payment_count'] = sizeof($payments);
                $invoices[$key]['total_paid'] = $paid;
            }
        }
        
        $this->data['list_items']   = $invoices;
        
        $canditates                         = $this->leads_model->get(['is_converted' => 1])->getResultArray();
        $this->data['student_list']      = array_column($canditates,'title','id');
        
        $course                              = $this->course_model->get()->getResultArray();
        $this->data['course_name']           = array_column($course, 'title', 'id');
        
        // $doc_type = $this->document_type_model->get()->getResultArray();
        // $this->data['doc_type'] = array_column($doc_type,'title','id');
        
        $this->data['page_title'] = 'Student Invoice';
        $this->data['page_name'] = 'Invoice/student_index';
        return view('App/index', $this->data);
    }
    
    public function view($id){
         
        $joins = [
            ['users', 'users.id = invoice.student_id'],
        ];
            
          $select = [
                'invoice.*',
                'users.name',
                'users.code','users.phone','users.email'
            ];
        

        $this->data['view_data'] = $this->invoice_model->get_join($joins, ['invoice.id' => $id], $select,NULL,NULL,NULL)->getRowArray();
         
        $this->data['payments'] = $this->payment_model->get(['invoice_id' => $id])->getResultArray();
         
        $this->data['page_title'] = 'Invoice View';
        $this->data['page_name'] = 'Invoice/view';
        
        // echo "<pre>";
        // print_r($this->data); exit();
        return view('App/index', $this->data);
        
    }
    
    public function ajax_make_payment($id){

        $this->data['edit_data'] = $edit_data= $this->invoice_model->get(['id' => $id])->getRowArray();
        $this->data['invoice_id'] = $id;
        $this->data['user_id'] = $edit_data['user_id'];
        
        
        echo view('App/Invoice/ajax_make_payment', $this->data);
    }
    
    public function ajax_edit($id){
        $this->data['course_list'] = $this->course_model->get()->getResultArray();
        $this->data['type_list'] = $this->fee_type_model->get()->getResultArray();
        $this->data['edit_data']= $edit_data = $this->invoice_model->get(['invoice.id' => $id])->getRowArray();
        $this->data['canditates']   = $this->leads_model->get(['is_converted' => 1,'course_id'=> $edit_data['course_id']])->getResultArray();
        echo view('App/Invoice/ajax_edit', $this->data);
    }
    
    public function edit($id){
        
        if ($this->request->getMethod() === 'post'){
           
            $total = $this->request->getPost('total_amount');
            $payable = $this->request->getPost('payable_amount');
            
            $discount = $total - $payable;
            
            $data = [
                'course_id' => $this->request->getPost('course_id'),
                'user_id' => $this->request->getPost('user_id'),
                'fee_type' => $this->request->getPost('fee_type'),
                'total_amount' => $total,
                'payable_amount'=> $payable,
                'discount'=> $discount,
                'date' => $this->request->getPost('date'),
                'due_date' => $this->request->getPost('due_date'),
                'remarks' => $this->request->getPost('remarks'),
                'updated_by' => get_user_id(),
                'updated_at' => date('Y-m-d H:i:s'),
            ];
            
            
            $response = $this->invoice_model->edit($data, ['id' => $id]);
            if ($response){
                session()->setFlashdata('message_success', "Invoice Updated Successfully!");
            }else{
                session()->setFlashdata('message_danger', "Something went wrong! Try Again");
            }
        }
        return redirect()->to(base_url('app/invoice/index'));
    }
    
    public function delete($id){
        $view_data = $this->invoice_model->get(['id' => $id])->getRowArray();

        if ($id > 0)
        {
            if ($this->invoice_model->remove(['id' => $id])){
                session()->setFlashdata('message_success', "Invoice Deleted Successfully!");
            }else{
                session()->setFlashdata('message_danger', "Something went wrong! Try Again");
            }
        }else{
            session()->setFlashdata('message_danger', "Something went wrong! Try Again");
        }
        return redirect()->to(base_url('app/invoice/index'));
    }

    


   
}
