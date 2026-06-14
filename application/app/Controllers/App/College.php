<?php

namespace App\Controllers\App;

use App\Models\College_model;

class College extends AppBaseController
{
    private $college_model;
    public function __construct()
    {
        parent::__construct();
        $this->college_model = new College_model();
    }

    public function index()
    {
        $search_key = $this->request->getGet('search_key');
        $where = [];

        if (!empty($search_key)) {
            $where = [
                'title LIKE' => "%$search_key%",
            ];
        }
        $this->data['list_items'] = $this->college_model->get($where)->getResultArray();
        $this->data['page_title'] = 'College';
        $this->data['page_name'] = 'College/index';
        return view('App/index', $this->data);
    }

    public function ajax_add()
    {
        echo view('App/College/ajax_add', $this->data);
    }

    public function add()
    {
        if ($this->request->getMethod() === 'post') {
            $data = [
                'title' => $this->request->getPost('title'),
                'created_by' => get_user_id(),
                'created_at' => date('Y-m-d H:i:s'),

            ];
            $college_id = $this->college_model->add($data);
            if ($college_id) {
                session()->setFlashdata('message_success', "College Added Successfully!");
            } else {
                session()->setFlashdata('message_danger', "Something went wrong! Try Again");
            }
        }
        return redirect()->to(base_url('app/college/index'));
    }

    public function ajax_edit($id)
    {
        $this->data['edit_data'] = $this->college_model->get(['id' => $id])->getRowArray();
        echo view('App/College/ajax_edit', $this->data);
    }

    public function edit($id)
    {
        if ($this->request->getMethod() === 'post') {
            $data = [
                'title' => $this->request->getPost('title'),
                'updated_by' => get_user_id(),
                'updated_at' => date('Y-m-d H:i:s'),
            ];
            $response = $this->college_model->edit($data, ['id' => $id]);
            if ($response) {
                session()->setFlashdata('message_success', "College Updated Successfully!");
            } else {
                session()->setFlashdata('message_danger', "Something went wrong! Try Again");
            }
        }
        return redirect()->to(base_url('app/college/index'));
    }

    public function ajax_view($id)
    {
        $this->data['view_data'] = $this->college_model->get(['id' => $id])->getRowArray();
        echo view('App/College/ajax_view', $this->data);
    }

    public function delete($id)
    {
        if ($id > 0) {
            if ($this->college_model->remove(['id' => $id])) {
                session()->setFlashdata('message_success', "College Deleted Successfully!");
            } else {
                session()->setFlashdata('message_danger', "Something went wrong! Try Again");
            }
        } else {
            session()->setFlashdata('message_danger', "Something went wrong! Try Again");
        }
        return redirect()->to(base_url('app/college/index'));
    }
}
