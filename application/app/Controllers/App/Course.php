<?php
namespace App\Controllers\App;
use App\Models\Course_model;
use App\Models\Subjects_model;
use App\Models\University_model;
use App\Models\Users_model;
use App\Models\Semester_model;
use App\Models\Students_model;
use App\Models\Enrol_model;

class Course extends AppBaseController
{
    private $course_model;
    private $university_model;
    private $users_model;
    private $students_model;
    private $semester_model;
    private $enrol_model;
    public function __construct()
    {
        parent::__construct();
        $this->course_model = new Course_model();
        $this->subjects_model = new Subjects_model();
        $this->university_model = new University_model();
        $this->users_model = new Users_model();
        $this->semester_model = new Semester_model();
        $this->students_model = new Students_model();
        $this->enrol_model = new Enrol_model();
    }

    public function index($university_id = null)
    {
        $filter_where = [];
        if (isset($university_id)) {
            $filter_where['course.university_id'] = $university_id;
        }
        if (!empty($this->request->getGet('from_date')) && !empty($this->request->getGet('to_date'))) {
            $filter_where = [
                'course.created_at >=' => $this->request->getGet('from_date') . ' 00:00:00',
                'course.created_at <=' => $this->request->getGet('to_date') . ' 23:59:59'
            ];
        }

        if (!empty($this->request->getGet('level'))) {
            $filter_where['level'] = $this->request->getGet('level');
        }

        $this->data['list_items'] = $this->course_model->get($filter_where)->getResultArray();
        $this->data['universities'] = array_column($this->university_model->get([], ['id', 'title'])->getResultArray(), 'title', 'id');
        $this->data['university_id'] = $university_id;
        $this->data['page_title'] = 'Course';
        $this->data['page_name'] = 'Course/index';
        return view('App/index', $this->data);

    }

    public function ajax_add($university_id = null)
    {
        $this->data['university_id'] = $university_id;
        $this->data['universities'] = $this->university_model->get()->getResultArray();
        echo view('App/Course/ajax_add', $this->data);
    }

    public function add()
    {
        if ($this->request->getMethod() === 'post') {
            $university_id = $this->request->getPost('university_id');

            // echo "<pre>"; print_r($this->request->getPost()); exit;
            $data = [
                'title' => $this->request->getPost('title'),
                'short_name' => $this->request->getPost('short_name'),
                'stream' => $this->request->getPost('stream'),
                'duration' => $this->request->getPost('duration'),
                'level' => $this->request->getPost('level'),
                'study_mode' => $this->request->getPost('study_mode'),
                'status' => $this->request->getPost('status'),
                'total_duration' => $this->request->getPost('total_duration'),
                'eligibility_criteria' => $this->request->getPost('eligibility_criteria'),
                'subjects' => $this->request->getPost('subjects'),
                'assessment_methods' => $this->request->getPost('assessment_methods'),
                'payment_mode' => $this->request->getPost('payment_mode'),
                'emi_facility' => $this->request->getPost('emi_facility'),
                'university_id' => $university_id,
                'created_by' => get_user_id(),
                'created_at' => date('Y-m-d H:i:s'),
            ];



            $image = $this->upload_file('course', 'photo');
            if ($image && valid_file($image['file'])) {
                $data['photo'] = $image['file'];
            }

            $course_id = $this->course_model->add($data);

            if ($course_id) {
                session()->setFlashdata('message_success', "Course Added Successfully!");
            } else {
                session()->setFlashdata('message_danger', "Something went wrong! Try Again");
            }
        }
        return redirect()->to(base_url('app/course/index/') . $university_id);
    }



    public function ajax_edit($id)
    {
        $this->data['universities'] = $this->university_model->get()->getResultArray();
        $this->data['edit_data'] = $this->course_model->get(['id' => $id])->getRowArray();
        // echo "<pre>"; print_r($this->data['edit_data']); exit;
        echo view('App/Course/ajax_edit', $this->data);
    }

    public function edit($id)
    {
        if ($this->request->getMethod() === 'post') {
            $university_id = $this->request->getPost('university_id');

            // echo "<pre>"; print_r($this->request->getPost()); exit;
            $data = [
                'title' => $this->request->getPost('title'),
                'short_name' => $this->request->getPost('short_name'),
                'stream' => $this->request->getPost('stream'),
                'duration' => $this->request->getPost('duration'),
                'level' => $this->request->getPost('level'),
                'study_mode' => $this->request->getPost('study_mode'),
                'status' => $this->request->getPost('status'),
                'total_duration' => $this->request->getPost('total_duration'),
                'eligibility_criteria' => $this->request->getPost('eligibility_criteria'),
                'subjects' => $this->request->getPost('subjects'),
                'assessment_methods' => $this->request->getPost('assessment_methods'),
                'payment_mode' => $this->request->getPost('payment_mode'),
                'emi_facility' => $this->request->getPost('emi_facility'),
                'university_id' => $university_id,
                'updated_by' => get_user_id(),
                'updated_at' => date('Y-m-d H:i:s'),
            ];

            $image = $this->upload_file('course', 'photo');
            if ($image && valid_file($image['file'])) {
                $data['photo'] = $image['file'];
            }
            $response = $this->course_model->edit($data, ['id' => $id]);
            if ($response) {
                session()->setFlashdata('message_success', "Course Updated Successfully!");
            } else {
                session()->setFlashdata('message_danger', "Something went wrong! Try Again");
            }
        }
        return redirect()->to(base_url('app/course/index/') . $university_id);
    }

    public function ajax_view($id)
    {
        $this->data['universities'] = array_column($this->university_model->get([], ['id', 'title'])->getResultArray(), 'title', 'id');
        $this->data['view_data'] = $this->course_model->get(['id' => $id])->getRowArray();
        echo view('App/Course/ajax_view', $this->data);
    }

    public function delete($id)
    {
        if ($id > 0) {
            $subject_exist = $this->subjects_model->get(['course_id' => $id])->getNumRows();
            if ($subject_exist == 0) {
                if ($this->course_model->remove(['id' => $id])) {
                    session()->setFlashdata('message_success', "Course Deleted Successfully!");
                } else {
                    session()->setFlashdata('message_danger', "Something went wrong! Try Again");
                }
            } else {
                session()->setFlashdata('message_danger', "Can\'t delete! Subjects exist for this Course");
            }
        } else {
            session()->setFlashdata('message_danger', "Something went wrong! Try Again");
        }
        return redirect()->to(base_url('app/course/index'));
    }

    public function fetch_course()
    {

        $university_id = $this->request->getPost('university_id');
        $institution_id = $this->request->getPost('institution_id');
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

    public function student_index()
    {

        $where = [
            'users.role_id' => 4
        ];

        if (!empty($this->request->getGet('from_date')) && !empty($this->request->getGet('to_date'))) {
            $where += [
                'users.created_at >=' => $this->request->getGet('from_date') . ' 00:00:00',
                'users.created_at <=' => $this->request->getGet('to_date') . ' 23:59:59'
            ];
        }
        if ($this->request->getGet('university_id') != null) {
            $where += [
                'users.university_id' => (int) $this->request->getGet('university_id')
            ];

        }

        $this->data['students'] = $this->users_model->get_join(
            [
                ['finance', 'finance.student_id = users.id'],
            ],
            $where,
            [
                'users.*',
                'finance.id as finance_id',
                'finance.tuitionFees',
                'finance.examFees',
                'finance.miscFees',
                'finance.scholarship_details',
                'finance.payment_status'
            ]
        )->getResultArray();

        //   echo "<pre>"; print_r($this->data['students']); exit;
        $university = $this->university_model->get()->getResultArray();
        $this->data['universities'] = array_column($this->university_model->get()->getResultArray(), 'title', 'id');
        $this->data['page_title'] = 'Course';
        $this->data['page_name'] = 'Course/students';

        return view('App/index', $this->data);
    }

    public function student_view($id)
    {
        $this->data['view_data'] = $this->users_model->get_join(
            [
                ['students', 'students.student_id = users.id'],
            ],
            ['users.id' => $id],
            [
                'users.*',
                'students.student_id',
                'students.enrollment_id',
                'students.dob',
                'students.gender',
                'students.address',
                'students.consultant_id',
                'students.fee',
                'students.academic_summaries',
                'students.documents',
                'students.enrollment_status',
                'students.admission_status',
                'students.courses',
                'students.course_status',
                'students.attendance',
                'students.midtermGrades',
                'students.paymentStatus',
                'students.finalGrades',
                'students.creditHours',
                'students.semester_details',
                'students.gpa'
            ]
        )->getRowArray();

        $this->data['courses'] = array_column($this->course_model->get()->getResultArray(), 'title', 'id');
        return view('App/Course/student_view', $this->data);
    }

    public function student_edit($id)
    {

        if ($this->request->getMethod() === 'post') {

            $courses = json_encode($this->request->getPost('courses'));
            $course_status = $this->request->getPost('course_status');
            $attendance = $this->request->getPost('attendance');
            $midtermGrades = $this->request->getPost('midtermGrades');
            $paymentStatus = $this->request->getPost('paymentStatus');
            $finalGrades = $this->request->getPost('finalGrades');


            $course_status = $this->cleanArray($course_status);
            $attendance = $this->cleanArray($attendance);
            $midtermGrades = $this->cleanArray($midtermGrades);
            $paymentStatus = $this->cleanArray($paymentStatus);
            $finalGrades = $this->cleanArray($finalGrades);


            $student_data = [
                'courses' => $courses,
                'course_status' => $course_status,
                'attendance' => $attendance,
                'midtermGrades' => $midtermGrades,
                'paymentStatus' => $paymentStatus,
                'finalGrades' => $finalGrades,
                // 'documents'=> $this->request->getPost('name'),
                'updated_by' => get_user_id(),
                'updated_at' => date('Y-m-d H:i:s')
            ];

            $student_result = $this->students_model->edit($student_data, ['student_id' => $id]);

            if ($student_result) {
                session()->setFlashdata('message_success', "Student Course Updated Successfully!");
            } else {
                session()->setFlashdata('message_danger', "Something went wrong while updating student details! Try Again");
            }
            return redirect()->to(base_url('app/course/student_index'));
        } else {
            $this->data['edit_data'] = $this->users_model->get_join(
                [
                    ['students', 'students.student_id = users.id'],
                ],
                ['users.id' => $id],
                [
                    'users.*',
                    'students.student_id',
                    'students.enrollment_id',
                    'students.dob',
                    'students.gender',
                    'students.address',
                    'students.consultant_id',
                    'students.fee',
                    'students.academic_summaries',
                    'students.documents',
                    'students.enrollment_status',
                    'students.admission_status',
                    'students.courses',
                    'students.course_status',
                    'students.attendance',
                    'students.midtermGrades',
                    'students.paymentStatus',
                    'students.finalGrades',
                    'students.creditHours',
                    'students.semester_details',
                    'students.gpa'
                ]
            )->getRowArray();
            $this->data['courses'] = array_column($this->course_model->get()->getResultArray(), 'title', 'id');
            return view('App/Course/student_edit', $this->data);
        }
    }

    function cleanArray($array)
    {
        $filteredArray = array_filter($array, function ($item) {
            return !is_null($item) && $item !== '';
        });

        return json_encode($filteredArray, JSON_FORCE_OBJECT);
    }

    public function student_course($id)
    {
        $this->data['full_courses'] = array_column($this->course_model->get()->getResultArray(), null, 'id');
        $this->data['view_data'] = $this->users_model->get_join(
            [
                ['students', 'students.student_id = users.id'],
            ],
            ['users.id' => $id],
            [
                'students.courses'
            ]
        )->getRowArray();
        // echo "<pre>";
        // print_r($this->data['view_data']);
        // exit;
        $this->data['page_title'] = 'Course';
        $this->data['page_name'] = 'Course/student_course';
        return view('App/index', $this->data);
    }

    public function add_to_lms($course_id, $is_add)
    {
        if ($is_add == 1) {
            $data = [
                'is_lms_course' => 1,
                'added_at' => date('Y-m-d H:i:s')
            ];
        } else {
            $data = [
                'is_lms_course' => 0,
                'added_at' => date('Y-m-d H:i:s')
            ];
        }

        $response = $this->course_model->edit($data, ['id' => $course_id]);
        if ($response) {
            if ($is_add == 1) {
                session()->setFlashdata('message_success', "Course added to LMS Successfully!");
            } else {
                session()->setFlashdata('message_success', "Course removed from LMS Successfully!");
            }
        } else {
            session()->setFlashdata('message_danger', "Something went wrong! Try Again");
        }
        return redirect()->to(base_url('app/course/index'));
    }


    public function lms_course()
    {
        $filter_where = [];

        // if($this->request->getGet('category') > 0){
        //     $filter_where['category_id'] = $this->request->getGet('category');
        // } 

        // if($this->request->getGet('price')!=NULL){

        //     if($this->request->getGet('price') == 'free')
        //     {
        //         $filter_where['is_free_course'] = null;
        //     }
        //     elseif($this->request->getGet('price') == 'paid')
        //     {
        //         $filter_where['is_free_course'] = '1';
        //     }
        // } 

        if ($this->request->getGet('status') != NULL) {

            if ($this->request->getGet('status') == 'active') {
                $filter_where['status'] = 'active';
            } elseif ($this->request->getGet('status') == 'inactive') {
                $filter_where['status'] = 'inactive';
            }
        }

        $filter_where['is_lms_course'] = 1;

        $logger = service('logger');

        $role_id = get_role_id();
        $user_id = get_user_id();

        if ($role_id == 3) {

            $user_id = get_user_id();
            $course_data = $this->instructor_enrol_model->get(['instructor_id' => $user_id])->getResultArray();
            $course_ids = [];
            foreach ($course_data as $course) {
                $course_ids[] = $course['course_id'];
            }

            $course_id = $course_ids;

            $course = $this->course_model->get(['id' => $course_id])->getResultArray();
        } else {
            $course = $this->course_model->get($filter_where, null, ['id', 'desc'])->getResultArray();
        }

        // $course = $this->course_model->get($filter_where,null,['id','desc'])->getResultArray();
        // $logger->error('Database Error: ' . db_connect()->getLastQuery());

        if (!empty($course)) {
            foreach ($course as $k => $val) {
                // $course[$k]['section'] = $this->subject_model->get(['course_id'=> $val['id']])->getNumRows();
                // $course[$k]['lesson'] = $this->lesson_model->get(['course_id'=> $val['id']])->getNumRows();
                $course[$k]['enrolled'] = $this->enrol_model->get_join(
                    [
                        ['course', 'course.id = enrol.course_id', 'left'],
                        ['users', 'users.id = enrol.user_id', 'left'],
                    ],
                    ['enrol.course_id' => $val['id']],
                    [' users.id', 'users.name', 'users.email', 'users.code', 'users.phone', 'enrol.created_at', 'course.title as course_name']
                )->getNumRows();
            }
        }
        $this->data['list_items'] = $course;

        // log_message('error','course : ' .print_r($this->data['list_items'],true));


        // $category = $this->category_model->get()->getResultArray();
        // $this->data['category'] = array_column($category, 'name', 'id');

        // $this->data['instructor'] =  $this->users_model->get(['role_id'=>3])->getResultArray();
        $this->data['total_active'] = $this->course_model->get(['status' => 'active'])->getNumRows();
        $this->data['total_pending'] = $this->course_model->get(['status' => 'pending'])->getNumRows();
        // $this->data['total_free']   = $this->course_model->get(['is_free_course' => null])->getNumRows();
        // $this->data['total_paid'] = $this->course_model->get(['is_free_course' => 'paid'])->getNumRows();

        $this->data['page_title'] = 'Course';
        $this->data['page_name'] = 'Course/lms_course';
        return view('App/index', $this->data);
    }
    public function change_status($id)
    {
        $status = $this->request->getGet('status');

        $data = [
            'status' => $status,
            'updated_by' => get_user_id(),
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        $response = $this->course_model->edit($data, ['id' => $id]);
        if ($response) {
            session()->setFlashdata('message_success', "Status changed successfully!");
        } else {
            session()->setFlashdata('message_danger', "Something went wrong! Try Again");
        }

        return redirect()->to(base_url('app/course/lms_course'));
    }

    public function knowledge_base()
    {
        $filter_where = [];
        if (!empty($this->request->getGet('from_date')) && !empty($this->request->getGet('to_date'))) {
            $filter_where = [
                'course.created_at >=' => $this->request->getGet('from_date') . ' 00:00:00',
                'course.created_at <=' => $this->request->getGet('to_date') . ' 23:59:59'
            ];
        }

        if (!empty($this->request->getGet('level'))) {
            $filter_where['level'] = $this->request->getGet('level');
        }

        if (!empty($this->request->getGet('title_search'))) {
            $search_key = $this->request->getGet('title_search');
            $filter_where['title LIKE'] = '%' . $search_key . '%';
        }

        if (!empty($this->request->getGet('university_id'))) {
            $filter_where['university_id'] = $this->request->getGet('university_id');
        }

        $this->data['universities'] = $universities = array_column($this->university_model->get([], ['id', 'title'])->getResultArray(), 'title', 'id');

        $this->data['list_items'] = $this->course_model->get($filter_where)->getResultArray();
        foreach ($this->data['list_items'] as &$list_item) {
            $list_item['university_name'] = $universities[$list_item['university_id']] ?? 'Unknown';
        }
        $grouped_courses = [];
        foreach ($this->data['list_items'] as $course) {
            $grouped_courses[$course['university_id']][] = $course;
        }
        $this->data['grouped_courses'] = $grouped_courses;

        // echo "<pre>"; print_r($this->data['universities'] ); exit;

        $this->data['page_title'] = 'Course';
        $this->data['page_name'] = 'Course/knowledge_base';
        return view('App/index', $this->data);

    }
}