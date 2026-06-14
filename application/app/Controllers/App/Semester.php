<?php
namespace App\Controllers\App;
use App\Models\Course_model;
use App\Models\Subjects_model;
use App\Models\University_model;
use App\Models\Users_model;
use App\Models\Semester_model;
class Semester extends AppBaseController
{
    private $course_model;
    public function __construct()
    {
        parent::__construct();
        $this->course_model = new Course_model();
        $this->subjects_model = new Subjects_model();
        $this->university_model = new University_model();
        $this->users_model = new Users_model();
        $this->semester_model = new Semester_model();

    }

    public function index($course_id){
        // if (!empty($this->request->getGet('from_date')) && !empty($this->request->getGet('to_date'))) {
        //     $filter_where = [
        //         'semester.created_at >=' => $this->request->getGet('from_date') . ' 00:00:00',
        //         'semester.created_at <=' => $this->request->getGet('to_date') . ' 23:59:59'
        //     ];
        // } elseif($course_id) {
        //     $filter_where = [
        //         'semester.course_id >=' => $course_id,
        //     ];
        // }else{
        //     $filter_where = [];
        // }
        
        // if ($this->request->getGet('university_id') > 0) {
        //     $filter_where['university.id'] = $this->request->getGet('university_id');
        // }
        
        $course_array = $this->course_model->get(['id' => $course_id])->getRowArray();
        
        $semester_array = json_decode($course_array['semester_id']);
        
        $this->data['list_items'] =  $this->semester_model->get(['id' => $semester_array])->getResultArray();
        
        // $this->data['list_items'] = $this->semester_model->get_join(
        //     [
        //         ['university','university.id = semester.university_id']
        //     ],
        //     $filter_where,
        //     ['university.title as university','semester.*']
        // )->getResultArray();
        
        $this->data['course_id'] = $course_id;
        $this->data['universities'] = $this->university_model->get()->getResultArray();
        $this->data['page_title'] = 'Semester';
        $this->data['page_name'] = 'Semester/index';
        return view('App/index', $this->data);
    }

    public function ajax_add($course_id){
        $this->data['course_id']     = $course_id;
        $this->data['universities'] = $this->university_model->get()->getResultArray();
        $this->data['courses'] = $this->course_model->get()->getResultArray();
        // $this->data['institutions'] = $this->users_model->get(['role_id' => 5])->getResultArray();
        echo view('App/Semester/ajax_add', $this->data);
    }

    public function add() {
        if ($this->request->getMethod() === 'post') {
    
            // Fetch the course data based on course_id
            $course_array = $this->course_model->get(['id' => $this->request->getPost('course_id')])->getRowArray();
    
            // Prepare the data for the semester to be added
            $data = [
                'university_id' => $course_array['university_id'], // Get university_id from course data
                'course_id' => $this->request->getPost('course_id'),
                'semester_fee' => $this->request->getPost('semester_fee'),
                'title' => $this->request->getPost('title'),
                'created_by' => get_user_id(), // Get the user ID (assumed helper)
                'created_at' => date('Y-m-d H:i:s'), // Set current timestamp
            ];
    
            // Add the semester
            $semester_id = $this->semester_model->add($data);
            
            // Check if the semester was added successfully
            if ($semester_id) {
                // Get the current semester_id JSON array for the course
                $course_id = $this->request->getPost('course_id');
                $current_course = $this->course_model->get(['id' => $course_id])->getRowArray();
            
                $existing_semester_ids = json_decode($current_course['semester_id'], true);
            
                if (!is_array($existing_semester_ids)) {
                    $existing_semester_ids = [];
                }
                $existing_semester_ids[] = $semester_id;
                $update_data['semester_id'] = json_encode($existing_semester_ids);
                $this->course_model->edit($update_data, ['id' => $course_id]);
            
                // Set success message
                session()->setFlashdata('message_success', "Semester Added and Course Updated Successfully!");
            } else {
                // Set error message
                session()->setFlashdata('message_danger', "Something went wrong! Try Again.");
            }

        }
    
        // Redirect to the semester index page
        return redirect()->to(base_url('app/semester/index/'.$this->request->getPost('course_id')));
    }

    public function ajax_edit($id,$course_id){
        $this->data['course_id'] = $course_id;
        $this->data['courses'] = $this->course_model->get()->getResultArray();
        $this->data['universities'] = $this->university_model->get()->getResultArray();
        // $this->data['institutions'] = $this->users_model->get(['role_id' => 5])->getResultArray();
        $this->data['edit_data'] = $this->semester_model->get(['id' => $id])->getRowArray();
        echo view('App/Semester/ajax_edit', $this->data);
    }

    public function edit($id){
        if ($this->request->getMethod() === 'post'){
            $data = [
                'title' => $this->request->getPost('title'),
                // 'university_id' => $this->request->getPost('university_id'),
                'course_id' => $this->request->getPost('course_id'),
                'semester_fee' => $this->request->getPost('semester_fee'),
                // 'institution_id' => $this->request->getPost('institution_id'),
                'updated_by' => get_user_id(),
                'updated_at' => date('Y-m-d H:i:s'),
            ];
            $response = $this->semester_model->edit($data, ['id' => $id]);
            if ($response){
                session()->setFlashdata('message_success', "Semester Updated Successfully!");
            }else{
                session()->setFlashdata('message_danger', "Something went wrong! Try Again");
            }
        }
        return redirect()->to(base_url('app/semester/index/'.$this->request->getPost('course_id')));
    }

    public function ajax_view($id){
        $this->data['view_data'] = $this->semester_model->get(['id' => $id])->getRowArray();
        echo view('App/Course/ajax_view', $this->data);
    }

    public function delete($semester_id, $course_id) {
        // Delete the semester from the semester table
        $this->semester_model->remove(['id' => $semester_id]);
    
        // Fetch the course to get the current `semester_id` JSON array
        $current_course = $this->course_model->get(['id' => $course_id])->getRowArray();
    
        // Decode the existing semester_id JSON array
        $existing_semester_ids = json_decode($current_course['semester_id'], true);
    
        // Check if `semester_id` array is valid and remove the specified ID
        if (is_array($existing_semester_ids)) {
            // Filter out the `semester_id` to be deleted
            $updated_semester_ids = array_filter($existing_semester_ids, function($id) use ($semester_id) {
                return $id != $semester_id;
            });
    
            // Update the course record with the modified semester_id array
            $update_data['semester_id'] = json_encode(array_values($updated_semester_ids)); // Reindex the array
    
            $this->course_model->edit($update_data, ['id' => $course_id]);
        }
    
        // Redirect back to the semester list for the course
        return redirect()->to(base_url('app/semester/index/' . $course_id));
    }
    
    public function fetch_semesters(){
        
        $course_id  = $this->request->getPost('course_id'); 
        $course_array = $this->course_model->get(['id' => $course_id])->getRowArray();
        $semester_ids = json_decode($course_array['semester_id']);
        // log_message('error','$semesters: '.print_r($semesters,true));
        
        // Generate HTML options for the courses
        $options = '<option value="">Select Semesters</option>';
        foreach ($semester_ids as $semester) {
            $semesters = $this->course_model->get(['id' => $semester])->getRowArray();
            // Check if $selected_course_id is set and matches the course id
            $selected = (!empty($selected_course_id) && $semester['id'] == $selected_course_id) ? ' selected' : '';
            $options .= '<option value="' . $semesters['id'] . '"' . $selected . '>' . $semesters['title'] . '</option>';
        }
        
        // Return the options as response
        echo $options;
    }
    
    public function fetch_semester_by_university_id(){
        $university_id = $this->request->getPost('university_id');
        $logger = service('logger');
        
        // Validate university_id
        if (!is_numeric($university_id)) {
            return; // Or handle the error as needed
        }
    
        $query = $this->semester_model->get(['university_id' => $university_id]);
        if ($query->getNumRows() === 0) {
            $logger->error('No records found for university_id: ' . $university_id);
        }
        
        $semester_array = $query->getResultArray();
    
        // Generate HTML options for the semesters
        $options = '<option value="">Select Semesters</option>';
        foreach ($semester_array as $semester) {
            // Optionally, select a semester if needed
            $options .= '<option value="' . $semester['id'] . '">' . $semester['title'] . '</option>';
        }
    
        // Return the options as response
        echo $options;
    }
    public function fetch_semesters_amount(){
        $semester_id = $this->request->getPost('semester_id'); 
        
        // Check if semester ID is provided
        if (empty($semester_id)) {
            echo json_encode(['error' => 'Semester ID is missing']);
            return;
        }
    
        // Fetch semester fee
        $semester = $this->semester_model->get(['id' => $semester_id])->getRow();
    
        if ($semester) {
            // If semester exists, return the fee
            echo json_encode(['semester_fee' => $semester->semester_fee]);
        } else {
            // If semester not found
            echo json_encode(['error' => 'Semester not found']);
        }
    }
    
    
    public function fetch_course() {
        
        $university_id      = $this->request->getPost('university_id');
        $institution_id     = $this->request->getPost('institution_id');
        $selected_course_id = $this->request->getPost('selected_course_id');
        
        $courses = $this->course_model->get(['institution_id' => $institution_id, 'university_id' => $university_id])->getResultArray();
        
        // Generate HTML options for the courses
        $options = '<option value="">Select Course</option>';
        foreach ($courses as $course) {
            // Check if $selected_course_id is set and matches the course id
            $selected = (!empty($selected_course_id) && $course['id'] == $selected_course_id) ? ' selected' : '';
            $options .= '<option value="' . $course['id'] . '"' . $selected . '>' . $course['title'] . '</option>';
        }
        
        // Return the options as response
        echo $options;
    }
}
