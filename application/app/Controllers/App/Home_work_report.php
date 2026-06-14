<?php 
namespace App\Controllers\App;
use App\Models\Course_model;
use App\Models\Users_model;
use App\Models\Enrol_model;
use App\Models\Sessions_model;
use App\Models\Subjects_model;
use App\Models\Homework_model;

class Home_work_report extends AppBaseController
{
    private $course_model;
    private $users_model;
    private $enrol_model;
    private $sessions_model;
    private $subjects_model;
    private $homework_model;
    
    public function __construct()
    {
        parent::__construct();
        $this->course_model = new Course_model();
        $this->users_model = new Users_model();
        $this->enrol_model = new Enrol_model();
        $this->sessions_model = new Sessions_model();
        $this->subjects_model = new Subjects_model();
        $this->homework_model = new Homework_model();
    }
    
    public function index(){
        $course_details = $this->course_model->get()->getResultArray();
        $this->data['course_titles'] = array_column($course_details, 'title', 'id');
        
        $filter_where = [];
        if (!empty($this->request->getGet('from_date')) && !empty($this->request->getGet('to_date'))) {
            $filter_where = [
                'created_at >=' => $this->request->getGet('from_date') . ' 00:00:00',
                'created_at <=' => $this->request->getGet('to_date') . ' 23:59:59'
            ];
        }
        
        $this->data['list_items'] = $this->homework_model->get_homework_report($filter_where);
        // echo '<pre>';
        // print_r($this->data['list_items']);die();
        
        $this->data['page_title'] = 'Home Work Report';
        $this->data['page_name'] = 'Home_work_report/index';
        return view('App/index', $this->data);
    }
}
