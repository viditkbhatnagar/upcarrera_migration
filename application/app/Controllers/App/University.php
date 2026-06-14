<?php
namespace App\Controllers\App;
use App\Models\University_model;
use App\Models\Users_model;
use App\Models\Course_model;
use App\Models\Country_model;

class University extends AppBaseController
{
    private $university_model;
    
    public function __construct()
    {
        parent::__construct();
        $this->university_model = new University_model();
        $this->users_model = new Users_model();
        $this->course_model = new Course_model();
        $this->country_model = new Country_model();
    }

    public function index(){
        $title_search = $this->request->getGet('title_search');
        $country_id = $this->request->getGet('country_id');
        $where = [];
    
        if (!empty($country_id)) {
            $where = [ 'university.country_id' => $country_id];
        }
        
        if (!empty($title_search)) {
            $where = [ 'university.title LIKE' => "%$title_search%"];
        }
        
        $courses = $this->course_model->get()->getResultArray();
        $this->data['full_courses'] = array_column($courses, 'title', 'id');
        $this->data['list_items'] = $this->university_model->get_join(
            [
                ['countries', 'countries.country_id = university.country_id']
            ],
            $where,
            ['university.*','countries.country']
        )->getResultArray();
        // echo "<pre>"; print_r($this->data['list_items']); exit;
        $this->data['countries'] = $this->country_model->get([],['country_id','country'])->getResultArray();
        $this->data['page_title'] = 'University';
        $this->data['page_name'] = 'University/index';
        return view('App/index', $this->data);
    }

    public function ajax_add(){
        $this->data['countries'] = $this->country_model->get([],['country_id','country'])->getResultArray();
        $this->data['courses'] = $this->course_model->get()->getResultArray();
        echo view('App/University/ajax_add', $this->data);
    }

    public function add() {
    try {
        if ($this->request->getMethod() === 'post') {

            $data = [
                'title' => $this->request->getPost('title'), 
                'category' => $this->request->getPost('category'), 
                'year_established' => $this->request->getPost('year_established'), 
                'affiliations' => json_encode($this->request->getPost('affiliations')), 
                'accreditation' => json_encode($this->request->getPost('accreditation')), 
                'ranking' => json_encode($this->request->getPost('ranking')), 
                'intakes' => $this->request->getPost('intakes'), 
                'country_id' => $this->request->getPost('country_id'), 
                'state' => $this->request->getPost('state'), 
                'website' => $this->request->getPost('website'), 
                'email' => $this->request->getPost('email'), 
                'phone' => $this->request->getPost('phone'), 
                'address' => $this->request->getPost('address'), 
                'status' => $this->request->getPost('status'), 
                'created_by' => get_user_id(), 
                'created_at' => date('Y-m-d H:i:s'), 
            ];
            
              $image = $this->upload_file('universities','photo');
                if($image && valid_file($image['file'])){
    				$data['photo'] = $image['file'];
    			}

            // Insert into database
            $university_id = $this->university_model->add($data);
            if ($university_id) {
                session()->setFlashdata('message_success', "University Added Successfully!");
            } else {
                session()->setFlashdata('message_danger', "Something went wrong! Try Again");
            }
        }
        return redirect()->to(base_url('app/university/index'));
    } catch (\Exception $e) {
        exit($e->getMessage());
    }
}

    public function ajax_edit($id){
        $this->data['countries'] = $this->country_model->get([],['country_id','country'])->getResultArray();
        $this->data['edit_data'] = $this->university_model->get(['id' => $id])->getRowArray();
        echo view('App/University/ajax_edit', $this->data);
    }

    public function edit($id){
        if ($this->request->getMethod() === 'post'){
            // echo "<pre>"; print_r($this->request->getPost()); exit;
            $data = [
                'title' => $this->request->getPost('title'), 
                'category' => $this->request->getPost('category'), 
                'year_established' => $this->request->getPost('year_established'), 
                'affiliations' => json_encode(array_filter($this->request->getPost('affiliations'))),
                'accreditation' => json_encode(array_filter($this->request->getPost('accreditation'))), 
                'ranking' => json_encode(array_filter($this->request->getPost('ranking'))), 
                'intakes' => $this->request->getPost('intakes'), 
                'country_id' => $this->request->getPost('country_id'), 
                'state' => $this->request->getPost('state'), 
                'website' => $this->request->getPost('website'), 
                'email' => $this->request->getPost('email'), 
                'phone' => $this->request->getPost('phone'), 
                'address' => $this->request->getPost('address'), 
                'status' => $this->request->getPost('status'), 
                'updated_by' => get_user_id(),
                'updated_at' => date('Y-m-d H:i:s'),
            ];

            $image = $this->upload_file('universities','photo');
                if($image && valid_file($image['file'])){
    				$data['photo'] = $image['file'];
    			}
            $response = $this->university_model->edit($data, ['id' => $id]);
            if ($response){
                session()->setFlashdata('message_success', "University Updated Successfully!");
            }else{
                session()->setFlashdata('message_danger', "Something went wrong! Try Again");
            }
        }
        return redirect()->to(base_url('app/university/index'));
    }

    public function ajax_view($id){
        $courses = $this->course_model->get()->getResultArray();
        $this->data['full_courses'] = array_column($courses, 'title', 'id');
        $this->data['view_data'] = $this->university_model->get(['id' => $id])->getRowArray();
        $this->data['view_data'] = $this->university_model->get_join(
            [
                ['countries', 'countries.country_id = university.country_id']
            ],
            ['university.id' => $id],
            ['university.*','countries.country']
        )->getRowArray();
        echo view('App/University/ajax_view', $this->data);
    }

    public function delete($id){
        if ($id > 0){
            if ($this->university_model->remove(['id' => $id])){
                session()->setFlashdata('message_success', "University Deleted Successfully!");
            }else{
                session()->setFlashdata('message_danger', "Something went wrong! Try Again");
            }
        }else{
            session()->setFlashdata('message_danger', "Something went wrong! Try Again");
        }
        return redirect()->to(base_url('app/university/index'));
    }
    
    public function fetch_institutions_by_university() {
        
        $university_id           = $this->request->getPost('university_id');
        $selected_institution_id = $this->request->getPost('selected_institution_id');
        
        // log_message('error','$_POST: '.print_r($_POST,true));
        
        $institutions = $this->users_model->get(['university_id' => $university_id,'role_id' => 5])->getResultArray();
        
        // Generate HTML options for the institutions
        $options = '<option value="">Select Institution</option>';
        foreach ($institutions as $institution) {
            // Check if $selected_institution_id is set and matches the institution id
            $selected = (!empty($selected_institution_id) && $institution['id'] == $selected_institution_id) ? ' selected' : '';
            $options .= '<option value="' . $institution['id'] . '"' . $selected . '>' . $institution['name'] . '</option>';
        }
        
        // Return the options as response
        echo $options;
    }
    
    public function current_university($id){
        $this->data['view_data'] = $this->users_model->get_join(
            [
                ['university', 'university.id = users.university_id'],
                ['countries', 'countries.country_id = university.country_id']
            ],
            ['users.id' => $id],
            ['university.*','users.id','countries.country']
        )->getRowArray();
        $this->data['full_courses'] = array_column($this->course_model->get()->getResultArray(), null, 'id');
        $this->data['page_title'] = 'University';
        $this->data['page_name'] = 'University/current_university';
        return view('App/index', $this->data);
    }

    public function knowledge_base(){
        $title_search = $this->request->getGet('title_search');
        $country_id = $this->request->getGet('country_id');
        $where = [];
    
        if (!empty($country_id)) {
            $where = [ 'university.country_id' => $country_id];
        }
        
        if (!empty($title_search)) {
            $where = [ 'university.title LIKE' => "%$title_search%"];
        }
        
        $courses = $this->course_model->get()->getResultArray();
        $this->data['full_courses'] = array_column($courses, 'title', 'id');
        $this->data['list_items'] = $this->university_model->get_join(
            [
                ['countries', 'countries.country_id = university.country_id']
            ],
            $where,
            ['university.*','countries.country']
        )->getResultArray();
        // echo "<pre>"; print_r($this->data['list_items']); exit;
        $this->data['countries'] = $this->country_model->get([],['country_id','country'])->getResultArray();
        $this->data['page_title'] = 'University';
        $this->data['page_name'] = 'University/knowledge_base';
        return view('App/index', $this->data);
    }

    
}