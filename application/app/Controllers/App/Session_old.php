<?php
namespace App\Controllers\App;

use App\Models\Users_model;
use App\Models\Sessions_model;
use App\Models\Course_model;
use App\Models\Subjects_model;
use App\Models\Teachers_subjects_model;
use App\Models\Teachers_schedules_model;
use CodeIgniter\Controller;
use DateTime;

class Sessions extends AppBaseController
{
    private $users_model;
    private $sessions_model;
    private $course_model;
    private $subjects_model;
    private $teachers_subjects_model;
    private $teachers_schedules_model;
    
    public function __construct()
    {
        parent::__construct();
        $this->users_model = new Users_model();
        $this->sessions_model = new Sessions_model();
        $this->course_model = new Course_model();
        $this->subjects_model = new Subjects_model();
        $this->teachers_subjects_model = new Teachers_subjects_model();
        $this->teachers_schedules_model = new Teachers_schedules_model();
    }

    public function index()
    {
        // Assuming you have a way to retrieve the current user ID
        $user_id = get_user_id(); // Adjust based on how you store user info in the session
        
        $this->data['subject_list'] = $this->subjects_model->get()->getResultArray();
        $this->data['course_list'] = $this->course_model->get()->getResultArray();
        $this->data['students_list'] = $this->users_model->get(['role_id' => 4])->getResultArray();
        $this->data['teachers_list'] = $this->users_model->get(['role_id' => 3])->getResultArray();
        $where = [];
        if (!empty($this->request->getGet('from_date')) && !empty($this->request->getGet('to_date'))) {
            $where = [
                'scheduled_date >=' => $this->request->getGet('from_date'),
                'scheduled_date <=' => $this->request->getGet('to_date')
            ];
        } else {
            $where = [];
        }
        
        if ($this->request->getGet('student_id') > 0) {
            $where['student_id'] = $this->request->getGet('student_id');
        }
        if (is_education_manager()) {
            // Retrieve student IDs associated with the manager
            $student_id_results = $this->users_model->get(['education_manager_id' => $user_id], ['id'])->getResultArray();
    
            // Extract student IDs into a flat array
            $student_ids = array_column($student_id_results, 'id');
            if (!empty($student_ids)) {
                $where = ['student_id' => $student_ids];
            }
        }
    
        // Get session details based on the where condition
        $this->data['session_details'] = $this->sessions_model->get($where)->getResultArray();
    
        // Retrieve Zoom details for each session
        foreach ($this->data['session_details'] as $key => $session) {
            $zoom_details = $this->users_model->get(['id' => $session['teacher_id']], ['zoom_id', 'zoom_password'])->getRow();
            $this->data['session_details'][$key]['zoom_id'] = $zoom_details->zoom_id ?? '';
            $this->data['session_details'][$key]['zoom_password'] = $zoom_details->zoom_password ?? '';
        }
    
        // Load user, course, and subject names
        $this->data['user_name'] = array_column($this->users_model->get()->getResultArray(), 'name', 'id');
        $this->data['course_name'] = array_column($this->course_model->get()->getResultArray(), 'title', 'id');
        $this->data['subject_name'] = array_column($this->subjects_model->get()->getResultArray(), 'title', 'id');
    
        $this->data['page_title'] = 'Sessions';
        $this->data['page_name'] = 'Sessions/index';
        return view('App/index', $this->data);
    }

    
    // public function timetable()
    // {
    //     $this->data['session_details'] = $this->sessions_model->get()->getResultArray();
    //     foreach($this->data['session_details'] as $key => $session){
    //         $zoom_details = $this->users_model->get(['id' => $session['teacher_id']],['zoom_id', 'zoom_password'])->getRow();
    //         $this->data['session_details'][$key]['zoom_id'] = $zoom_details->zoom_id ?? '';
    //         $this->data['session_details'][$key]['zoom_password'] = $zoom_details->zoom_password ?? '';
    //     }
    //     $this->data['user_name'] = array_column($this->users_model->get()->getResultArray(),'name','id');
    //     $this->data['course_name'] = array_column($this->course_model->get()->getResultArray(),'title','id');
    //     $this->data['subject_name'] = array_column($this->subjects_model->get()->getResultArray(),'title','id');
        
    //     $this->data['page_title'] = 'Sessions';
    //     $this->data['page_name'] = 'Sessions/timetable';
    //     return view('App/index', $this->data);
    // }
    
    public function ajax_timetable_add()
    {
        $session_exist = $this->sessions_model->get(null,null,['id', 'desc']);
        if($session_exist->getNumRows() > 0){
            $this->data['session_no'] = $session_exist->getRow()->session_no+1;
        }else{
            $this->data['session_no'] = 1;
        }
        $this->data['course_list'] = $this->course_model->get()->getResultArray();
        return view('App/Sessions/ajax_timetable_add', $this->data);
    }
    public function ajax_timetable_add_test()
    {
        $session_exist = $this->sessions_model->get(null,null,['id', 'desc']);
        if($session_exist->getNumRows() > 0){
            $this->data['session_no'] = $session_exist->getRow()->session_no+1;
        }else{
            $this->data['session_no'] = 1;
        }
        $this->data['course_list'] = $this->course_model->get()->getResultArray();
        return view('App/Sessions/ajax_timetable_add_test', $this->data);
    }
    
    public function timetable_add()
    {
        $session_no = $this->request->getPost('session_no');
        $session_title = $this->request->getPost('session_title');
        $student_id = $this->request->getPost('student_id');
        $subject_id = $this->request->getPost('subject_id');
        $course_id = $this->request->getPost('course_id');
        $teacher_id = $this->request->getPost('teacher_id');
        $scheduled_date = $this->request->getPost('scheduled_date'); // format: YYYY-MM
        $from_time = $this->request->getPost('from_time');
        $to_time = $this->request->getPost('to_time');
        $week_days = $this->request->getPost('week'); // array of selected weekdays
    
        // Get year and month from scheduled_date
        $year = date('Y', strtotime($scheduled_date . '-01'));
        $month = date('m', strtotime($scheduled_date . '-01'));
    
        // Get current date to ensure we only add future dates
        $current_date = new DateTime();
    
        // Define mapping of weekdays to PHP's DateTime format
        $day_map = [
            'sun' => 'Sunday',
            'mon' => 'Monday',
            'tue' => 'Tuesday',
            'wed' => 'Wednesday',
            'thu' => 'Thursday',
            'fri' => 'Friday',
            'sat' => 'Saturday'
        ];
    
        $inserted = 0; // Counter to track successful inserts
        foreach ($week_days as $day) {
            // Find all dates for the selected weekdays in the given month
            $date = new DateTime("first $day_map[$day] of $year-$month");
            while ($date->format('m') == $month) {
                // Only process if the date is today or in the future
                if ($date >= $current_date) {
                    $data = [
                        'session_no' => $session_no, // Use the incremented session number
                        'session_title' => $session_title,
                        'student_id' => $student_id,
                        'subject_id' => $subject_id,
                        'course_id' => $course_id,
                        'teacher_id' => $teacher_id,
                        'scheduled_date' => $date->format('Y-m-d'),
                        'from_time' => $from_time,
                        'to_time' => $to_time,
                        'created_by' => get_user_id(),
                        'created_at' => date('Y-m-d H:i:s')
                    ];
    
                    // Insert the session record
                    if ($this->sessions_model->add($data)) {
                        $inserted++;
                    }
    
                    $session_no++;
                }
    
                // Move to the next occurrence of the selected day in the month
                $date->modify('next ' . $day_map[$day]);
            }
        }
    
        // Flash message based on the outcome
        if ($inserted > 0) {
            session()->setFlashdata('message_success', "$inserted sessions added successfully!");
        } else {
            session()->setFlashdata('message_danger', "Something went wrong! Try again.");
        }
    
        return redirect()->to(base_url('app/sessions/index'));
    }

    public function ajax_add()
    {
        $session_exist = $this->sessions_model->get(null,null,['id', 'desc']);
        if($session_exist->getNumRows() > 0){
            $this->data['session_no'] = $session_exist->getRow()->session_no+1;
        }else{
            $this->data['session_no'] = 1;
        }
        $this->data['course_list'] = $this->course_model->get()->getResultArray();
        return view('App/Sessions/ajax_add', $this->data);
    }
    
    public function add()
    {
        $data = [
            'session_no' => $this->request->getPost('session_no'),
            'session_title' => $this->request->getPost('session_title'),
            'student_id' => $this->request->getPost('student_id'),
            'subject_id' => $this->request->getPost('subject_id'),
            'course_id' => $this->request->getPost('course_id'),
            'teacher_id' => $this->request->getPost('teacher_id'),
            'scheduled_date' => $this->request->getPost('scheduled_date'),
            'from_time' => $this->request->getPost('from_time'),
            'to_time' => $this->request->getPost('to_time'),
            'created_by' => get_user_id(),
            'created_at' => date('Y-m-d H:i:s')
        ];
       
        // Save the data
        if ($this->sessions_model->add($data)) {
            session()->setFlashdata('message_success', "Session added Successfully!");
        } else {
            session()->setFlashdata('message_danger', "Something went wrong! Try Again");
        }
        return redirect()->to(base_url('app/sessions/index'));
    }
    
    public function ajax_edit($session_id = 0)
    {
        $this->data['session_detail'] = $this->sessions_model->get(['id' => $session_id])->getRowArray();
        $this->data['selected_course'] = $this->course_model->get(['id' => $this->data['session_detail']['course_id']])->getRowArray();
        $this->data['selected_subject'] = $this->subjects_model->get(['id' => $this->data['session_detail']['subject_id']])->getRowArray();
        $this->data['selected_user'] = $this->users_model->get(['role_id' => 4, 'id' => $this->data['session_detail']['student_id']])->getRowArray();
        
        $this->data['course_list'] = $this->course_model->get()->getResultArray();
        $this->data['subjects_list'] = $this->subjects_model->get()->getResultArray();
        $this->data['users_list'] = $this->users_model->get(['role_id' => 4])->getResultArray();
        $this->data['teachers_list'] = $this->users_model->get(['role_id' => 3])->getResultArray();
        
        return view('App/Sessions/ajax_edit', $this->data);
    }

    public function edit($session_id = 0)
    {
        if ($this->request->getMethod() === 'post'){
            $data = [
                // 'session_no' => $this->request->getPost('session_no'),
                'session_title' => $this->request->getPost('session_title'),
                'student_id' => $this->request->getPost('student_id'),
                'subject_id' => $this->request->getPost('subject_id'),
                'course_id' => $this->request->getPost('course_id'),
                'teacher_id' => $this->request->getPost('teacher_id'),
                'scheduled_date' => $this->request->getPost('scheduled_date'),
                'from_time' => $this->request->getPost('from_time'),
                'to_time' => $this->request->getPost('to_time'),
                'updated_by' => get_user_id(), // assuming you store user_id in session
                'updated_at' => date('Y-m-d H:i:s')
            ];
       
            // Save the data
            $response = $this->sessions_model->edit($data, ['id' => $session_id]);
            if ($response) {
                // Redirect to sessions list with success message
                session()->setFlashdata('message_success', "Session Updated Successfully!");
            } else {
                // Redirect back with input and error message
                session()->setFlashdata('message_danger', "Something went wrong! Try Again");
            }
            return redirect()->to(base_url('app/sessions/index'));
       }
    }
    
    public function delete($id)
    {
        if ($id > 0){
            if ($this->sessions_model->remove(['id' => $id])){
                session()->setFlashdata('message_success', "Session Deleted Successfully!");
            }else{
                session()->setFlashdata('message_danger', "Something went wrong! Try Again");
            }
        }else{
            session()->setFlashdata('message_danger', "Something went wrong! Try Again");
        }
        return redirect()->to(base_url('app/sessions/index'));
    }
    
    public function get_teacher_schedule_dates()
    {
        $teacher_id = $this->request->getPost('teacher_id');
        
        $schedules = $this->teachers_schedules_model->get(['teacher_id' => $teacher_id], ['date'])->getResultArray();
        
        // Prepare dates in 'Y-m-d' format
        $dates = [];
        foreach ($schedules as $schedule) {
            $dates[] = $schedule['date'];
        }
        
        // Return the dates as a JSON response
        return $this->response->setJSON($dates);
    }
    
    public function get_teacher_schedule_times() {
        $date = $this->request->getPost('date');
        $teacher_id = $this->request->getPost('teacher_id');
    
        // Fetch the schedule times from the model
        $times = $this->teachers_schedules_model->get(['teacher_id' => $teacher_id, 'date' => $date], ['id', 'start_time', 'end_time'])->getResultArray();
    
        // Sort the times by start_time in ascending order
        usort($times, function($a, $b) {
            return strtotime($a['start_time']) - strtotime($b['start_time']);
        });
    
        // Format the times for the select box
        $formatted_times = array_map(function($time) {
            return [
                'value' => $time['id'],
                'label' => date('h:i A', strtotime($time['start_time'])) . ' - ' . date('h:i A', strtotime($time['end_time']))
            ];
        }, $times);
    
        // Return the formatted data in JSON format
        return $this->response->setJSON($formatted_times);
    }
    
    /*public function update_sessions_to_next_month(){
            
        $db = \Config\Database::connect();
        $builder = $db->table('sessions');
        $builder->like('scheduled_date', '2024-10');
        $builder->where('deleted_at', null);
    
        // Execute the query
        $query = $builder->get();
        $sessions = $query->getResultArray();
        
        $startingSessionNo = 2131; // Starting value for session_no
        $currentDateTime = date('Y-m-d H:i:s'); // Current date and time for created_at and updated_at
    
        $datas = array_map(function($session) use (&$startingSessionNo, $currentDateTime) {
            // Remove id from the session data
            unset($session['id']);
            
            // Update scheduled_date to November
            $session['scheduled_date'] = date('Y-11-d', strtotime($session['scheduled_date']));
            
            // Set the session_no and increment it
            $session['session_no'] = $startingSessionNo++;
            
            // Set current date and time for created_at and updated_at
            $session['created_at'] = $currentDateTime;
            $session['updated_at'] = $currentDateTime;
            
            return $session;
        }, $sessions);
        
        // Insert each modified record into the database
        foreach ($datas as $data) {
            $session = $this->sessions_model->add($data);
        }
        
        echo 'success';
    }*/

}
