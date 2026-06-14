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

class Finance extends AppBaseController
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

    public function index() {
        $where = [];
        
        if(is_telecallers()) {
            $where = [
                'users.role_id' => 4,
                'users.telecaller_id' => get_user_id()
            ];
        } elseif (is_institutions()){
            $where = [
                'users.role_id' => 4,
                'users.created_by' => get_user_id()
            ];
        } else {
            $where = [
                'users.role_id' => 4
            ];
        }
        if (!empty($this->request->getGet('from_date')) && !empty($this->request->getGet('to_date'))) {
            $where += [
                'users.created_at >=' => $this->request->getGet('from_date') . ' 00:00:00',
                'users.created_at <=' => $this->request->getGet('to_date') . ' 23:59:59'
            ];
        }
    
        $this->data['students'] = $this->users_model->get_join(
            [
                ['students', 'students.student_id = users.id'],
            ],
            $where,
            [
                'users.*', 'students.student_id','students.enrollment_id','students.dob','students.gender','students.address','students.consultant_id','students.fee','students.academic_summaries','students.documents','students.enrollment_status','students.admission_status'
            ]
        )->getResultArray();
        
        // $this->data['students'] = $this->users_model->get($where)->getResultArray();
        $university = $this->university_model->get()->getResultArray();
        $this->data['universities'] = array_column($this->university_model->get()->getResultArray(),'title','id');
        $this->data['page_title'] = 'Finance';
        $this->data['page_name'] = 'Finance/index';
        
        return view('App/index', $this->data);
    }
    
    public function view($id)
    {
        $this->data['universities'] = array_column($this->university_model->get()->getResultArray(),'title','id');
         $this->data['country_code'] = get_country_code();
         $this->data['consultants'] = array_column($this->users_model->get(['role_id' => 6], ['id', 'name'])->getResultArray(),'name','id');
        $this->data['view_data'] = $this->users_model->get_join(
            [
                ['students', 'students.student_id = users.id'],
            ],
            ['users.id' => $id],
            [
                'users.*', 'students.student_id','students.fee','students.courses','students.course_status','students.paymentStatus'
            ]
        )->getRowArray();
        
        $this->data['courses'] = array_column(
            $this->course_model->get([], ['fee_structure', 'title', 'id'])->getResultArray(),
            null,
            'id'
        );
        // echo "<pre>"; print_r($this->data['view_data']); exit;
        return view('App/Finance/view', $this->data);
    }

}
