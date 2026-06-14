<?php
namespace App\Controllers\App;
use App\Models\Upload_document_model;
use App\Models\Document_type_model;
use App\Models\Invoice_model;
use App\Models\Payment_model;
use App\Models\University_model;
use App\Models\Users_model;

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
        $this->users_model = new Users_model();
    }

    public function index(){
        
        $where = [];
        
        if($this->request->getGet('university_id')){
            $where['users.university_id'] = $this->request->getGet('university_id');
        }
        
        $where['users.role_id'] = 4;
        
    
        $this->data['students'] = $this->users_model->get_join(
            [
                ['students', 'students.student_id = users.id'], 
                ['users as clients', 'students.referred_by = clients.id', 'left'], 
                ['university', 'university.id = users.university_id'],
                ['course', 'course.id = students.course_id'],
                ['users as consultants', 'students.consultant_id = consultants.id'], 
                ['users as pipeline', 'students.pipeline_user = pipeline.id'], 
            ],
            $where,
            [
                'users.*',
                'students.id as student_id',
                'students.address',
                'students.consultant_id',
                'students.source',
                'students.admission_status',
                'students.adm_pipeline',
                'university.title as university_name',
                'course.title as course_name',
                'consultants.name as consultant_name',
                'pipeline.name as pipeline_name',
                'IF(students.referred_by = 0 OR clients.id IS NULL, "Not Referred", clients.name) as referred_by_client'
            ]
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
