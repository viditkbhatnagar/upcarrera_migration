<?php
namespace App\Controllers\App;
use App\Models\Leads_model;
use App\Models\Users_model;
use App\Models\Enrol_model;
use App\Models\Lead_status_model;
use App\Models\Lead_source_model;
use App\Models\Lead_activity_model;
use App\Models\Country_model;
use App\Models\Student_activity_model;
use App\Models\Course_model;
use App\Models\Subjects_model;
use App\Models\Lead_upload_model;
use App\Models\University_model;
use App\Models\Semester_model;
use App\Models\Invoice_model;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use App\Models\Sessions_model;
use App\Models\Students_model;
use App\Models\Finance_model;
use DateTime;

class Fee_payment_report extends AppBaseController
{
    private $users_model;
    private $enrol_model;
    private $leads_model;
    private $lead_status_model;
    private $lead_source_model;
    private $lead_activity_model;
    private $country_model;
    private $student_activity_model;
    private $course_model;
    private $subjects_model;
    private $sessions_model;
    private $lead_upload_model;
    private $students_model;
    private $finance_model;

    public function __construct()
    {
        parent::__construct();
        $this->users_model = new Users_model();
        $this->enrol_model = new Enrol_model();
        $this->leads_model = new Leads_model();
        $this->lead_status_model = new Lead_status_model();
        $this->lead_source_model = new Lead_source_model();
        $this->lead_activity_model = new Lead_activity_model();
        $this->country_model = new Country_model();
        $this->student_activity_model = new Student_activity_model();
        $this->course_model = new Course_model();
        $this->subject_model = new Subjects_model();
        $this->lead_upload_model = new Lead_upload_model();
        $this->sessions_model = new Sessions_model();
        $this->university_model = new University_model();
        $this->semester_model = new Semester_model();
        $this->invoice_model = new Invoice_model();
        $this->students_model = new Students_model();
        $this->finance_model = new Finance_model();
    }

    public function fee_report() {
        
        $where = [
            'users.role_id' => 4
        ];
        
        if (!empty($this->request->getGet('from_date')) && !empty($this->request->getGet('to_date'))) {
            $where += [
                'users.created_at >=' => $this->request->getGet('from_date') . ' 00:00:00',
                'users.created_at <=' => $this->request->getGet('to_date') . ' 23:59:59'
            ];
        }
        if ($this->request->getGet('university_id') != null) {
            $where += [
                'users.university_id' => (int)$this->request->getGet('university_id') 
            ];
            
        }
        if ($this->request->getGet('payment_status') != null) {
            $where += [
                'finance.payment_status' => $this->request->getGet('payment_status') 
            ];
            
        }
    
        $this->data['students'] = $this->users_model->get_join(
            [
                ['finance', 'finance.student_id = users.id'],
            ],
            $where,
            [
                'users.*', 'finance.id as finance_id', 'finance.tuitionFees','finance.examFees','finance.miscFees','finance.scholarship_details','finance.payment_status'
            ]
        )->getResultArray();
        
    //   echo "<pre>"; print_r($this->data['students']); exit;
        $university = $this->university_model->get()->getResultArray();
        $this->data['universities'] = array_column($this->university_model->get()->getResultArray(),'title','id');
        $this->data['page_title'] = 'Fee Report';
        $this->data['page_name'] = 'Reports/student_fee_payment_reports';
        
        return view('App/index', $this->data);
    }
    
    
    public function course_wise_report(){
                if (!empty($this->request->getGet('from_date')) && !empty($this->request->getGet('to_date'))) {
            $filter_where = [
                'course.created_at >=' => $this->request->getGet('from_date') . ' 00:00:00',
                'course.created_at <=' => $this->request->getGet('to_date') . ' 23:59:59'
            ];
        } else {
            $filter_where = [];
        }
        
         if (!empty($this->request->getGet('level'))) {
            $filter_where['level'] = $this->request->getGet('level');
        }
        $list_items = $this->course_model->get($filter_where)->getResultArray();
        $active_status = 0;
        $inactive_status = 0;
        foreach($list_items as $list_item){
            if($list_item['status'] == 1){
                $active_status++;
            }else{
                $inactive_status++;
            }
        }
        
        $this->data['list_items'] = $list_items;
        $this->data['active_status'] = $active_status;
        $this->data['inactive_status'] = $inactive_status;
        $this->data['universities'] = array_column($this->university_model->get([],['id','title'])->getResultArray(), 'title', 'id');
        
        $this->data['page_title'] = 'Course wise Report';
        $this->data['page_name'] = 'Reports/course_wise_report';
        return view('App/index', $this->data);
    }
   

}
