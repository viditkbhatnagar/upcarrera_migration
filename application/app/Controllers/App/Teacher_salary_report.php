<?php 
namespace App\Controllers\App;
use App\Models\Users_model;
use App\Models\Sessions_model;
use App\Models\Demo_sessions_model;
use App\Models\Subjects_model;
use App\Models\Teacher_salary_model;
use App\Models\Session_attendance_teacher_model;
use App\Models\Salary_payment_model;

class Teacher_salary_report extends AppBaseController
{
    private $users_model;
    private $sessions_model;
    private $demo_sessions_model;
    private $subjects_model;
    private $teacher_salary_model;
    private $session_attendance_teacher_model;
    private $salary_payment_model;

    public function __construct()
    {
        parent::__construct();
        $this->users_model = new Users_model();
        $this->sessions_model = new Sessions_model();
        $this->demo_sessions_model = new Demo_sessions_model();
        $this->subjects_model = new Subjects_model();
        $this->teacher_salary_model = new Teacher_salary_model();
        $this->salary_payment_model = new Salary_payment_model();
    }
    
    public function index() {
        if (!empty($this->request->getGet('month'))) {
            // Use the month from the request
            $month = $this->request->getGet('month');
        } else {
            // Get the current month in 'YYYY-MM' format
            $month = date('Y-m');
        }
        
        // Create the filter for the start and end of the month
        $filter_where = [
            'scheduled_date >=' => $month . '-01',  // Start of the month
            'scheduled_date <=' => date('Y-m-t', strtotime($month . '-01'))  // End of the month
        ];
    
        // Fetch teachers
        $teachers = $this->users_model->get(['role_id' => 3])->getResultArray();
        
        $teacher_salary = [];
        foreach ($teachers as $key => $teacher) {
            // Get salary details for each teacher
            $salary_details = $this->sessions_model->get_total_and_completed_sessions($teacher['id'], $filter_where);
            
            // Fetch all payments made for the current month
            $payment_details = $this->salary_payment_model->get([
                'teacher_id' => $teacher['id'],
                'payment_date >=' => $month . '-01',
                'payment_date <=' => date('Y-m-t', strtotime($month . '-01'))
            ])->getResultArray();
            
            // Calculate total paid amount
            $total_paid = array_sum(array_column($payment_details, 'paid_amount'));
            
            // Calculate balance
            $balance = $salary_details['total_salary'] - $total_paid;
            
            // Add data to the array
            $teacher_salary[$key] = [
                'teacher_id' => $teacher['id'],
                'teacher_name' => $teacher['name'],
                'salary_details' => $salary_details,
                'total_paid' => $total_paid,
                'balance' => $balance
            ];
        }
    
        $this->data['teacher_salary'] = $teacher_salary;
        $this->data['month'] = $month;
        $this->data['page_title'] = 'Teacher Salary Report';
        $this->data['page_name'] = 'Teacher_salary_report/index';
        return view('App/index', $this->data);
    }

}
