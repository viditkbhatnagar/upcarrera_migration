<?php 
namespace App\Controllers\App;
use App\Models\Users_model;
use App\Models\University_model;

class Reports extends AppBaseController
{
    private $users_model;
    private $university_model;

    public function __construct()
    {
        parent::__construct();
        $this->users_model = new Users_model();
        $this->university_model = new University_model();
    }
    
    public function students_report(){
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
        if ($this->request->getGet('university_id') != null) {
            $where += [
                'users.university_id' => (int)$this->request->getGet('university_id') 
            ];
            
        }
        
        if ($this->request->getGet('enrollment_status') != null) {
            $where += [
                'students.enrollment_status' => (int)$this->request->getGet('enrollment_status') 
            ];
            
        }
        if ($this->request->getGet('admission_status') != null) {
            $where += [
                'students.admission_status' => (int)$this->request->getGet('admission_status') 
            ];
            
        }
        if ($this->request->getGet('consultant') != null) {
            $where += [
                'students.consultant_id' => (int)$this->request->getGet('consultant') 
            ];
            
        }
        if ($this->request->getGet('referred_by') != null) {
            $where += [
                'students.referred_by' => (int)$this->request->getGet('referred_by') 
            ];
            
        }
    
        $this->data['students'] = $this->users_model->get_join(
            [
                ['students', 'students.student_id = users.id'], // Join students table
                ['users as clients', 'students.referred_by = clients.id', 'left'], // Left join with clients
                ['university', 'users.university_id = university.id', 'left'], // Left join with clients
                ['users as cunsultant', 'students.consultant_id = cunsultant.id', 'left'], // Left join with clients
            ],
            $where,
            [
                'users.*', 
                'students.student_id',
                'students.enrollment_id',
                'students.dob',
                'students.gender',
                'students.address',
                'students.consultant_id',
                'students.fee',
                'students.academic_summaries',
                'students.documents',
                'students.enrollment_status',
                'students.admission_status', 
                'university.title as university_name', 
                'IF(students.referred_by = 0 OR clients.id IS NULL, "Not Referred", clients.name) as referred_by_client', // Handle "Not Referred"
                'IF(students.consultant_id = 0 OR cunsultant.id IS NULL, "", cunsultant.name) as cunsultant_name' // Handle "Not Referred"
            ]
        )->getResultArray();
        
        $this->data['universities'] = $this->university_model->get()->getResultArray();
        $this->data['consultants'] = $this->users_model->get(['role_id' => 6])->getResultArray();
        $this->data['clients'] = $this->users_model->get(['role_id' => 8])->getResultArray();
        
        $this->data['page_title'] = 'Students Report';
        $this->data['page_name'] = 'Reports/students_report';
        return view('App/index', $this->data);
    }
    
    public function consultant_performance_report()
    {
        $search_key = $this->request->getGet('search_key');
        $status = $this->request->getGet('status');
        $university_id = $this->request->getGet('university');
        $where = [];
        $where['role_id'] = 6;
    
        if (isset($search_key)) {
            // Use an array to build OR conditions
            $where = [
                'role_id' => 6,
                'OR' => [
                    'name LIKE' => "%$search_key%",
                    'phone LIKE' => "%$search_key%",
                    'email LIKE' => "%$search_key%"
                ]
            ];
        }
    
        if (isset($status)) {
            $where['status'] = $status;
        }
    
        $this->data['list_items'] = $this->users_model->get($where)->getResultArray();
    
        foreach ($this->data['list_items'] as $key => $consultant) {
            $consultant_id = $consultant['id'];
    
            // Fetch the students and calculate the totals
            $students = $this->users_model->get_join(
                [
                    ['students', 'students.student_id = users.id'],
                ],
                ['users.role_id' => 4, 'students.consultant_id' => $consultant_id],
                ['students.fee', 'users.name']
            )->getResultArray();
    
            $total_students = count($students);
            $total_fee_students = array_sum(array_column($students, 'fee'));
    
            // Add the data to the consultant's list_items
            $this->data['list_items'][$key]['students'] = $students;
            $this->data['list_items'][$key]['total_students'] = $total_students;
            $this->data['list_items'][$key]['total_fee_students'] = $total_fee_students;
        }
        
        $this->data['universities'] = $this->university_model->get()->getResultArray();
    
        $this->data['page_title'] = 'Consultant Performance Report';
        $this->data['page_name'] = 'Reports/consultant_performance_report';
        return view('App/index', $this->data);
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
        
        $university = $this->university_model->get()->getResultArray();
        $this->data['universities'] = array_column($this->university_model->get()->getResultArray(),'title','id');
        $this->data['page_title'] = 'Fee Report';
        $this->data['page_name'] = 'Reports/fee_report';
        
        return view('App/index', $this->data);
    }
}
