<?php 
namespace App\Controllers\App;
use App\Models\Course_model;
use App\Models\Users_model;
use App\Models\Enrol_model;
use App\Models\Sessions_model;
use App\Models\Subjects_model;
use App\Models\Payment_model;
use App\Models\Invoice_model;

class Invoice_report extends AppBaseController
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
        $this->invoice_model = new Invoice_model();
    }
    
    public function index(){
        
        
        
        $this->data['page_title'] = 'Invoice Report';
        $this->data['page_name'] = 'Invoice_report/index';
        return view('App/index', $this->data);
    }
}
