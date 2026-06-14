<?php 
namespace App\Controllers\App;
use App\Models\Users_model;
use App\Models\Teacher_salary_model;
use App\Models\Salary_payment_model;
use App\Models\Sessions_model;

class Teacher_salary extends AppBaseController
{
    private $users_model;
    private $teacher_salary_model;
    private $salary_payment_model;
    private $sessions_model;

    public function __construct()
    {
        parent::__construct();
        $this->users_model = new Users_model();
        $this->teacher_salary_model = new Teacher_salary_model();
        $this->salary_payment_model = new Salary_payment_model();
        $this->sessions_model = new Sessions_model();
    }
    
    public function index(){
        $teachers_list = $this->users_model->get(['role_id' => 3])->getResultArray();
        $this->data['teacher_names'] = array_column($teachers_list, 'name', 'id');
        $list_items = $this->teacher_salary_model->get()->getResultArray();

        // Calculate total salary paid and pending for each teacher
        // foreach ($list_items as &$item) {
        //     $teacher_id = $item['teacher_id'];
        //     $total_paid = $this->salary_payment_model->get(['teacher_id' => $teacher_id], 'SUM(paid_amount) as total_paid')->getRowArray();
        //     $item['total_paid'] = $total_paid['total_paid'] ?? 0;
        //     $item['total_pending'] = $item['salary'] - $item['total_paid'];

        //     // Determine the status
        //     if ($item['total_paid'] == 0) {
        //         $item['status'] = 'Incomplete';
        //     } elseif ($item['total_paid'] >= $item['salary']) {
        //         $item['status'] = 'Completed';
        //     } else {
        //         $item['status'] = 'Pending';
        //     }
        // }

        $this->data['list_items'] = $list_items;
        $this->data['page_title'] = 'Teacher Salary';
        $this->data['page_name'] = 'Teacher_salary/index';
        return view('App/index', $this->data);
    }
    
    public function ajax_add_salary(){
        $this->data['teachers_list'] = $this->users_model->get(['role_id' => 3])->getResultArray();
        echo view('App/Teacher_salary/ajax_add_salary', $this->data);
    }

    public function add_salary(){
        if ($this->request->getMethod() === 'post'){
            $teacher_id = $this->request->getPost('teacher_id');
            $data = [
                'teacher_id' => $teacher_id,
                'salary_30' => $this->request->getPost('salary_30'),
                'salary_45' => $this->request->getPost('salary_45'),
                'salary_1' => $this->request->getPost('salary_1'),
                'salary_confirmed_demo' => $this->request->getPost('salary_confirmed_demo'),
                'created_by' => get_user_id(),
                'created_at' => date('Y-m-d H:i:s'),
            ];
            
            $check_salary_exists = $this->teacher_salary_model->get(['teacher_id' => $teacher_id])->getNumRows();
            if($check_salary_exists > 0){
                session()->setFlashdata('message_danger', "Teacher already has an assigned salary");
            } else{
                $response = $this->teacher_salary_model->add($data);
                if ($response){
                    session()->setFlashdata('message_success', "Salary Added Successfully!");
                }else{
                    session()->setFlashdata('message_danger', "Something went wrong! Try Again");
                }
            }
        }
        return redirect()->to(base_url('app/teacher_salary/index'));
    }

    // New methods for editing salary
    public function ajax_edit_salary($id){
        $this->data['teachers_list'] = $this->users_model->get(['role_id' => 3])->getResultArray();
        $this->data['salary_data'] = $this->teacher_salary_model->get(['id'=>$id])->getRowArray();
        echo view('App/Teacher_salary/ajax_edit_salary', $this->data);
    }

    public function edit_salary(){
        if ($this->request->getMethod() === 'post'){
            $teacher_id = $this->request->getPost('teacher_id');
            $id = $this->request->getPost('id');
            $data = [
                'teacher_id' => $teacher_id,
                'salary_30' => $this->request->getPost('salary_30'),
                'salary_45' => $this->request->getPost('salary_45'),
                'salary_1' => $this->request->getPost('salary_1'),
                'salary_confirmed_demo' => $this->request->getPost('salary_confirmed_demo'),
                'updated_by' => get_user_id(),
                'updated_at' => date('Y-m-d H:i:s'),
            ];

            $response = $this->teacher_salary_model->edit($data, ['id' => $id]);
            if ($response){
                session()->setFlashdata('message_success', "Salary Updated Successfully!");
            }else{
                session()->setFlashdata('message_danger', "Something went wrong! Try Again");
            }
        }
        return redirect()->to(base_url('app/teacher_salary/index'));
    }
    
    public function ajax_payment_history($id)
    {
        // Fetch payment history for the specified teacher
        $payment_history = $this->salary_payment_model->get(['teacher_id' => $id])->getResultArray();
        
        // Pass data to the view
        $this->data['list_items'] = $payment_history;
        $this->data['teacher_id'] = $id;
        echo view('App/Teacher_salary/ajax_payment_history', $this->data);
    }
    
    public function get_teacher_salary_by_month(){
        $monthYear = $this->request->getPost('monthYear');
        $teacher_id = $this->request->getPost('teacher_id');
        // log_message('error','mo '.print_r($monthYear,true));
        // log_message('error','t '.print_r($teacher_id,true));
        // Assuming $monthYear is in the format 'YYYY-MM'
        list($year, $month) = explode('-', $monthYear);
        $payment_history = $this->salary_payment_model->get(['teacher_id' => $teacher_id, 'MONTH(payment_date)' => $month, 'YEAR(payment_date)' => $year])->getResultArray();
        return $this->response->setJSON(['list_items' => $payment_history]);
    }
    
    public function ajax_make_payment($id, $month) {
        $filter_where = [
            'scheduled_date >=' => $month . '-01',  // Start of the month
            'scheduled_date <=' => date('Y-m-t', strtotime($month . '-01'))  // End of the month
        ];
        
        // Fetch salary data and payment details for the specified teacher
        $salary_data = $this->sessions_model->get_total_and_completed_sessions($id, $filter_where);
        
        // Fetch all payment details for the specified teacher and month
        $payment_details = $this->salary_payment_model->get([
            'teacher_id' => $id,
            'payment_date >=' => $month . '-01',
            'payment_date <=' => date('Y-m-t', strtotime($month . '-01'))
        ])->getResultArray();
        
        // Calculate total paid amount
        $total_paid = array_sum(array_column($payment_details, 'paid_amount'));
        
        // Extract salary components
        $salary_30min = $salary_data['salary_30min'];
        $salary_45min = $salary_data['salary_45min'];
        $salary_1hr = $salary_data['salary_1hr'];
        $confirmed_demo_salary = $salary_data['confirmed_demo_salary'];
        
        // Calculate the total salary
        $total_salary = $salary_30min + $salary_45min + $salary_1hr + $confirmed_demo_salary;
        
        // Calculate balance
        $balance = $total_salary - $total_paid;
        
        // Pass data to the view
        $this->data['salary_data'] = $salary_data;
        $this->data['total_paid'] = $total_paid;
        $this->data['balance'] = $balance;
        $this->data['id'] = $id; // Pass the teacher ID
        $this->data['month'] = $month;
        
        echo view('App/Teacher_salary/ajax_make_payment', $this->data);
    }



    public function make_payment() {
        if ($this->request->getMethod() === 'post') {
            // Retrieve POST data
            $teacher_id = $this->request->getPost('teacher_id');
            $paid_amount = $this->request->getPost('paid_amount');
            $payment_date = $this->request->getPost('payment_date');
            $reference_no = $this->request->getPost('reference_no');
            $payment_type = $this->request->getPost('payment_type');
            $remark = $this->request->getPost('remark');
            $month = $this->request->getPost('month');
        
            // Validate input
            if ($paid_amount <= 0) {
                session()->setFlashdata('message_danger', "The amount must be greater than 0.");
                redirect()->to(base_url('app/teacher_salary_report/index'));
            }
        
            // Format month and year
            $salary_month = date('m', strtotime($month)); // Zero-padded month (e.g., 07 for July)
            $salary_year = date('Y', strtotime($month)); // Full year (e.g., 2024)
        
            // Prepare data for insertion
            $data = [
                'teacher_id' => $teacher_id,
                'paid_amount' => $paid_amount,
                'payment_date' => $payment_date,
                'reference_no' => $reference_no,
                'payment_type' => $payment_type,
                'remark' => $remark,
                'created_at' => date('Y-m-d H:i:s'),
                'created_by' => get_user_id(),
                'month' => $salary_month,
                'year' => $salary_year
            ];
        
            // Insert payment data into the salary_payment_model
            $response = $this->salary_payment_model->add($data);
            if ($response) {
                session()->setFlashdata('message_success', "Payment Made Successfully!");
            } else {
                session()->setFlashdata('message_danger', "Something went wrong! Try Again");
            }
        }
        return redirect()->to(base_url('app/teacher_salary_report/index'));
    }


}
