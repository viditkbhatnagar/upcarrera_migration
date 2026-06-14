<?php
namespace App\Controllers\App;
use App\Models\Invoice_model;
use App\Models\Course_model;
use App\Models\Payment_model;
use App\Models\Leads_model;
use App\Models\Fee_type_model;
use App\Models\Users_model;


class Payment extends AppBaseController
{
     private $invoice_model;
    private $course_model;
    private $leads_model;
    private $payment_model;
    private $fee_type_model;
    
    
    public function __construct()
    {
        parent::__construct();
        $this->invoice_model = new Invoice_model();
        $this->course_model = new Course_model();
        $this->leads_model = new Leads_model();
        $this->fee_type_model = new Fee_type_model();
        $this->payment_model = new Payment_model();
        $this->users_model = new Users_model();

    }

    public function index($id){
        
        $this->data['edit_data'] = $this->invoice_model->get(['id' => $id])->getRowArray();
        $this->data['invoice_id'] = $id;
        $this->data['user_id'] = $this->data['edit_data']['student_id'];
        
        $this->data['list_items']   = $this->payment_model->get(['invoice_id' => $id])->getResultArray();
        
        // Calculate total paid amount
        $totalPaid = 0;
        foreach ($this->data['list_items'] as $item) {
            $totalPaid += $item['paid_amount'];
        }
    
        // Calculate balance amount
        $totalAmount = $this->data['edit_data']['total_amount']; // Adjust this line based on your actual total amount key
        $this->data['balance_amount'] = $totalAmount - $totalPaid;
        $this->data['paid_amount'] = $totalPaid;
   
        echo view('App/Payment/index', $this->data);

    }

    public function ajax_add($id,$course_id){
        
        $this->data['edit_data'] = $edit_data= $this->invoice_model->get(['id' => $id])->getRowArray();
        $this->data['invoice_id'] = $id;
        $this->data['course_id'] = $course_id;
        
        $paid = 0;
        $payments = $this->payment_model->get(['invoice_id' => $id])->getResultArray();
                
        if(!empty($payments))
        {
            foreach($payments as $pay)
            { 
                $paid += $pay['paid_amount'];
            }
        }
        
        $this->data['paid'] = $paid;
        
        
        
        $this->data['user_id'] = $edit_data['student_id'];
        echo view('App/Payment/ajax_add', $this->data);
    }

    public function add(){
        if ($this->request->getMethod() === 'post') {
            $inv_id = $this->request->getPost('invoice_id');
            $course_id = $this->request->getPost('course_id');
            $amount = $this->request->getPost('paid_amount');
            $p_date = $this->request->getPost('payment_date');
            $p_type = $this->request->getPost('payment_type');
            $balance = $this->request->getPost('balance');
            $ref = $this->request->getPost('reference_no');
            
            $users = $this->users_model->get(['id' => $this->request->getPost('user_id')])->getRowArray();
            if ($users) {
                $lead_id_created_id = $this->leads_model->get(['id' => $users['lead_id']])->getRow()->created_by ?? null;
                
                $lead_created_role_id = $this->users_model->get(['id' => $lead_id_created_id])->getRow()->role_id ?? null;
            }
            
            $course_array = $this->course_model->get(['id' => $course_id])->getRowArray();
            
            $data = [
                'invoice_id' => $inv_id,
                'user_id' => $this->request->getPost('user_id'),
                'paid_amount' => $amount,
                'payment_date' => $p_date,
                'payment_type' => $p_type,
                'reference_no' => $ref,
                'remark' => $this->request->getPost('remark'),
                'created_by' => get_user_id(),
                'created_on' => date('Y-m-d H:i:s'),
            ];
    
            // Calculate commissions
            if ($lead_created_role_id == 3) {
                // Teacher
                $data['refferal_commision_individual'] = $amount * (($course_array['refferal_commision_individual'] ?? 0) / 100);
            } elseif ($lead_created_role_id == 5) {
                // Institute
                $data['refferal_commision_institution'] = $amount * (($course_array['refferal_commision_institution'] ?? 0) / 100);
            }
            $data['university_commision_amount'] = $amount * (($course_array['university_commision'] ?? 0) / 100); 
            
            
            $pay_id = $this->payment_model->add($data);
         
            if ($pay_id) {
                
                if ($balance == $amount) {
                    // If fully paid, then change invoice status
                    $this->invoice_model->edit(['payment_status' => 'paid'], ['id' => $inv_id]);
                }
                session()->setFlashdata('message_success', "Payment Added Successfully!");
            } else {
                session()->setFlashdata('message_danger', "Something went wrong! Try Again");
            }
        }
        return redirect()->to(base_url('app/invoice/index'));
    }
    
    public function delete($id){
        if ($id > 0){
            if ($this->payment_model->remove(['id' => $id])){
                session()->setFlashdata('message_success', "Payment Deleted Successfully!");
            }else{
                session()->setFlashdata('message_danger', "Something went wrong! Try Again");
            }
        }else{
            session()->setFlashdata('message_danger', "Something went wrong! Try Again");
        }
        return redirect()->to(base_url('app/invoice/index'));
    }
}
