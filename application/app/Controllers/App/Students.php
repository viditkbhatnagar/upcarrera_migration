<?php

namespace App\Controllers\App;

use App\Models\Leads_model;
use App\Models\Users_model;
use App\Models\Enrol_model;
use App\Models\Lead_status_model;
use App\Models\Lead_source_model;
use App\Models\Lead_activity_model;
use App\Models\Country_model;
use App\Models\Student_activity_model;
use App\Models\Course_model;
use App\Models\Subjects_model;
use App\Models\Lead_upload_model;
use App\Models\University_model;
use App\Models\Semester_model;
use App\Models\Invoice_model;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use App\Models\Sessions_model;
use App\Models\Students_model;
use App\Models\Finance_model;
use App\Models\Special_fee_model;
use App\Models\Qualification_model;
use App\Models\Student_fee_model;
use App\Models\Student_document_model;
use App\Models\Specialisation_model;
use DateTime;

class Students extends AppBaseController
{
    private $users_model;
    private $enrol_model;
    private $leads_model;
    private $lead_status_model;
    private $lead_source_model;
    private $lead_activity_model;
    private $country_model;
    private $student_activity_model;
    private $course_model;
    private $subject_model;
    private $lead_upload_model;
    private $sessions_model;
    private $university_model;
    private $semester_model;
    private $invoice_model;
    private $students_model;
    private $finance_model;
    private $qualification_model;
    private $student_fee_model;
    private $student_document_model;
    private $specialisation_model;

    public function __construct()
    {
        parent::__construct();
        $this->users_model = new Users_model();
        $this->enrol_model = new Enrol_model();
        $this->leads_model = new Leads_model();
        $this->lead_status_model = new Lead_status_model();
        $this->lead_source_model = new Lead_source_model();
        $this->lead_activity_model = new Lead_activity_model();
        $this->country_model = new Country_model();
        $this->student_activity_model = new Student_activity_model();
        $this->course_model = new Course_model();
        $this->subject_model = new Subjects_model();
        $this->lead_upload_model = new Lead_upload_model();
        $this->sessions_model = new Sessions_model();
        $this->university_model = new University_model();
        $this->semester_model = new Semester_model();
        $this->invoice_model = new Invoice_model();
        $this->students_model = new Students_model();
        $this->finance_model = new Finance_model();
        $this->student_special_fee_model = new Special_fee_model();
        $this->qualification_model = new Qualification_model();
        $this->student_fee_model = new Student_fee_model();
        $this->student_document_model = new Student_document_model();
        $this->specialisation_model = new Specialisation_model();
    }

    public function index()
    {
        $where = [];



        if (is_telecallers()) {
            $where = [
                'users.role_id' => 4,
                'users.telecaller_id' => get_user_id()
            ];
        } elseif (is_institutions()) {
            $where = [
                'users.role_id' => 4,
                'users.created_by' => get_user_id()
            ];
        } else {
            $where = [
                'users.role_id' => 4
            ];
        }


        if (!empty($this->request->getGet('from_date')) && !empty($this->request->getGet('to_date'))) {
            $where += [
                'students.enrollment_date >=' => $this->request->getGet('from_date'),
                'students.enrollment_date <=' => $this->request->getGet('to_date')
            ];
        }

        if ($this->request->getGet('status') != null) {
            $where += [
                'users.status' => (int)$this->request->getGet('status')
            ];
        }

        if ($this->request->getGet('list_student_status') != null) {
            $where += [
                'users.status' => (int)$this->request->getGet('list_student_status')
            ];
        }

        if ($this->request->getGet('client_id') != null) {
            $where += [
                'students.referred_by' => (int)$this->request->getGet('client_id')
            ];
        }

        if ($this->request->getGet('university_id') != null) {
            $where += [
                'users.university_id' => $this->request->getGet('university_id')
            ];
        }

        if ($this->request->getGet('course_id') != null) {
            $where += [
                'students.course_id' => $this->request->getGet('course_id')
            ];
        }

        if ($this->request->getGet('session_id') != null) {
            $where += [
                'students.session_id' => $this->request->getGet('session_id')
            ];
        }

        if ($this->request->getGet('consultant_id') != null) {
            $where += [
                'students.consultant_id' => $this->request->getGet('consultant_id')
            ];
        }

        if ($this->request->getGet('source') != null) {
            $where += [
                'students.source' => $this->request->getGet('source')
            ];
        }

        $student_where = ['users.role_id' => 4];

        if (is_consultant()) {
            $where['students.consultant_id'] = get_user_id();
            $student_where['students.consultant_id'] = get_user_id();
        }

        if (is_client()) {
            $where['students.pipeline_user'] = get_user_id();
            $student_where['students.pipeline_user'] = get_user_id();
        }

        $students = $this->users_model->get_join(
            [
                ['students', 'students.student_id = users.id']
            ],
            $student_where,
            ['users.*']
        )->getResultArray();

        $this->data['active_count'] = count(array_filter($students, function ($student) {
            return $student['status'] == 1;
        }));

        $this->data['inactive_count'] = count(array_filter($students, function ($student) {
            return $student['status'] == 0;
        }));

        $this->data['students'] = $this->users_model->get_join(
            [
                ['students', 'students.student_id = users.id'],
                ['users as clients', 'students.referred_by = clients.id', 'left'],
                ['university', 'university.id = users.university_id'],
                ['course', 'course.id = students.course_id'],
                ['users as consultants', 'students.consultant_id = consultants.id'],
                ['users as pipeline', 'students.pipeline_user = pipeline.id'],
            ],
            $where,
            [
                'users.*',
                'students.id as student_id',
                'students.address',
                'students.consultant_id',
                'students.source',
                'students.admission_status',
                'students.adm_pipeline',
                'university.title as university_name',
                'course.title as course_name',
                'consultants.name as consultant_name',
                'pipeline.name as pipeline_name',
                'IF(students.referred_by = 0 OR clients.id IS NULL, "Not Referred", clients.name) as referred_by_client'
            ]
        )->getResultArray();

        // print_r($where); exit;



        // echo "<pre>"; print_r($this->data['students']); exit;

        $this->data['sessions'] = $this->sessions_model->get()->getResultArray();
        $this->data['courses'] = $this->course_model->get()->getResultArray();
        $this->data['universities'] = $this->university_model->get()->getResultArray();
        $this->data['consultants'] = $this->users_model->get(['role_id' => 6], ['id', 'name'])->getResultArray();
        $this->data['clients'] = array_column($this->users_model->get(['role_id' => 8], ['id', 'name'])->getResultArray(), 'name', 'id');
        $this->data['page_title'] = 'Students';
        $this->data['page_name'] = 'Students/index';

        return view('App/index', $this->data);
    }

    public function ajax_add()
    {
        $this->data['universities'] = array_column($this->university_model->get()->getResultArray(), 'title', 'id');
        $this->data['country_code'] = get_country_code();
        $this->data['consultants'] = array_column($this->users_model->get(['role_id' => 6], ['id', 'name'])->getResultArray(), 'name', 'id');
        $this->data['clients'] = array_column($this->users_model->get(['role_id' => 8], ['id', 'name'])->getResultArray(), 'name', 'id');
        $this->data['countries'] = $this->country_model->get([], ['country_id', 'country'])->getResultArray();
        $this->data['sequance'] = "UPC00" . $this->students_model->get_max_value() + 1;

        $courses = $this->course_model->get()->getResultArray();
        $this->data['sessions'] = $this->sessions_model->get()->getResultArray();
        $this->data['courses'] = array_column($this->course_model->get()->getResultArray(), 'title', 'id');
        $this->data['activeTab'] = $this->request->getGet('active') ? $this->request->getGet('active') : '1';
        $this->data['students'] = $this->users_model->get(['role_id' => 4], ['id', 'name'])->getResultArray();
        $this->data['lead_sources'] = $this->lead_source_model->get()->getResultArray();
        $this->data['edit_data '] = [];
        $this->data['page_title'] = 'Add Student';
        $this->data['page_name'] = 'Students/ajax_add';


        return view('App/index', $this->data);
    }

    public function add()
    {
        if ($this->request->getMethod() === 'post') {
            // echo "<pre>"; print_r($this->request->getPost());exit;
            $name = ucfirst($this->request->getPost('name'));
            $code = $this->request->getPost('code');
            $phone = $this->request->getPost('phone');
            $email = strtolower($this->request->getPost('email'));

            if ($phone) {
                $check_phone_duplication = $this->users_model->get(['code' => $code, 'phone' => $phone])->getNumRows();
            } else {
                $check_phone_duplication = 0;
            }

            $check_email_duplication = $this->users_model->get(['email' => $email])->getNumRows();

            if ($check_phone_duplication == 0 && $check_email_duplication == 0) {
                $data = [
                    'name'      => $name,
                    'email'     => $email,
                    'code'     => $code,
                    'phone'     => $phone,
                    'role_id'   => 4,
                    'gender' => $this->request->getPost('gender'),
                    'dob' => $this->request->getPost('DOB'),
                    'country_id' => $this->request->getPost('country_id'),
                    'status' => $this->request->getPost('status'),
                    'password'  => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
                    'created_at' => date('Y-m-d H:i:s'),
                    'created_by' => get_user_id(),
                ];

                // $image = $this->upload_file('students', 'cropped_image');
                // if ($image && valid_file($image['file'])) {
                //     $data['profile_picture'] = $image['file'];
                // }

                $croppedImage = $this->request->getPost('cropped_image');
                $image = null;

                if (!empty($croppedImage)) {
                    $image = $this->upload_base64_image('students', $croppedImage);
                }

                if ($image && valid_file($image['file'])) {
                    $data['profile_picture'] = $image['file'];
                }

                $user_id = $this->users_model->add($data);
                if ($user_id) {

                    $student_data = [
                        'student_id' => $user_id,
                        'age' => date_diff(date_create($this->request->getPost('DOB')), date_create('today'))->y,
                        'address' => $this->request->getPost('address'),
                        'whatsapp_no' => $this->request->getPost('whatsapp_no'),
                        'enrollment_date' => $this->request->getPost('enrollment_date'),
                        'referred_by' => $this->request->getPost('referred_by'),
                        'second_code' => $this->request->getPost('second_code'),
                        'second_phone' => $this->request->getPost('second_phone'),
                        'nationality' => $this->request->getPost('nationality'),
                        'district' => $this->request->getPost('district'),
                        'state' => $this->request->getPost('state'),
                        'created_by' => get_user_id(),
                        'created_at' => date('Y-m-d H:i:s')
                    ];

                    $student_result = $this->students_model->add($student_data);

                    if ($student_result) {
                        $qualifications = ['10th', '12th', 'Degree'];
                        $all_qualifications_added = true;

                        foreach ($qualifications as $qualification) {
                            $qual_data = [
                                'student_id' => $user_id,
                                'qualification' => $qualification,
                                'created_by' => get_user_id(),
                                'created_at' => date('Y-m-d H:i:s'),
                            ];

                            $qual_result = $this->qualification_model->add($qual_data);

                            if (!$qual_result) {
                                $all_qualifications_added = false;
                                break;
                            }
                        }

                        if ($all_qualifications_added) {
                            session()->setFlashdata('message_success', "Student Added Successfully!");
                            return redirect()->to(base_url('app/students/edit/' . $user_id . '?active=1'));
                        } else {
                            session()->setFlashdata('message_danger', "Something went wrong while adding qualifications! Try Again.");
                        }
                    } else {
                        session()->setFlashdata('message_danger', "Something went wrong! Try Again.");
                    }
                } else {
                    session()->setFlashdata('message_danger', "Something went wrong! Try Again");
                }
            } else {
                session()->setFlashdata('message_danger', "Phone or Email Already Exists");
            }
            return redirect()->to(base_url('app/students/index'));
        }
    }

    function cleanArray($array)
    {
        $filteredArray = array_filter($array, function ($item) {
            return !is_null($item) && $item !== '';
        });

        return json_encode($filteredArray, JSON_FORCE_OBJECT);
    }

    public function edit($id)
    {

        if ($this->request->getMethod() === 'post') {
            // echo "<pre>"; print_r($this->request->getPost());exit;
            $name = ucfirst($this->request->getPost('name'));
            $code = $this->request->getPost('code');
            $phone = $this->request->getPost('phone');
            $email = strtolower($this->request->getPost('email'));

            $check_phone_duplication = $this->users_model
                ->get(['code' => $code, 'phone' => $phone, 'id !=' => $id])->getNumRows();
            $check_email_duplication = $this->users_model
                ->get(['email' => $email, 'id !=' => $id])->getNumRows();

            if ($check_phone_duplication == 0 && $check_email_duplication == 0) {
                $data = [
                    'name'      => $name,
                    'email'     => $email,
                    'code'      => $code,
                    'phone'     => $phone,
                    'gender' => $this->request->getPost('gender'),
                    'dob' => $this->request->getPost('DOB'),
                    'country_id' => $this->request->getPost('country_id'),
                    'status' => $this->request->getPost('status'),
                    'updated_at' => date('Y-m-d H:i:s'),
                    'updated_by' => get_user_id(),
                ];

                // $image = $this->upload_file('students', 'profile_picture');
                // if ($image && valid_file($image['file'])) {
                //     $data['profile_picture'] = $image['file'];
                // }

                $croppedImage = $this->request->getPost('cropped_image');
                $image = null;

                if (!empty($croppedImage)) {
                    $image = $this->upload_base64_image('students', $croppedImage);
                }

                if ($image && valid_file($image['file'])) {
                    $data['profile_picture'] = $image['file'];
                }

                // Update user data
                $update_result = $this->users_model->edit($data, ['id' => $id]);

                if ($update_result) {

                    $student_data = [
                        'student_id' => $id,
                        'age' => date_diff(date_create($this->request->getPost('DOB')), date_create('today'))->y,
                        'address' => $this->request->getPost('address'),
                        'whatsapp_no' => $this->request->getPost('whatsapp_no'),
                        'enrollment_date' => $this->request->getPost('enrollment_date'),
                        'referred_by' => $this->request->getPost('referred_by'),
                        'second_code' => $this->request->getPost('second_code'),
                        'second_phone' => $this->request->getPost('second_phone'),
                        'nationality' => $this->request->getPost('nationality'),
                        'district' => $this->request->getPost('district'),
                        'state' => $this->request->getPost('state'),
                        'updated_by' => get_user_id(),
                        'updated_at' => date('Y-m-d H:i:s')
                    ];

                    $student_result = $this->students_model->edit($student_data, ['student_id' => $id]);

                    if ($student_result) {
                        session()->setFlashdata('message_success', "Student Updated Successfully!");
                    } else {
                        session()->setFlashdata('message_danger', "Something went wrong while updating student details! Try Again");
                    }
                } else {
                    session()->setFlashdata('message_danger', "Something went wrong while updating user details! Try Again");
                }
            } else {
                session()->setFlashdata('message_danger', "Phone or Email Already Exists");
            }
            return redirect()->to(base_url('app/students/edit/' . $id . '?active=1'));
        } else {
            $this->data['edit_data'] = $this->users_model->get_join(
                [
                    ['students', 'students.student_id = users.id'],
                    ['university', 'university.id = users.university_id']
                ],
                ['users.id' => $id],
                [
                    'students.*',
                    'students.id as student_id',
                    'users.*',
                    'university.title as university_name'
                ]
            )->getRowArray();
            $this->data['qualification'] = $this->qualification_model->get(['student_id' => $id])->getResultArray();
            $this->data['payments'] = $this->student_fee_model->get(['student_id' => $id])->getResultArray();

            $this->data['students'] = $this->users_model->get(['role_id' => 4], ['id', 'name'])->getResultArray();
            $this->data['universities'] = array_column($this->university_model->get()->getResultArray(), 'title', 'id');
            $this->data['country_code'] = get_country_code();
            $this->data['consultants'] = array_column($this->users_model->get(['role_id' => 6], ['id', 'name'])->getResultArray(), 'name', 'id');
            $this->data['clients'] = array_column($this->users_model->get(['role_id' => 8], ['id', 'name'])->getResultArray(), 'name', 'id');
            $this->data['countries'] = $this->country_model->get([], ['country_id', 'country'])->getResultArray();
            $this->data['sequance'] = "UPC00" . $this->data['edit_data']['student_id'];
            $this->data['sessions'] = $this->sessions_model->get()->getResultArray();

            $courses = $this->course_model->get()->getResultArray();
            $this->data['courses'] = array_column($courses, 'title', 'id');

            if (!empty($this->data['edit_data']['course_id'])) {
                $this->data['course_details'] = $this->course_model->get_join(
                    [
                        ['specialisations', 'specialisations.course_id = course.id']
                    ],
                    ['course.id' => $this->data['edit_data']['course_id']],
                    ['specialisations.fee_structure', 'course.title', 'specialisations.total_amount']
                )->getRowArray();

                $this->data['specialisations'] = $this->course_model->get_join(
                    [
                        ['specialisations', 'specialisations.course_id = course.id']
                    ],
                    ['course.id' => $this->data['edit_data']['course_id']],
                    ['specialisations.fee_structure', 'specialisations.total_amount']
                )->getResultArray();

                //$this->data['course_details']['total_amount'] = array_sum(array_column($this->data['specialisations'], 'total_amount'));

                // echo "<pre>";
                // print_r($this->data['edit_data']);
                // exit;

                $paid = 0;
                if (!empty($this->data['payments'])) {
                    foreach ($this->data['payments'] as $payment) {
                        if ($payment['status'] === 'Paid') {
                            $paid += $payment['amount'];
                        }
                    }
                }

                $this->data['course_details']['paid_amount'] = $paid;
                $this->data['course_details']['pending_amount'] = $this->data['course_details']['total_amount'] - $paid;
            }


            $this->data['lead_sources'] = $this->lead_source_model->get()->getResultArray();
            $this->data['activeTab'] = $this->request->getGet('active') ? $this->request->getGet('active') : '1';

            $this->data['documents'] = $this->student_document_model->get(['student_id' => $id])->getResultArray();
            // echo"<pre>";
            // print_r($this->data);
            // die();
            $this->data['page_title'] = 'Update Student';
            $this->data['page_name'] = 'Students/ajax_add';

            return view('App/index', $this->data);
        }
    }

    public function delete($id)
    {
        if ($id > 0) {
            if ($this->users_model->remove(['id' => $id])) {
                session()->setFlashdata('message_success', "Student Deleted Successfully!");
            } else {
                session()->setFlashdata('message_danger', "Something went wrong! Try Again");
            }
        } else {
            session()->setFlashdata('message_danger', "Something went wrong! Try Again");
        }
        return redirect()->to(base_url('app/students/index'));
    }

    public function view($id)
    {

        $this->data['course_details'] = [ // ← fallback to prevent undefined error
            'total_amount' => 0,
            'paid_amount' => 0,
            'pending_amount' => 0
        ];

        $this->data['view_data'] = $this->users_model->get_join(
            [
                ['students', 'students.student_id = users.id'],
                ['university', 'university.id = users.university_id'],
                ['course', 'course.id = students.course_id'],
                ['specialisations', 'specialisations.id = students.specialisation_id'],
                ['sessions', 'sessions.session_id = students.session_id'],
                ['users as pipeline', 'students.pipeline_user = pipeline.id']
            ],
            ['users.id' => $id],
            [
                'students.*',
                'students.id as student_id',
                'users.*',
                'university.title as university_name',
                'course.title as course_name',
                'specialisations.title as specialisation',
                'sessions.session_title',
                'pipeline.name as pipeline_user'
            ]
        )->getRowArray();


        $this->data['view_data']['country'] = !empty($this->data['view_data']['country_id']) && ($row = $this->country_model->get(['phonecode' => $this->data['view_data']['country_id']], ['country'])->getRow()) ? $row->country : '';
        $status_labels = ['0' => 'Pending', '1' => 'In Progress', '2' => 'Enrolled', '3' => 'Passed Out', '4' => 'Dropout', '5' => 'Cancelled'];
        $this->data['view_data']['enrollment_status'] = $status_labels[$this->data['view_data']['admission_status']] ?? 'Unknown';

        // echo "<pre>";
        // print_r($this->data['view_data']);
        // exit;

        $this->data['qualification'] = $this->qualification_model->get(['student_id' => $id])->getResultArray();
        $this->data['payments'] = $this->student_fee_model->get(['student_id' => $id])->getResultArray();

        // log_message('error',"vk1".print_r('vk2',true));
        if (!empty($this->data['view_data']['course_id'])) {
            $this->data['course_details'] = $this->course_model->get_join(
                [
                    ['specialisations', 'specialisations.course_id = course.id']
                ],
                ['course.id' => $this->data['view_data']['course_id']],
                ['specialisations.fee_structure', 'course.title', 'specialisations.total_amount']
            )->getRowArray();
                // Get student specialisation id
                $specialisation_id = $this->data['view_data']['specialisation_id'] ?? null;

                // Check if special fee exists
                $special_fee_data = null;

                if ($specialisation_id) {
                    $special_fee_data = $this->student_special_fee_model
                        ->get([
                            'student_id' => $id,
                            'specialisation_id' => $specialisation_id
                        ])
                        ->getRowArray();
                }

                $actual_amount = $this->data['course_details']['total_amount'] ?? 0;

                if ($special_fee_data) {
                    $this->data['course_details']['actual_amount'] = $actual_amount;
                    $this->data['course_details']['total_amount']  = $special_fee_data['special_fee'];
                    $this->data['course_details']['special_fee']   = $special_fee_data['special_fee'];
                    $this->data['course_details']['special_reason']= $special_fee_data['reason'] ?? null;
                } else {
                    $this->data['course_details']['actual_amount'] = $actual_amount;
                    $this->data['course_details']['special_fee']   = null;
                }

            $this->data['specialisations'] = $this->course_model->get_join(
                [
                    ['specialisations', 'specialisations.course_id = course.id']
                ],
                ['course.id' => $this->data['view_data']['course_id']],
                ['specialisations.fee_structure', 'specialisations.total_amount']
            )->getResultArray();


            //$this->data['course_details']['total_amount'] = array_sum(array_column($this->data['specialisations'], 'total_amount'));


            $paid = 0;
            if (!empty($this->data['payments'])) {
                foreach ($this->data['payments'] as $payment) {
                    if ($payment['status'] === 'Paid') {
                        $paid += $payment['amount'];
                    }
                }
            }

            $this->data['course_details']['paid_amount'] = $paid;
            $this->data['course_details']['pending_amount'] = $this->data['course_details']['total_amount'] - $paid;
            // echo "<pre>"; print_r($this->data['course_details']);exit;
        }

        $this->data['documents'] = $this->student_document_model->get(['student_id' => $id])->getResultArray();
        // echo "<pre>";
        // print_r($this->data); 
        // die();
        $this->data['page_title'] = 'View Student';
        $this->data['page_name'] = 'Students/ajax_view';
        return view('App/index', $this->data);
    }

    public function active_status($id)
    {

        $data = [
            'status'      =>  1,
            'updated_by' => get_user_id(),
            'drop_out_at' => date('Y-m-d H:i:s'),
        ];

        $response = $this->users_model->edit($data, ['id' => $id]);
        if ($response) {
            session()->setFlashdata('message_success', "User Marked as Active Successfully!");
        } else {
            session()->setFlashdata('message_danger', "Something went wrong! Try Again");
        }
        return redirect()->to($this->request->getServer('HTTP_REFERER'));
    }
    public function inactive_status($id)
    {

        $data = [
            'status'      =>  0,
            'updated_by' => get_user_id(),
            'drop_out_at' => date('Y-m-d H:i:s'),
        ];

        $response = $this->users_model->edit($data, ['id' => $id]);
        if ($response) {
            session()->setFlashdata('message_success', "User Marked as Inactive Successfully!");
        } else {
            session()->setFlashdata('message_danger', "Something went wrong! Try Again");
        }

        return redirect()->to($this->request->getServer('HTTP_REFERER'));
    }

    public function drop_student($id)
    {
        $data = [
            'status'      =>  1,
            'updated_by' => get_user_id(),
            'drop_out_at' => date('Y-m-d H:i:s'),
        ];

        $response = $this->users_model->edit($data, ['id' => $id]);
        if ($response) {
            session()->setFlashdata('message_success', "Student Marked as Dropout Successfully!");
        } else {
            session()->setFlashdata('message_danger', "Something went wrong! Try Again");
        }
        return redirect()->to($this->request->getServer('HTTP_REFERER'));
    }

    public function delete_student($id)
    {
        if ($id > 0) {
            if ($this->users_model->remove(['id' => $id])) {
                session()->setFlashdata('message_success', "Session Deleted Successfully!");
            } else {
                session()->setFlashdata('message_danger', "Something went wrong! Try Again");
            }
        } else {
            session()->setFlashdata('message_danger', "Something went wrong! Try Again");
        }
        return redirect()->to($this->request->getServer('HTTP_REFERER'));
    }

    public function get_students_by_course_subject_teacher()
    {
        $course_id = $this->request->getPost('course_id');
        $subject_id = $this->request->getPost('subject_id');
        $teacher_id = $this->request->getPost('teacher_id');

        // Fetch student IDs based on course, subject, and teacher
        $student_ids = $this->enrol_model->get([
            'course_id' => $course_id,
            'subject_id' => $subject_id,
            'teacher_id' => $teacher_id
        ], ['student_id'])->getResultArray();

        if (empty($student_ids)) {
            echo '<option value="">No students available</option>';
            return;
        }

        $student_ids = array_column($student_ids, 'student_id');
        $students = $this->users_model->get(['id' => $student_ids, 'role_id' => 4])->getResultArray();

        $options = '<option value="">Select Student</option>';
        foreach ($students as $student) {
            $options .= '<option value="' . $student['id'] . '">' . $student['name'] . '</option>';
        }

        echo $options;
    }

    public function get_students_by_subject_teacher()
    {
        $subject_id = $this->request->getPost('subject_id');
        $teacher_id = $this->request->getPost('teacher_id');
        $student_ids = $this->enrol_model->get([
            'subject_id' => $subject_id,
            'teacher_id' => $teacher_id
        ], ['student_id'])->getResultArray();

        if (empty($student_ids)) {
            echo '<option value="">No students available</option>';
            return;
        }

        $student_ids = array_column($student_ids, 'student_id');
        $students = $this->users_model->get(['id' => $student_ids, 'role_id' => 4])->getResultArray();


        $options = '<option value="">Select Student</option>';
        foreach ($students as $student) {
            $options .= '<option value="' . $student['id'] . '">' . $student['name'] . '</option>';
        }

        echo $options;
    }


    public function ajax_edit_password($id)
    {
        if ($this->request->getMethod() == 'post') {
            $username = $this->request->getPost('username');
            $check_username_duplication = $this->users_model->get(['username' => $username, 'id !=' => $id])->getNumRows();
            if ($check_username_duplication == 0) {
                $data = [
                    'username' =>  $username,
                    'password' => $this->users_model->password_hash($this->request->getPost('password')),
                    'updated_by' => get_user_id(),
                    'updated_at' => date('Y-m-d H:i:s'),
                ];
                $response = $this->users_model->edit($data, ['id' => $id]);
                if ($response) {
                    session()->setFlashdata('message_success', "Username and password updated Successfully!");
                } else {
                    session()->setFlashdata('message_danger', "Something went wrong! Try Again");
                }
            } else {
                session()->setFlashdata('message_danger', "Username Already Exists");
            }
            return redirect()->to($this->request->getServer('HTTP_REFERER'));
        } else {
            $this->data['edit_data'] = $this->users_model->get(['id' => $id])->getRowArray();
            return view('App/Students/ajax_edit_password', $this->data);
        }
    }


    public function ajax_add_sessions($id)
    {
        $this->data['course_list'] = $this->course_model->get()->getResultArray();
        $this->data['subject_list'] = $this->subject_model->get()->getResultArray();
        $this->data['teacher_list'] = $this->users_model->get(['role_id' => 3])->getResultArray();
        $this->data['edit_data'] = $this->enrol_model->get(['id' => $id])->getRowArray();

        // to autogenerate session number
        $session_exist = $this->sessions_model->get(null, null, ['id', 'desc']);
        if ($session_exist->getNumRows() > 0) {
            $this->data['session_no'] = $session_exist->getRow()->session_no + 1;
        } else {
            $this->data['session_no'] = 1;
        }
        // echo "<pre>";
        // print_r($this->data['edit_data']);die();
        return view('App/Students/ajax_add_sessions', $this->data);
    }

    public function add_sessions()
    {
        $session_no = $this->request->getPost('session_no');
        $max_sessions = $this->request->getPost('sessions_count'); // Max number of sessions
        $session_title = $this->request->getPost('session_title');
        $student_id = $this->request->getPost('student_id');
        $subject_id = $this->request->getPost('subject_id');
        $course_id = $this->request->getPost('course_id');
        $teacher_id = $this->request->getPost('teacher_id');
        $scheduled_date = $this->request->getPost('scheduled_date'); // format: YYYY-MM (e.g., 2024-10)
        $created_by = get_user_id(); // Assuming session user_id is stored here
        $created_at = date('Y-m-d H:i:s');

        // Get the selected weekdays (e.g., ['mon', 'tue', 'wed'])
        $week_days = $this->request->getPost('week'); // Array of selected weekdays

        // Initialize a counter for sessions
        $session_count = 0;

        // Convert scheduled_date (e.g., 2024-10) into a valid PHP date
        $year = date('Y', strtotime($scheduled_date));
        $month = date('m', strtotime($scheduled_date));

        // Get today's date dynamically (current date based on the server's time)
        $today = new DateTime();

        // Create a DateTime object for the first day of the selected month
        $start_date = new DateTime("{$year}-{$month}-01");

        // Get the total days in the selected month
        $total_days_in_month = $start_date->format('t');

        // Loop through each day of the month starting from today's date
        for ($day = $today->format('j'); $day <= $total_days_in_month && $session_count < $max_sessions; $day++) {
            // Create a date object for the current day in the loop
            $current_date = new DateTime("{$year}-{$month}-{$day}");

            // Get the weekday of the current day (e.g., 'mon', 'tue')
            $weekday = strtolower($current_date->format('D'));

            // Check if the current weekday is one of the selected weekdays
            if (in_array($weekday, $week_days)) {
                // Get from_time and to_time for this specific day
                $from_time = $this->request->getPost("from_time[$weekday]"); // 'from_time' for this day
                $to_time = $this->request->getPost("to_time[$weekday]");     // 'to_time' for this day

                // Prepare session data for insertion
                $data = [
                    'session_no'      => $session_no,
                    'session_title'   => $session_title,
                    'student_id'      => $student_id,
                    'course_id'       => $course_id,
                    'subject_id'      => $subject_id,
                    'teacher_id'      => $teacher_id,
                    'scheduled_date'  => $current_date->format('Y-m-d'), // Insert this date for the session
                    'from_time'       => $from_time,
                    'to_time'         => $to_time,
                    'teacher_status'  => 0, // default to pending
                    'students_status' => 0, // default to pending
                    'created_at'      => $created_at,
                    'created_by'      => $created_by,
                ];

                // Insert the session into the sessions table (assuming a model is defined)
                $response = $this->sessions_model->add($data);
                if ($response) {
                    $session_no++;
                }
                // Increment session count
                $session_count++;

                // Stop if we have reached the max number of sessions
                if ($session_count >= $max_sessions) {
                    break;
                }
            }
        }

        // Redirect or return a response
        return redirect()->to($this->request->getServer('HTTP_REFERER'));
    }

    public function get_enrolled_courses()
    {

        $student_id = $this->request->getPost('student_id');

        $course_ids = $this->enrol_model->get([
            'student_id' => $student_id,
        ], ['course_id'])->getResultArray();

        if (empty($course_ids)) {
            echo '<option value="">No Course available</option>';
            return;
        }

        $course_ids = array_column($course_ids, 'course_id');
        $courses = $this->course_model->get(['id' => $course_ids])->getResultArray();

        // log_message('error','$courses: '.print_r($courses,true));

        $options = '<option value="">Select Courses</option>';
        foreach ($courses as $course) {
            $options .= '<option value="' . $course['id'] . '">' . $course['title'] . '</option>';
        }

        echo $options;
    }

    public function finance()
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
                'users.university_id' => (int)$this->request->getGet('university_id')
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
        $this->data['page_title'] = 'Finance';
        $this->data['page_name'] = 'Students/finance';

        return view('App/index', $this->data);
    }

    public function finance_add($id)
    {
        if ($this->request->getMethod() === 'get') {
            $this->data['student_id'] = $id;
            return view('App/Students/finance_add', $this->data);
        } else if ($this->request->getMethod() === 'post') {
            // echo "<pre>"; print_r($this->request->getPost()); exit;
            $data = [
                'student_id'      => $id,
                'tuitionFees'   => $this->request->getPost('tuition_fees'),
                'examFees'      => $this->request->getPost('exam_fees'),
                'miscFees'       => $this->request->getPost('miscellaneous_fees'),
                'scholarship_details'      => $this->request->getPost('scholarship_details'),
                'payment_status'      => $this->request->getPost('payment_status'),
                'created_at'      => date('Y-m-d H:i:s'),
                'created_by'      => get_user_id(),
            ];

            // Insert the session into the sessions table (assuming a model is defined)
            $response = $this->finance_model->add($data);
            if ($response) {
                session()->setFlashdata('message_success', "Finance details added successfully!");
            } else {
                session()->setFlashdata('message_danger', "Something went wrong! Try Again");
            }
            return redirect()->to($this->request->getServer('HTTP_REFERER'));
        }
    }

    public function finance_edit($id)
    {
        if ($this->request->getMethod() === 'get') {
            $this->data['student_id'] = $id;
            $this->data['edit_data'] = $this->finance_model->get(['id' => $id])->getRowArray();
            return view('App/Students/finance_edit', $this->data);
        } else if ($this->request->getMethod() === 'post') {
            $data = [
                'tuitionFees'   => $this->request->getPost('tuition_fees'),
                'examFees'      => $this->request->getPost('exam_fees'),
                'miscFees'       => $this->request->getPost('miscellaneous_fees'),
                'scholarship_details'      => $this->request->getPost('scholarship_details'),
                'payment_status'      => $this->request->getPost('payment_status'),
                'created_at'      => date('Y-m-d H:i:s'),
                'created_by'      => get_user_id(),
            ];

            // Insert the session into the sessions table (assuming a model is defined)
            $response = $this->finance_model->edit($data, ['id' => $id]);
            if ($response) {
                session()->setFlashdata('message_success', "Finance details updated successfully!");
            } else {
                session()->setFlashdata('message_danger', "Something went wrong! Try Again");
            }
            return redirect()->to($this->request->getServer('HTTP_REFERER'));
        }
    }

    public function referred_students($id)
    {
        $where = [
            'users.role_id' => 4,
            'students.referred_by' => $id
        ];


        if (!empty($this->request->getGet('from_date')) && !empty($this->request->getGet('to_date'))) {
            $where += [
                'users.created_at >=' => $this->request->getGet('from_date') . ' 00:00:00',
                'users.created_at <=' => $this->request->getGet('to_date') . ' 23:59:59'
            ];
        }
        if ($this->request->getGet('university_id') != null) {
            $where += [
                'users.university_id' => (int)$this->request->getGet('university_id')
            ];
        }

        if ($this->request->getGet('admission_status') != null) {
            $where += [
                'students.admission_status' => (int)$this->request->getGet('admission_status')
            ];
        }

        $this->data['students'] = $this->users_model->get_join(
            [
                ['students', 'students.student_id = users.id'], // Join students table
                ['users as clients', 'students.referred_by = clients.id', 'left'], // Left join with clients
            ],
            $where,
            [
                'users.*',
                'students.student_id',
                'students.address',
                'students.consultant_id',
                'students.admission_status',
                'IF(students.referred_by = 0 OR clients.id IS NULL, "Not Referred", clients.name) as referred_by_client' // Handle "Not Referred"
            ]
        )->getResultArray();

        // $this->data['students'] = $this->users_model->get($where)->getResultArray();
        $university = $this->university_model->get()->getResultArray();
        $this->data['universities'] = array_column($this->university_model->get()->getResultArray(), 'title', 'id');
        $this->data['page_title'] = 'Referred Students';
        $this->data['page_name'] = 'Students/referred_students';

        return view('App/index', $this->data);
    }

    public function document_add($id)
    {
        if ($this->request->getMethod() == 'post') {
            // echo "<pre>"; print_r($this->request->getFiles());exit;
            $label = $this->request->getPost('label');

            $data = [
                'label' => $label,
                'student_id' => $id,
                'created_by' => get_user_id(),
                'created_at' => date('Y-m-d H:i:s')
            ];

            $image = $this->upload_file('students_file', 'file');
            if ($image && valid_file($image['file'])) {
                $data['file'] = $image['file'];
            }
            $user_id = $this->student_document_model->add($data);

            if ($user_id) {

                session()->setFlashdata('message_success', "Student Document Added Successfully!");
            } else {
                session()->setFlashdata('message_danger', "Something went wrong! Try Again.");
            }

            return redirect()->to(base_url('app/students/edit/' . $id . '?active=5'));
        } else {
            $this->data['id'] = $id;
            return view('App/Student_document/add', $this->data);
        }
    }

    public function document_edit($id)
    {
        if ($this->request->getMethod() == 'post') {

            // echo "<pre>"; print_r($this->request->getFiles());exit;
            $label = $this->request->getPost('label');
            $student_id = $this->request->getPost('student_id');

            $data = [
                'label' => $label,
                'updated_by' => get_user_id(),
                'updated_at' => date('Y-m-d H:i:s')
            ];

            $image = $this->upload_file('students_file', 'file');
            if ($image && valid_file($image['file'])) {
                $data['file'] = $image['file'];
            }
            $user_id = $this->student_document_model->edit($data, ['student_document_id' => $id]);

            if ($user_id) {

                session()->setFlashdata('message_success', "Student Document Updated Successfully!");
            } else {
                session()->setFlashdata('message_danger', "Something went wrong ! Try Again.");
            }

            return redirect()->to(base_url('app/students/edit/' . $student_id . '?active=5'));
        } else {
            $student_id = $this->request->getVar('student_id');
            $this->data['student_id'] = $student_id;
            $this->data['edit_data'] = $this->student_document_model->get(['student_document_id' => $id])->getRowArray();
            return view('App/Student_document/edit', $this->data);
        }
    }

    public function document_delete($id)
    {
        $student_id = $this->request->getVar('student_id');
        if ($id > 0) {

            if ($this->student_document_model->remove(['student_document_id' => $id])) {
                session()->setFlashdata('message_success', "Document Deleted Successfully!");
            } else {
                session()->setFlashdata('message_danger', "Something went wrong! Try Again");
            }
        } else {
            session()->setFlashdata('message_danger', "Something went wrong! Try Again");
        }
        return redirect()->to(base_url('app/students/edit/' . $student_id . '?active=5'));
    }

    public function university_enrolment()
    {
        $where = [
            // 'users.role_id' => 4
        ];

        if ($this->request->getGet('admission_status') != null) {
            $where += [
                'students.admission_status' => (int)$this->request->getGet('admission_status')
            ];
        }


        if ($this->request->getGet('client_id') != null) {
            $where += [
                'students.referred_by' => (int)$this->request->getGet('client_id')
            ];
        }

        if ($this->request->getGet('university_id') != null) {
            $where += [
                'users.university_id' => $this->request->getGet('university_id')
            ];
        }

        if ($this->request->getGet('course_id') != null) {
            $where += [
                'students.course_id' => $this->request->getGet('course_id')
            ];
        }

        if ($this->request->getGet('consultant_id') != null) {
            $where += [
                'students.consultant_id' => $this->request->getGet('consultant_id')
            ];
        }

        if ($this->request->getGet('source') != null) {
            $where += [
                'students.source' => $this->request->getGet('source')
            ];
        }

        if (is_consultant()) {
            $where['students.consultant_id'] = get_user_id();
            // log_message('debug', 'User ID: ' . get_user_id() . ' | Consultant ID in where clause: ' . $students);
        }

        $students = $this->users_model->get_join(
            [
                ['students', 'students.student_id = users.id']
            ],
            ['users.role_id' => 4],
            ['students.admission_status']
        )->getResultArray();

        $this->data['students'] = $this->users_model->get_join(
            [
                ['students', 'students.student_id = users.id'],
                ['users as clients', 'students.referred_by = clients.id', 'left'],
                ['university', 'university.id = users.university_id'],
                ['course', 'course.id = students.course_id'],
                ['users as consultants', 'students.pipeline_user = consultants.id'],
                ['sessions', 'sessions.session_id = students.session_id'],
            ],
            $where,
            [
                'users.*',
                'students.id as student_id',
                'students.address',
                'students.consultant_id',
                'students.source',
                'students.admission_status',
                'students.pipeline_user',
                'university.title as university_name',
                'course.title as course_name',
                'consultants.name as consultant_name',
                'sessions.session_title as session',
                'IF(students.referred_by = 0 OR clients.id IS NULL, "Not Referred", clients.name) as referred_by_client'
            ]
        )->getResultArray();

        $this->data['pending_count'] = count(array_filter($this->data['students'], function ($student) {
            return $student['admission_status'] == 0;
        }));

        $this->data['progress_count'] = count(array_filter($this->data['students'], function ($student) {
            return $student['admission_status'] == 1;
        }));

        $this->data['enrolled_count'] = count(array_filter($this->data['students'], function ($student) {
            return $student['admission_status'] == 2;
        }));

        $this->data['passout_count'] = count(array_filter($this->data['students'], function ($student) {
            return $student['admission_status'] == 3;
        }));

        $this->data['dropout_count'] = count(array_filter($this->data['students'], function ($student) {
            return $student['admission_status'] == 4;
        }));

        $this->data['cancelled_count'] = count(array_filter($this->data['students'], function ($student) {
            return $student['admission_status'] == 5;
        }));



        $this->data['courses'] = $this->course_model->get()->getResultArray();
        $this->data['universities'] = $this->university_model->get()->getResultArray();
        $consultants = $this->users_model->get(['role_id' => 6], ['id', 'name'])->getResultArray();
        $this->data['consultants'] = $consultants;
        $this->data['consultant_names'] = array_column($consultants, 'name', 'id');
        //  echo"<pre>";print_r($this->data);die();
        $this->data['page_title'] = 'University Enrolment';
        $this->data['page_name'] = 'Students/enrolment';
        return view('App/index', $this->data);
    }

    public function fetchStates()
    {
        $json = $this->request->getJSON(true);

        $country = $json['country'] ?? null;
        if (!$country) {
            return $this->response->setJSON(['error' => true, 'message' => 'Country not provided']);
        }

        $client = \Config\Services::curlrequest();
        $response = $client->post('https://countriesnow.space/api/v0.1/countries/states', [
            'headers' => ['Content-Type' => 'application/json'],
            'body' => json_encode(['country' => $country])
        ]);

        return $this->response->setHeader('Content-Type', 'application/json')
            ->setBody($response->getBody());
    }
}
