<?php
namespace App\Controllers\App;
use App\Models\Upload_document_model;
use App\Models\Document_type_model;
use App\Models\Invoice_model;
use App\Models\Payment_model;
use App\Models\University_model;


class University_commission extends AppBaseController
{
    private $upload_model;
    private $document_type_model;
    private $invoice_model;
 
    public function __construct()
    {
        parent::__construct();
        $this->upload_model = new Upload_document_model();
        $this->document_type_model = new Document_type_model();
        $this->invoice_model = new Invoice_model();
        $this->payment_model = new Payment_model();
        $this->university_model = new University_model();
    }

    public function index(){
        
        $filter_where = [];
        if (!empty($this->request->getGet('from_date')) && !empty($this->request->getGet('to_date'))) {
            $filter_where = [
                'payment.created_on >=' => $this->request->getGet('from_date'),
                'payment.created_on <=' => $this->request->getGet('to_date') 
            ];
        } else {
            $filter_where = [];
        }
        
        $this->data['list_items'] = $this->payment_model->get_join(
            [
                ['invoice','invoice.id = payment.invoice_id'],
                ['users','users.id = payment.user_id'],
                ['course','course.id = invoice.course_id'],
                ['university','university.id = invoice.university_id'],
                ['semester','semester.id = invoice.semester_id']
            ],
            $filter_where,
            ['users.name as student_name','course.title as course_title','semester.title as semester_title','university.title as university_title','invoice.total_amount','invoice.id as invoice_id','invoice.collected_commission_of_university','SUM(payment.paid_amount) as total_paid_amount','SUM(payment.university_commision_amount) as total_university_commision_amount','payment.*'],
            [],[],['payment.invoice_id']
            )->getResultArray();
        
        log_message('error','$last: '.print_r(get_last_query(),true));
            
            
        $this->data['universities'] = $this->university_model->get()->getResultArray();
        $this->data['page_title'] = 'University commission';
        $this->data['page_name'] = 'University_commission/index';
        return view('App/index', $this->data);
    }
    
    public function ajax_collect($payment_id,$university_commision_amount,$invoice_id){
        $this->data['payment_id'] = $payment_id;
        $this->data['university_commision_amount'] = $university_commision_amount;
        $this->data['invoice_id'] = $invoice_id;
        echo view('App/University_commission/ajax_collect', $this->data);
    }
    
    public function collect(){
        
        $collected_commison = $this->request->getPost('collected_commison');
        $invoice_id         = $this->request->getPost('invoice_id');
        
        $if_taken = $this->invoice_model->get(['id' => $invoice_id])->getRowArray();
        if($if_taken['collected_commission_of_university']==null){
            $this->invoice_model->edit(['collected_commission_of_university' => $collected_commison],['id' => $invoice_id]);
        }else{
            $total_amount = $if_taken['collected_commission_of_university'] + $collected_commison;
            $this->invoice_model->edit(['collected_commission_of_university' => $total_amount],['id' => $invoice_id]);
        }
        
        return redirect()->to(base_url('app/university_commission/index'));
        
    }

}
