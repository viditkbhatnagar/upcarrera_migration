<?php
namespace App\Controllers\User;
use App\Controllers\User\UserBaseController;
class Course extends UserBaseController
{

    public function __construct()
    {
        parent::__construct();
    }
    
    /*** My Course ***/
    public function my_course()
    {
        // $primary_course = $this->course_model->get(['id' => $this->course_id])->getRow();
            
        // if(!empty($primary_course))
        // {
        
        //     $course_data = $this->course_model->course_data($primary_course);
        //     // echo "<pre>";
        //     // print_r($course_data['id']);die();
        //     // $stories = $this->stories_model->get(['course_id' => $this->course_id, 'date' => date('Y-m-d'), 'status' => 1])->getResultArray();
        //     $stories = $this->stories_model->get_stories($this->course_id);
        //     $story_data = [];
        //     foreach($stories as $story){
        //         $story_data[] = $this->stories_model->story_data($story);
        //     }
            
        //     $subjects = $this->subject_model->get(['course_id' => $this->course_id],['id','title','course_id','thumbnail','icon','free'])->getResultArray();
        //     $purchase_status = $this->payment_model->user_purchase_status($this->user_id, $this->course_id);
            
            
        //     foreach($subjects as $key=> $subject){
        //         $subject_purchase_status = $this->payment_model->user_purchase_status($this->user_id, $this->course_id, $subject['id']);
        //         $subjects[$key]['thumbnail'] = valid_file($subject['thumbnail']) ? base_url(get_file($subject['thumbnail'])) : '';
        //         $subjects[$key]['icon'] = valid_file($subject['icon']) ? base_url(get_file($subject['icon'])) : '';
        //         $subjects[$key]['free'] = $subject['free'] == 'on' ? 'on' : $subject_purchase_status;
        //     }
    
        //     $upcoming_exams = $this->exam_model->get_upcoming_exams($this->course_id);
        //     $exam_array = [];
        //     foreach($upcoming_exams as $upcoming_exam){
        //         $items = [];
        //         $items['id'] = $upcoming_exam['id'] ??'';
        //         $items['title'] = $upcoming_exam['title'] ??'';
        //         $items['description'] = $upcoming_exam['description'] ??'';
        //         $items['category_id'] = $upcoming_exam['category_id'] ??'';
        //         $items['course_id'] = $upcoming_exam['course_id'] ??'';
        //         $items['section_id'] = $upcoming_exam['section_id'] ??'';
        //         $items['lesson_id'] = $upcoming_exam['lesson_id'] ??'';
        //         $items['is_practice'] = $upcoming_exam['is_practice'] ??'';
        //         $items['from_date'] = $upcoming_exam['from_date'] ??'';
        //         $items['from_time'] = $upcoming_exam['from_time'] ??'';
        //         $items['to_date'] = $upcoming_exam['to_date'] ??'';
        //         $items['to_time'] = $upcoming_exam['to_time'] ??'';
        //         $items['duration'] = $upcoming_exam['duration'] ??'';
        //         $items['free'] = $upcoming_exam['free'] == 1 ? 'on' : $purchase_status;
        //         $items['publish_result'] = $upcoming_exam['publish_result'];
        //         $items['exam_link'] = '+918921750312';
        //         $items['syllabus'] = 'https://tourism.gov.in/sites/default/files/2019-04/dummy-pdf_2.pdf';
        //         $exam_array[] = $items;
        //     }
            
        //     $upcoming_lives = $this->live_class_model->upcoming_live_class_data($this->user_id, $this->course_id);
        // }
        // else
        // {
        //     $story_data = [];
        //     $subjects = [];
        //     $course_data = [];
        //     $exam_array = [];
        //     $upcoming_lives = [];
            
            
        // }
        
        // $this->data['data'] = [
        //     'course'   => $course_data ?? [],
        //     'subjects' => $subjects,
        //     'practice_link' => base_url('exam/practice_web_view/'.$this->user_id),
        //     'upcoming_exams' => $exam_array,
        //     'upcoming_live' => $upcoming_lives,
        //     'phone' => '+918921750312'
        // ];
        
        // echo "<pre>";
        // print_r($this->data['data']['course']['id']);die();
        
        $this->data['page_title'] = 'My Course';
        $this->data['page_name'] = 'Dashboard/my_course';
        return view('User/index', $this->data);
    }
    
    /*** Enrolled Course ***/
    public function enrolled_courses(){
        $enrolments = $this->enrol_model->get(['user_id' => $this->user_id])->getResultArray();
        $course_ids = array_column($enrolments,'course_id');
        $courses = $this->course_model->get(['id' => $course_ids])->getResultArray();
        $this->data['enrolled_courses'] = [];
        foreach($courses as $course){
            $this->data['enrolled_courses'][] = $this->course_model->course_data((object)$course);
        }
        $this->data['page_title'] = 'Course Detail';
        $this->data['page_name'] = 'Course/enrolled_courses';
        return view('User/index', $this->data);
    }
    
    /*** Switch Course ***/
    public function switch_course($course_id){
        if($course_id){
            $this->users_model->edit(['course_id' => $course_id], ['id' => $this->user_id]);
            session()->setFlashdata('message_success', "Course Updated Successfully!");
            return redirect()->to(base_url('user/course/my_course'));
        }else{
            session()->setFlashdata('message_danger', "Something went wrong! Try Again");
            return redirect()->to(base_url('user/course/enrolled_courses'));
        }
    }
    
}
