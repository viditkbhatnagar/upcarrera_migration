<?php
//File: app/Controllers/Api/Home.php

namespace App\Controllers\Api\Student;

use App\Controllers\Api\Api;
use App\Models\Course_model;
use App\Models\Payment_model;
use App\Models\Users_model;
use App\Models\Invoice_model;

class Payment extends Api
{
    private $users_model;
    public function __construct(){
        $this->course_model      = new Course_model();
        $this->users_model       = new Users_model();
        $this->payment_model     = new Payment_model();
        $this->invoice_model     = new Invoice_model();
    }
    
    public function create_order(){
        
        $this->is_valid_request(['GET']);
        
        $receipt = $this->request->getGet('receipt');
        $amount = $this->request->getGet('amount');
        $currency = $this->request->getGet('currency');
        $invoice_id = $this->request->getGet('invoice_id');
        
        $data = $this->payment_model->create_order($this->user_id, $receipt, $amount, $currency, $invoice_id);
   
   
        $this->response_data = ['status' => 1,'message' => 'success' , 'data' => $data];
        return $this->set_response();
    }
    
    // complete order
    public function complete_order(){
        $this->is_valid_request(['GET']);
        
        $invoice_id = $this->request->getGet('invoice_id');
        $razorpay_order_id = $this->request->getGet('razorpay_order_id');
        $razorpay_payment_id = $this->request->getGet('razorpay_payment_id');
        $razorpay_signature = $this->request->getGet('razorpay_signature');
        $is_upgrade = $this->request->getGet('is_upgrade');
        $coupon_id = $this->request->getGet('coupon_id');
        
        $this->payment_model->complete_order($this->user_id, $invoice_id, $razorpay_order_id, $razorpay_payment_id, $razorpay_signature);
        $this->response_data = ['status' => 1, 'message' => 'Payment success!', 'data' => []];
        return $this->set_response();
    }
    
}
