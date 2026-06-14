<?php
namespace App\Controllers\App;
use App\Models\Users_model;
use App\Models\Teachers_schedules_model;

use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class Teacher_schedules extends AppBaseController
{
    private $users_model;
    private $teachers_schedules_model;

    public function __construct()
    {
        parent::__construct();
        $this->users_model = new Users_model();
        $this->teachers_schedules_model = new Teachers_schedules_model();
    }

    public function index() {
        $where = [];
        
        if (!empty($this->request->getGet('from_date')) && !empty($this->request->getGet('to_date'))) {
            $where += [
                'date >=' => $this->request->getGet('from_date'),
                'date <=' => $this->request->getGet('to_date')
            ];
        }
        
        if (!empty($this->request->getGet('user_id'))) {
            $where += [
                'teacher_id' => $this->request->getGet('user_id'),
            ];
        }
        
        $joins = [
            ['users', 'users.id = teachers_schedules.teacher_id'],
        ];
        $select = ['teachers_schedules.*', 'users.name', 'users.id as user_id'];
        $this->data['list_items'] = $this->teachers_schedules_model->get_join($joins, $where, $select)->getResultArray();
        
        $this->data['users'] = $this->users_model->get(['role_id' => 3])->getResultArray();
        
        $this->data['page_title'] = 'Teachers Schedules';
        $this->data['page_name'] = 'Teacher_schedules/index';
        
        return view('App/index', $this->data);
    }

}
