<?php
namespace App\Controllers\App;
use App\Models\University_model;
use App\Models\Users_model;
use App\Models\Sales_model;
use App\Models\Course_model;

class Sales extends AppBaseController
{
    private $university_model;
    public function __construct()
    {
        parent::__construct();
        $this->university_model = new University_model();
        $this->users_model = new Users_model();
        $this->sales_model = new Sales_model();
        $this->course_model = new Course_model();
    }

    public function index(){
        $search_key = $this->request->getGet('search_key');
        $course_id = $this->request->getGet('course_id');
        $university_id = $this->request->getGet('university_id');
        $consultant_id = $this->request->getGet('consultant_id');
        
        $where = [];
    
        if (!empty($search_key)) {
            // Use an array to build OR conditions
            $where = [
                'name LIKE' => "%$search_key%",
            ];
        }
        if (!empty($course_id)) {
            $where['course_id'] = $course_id;
        }
        if (!empty($university_id)) {
            $where['university_id'] = $university_id;
        }
        if (!empty($consultant_id)) {
            $where['leader'] = $consultant_id;
        }
        
        $this->data['list_items'] = $this->sales_model->get($where)->getResultArray();
        $this->data['universities'] = array_column($this->university_model->get([],['id','title'])->getResultArray(), 'title', 'id');
        $this->data['consultants'] = array_column($this->users_model->get(['role_id'=>6],['id','name'])->getResultArray(), 'name', 'id');
        $this->data['courses'] = array_column($this->course_model->get([],['id','title'])->getResultArray(), 'title', 'id');
        $this->data['page_title'] = 'Sales Team';
        $this->data['page_name'] = 'Sales/index';
        return view('App/index', $this->data);
    }
    
     public function add(){
         if ($this->request->getMethod() == 'get') {
            $this->data['universities'] = array_column($this->university_model->get([],['id','title'])->getResultArray(), 'title', 'id');
            $this->data['consultants'] = array_column($this->users_model->get(['role_id'=>6],['id','name'])->getResultArray(), 'name', 'id');
            $this->data['courses'] = array_column($this->course_model->get([],['id','title'])->getResultArray(), 'title', 'id');
            echo view('App/Sales/add', $this->data);
            
         } else if($this->request->getMethod() == 'post') {
             
             $data = [
                'name'      => $this->request->getPost('name'),
                'leader'     => $this->request->getPost('leader'),
                'members'     => json_encode($this->request->getPost('members')),
                'university_id'     => $this->request->getPost('university'),
                'course_id'   => $this->request->getPost('course'),
                'status'   => $this->request->getPost('status'),
                'created_at' => date('Y-m-d H:i:s'),
                'created_by' => get_user_id(),
            ];
             $response = $this->sales_model->add($data);
             if ($response) {
                session()->setFlashdata('message_success', "Sales Team Added Successfully!");
            } else {
                session()->setFlashdata('message_danger', "Failed to add Sales Team");
            }
            return redirect()->to(base_url('app/sales/index'));
         }
    }
    
    public function edit($id)
    {
        if ($this->request->getMethod() == 'get') {
            $salesTeam = $this->sales_model->get(['id' => $id])->getRowArray();
            if (!$salesTeam) {
                session()->setFlashdata('message_danger', "Sales Team not found!");
                return redirect()->to(base_url('app/sales/index'));
            }
            $this->data['edit_data'] = $salesTeam;
            $this->data['universities'] = array_column($this->university_model->get([], ['id', 'title'])->getResultArray(), 'title', 'id');
            $this->data['consultants'] = array_column($this->users_model->get(['role_id' => 6], ['id', 'name'])->getResultArray(), 'name', 'id');
            $this->data['courses'] = array_column($this->course_model->get([], ['id', 'title'])->getResultArray(), 'title', 'id');
            echo view('App/Sales/edit', $this->data);
        } else if ($this->request->getMethod() == 'post') {
    
            $data = [
                'name'          => $this->request->getPost('name'),
                'leader'        => $this->request->getPost('leader'),
                'members'       => json_encode($this->request->getPost('members')),
                'university_id' => $this->request->getPost('university'),
                'course_id'     => $this->request->getPost('course'),
                'status'        => $this->request->getPost('status'),
                'updated_at'    => date('Y-m-d H:i:s'),
                'updated_by'    => get_user_id(),
            ];
    
            // Update record in database
            $response = $this->sales_model->edit($data, ['id' => $id]);
            if ($response) {
                session()->setFlashdata('message_success', "Sales Team Updated Successfully!");
            } else {
                session()->setFlashdata('message_danger', "Failed to update Sales Team");
            }
            return redirect()->to(base_url('app/sales/index'));
        }
    }
    
     public function view($id)
    {
        $salesTeam = $this->sales_model->get(['id' => $id])->getRowArray();
        if (!$salesTeam) {
            session()->setFlashdata('message_danger', "Sales Team not found!");
            return redirect()->to(base_url('app/sales/index'));
        }
        $this->data['view_data'] = $salesTeam;
        $this->data['universities'] = array_column($this->university_model->get([], ['id', 'title'])->getResultArray(), 'title', 'id');
        $this->data['consultants'] = array_column($this->users_model->get(['role_id' => 6], ['id', 'name'])->getResultArray(), 'name', 'id');
        $this->data['courses'] = array_column($this->course_model->get([], ['id', 'title'])->getResultArray(), 'title', 'id');
        echo view('App/Sales/view', $this->data);
    
    }
    
    public function delete($id){
        if ($id > 0){
            if ($this->sales_model->remove(['id' => $id])){
                session()->setFlashdata('message_success', "Sales Team Deleted Successfully!");
            }else{
                session()->setFlashdata('message_danger', "Something went wrong! Try Again");
            }
        }else{
            session()->setFlashdata('message_danger', "Something went wrong! Try Again");
        }
        return redirect()->to(base_url('app/sales/index'));
    }
    
    public function performance(){
        $search_key = $this->request->getGet('search_key');
        $course_id = $this->request->getGet('course_id');
        $university_id = $this->request->getGet('university_id');
        $consultant_id = $this->request->getGet('consultant_id');
        
        $where = [];
    
        if (!empty($search_key)) {
            $where = [
                'name LIKE' => "%$search_key%",
            ];
        }
        if (!empty($course_id)) {
            $where['course_id'] = $course_id;
        }
        if (!empty($university_id)) {
            $where['university_id'] = $university_id;
        }
        if (!empty($consultant_id)) {
            $where['leader'] = $consultant_id;
        }
        
        $overall_students_count = $this->users_model->get(['role_id' => 4])->getNumRows();
        
        $this->data['list_items'] = $this->sales_model->get($where)->getResultArray();
        
        foreach ($this->data['list_items'] as $key => $team) {
            $total_fee = 0;
            $total_student = 0;
        
            foreach (json_decode($team['members']) as $consultant_id) {
                $students = $this->users_model->get_join(
                    [['students', 'students.student_id = users.id']],
                    ['users.role_id' => 4, 'students.consultant_id' => $consultant_id],
                    ['students.fee', 'users.name']
                )->getResultArray();
        
                $total_student += count($students);
                $total_fee += array_sum(array_column($students, 'fee'));
            }
        
            $this->data['list_items'][$key]['total_amount'] = $total_fee;
            $this->data['list_items'][$key]['success_percetange'] = round(($total_student / $overall_students_count) * 100, 2);
        }

        
        // echo "<pre>"; print_r($this->data['list_items']); exit;
        
        $this->data['universities'] = array_column($this->university_model->get([],['id','title'])->getResultArray(), 'title', 'id');
        $this->data['consultants'] = array_column($this->users_model->get(['role_id'=>6],['id','name'])->getResultArray(), 'name', 'id');
        $this->data['courses'] = array_column($this->course_model->get([],['id','title'])->getResultArray(), 'title', 'id');
        $this->data['page_title'] = 'Team Performance';
        $this->data['page_name'] = 'Sales/performance';
        return view('App/index', $this->data);
    }
    
    public function insights(){
        
        $where = [];
        $overall_students_count = $this->users_model->get(['role_id' => 4])->getNumRows();
        
        $this->data['list_items'] = $this->sales_model->get($where)->getResultArray();
        
        foreach ($this->data['list_items'] as $key1 => $team) {
            $total_fee = 0;
            $total_student = 0;
            $member_details = [];
        
            foreach (json_decode($team['members']) as $key2 => $consultant_id) {
                $students = $this->users_model->get_join(
                    [['students', 'students.student_id = users.id']],
                    ['users.role_id' => 4, 'students.consultant_id' => $consultant_id],
                    ['students.fee', 'users.name']
                )->getResultArray();
        
                $consultant_name = $this->users_model->get(['users.id' => $consultant_id], ['name'])->getRowArray()['name'] ?? '';
        
                $revenue = array_sum(array_column($students, 'fee'));
                $total_student += count($students);
                $total_fee += $revenue;
        
                $member_details[$key2] = [
                    'name' => $consultant_name,
                    'revenue' => $revenue
                ];
            }
        
            $this->data['list_items'][$key1] += [
                'total_admision' => $total_student,
                'total_amount' => $total_fee,
                'members_details' => json_encode($member_details)
            ];
        }


        
        // echo "<pre>"; print_r($this->data['list_items']); exit;
        
        $this->data['page_title'] = 'Team Leader Insights';
        $this->data['page_name'] = 'Sales/insights';
        return view('App/index', $this->data);
    }
    
    public function edit_password($id){
        if($this->request->getMethod() == 'post'){
            $username = $this->request->getPost('username');
            $check_username_duplication = $this->users_model->get(['username' => $username, 'id !=' => $id])->getNumRows();
            if($check_username_duplication == 0){
                $data = [
                    'username' =>  $username,
                    'password'=> $this->users_model->password_hash($this->request->getPost('password')),
                    'updated_by' => get_user_id(),
                    'updated_at' => date('Y-m-d H:i:s'),
                ];
                $response = $this->users_model->edit($data, ['id' => $id]);
                if ($response){
                    session()->setFlashdata('message_success', "Username and password updated Successfully!");
                }else{
                    session()->setFlashdata('message_danger', "Something went wrong! Try Again");
                }
            }else{
                session()->setFlashdata('message_danger', "Username Already Exists");
            }
            return redirect()->to($this->request->getServer('HTTP_REFERER'));  
        } else {
            $this->data['edit_data'] = $this->users_model->get(['id' => $id])->getRowArray();
            print_r($this->data['edit_data']); exit;
            return view('App/Sales/edit_password', $this->data);
        }
    }
    
    public function admissions(){
        return $this->construction_page();
    }
    
    public function sourse_performance(){
        return $this->construction_page();
    }
    
    public function log(){
        return $this->construction_page();
    }
    
    public function overview(){
        return $this->construction_page();
    }
}