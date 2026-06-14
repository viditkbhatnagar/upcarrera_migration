<?php 
namespace App\Controllers\App;
use App\Models\Course_model;
use App\Models\Users_model;
use App\Models\Enrol_model;
use App\Models\Sessions_model;
use App\Models\Subjects_model;
use App\Models\Payment_model;

class Students_report extends AppBaseController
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
    
    public function index(){
        $enrol_details = $this->enrol_model->get()->getResultArray();
        $this->data['enroled_course_id'] = array_column($enrol_details, 'course_id', 'student_id');
        $course_details = $this->course_model->get()->getResultArray();
        $this->data['course_titles'] = array_column($course_details, 'title', 'id');
        
        $sessions_data = $this->sessions_model->get()->getResultArray();
        if (!empty($this->request->getGet('from_date')) && !empty($this->request->getGet('to_date'))) {
            $filter_where = [
                'created_at >=' => $this->request->getGet('from_date') . ' 00:00:00',
                'created_at <=' => $this->request->getGet('to_date') . ' 23:59:59'
            ];
        } else {
            $filter_where = [];
        }
        
        $completed_sessions = [];
        foreach ($sessions_data as $session) {
            if ($session['teacher_status'] == 1 && $session['students_status'] == 1) {
                if (!isset($completed_sessions[$session['student_id']])) {
                    $completed_sessions[$session['student_id']] = 0;
                }
                $completed_sessions[$session['student_id']]++;
            }
        }
        $this->data['completed_sessions'] = $completed_sessions;

        // Get all subjects to calculate the price per session
        $subjects = $this->subjects_model->get()->getResultArray();
        $subject_prices = array_column($subjects, 'session_amount', 'id');

        $total_amounts = [];
        // foreach ($enrol_details as $enrol) {
        //     $student_id = $enrol['student_id'];
        //     $subject_id = $enrol['subject_id'];
        //     // $sessions = $enrol['sessions'];
        //     $price_per_session = isset($subject_prices[$subject_id]) ? $subject_prices[$subject_id] : 0;
        //     // $total_amount = $sessions * $price_per_session;
            
        //     if (!isset($total_amounts[$student_id])) {
        //         $total_amounts[$student_id] = 0;
        //     }
        //     $total_amounts[$student_id] += $total_amount;
        // }
        // $this->data['total_amounts'] = $total_amounts;
        
        // // Get all payments to calculate the total paid amount per student
        // $payments = $this->payment_model->get()->getResultArray();
        // $paid_amounts = [];
        // foreach ($payments as $payment) {
        //     $student_id = $payment['user_id'];
        //     if (!isset($paid_amounts[$student_id])) {
        //         $paid_amounts[$student_id] = 0;
        //     }
        //     $paid_amounts[$student_id] += $payment['paid_amount'];
        // }
        // $this->data['paid_amounts'] = $paid_amounts;
        $filter_where['role_id'] = 4;
        if (!empty($filter_where)) {
            $this->data['list_items'] = $this->users_model->get($filter_where)->getResultArray();
        } else {
            $this->data['list_items'] = $this->users_model->get(['role_id' => 4])->getResultArray();
        }
        
        $this->data['page_title'] = 'Student Report';
        $this->data['page_name'] = 'Students_report/index';
        return view('App/index', $this->data);
    }
}
