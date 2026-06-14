<?php 
namespace App\Controllers\App;
use App\Models\Course_model;
use App\Models\Users_model;
use App\Models\Enrol_model;
use App\Models\Sessions_model;
use App\Models\Subjects_model;
use App\Models\Payment_model;

class Income_report extends AppBaseController
{
    private $course_model;
    private $users_model;
    private $enrol_model;
    private $sessions_model;
    private $subjects_model;
    private $payment_model;
    
    public function __construct()
    {
        parent::__construct();
        $this->course_model = new Course_model();
        $this->users_model = new Users_model();
        $this->enrol_model = new Enrol_model();
        $this->sessions_model = new Sessions_model();
        $this->subjects_model = new Subjects_model();
        $this->payment_model = new Payment_model();
    }
    
    public function index() {
        $filter_where = []; // Initialize $filter_where as an empty array
    
        if (!empty($this->request->getGet('from_date'))) {
            $filter_where['date(payment.created_on) >='] = $this->request->getGet('from_date');
        } 
    
        if (!empty($this->request->getGet('to_date'))) {
            $filter_where['date(payment.created_on) <='] = $this->request->getGet('to_date');
        }
        
        if(is_telecallers()){ 
            $filter_where['users.telecaller_id'] = get_user_id();
            $this->data['list_items'] = $this->payment_model->get_join(
                [
                    ['users', 'users.id = payment.user_id'],
                    ['invoice', 'invoice.id = payment.invoice_id'],
                    ['course', 'course.id = invoice.course_id'],
                    ['semester', 'semester.id = invoice.semester_id'],
                ],
                $filter_where,
                ['payment.*', 'users.name', 'users.phone', 'invoice.total_amount', 'invoice.discount_amount', 'invoice.payable_amount', 'course.title as course_title','semester.title as semester_title','SUM(payment.paid_amount) as total_paid_amount'],
                [],
                [],
                ['payment.invoice_id']
            )->getResultArray();
        }elseif(is_institutions()){
            $filter_where['users.created_by'] = get_user_id();
            $this->data['list_items'] = $this->payment_model->get_join(
                [
                    ['users', 'users.id = payment.user_id'],
                    ['invoice', 'invoice.id = payment.invoice_id'],
                    ['course', 'course.id = invoice.course_id'],
                    ['semester', 'semester.id = invoice.semester_id'],
                ],
                $filter_where,
                ['payment.*', 'users.name', 'users.phone', 'invoice.total_amount', 'invoice.discount_amount', 'invoice.payable_amount', 'course.title as course_title','semester.title as semester_title','SUM(payment.paid_amount) as total_paid_amount'],
                [],
                [],
                ['payment.invoice_id']
            )->getResultArray();
        }else{
            $this->data['list_items'] = $this->payment_model->get_join(
                [
                    ['users', 'users.id = payment.user_id'],
                    ['invoice', 'invoice.id = payment.invoice_id'],
                    ['course', 'course.id = invoice.course_id'],
                    ['semester', 'semester.id = invoice.semester_id'],
                ],
                $filter_where,
                ['payment.*', 'users.name', 'users.phone', 'invoice.total_amount', 'invoice.discount_amount', 'invoice.payable_amount', 'course.title as course_title','semester.title as semester_title','SUM(payment.paid_amount) as total_paid_amount'],
                [],
                [],
                ['payment.invoice_id']
            )->getResultArray();
        }
            
        // echo"<pre>";print_r($this->data);die();
        $this->data['page_title'] = 'Income Report';
        $this->data['page_name'] = 'Income_report/index';
        return view('App/index', $this->data);
    }
}
