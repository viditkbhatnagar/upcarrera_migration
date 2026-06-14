<?php
namespace App\Controllers\Api\Student;

use App\Controllers\Api\Api;

use App\Models\Leads_model;
use App\Models\Invoice_model;
use App\Models\Payment_model;
use App\Models\Course_model;
use App\Models\Fee_type_model;
use App\Models\Enrol_model;

class Invoice extends Api
{
    private $invoice_model;
    private $leads_model;
    private $payment_model;
    private $course_model;
    private $fee_type_model;
    private $enrol_model;
    
    public function __construct(){
        $this->leads_model = new Leads_model();
        $this->invoice_model = new Invoice_model();
        $this->payment_model = new Payment_model();
        $this->course_model = new Course_model();
        $this->fee_type_model = new Fee_type_model();
        $this->enrol_model = new Enrol_model();

    }

    // list invoice
    public function index() 
    {
        $this->is_valid_request(['GET']);
        $logger = service('logger');

        $from = $this->request->getGet('from');
        $to = $this->request->getGet('to');
        
        $where = [];
        
        if(($from != '') && ($to != '') )
        {
            $where = [
                'invoice.date >=' => date('Y-m-d', strtotime($from)),
                'invoice.date <=' => date('Y-m-d', strtotime($to)),
            ];
        }
        
        $where['invoice.student_id'] = $this->user_id;
        
        $joins = [
                ['users', 'users.id = invoice.student_id'],
                ['course', 'course.id = invoice.course_id'],
                ['subjects', 'subjects.id = invoice.subject_id'],
                // Add more joins if needed
            ];
            
        // Define the select fields, including the sum of duration
        $select = ['invoice.id',
                'users.name', 'users.phone', 'users.email','invoice.total_amount','invoice.payable_amount','invoice.discount_amount',
                'invoice.date','subjects.title as subject_name', 'course.title as course_name'
            ];
            
        // Group by user_id and app_id to get the sum for each app across different date ranges for the same user
        $group_by = ['invoice.id'];
        

        $invoices =$this->invoice_model->get_join($joins, $where, $select,NULL,NULL,$group_by)->getResultArray();
        // $logger->error('Database Error: ' . ' | Upcoming: ' . db_connect()->getLastQuery());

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
                $invoices[$key]['balance'] = $val['payable_amount'] - $paid;
                $invoices[$key]['razorpay_api_key'] = get_settings('razorpay_api_key');
                $invoices[$key]['razorpay_api_secret_key'] = get_settings('razorpay_api_key');
                $invoices[$key]['phone'] = $val['phone'];
                $invoices[$key]['email'] = $val['email'];
                
                $invoices[$key]['payments'] = $payments;
            }
        }
            
            $data = [
                'invoice' => $invoices,
            ];
        
        $this->response_data = ['status' => 1, 'message' => 'Success', 'data' => $data];
        return $this->set_response();
    }
    
}
