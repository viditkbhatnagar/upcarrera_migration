<?php
//File: app/Controllers/Api/Home.php

namespace App\Controllers\Api;

use App\Controllers\Api\Api;

use App\Models\Leads_model;
use App\Models\Invoice_model;
use App\Models\Payment_model;
use App\Models\Course_model;
use App\Models\Fee_type_model;
use App\Models\Enrol_model;
use App\Models\Invoice_crone_job_model;


class Invoice extends Api
{
    private $invoice_model;
    private $invoice_crone_job_model;
    
    public function __construct(){
        $this->leads_model = new Leads_model();
        $this->invoice_model = new Invoice_model();
        $this->payment_model = new Payment_model();
        $this->course_model = new Course_model();
        $this->fee_type_model = new Fee_type_model();
        $this->enrol_model = new Enrol_model();
        $this->invoice_crone_job_model = new Invoice_crone_job_model();
    }

    // list invoice
    public function list_invoice() 
    {
        $this->is_valid_request(['GET']);
        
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
        
        if($this->role_id == 3){
            $student_ids = array_column($this->enrol_model->get(['teacher_id' => $this->user_id], ['student_id'])->getResultArray(), 'student_id');
            if(!empty($student_ids)){
                $where['student_id'] = $student_ids;
            }else{
                $where['student_id'] = ['0'];
            }
        }
        
        $joins = [
                ['users', 'users.id = invoice.student_id'],
                ['course', 'course.id = invoice.course_id'],
                ['subjects', 'subjects.id = invoice.subject_id'],
                // Add more joins if needed
            ];
            
        // Define the select fields, including the sum of duration
        $select = ['invoice.id',
                'users.name','invoice.total_amount','invoice.payable_amount','invoice.discount_amount',
                'invoice.date','subjects.title as subject_name', 'course.title as course_name'
            ];
            
        // Group by user_id and app_id to get the sum for each app across different date ranges for the same user
        $group_by = ['invoice.id'];
        

        $invoices =$this->invoice_model->get_join($joins, $where, $select,NULL,NULL,$group_by)->getResultArray();
        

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
                
                $invoices[$key]['payments'] = $payments;
            }
        }
            
            $data = [
                'invoice' => $invoices,
            ];
        
        $this->response_data = ['status' => 1, 'message' => 'Success', 'data' => $data];
        return $this->set_response();
    }
    
    public function invoice_due_updates() {
        // Get today's date in Y-m-d format
        $today = date('Y-m-d');
    
        // Set joins and select fields for the invoice query
        $joins = [
            ['users', 'users.id = invoice.student_id'],
            ['payment', 'payment.invoice_id = invoice.id'],
        ];
        $select = [
            'invoice.*',
            'users.name',
            'users.code', 'users.phone', 'users.email',
            'payment.paid_amount'
        ];
    
        // Fetch all cron jobs that match today's date
        $invoice_crone_jobs = $this->invoice_crone_job_model->get(['due_date' => $today])->getResultArray();
    
        foreach ($invoice_crone_jobs as $crone_job) {
            // Fetch invoice data for this cron job
            $invoices = $this->invoice_model->get_join($joins, ['invoice.id' => $crone_job['invoice_id']], $select)->getResultArray();
    
            foreach ($invoices as $invoice) {
                // Get the due date and reminder type
                $dueDate = new \DateTime($crone_job['due_date']);
                $currentDate = new \DateTime();
    
                // Check if today is the due date or reminder date
                if ($currentDate->format('Y-m-d') === $dueDate->format('Y-m-d')) {
                    if ($crone_job['type'] == 'reminder') {
                        $this->send_reminder_email($invoice, 'reminder');
                    } else if ($crone_job['type'] == 'due') {
                        $this->send_reminder_email($invoice, 'due');
                    }
    
                    // After sending email, remove the cron job entry permanently
                    $this->invoice_crone_job_model->deleteRecord(['id' => $crone_job['id']]);
                }
            }
        }
    }
    
    public function send_reminder_email($invoice, $type) {
        // Calculate pending amount
        $pending_amount = $invoice['payable_amount'] - $invoice['paid_amount'];
    
        // Customize subject and body based on reminder type
        if ($type === 'reminder') {
            $subject = "Payment Reminder: Due on " . date('d/m/Y', strtotime($invoice['due_date']));
            $message_type = "This is a reminder that your payment is due in a few days on <strong>" . date('d/m/Y', strtotime($invoice['due_date'])) . "</strong>. Please make the payment to avoid any late fees.";
        } else if ($type === 'due') {
            $subject = "Invoice Payment Due Today: " . date('d/m/Y', strtotime($invoice['due_date']));
            $message_type = "Your payment for the invoice is due today. Please make the payment to avoid any penalties.";
        }
        $inv_type = $type === 'reminder' ? 'Reminder' : 'Due';
    
        // Email body
        $body = "<html>
            <head>
                <style>
                    body {
                        font-family: 'Arial', sans-serif;
                        background-color: #f5f5f5;
                        color: #333;
                        margin: 0;
                        padding: 20px;
                    }
                    .container {
                        max-width: 600px;
                        margin: 0 auto;
                        padding: 20px;
                        background-color: #ffffff;
                        border-radius: 8px;
                        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
                    }
                    h1 {
                        color: #3498db;
                        font-size: 24px;
                        margin-bottom: 20px;
                    }
                    p {
                        line-height: 1.5;
                        margin-bottom: 10px;
                    }
                    .amount-details {
                        padding: 15px;
                        border-radius: 5px;
                        margin: 20px 0;
                        background-color: #e9ecef;
                        border-left: 4px solid #3498db;
                    }
                    .amount-details p {
                        margin: 5px 0;
                    }
                    .note {
                        background-color: #e9ecef;
                        padding: 10px;
                        border-radius: 5px;
                        margin-top: 20px;
                    }
                    .footer {
                        margin-top: 30px;
                        font-size: 14px;
                        color: #777;
                    }
                </style>
            </head>
            <body>
                <div class='container'>
                    <h1>Payment {$inv_type}</h1>
                    <p>Dear {$invoice['name']},</p>
                    <p>{$message_type}</p>
                    
                    <div class='amount-details'>
                        <p><strong>Total Amount:</strong> ₹{$invoice['total_amount']}</p>
                        <p><strong>Discount Amount:</strong> ₹{$invoice['discount_amount']}</p>
                        <p><strong>Payable Amount:</strong> ₹{$invoice['payable_amount']}</p>
                        <p><strong>Paid Amount:</strong> ₹{$invoice['paid_amount']}</p>
                        <p><strong>Pending Amount:</strong> ₹{$pending_amount}</p>
                    </div>
    
                    <p>If you have already made the payment, please disregard this email. Otherwise, please ensure that the payment is made by the due date to avoid any late fees.</p>
                    
                    <div class='note'>
                        <p><strong>Note:</strong> If you have any questions regarding this invoice, feel free to contact our support team.</p>
                    </div>
                    
                    <div class='footer'>
                        <p>Best regards,</p>
                        <p>Tuit Online</p>
                    </div>
                </div>
            </body>
        </html>";
    
        // Assuming send_email is a predefined function that sends the email
        send_email($invoice['email'], $invoice['name'], $subject, $body);
    }



}
