<?php
namespace App\Controllers\App;
use App\Models\Sessions_model;

class Session extends AppBaseController
{
    private $university_model;
    public function __construct()
    {
        parent::__construct();
        $this->session_model = new Sessions_model();
    }
    
    public function index(){
        
        $this->data['session_details'] = $this->session_model->get()->getResultArray();
        $this->data['page_title'] = 'Sessions';
        $this->data['page_name'] = 'Sessions/index';
        return view('App/index', $this->data);
    }
    
    public function add(){
        if ($this->request->getMethod() === 'post'){
            $data = [
                'session_title' => $this->request->getPost('title'),
                'created_by' => get_user_id(),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_by' => get_user_id(),
                'updated_at' => date('Y-m-d H:i:s'),
            ];
            $lead_source_id = $this->session_model->add($data);
            if ($lead_source_id){
                session()->setFlashdata('message_success', "Session Added Successfully!");
            }else{
                session()->setFlashdata('message_danger', "Something went wrong! Try Again");
            }
            return redirect()->to(base_url('app/session/index'));
        } else {
            echo view('App/Sessions/add', $this->data);
        }
        
    }
    
    public function edit($id){
        if ($this->request->getMethod() === 'post'){
            $data = [
                'session_title' => $this->request->getPost('title'),
                'updated_by' => get_user_id(),
                'updated_at' => date('Y-m-d H:i:s'),
            ];
            $result = $this->session_model->edit($data,['session_id' => $id]);
            if ($result){
                session()->setFlashdata('message_success', "Session Updated Successfully!");
            }else{
                session()->setFlashdata('message_danger', "Something went wrong! Try Again");
            }
            return redirect()->to(base_url('app/session/index'));
        } else {
            $this->data['edit_data'] = $this->session_model->get(['session_id' => $id])->getRowArray();
            echo view('App/Sessions/edit', $this->data);
        }
        
    }
    
    public function delete($id){
        if ($id > 0){
            if ($this->session_model->remove(['session_id' => $id])){
                session()->setFlashdata('message_success', "Session Deleted Successfully!");
            }else{
                session()->setFlashdata('message_danger', "Something went wrong! Try Again");
            }
        }else{
            session()->setFlashdata('message_danger', "Something went wrong! Try Again");
        }
        return redirect()->to(base_url('app/session/index'));
    }
}