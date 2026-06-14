<?php namespace App\Models;

use CodeIgniter\Model;

use Razorpay\Api\Api;
use Razorpay\Api\Errors\SignatureVerificationError;

use App\Models\Users_model;
use App\Models\Course_model;
use App\Models\Invoice_model;
use App\Models\Create_order_model;

class Payment_model extends Base_model
{
    protected $table         = 'payment';      // Database table name
    protected $primaryKey    = 'id';         // Primary key of the table
    protected $returnType    = 'App\Entities\Payment';  // Entity class name
    protected $useTimestamps = true;         // Auto handle timestamps
    protected $allowedFields = ['title'];  // Fields that can be manipulated

    // Optional: Define validation rules
    protected $validationRules    = [
        'title' => 'required',
    ];
    
    public function get_current_day_income() {
        // Get the current date
        $today = date('Y-m-d');
    
        // Ensure the correct condition is applied
        return $this->selectSum('paid_amount')
                    ->get(['DATE(payment_date)' => $today])
                    ->getRow()
                    ->paid_amount ?? 0;
    }
    
    public function get_total_pending_amount() {
        // Instantiate Invoice_model to access the invoice data
        $this->invoice_model = new Invoice_model();
    
        // Get the total payable amount from the invoice table
        $totalPayable = $this->invoice_model->get(null, ['SUM(payable_amount) as total_payable'])->getRow()->total_payable;
    
        // Get the total paid amount from the payment table
        $totalPaid = $this->get(null, ['SUM(paid_amount) as total_paid'])->getRow()->total_paid;
    
        // Calculate pending amount
        $pendingAmount = $totalPayable - $totalPaid;
    
        return $pendingAmount;
    }


    public function create_order($student_id, $receipt, $amount, $currency, $invoice_id): array {
        $api = new Api(get_settings('razorpay_api_key'), get_settings('razorpay_api_secret_key'));
        
        $response = $api->order->create([
            'receipt'     => $receipt,
            'amount'      => $amount,
            'currency'    => $currency,
        ]);
 

        $return['id']             = $response['id'];
        $return['entity']         = $response['entity'];
        $return['amount']         = $response['amount'];
        $return['amount_paid']    = $response['amount_paid'];
        $return['amount_due']     = $response['amount_due'];
        $return['currency']       = $response['currency'];
        $return['receipt']        = $response['receipt'];
        $return['offer_id']       = $response['offer_id'];
        $return['status']         = $response['status'];
        $return['attempts']       = $response['attempts'];

        //save order
        $order_save['invoice_id']   = $invoice_id;
        $order_save['order_id']     = $response['id'];
        $order_save['amount']       = $amount/100;
        $order_save['student_id']      = $student_id;
        $order_save['order_status'] = 'pending';
        $order_save['datetime']     = date('Y-m-d H:i:s');
        
        $builder = $this->db->table('create_order');
        $order_id = $builder->insert($order_save);

        return $return;
    }
    
    public function complete_order($student_id, $invoice_id, $razorpay_order_id, $razorpay_payment_id, $razorpay_signature, $is_upgrade, $coupon_id): bool {
        
        $logger = service('logger');
        $this->users_model = new Users_model();
        $this->course_model = new Course_model();
        $this->invoice_model = new Invoice_model();
        $this->create_order_model = new Create_order_model();
        $this->payments_model = new Payments_model();



        $order_details = $this->create_order_model->get(['order_id' => $razorpay_order_id])->getRow();
        $user = $this->users_model->get(['id' => $student_id])->getRow();
        $invoice = $this->invoice_model->get(['id' => $package_id])->getRow();
        // $logger->error('subject order Error: ' . db_connect()->getLastQuery());
        
        
        $amount_paid = $invoice->amount;
        $amount_paid    = $order_details->amount;

        $data = array(
            'student_id'            => $student_id,
            'invoice_id'            => $invoice->id,
            'amount_paid'           => $amount_paid,
            'razorpay_payment_id'   => $razorpay_payment_id,
            'user_phone'            => $user->phone,
            'user_email'            => $user->email ?? "",
            'razorpay_order_id'     => $razorpay_order_id,
            'razorpay_signature'    => $razorpay_signature,
            'payment_date'          => date('Y-m-d H:i:s'),
            'created_at'            => date('Y-m-d H:i:s'),
            'updated_at'            => date('Y-m-d H:i:s'),
            'created_by'            => $student_id,
            'updated_by'            => $student_id,
        );

        $this->verify_payment_signature($razorpay_signature, $razorpay_payment_id, $razorpay_order_id);

        $check_payment = $this->payments_model->get(['razorpay_payment_id' => $razorpay_payment_id]);
        
        if ($check_payment->getNumRows() > 0) {
            return false;
        }else{
            $payment_id = $this->payments_model->add($data);
            $logger->error('Database Error: ' . db_connect()->getLastQuery());
        }
        $this->create_order_model->edit(['order_status' => 'completed'], ['order_id' => $razorpay_order_id]);
        return true;
    }
    
    // verify payment signature
    public function verify_payment_signature($razorpay_signature, $razorpay_payment_id, $razorpay_order_id){
        $api = new Api(get_settings('razorpay_api_key'), get_settings('razorpay_api_secret_key'));
        $attributes  = [
            'razorpay_signature'      => $razorpay_signature,
            'razorpay_payment_id'     => $razorpay_payment_id ,
            'razorpay_order_id'       => $razorpay_order_id
        ];
        $order  = $api->utility->verifyPaymentSignature($attributes);
    }


}
