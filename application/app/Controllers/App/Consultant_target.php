<?php

namespace App\Controllers\App;
use App\Models\Users_model;
use App\Models\Consultant_target_model;
use App\Models\Students_model;

class Consultant_target extends AppBaseController
{
    private $users_model;
    private $consultant_target_model;
    
    public function __construct()
    {
        parent::__construct();
        $this->users_model = new Users_model();
        $this->consultant_target_model = new Consultant_target_model();
        $this->students_model = new Students_model();
    }

    public function index(){
        $search_key = $this->request->getGet('search_key');
        $type = $this->request->getGet('type');
        $state = $this->request->getGet('state');
        
        $where = [];
        $where['users.role_id'] = 6;
        if (isset($search_key) && $search_key) {
            $where = [
                'users.role_id' => 6,
                'OR' => [
                    'users.name LIKE' => "%$search_key%",
                    'users.phone LIKE' => "%$search_key%",
                    'users.email LIKE' => "%$search_key%"
                ]
            ];
        }
        if(isset($type) && $type){
            $where['consultant_target.type'] = $type;
        }
        
        if (isset($state)) {
            if($state == 'added') {
                $where['consultant_target.consultant_id !='] = null; 
            } elseif($state == 'not_added') {
                $where['consultant_target.consultant_id'] = null; 
            }
        }
        // $this->data['list_items'] = $this->users_model->get($where)->getResultArray();
        $this->data['list_items'] = $this->consultant_target_model->get_join(
            [
                ['users', 'consultant_target.consultant_id = users.id']
            ],
            $where,
            ['users.id','users.name', 'consultant_target.*']
        )->getResultArray();
        
        foreach ($this->data['list_items'] as $key => $consultant) {
            
            $targetValue = $consultant['value'];
        
            if ($consultant['type'] == 1) {
                $where = [
                    'students.consultant_id' => $consultant['id'],
                    'students.enrollment_date >=' => $consultant['from_date'],
                    'students.enrollment_date <=' => $consultant['to_date']
                ];
        
                $achievedPoints = $this->students_model->get_join(
                    [['specialisations', 'specialisations.course_id = students.course_id']],
                    $where,
                    ['specialisations.point']
                )->getResultArray(); 
        
                $totalAchievedPoints = array_sum(array_column($achievedPoints, 'point'));
        
                $this->data['list_items'][$key]['achivedPoint'] = $totalAchievedPoints;
        
                $performance = ($targetValue > 0) ? ($totalAchievedPoints / $targetValue) * 100 : 0;
        
                $this->data['list_items'][$key]['performance'] = round($performance, 2) . '%';
        
            } else if ($consultant['type'] == 2) {
                $where = [
                    'consultant_id' => $consultant['id'],
                    'enrollment_date >=' => $consultant['from_date'],
                    'enrollment_date <=' => $consultant['to_date']
                ];
        
                $achievedCount = $this->students_model->get($where)->getNumRows();
        
                $this->data['list_items'][$key]['achivedCount'] = $achievedCount;
        
                $performance = ($targetValue > 0) ? ($achievedCount / $targetValue) * 100 : 0;
        
                $this->data['list_items'][$key]['performance'] = round($performance, 2) . '%';
            }
        }
        
        // echo"<pre>";print_r($this->data['list_items']);die();
        $this->data['page_title'] = 'Consultant Target';
        $this->data['page_name'] = 'Consultant_target/index';
        return view('App/index', $this->data);
    }
    
    public function view($id){
        
       $this->data['view_data'] = $this->consultant_target_model->get_join(
            [
                ['users', 'users.id = consultant_target.consultant_id']
            ],
            ['consultant_target.consultant_target_id' => $id],
            ['consultant_target.*','users.name as consultant_name']
        )->getRowArray();
        echo view('App/Consultant_target/ajax_view', $this->data);
    }


    public function add() {
        if ($this->request->getMethod() === 'post') {
            $consultant_id = $this->request->getPost('consultant_id');
            $type = $this->request->getPost('type');
            $from_date = $this->request->getPost('from_date');
            $to_date = $this->request->getPost('to_date');
        
            // Check if there is an existing record that conflicts with the new date range
            $where = [
                'consultant_id' => $consultant_id,
                'type' => $type,
                'OR' => [
                    'from_date <=' => $to_date,
                    'to_date >=' => $from_date
                ]
            ];
        
            $existing = $this->consultant_target_model->get($where)->getRow();
        
            if ($existing) {
                session()->setFlashdata('message_danger', "Date range conflicts with an existing record for this consultant and type.");
                return redirect()->to(base_url('app/consultant_target/index'));
            }
        
            // If no conflict, proceed with adding the new record
            $data = [
                'type'          => $type,
                'from_date'     => $from_date,
                'to_date'       => $to_date,
                'value'         => $this->request->getPost('value'),
                'consultant_id' => $consultant_id,
                'created_at'    => date('Y-m-d H:i:s'),
                'created_by'    => get_user_id()
            ];
        
            $response = $this->consultant_target_model->add($data);
        
            if ($response) {
                session()->setFlashdata('message_success', "Consultant Target Added Successfully!");
            } else {
                session()->setFlashdata('message_danger', "Something went wrong! Try Again");
            }
        
            return redirect()->to(base_url('app/consultant_target/index'));
        }
 else {
            $this->data['consultants'] = $this->users_model->get(['role_id' => 6], ['id', 'name'])->getResultArray();
            echo view('App/Consultant_target/ajax_add', $this->data);
        }
        
    }

    public function edit($consultant_target_id){
        if ($this->request->getMethod() === 'post'){
            
            $data = [
                'type'                  => $this->request->getPost('type'),
                'from_date'             => $this->request->getPost('from_date'),
                'to_date'               => $this->request->getPost('to_date'),
                'value'               => $this->request->getPost('value'),
                'updated_by' => get_user_id(),
                'updated_at' => date('Y-m-d H:i:s'),
            ];
             
            $response = $this->consultant_target_model->edit($data, ['consultant_target_id' => $consultant_target_id]);
            
            if ($response){
                session()->setFlashdata('message_success', "Consultant Target Updated Successfully!");
            }else{
                session()->setFlashdata('message_danger', "Something went wrong! Try Again");
            }
            return redirect()->to(base_url('app/consultant_target/index'));
        } else {
            $this->data['edit_data'] = $this->consultant_target_model->get(['consultant_target_id' => $consultant_target_id])->getRowArray();
            echo view('App/Consultant_target/ajax_edit', $this->data);
        }
        
    }

    public function delete($id){
        if ($id > 0){
            if ($this->consultant_target_model->remove(['consultant_target_id' => $id])){
                session()->setFlashdata('message_success', "Consultant Target Deleted Successfully!");
            }else{
                session()->setFlashdata('message_danger', "Something went wrong! Try Again");
            }
        }else{
            session()->setFlashdata('message_danger', "Something went wrong! Try Again");
        }
        return redirect()->to(base_url('app/consultant_target/index'));
    }
    

}
