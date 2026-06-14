<?php 
namespace App\Controllers\App;
use App\Models\Users_model;
use App\Models\Sessions_model;
use App\Models\Demo_sessions_model;
use App\Models\Subjects_model;
use App\Models\Session_attendance_teacher_model;

class Session_report extends AppBaseController
{
    private $users_model;
    private $sessions_model;
    private $demo_sessions_model;
    private $subjects_model;
    private $session_attendance_teacher_model;

    public function __construct()
    {
        parent::__construct();
        $this->users_model = new Users_model();
        $this->sessions_model = new Sessions_model();
        $this->demo_sessions_model = new Demo_sessions_model();
        $this->subjects_model = new Subjects_model();
        $this->session_attendance_teacher_model = new Session_attendance_teacher_model();
    }
    
    public function index(){
        $filter_where = [];
        if (!empty($this->request->getGet('from_date')) && !empty($this->request->getGet('to_date'))) {
            $filter_where = [
                'date >=' => $this->request->getGet('from_date'),
                'date <=' => $this->request->getGet('to_date')
            ];
        }
        
        $joins = [
            ['users', 'users.id = session_attendance_teacher.teacher_id'],
            ['sessions', 'sessions.id = session_attendance_teacher.session_id']
        ];
        
        $select = [
            'session_attendance_teacher.*',
            'users.name as teacher_name',
            'sessions.session_title as session_name', 'sessions.session_no',
            'TIMESTAMPDIFF(MINUTE, session_attendance_teacher.start_time, session_attendance_teacher.end_time) as duration'
        ];
        
        $this->data['session_data'] = $this->session_attendance_teacher_model->get_join($joins, $filter_where, $select)->getResultArray();
        
        $this->data['page_title'] = 'Sessions Report';
        $this->data['page_name'] = 'Session_report/index';
        return view('App/index', $this->data);
    }
}
