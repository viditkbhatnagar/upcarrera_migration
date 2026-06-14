<?php
namespace App\Controllers\App;
use App\Models\Specialisation_model;
class Specialisation extends AppBaseController
{
    private $specialisation_model;
    public function __construct()
    {
        parent::__construct();
        $this->specialisation_model = new Specialisation_model();

    }

    public function index($course_id=null){
        $this->data['list_items'] = $this->specialisation_model->get(['course_id' => $course_id])->getResultArray();
        $this->data['course_id'] = $course_id;
        $this->data['page_title'] = 'Specialisation';
        $this->data['page_name'] = 'Specialisation/index';
        return view('App/index', $this->data);
    }

    public function ajax_add($course_id){
        $this->data['course_id'] = $course_id;
        echo view('App/Specialisation/ajax_add', $this->data);
    }

    public function add(){
        if ($this->request->getMethod() === 'post'){
            // echo "<pre>"; print_r($this->request->getPost()); exit;
            $course_id = $this->request->getPost('course_id');
             $data = [
                 'course_id' => $course_id,
                 'title' => $this->request->getPost('specialisation_name'),
                 'description' => $this->request->getPost('description'),
                'total_amount' => $this->request->getPost('total_amount'),
                'fee_structure' => $this->request->getPost('fee_structure'),
                'point' => $this->request->getPost('point'),
                'created_by' => get_user_id(),
                'created_at' => date('Y-m-d H:i:s'),
            ];
            $lead_source_id = $this->specialisation_model->add($data);
            if ($lead_source_id){
                session()->setFlashdata('message_success', "Specialisation Added Successfully!");
            }else{
                session()->setFlashdata('message_danger', "Something went wrong! Try Again");
            }
        }
        return redirect()->to(base_url('app/specialisation/index/'.$course_id));
    }

    public function ajax_edit($id){
        $this->data['edit_data'] = $this->specialisation_model->get(['id' => $id])->getRowArray();
        echo view('App/Specialisation/ajax_edit', $this->data);
    }

    public function edit($id){
        if ($this->request->getMethod() === 'post'){
            $course_id = $this->request->getPost('course_id');
            $data = [
                 'course_id' => $course_id,
                 'title' => $this->request->getPost('specialisation_name'),
                 'description' => $this->request->getPost('description'),
                'total_amount' => $this->request->getPost('total_amount'),
                'fee_structure' => $this->request->getPost('fee_structure'),
                'point' => $this->request->getPost('point'),
                'updated_by' => get_user_id(),
                'updated_at' => date('Y-m-d H:i:s'),
            ];
            $response = $this->specialisation_model->edit($data, ['id' => $id]);
            if ($response){
                session()->setFlashdata('message_success', "Specialisation Updated Successfully!");
            }else{
                session()->setFlashdata('message_danger', "Something went wrong! Try Again");
            }
        }
        return redirect()->to(base_url('app/specialisation/index/'.$course_id));
    }

    public function ajax_view($id){
        $this->data['view_data'] = $this->specialisation_model->get(['id' => $id])->getRowArray();
        echo view('App/Specialisation/ajax_view', $this->data);
    }

    public function delete($id,$course_id){
        if ($id > 0){
            if ($this->specialisation_model->remove(['id' => $id])){
                session()->setFlashdata('message_success', "Specialisation Deleted Successfully!");
            }else{
                session()->setFlashdata('message_danger', "Something went wrong! Try Again");
            }
        }else{
            session()->setFlashdata('message_danger', "Something went wrong! Try Again");
        }
        return redirect()->to(base_url('app/Specialisation/index/').$course_id);
    }
}
