<?php

namespace App\Controllers\App;

use App\Models\Users_model;
use App\Models\University_model;
use App\Models\Course_model;
use App\Models\Application_model;
use App\Models\Students_model;
use App\Models\Qualification_model;
use App\Models\Student_fee_model;
use App\Models\Sessions_model;
use App\Models\Lead_source_model;
use App\Models\Country_model;
use App\Models\States_model;
use App\Models\Student_document_model;

use DateTime;

class Application extends AppBaseController
{
    private $users_model;
    private $university_model;
    private $application_model;
    private $students_model;
    private $qualification_model;
    private $course_model;
    private $student_fee_model;
    private $sessions_model;
    private $lead_source_model;
    private $country_model;
    private $states_model;
    private $student_document_model;
    public function __construct()
    {
        parent::__construct();
        $this->users_model = new Users_model();
        $this->university_model = new University_model();
        $this->application_model = new Application_model();
        $this->students_model = new Students_model();
        $this->qualification_model = new Qualification_model();
        $this->course_model = new Course_model();
        $this->student_fee_model = new Student_fee_model();
        $this->sessions_model = new Sessions_model();
        $this->lead_source_model = new Lead_source_model();
        $this->country_model = new Country_model();
        $this->states_model = new States_model();
        $this->student_document_model = new Student_document_model();
    }

    public function index()
    {
        $where = ['applications.is_converted' => 0];


        // if (!empty($this->request->getGet('from_date')) && !empty($this->request->getGet('to_date'))) {
        //     $where += [
        //         'users.created_at >=' => $this->request->getGet('from_date') . ' 00:00:00',
        //         'users.created_at <=' => $this->request->getGet('to_date') . ' 23:59:59'
        //     ];
        // }

        if (!empty($this->request->getGet('from_date'))) {
            $where['applications.created_at >='] = $this->request->getGet('from_date');
        }

        if (!empty($this->request->getGet('to_date'))) {
            $where['applications.created_at <='] = $this->request->getGet('to_date');
        }

        if (!empty($this->request->getGet('adm_pipeline'))) {
            $where['applications.adm_pipeline <='] = $this->request->getGet('adm_pipeline');
        }


        if (!empty($this->request->getGet('pipe_user'))) {
            $where['applications.created_by <='] = $this->request->getGet('pipe_user');
        }

        if (is_consultant() || is_client()) {
            $where['applications.created_by'] = get_user_id();
        }

        if (is_admin()) {
            $where['applications.is_archived'] = 0;
        }

        $this->data['list_items'] = $this->application_model->get_join(
            [
                ['university', 'university.id = applications.university_id'],
                ['course', 'course.id = applications.course_id'],
                ['specialisations', 'specialisations.id = applications.specialisation_id'],
                ['users', 'users.id = applications.created_by'],
            ],
            $where,
            [
                'applications.*',
                'university.title as university_name',
                'course.title as course_name',
                'specialisations.title as specialisation_name',
                'users.name as consultant'
            ]
        )->getResultArray();



        $this->data['consultants'] = $this->users_model->get(['role_id' => 6], ['id', 'name'])->getResultArray();
        $this->data['universities'] = $this->university_model->get()->getResultArray();
        $this->data['courses'] = $this->course_model->get()->getResultArray();
        $this->data['page_title'] = 'Application';
        $this->data['page_name'] = 'Application/index';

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

        $this->data['page_title'] = 'Add Application';
        $this->data['page_name'] = 'Application/add';

        return view('App/index', $this->data);
    }

    public function add_old()
    {
        if ($this->request->getMethod() === 'post') {
            echo "<pre>";
            print_r($this->request->getPost());
            exit;
            $check_phone_duplication = $this->users_model->get(['code' => $this->request->getPost('code'), 'phone' => $this->request->getPost('phone')])->getNumRows();
            $check_email_duplication = $this->users_model->get(['email' => $this->request->getPost('email')])->getNumRows();
            // echo $check_phone_duplication;
            // echo $check_email_duplication;
            // exit;

            if ($check_phone_duplication == 0 && $check_email_duplication == 0) {
                // echo "<pre>"; print_r($this->request->getPost()); exit;
                $data = [
                    'name' => $this->request->getPost('name'),
                    'university_id' => $this->request->getPost('university'),
                    'course_id' => $this->request->getPost('course'),
                    'specialisation_id' => $this->request->getPost('specialisation_id'),
                    'email' => $this->request->getPost('email'),
                    'enrollment_date' => $this->request->getPost('enrollment_date'),
                    'code' => $this->request->getPost('code'),
                    'phone' => $this->request->getPost('phone'),
                    'amount' => $this->request->getPost('amount'),
                    'paid_date' => $this->request->getPost('paid_date'),
                    'payment_mode' => $this->request->getPost('payment_mode'),
                    'payment_to' => $this->request->getPost('payment_to'),
                    'is_converted' => 0,
                    'created_at' => date('Y-m-d H:i:s'),
                    'created_by' => get_user_id(),
                ];

                if ($this->request->getFile('fee_receipt')) {
                    $fee_receipt = $this->upload_file('fee_receipt', 'fee_receipt');
                    if ($fee_receipt && valid_file($fee_receipt['file'])) {
                        $data['fee_receipt'] = $fee_receipt['file'];
                    }
                }


                $response = $this->application_model->add($data);

                if ($response) {

                    $consultant_name = $this->users_model->get(['id' => get_user_id()])->getRow()->name ?? '';
                    $university_name = $this->university_model->get(['id' => $this->request->getPost('university')])->getRow()->title ?? '';
                    $course_name = $this->course_model->get(['id' => $this->request->getPost('course')])->getRow()->title ?? '';

                    $mail_data = [
                        'consultant_name' => $consultant_name,
                        'student_name' => $this->request->getPost('name'),
                        'email' => $this->request->getPost('email'),
                        'phone' => $this->request->getPost('phone'),
                        'university' => $university_name,
                        'course' => $course_name,
                        'manager_name' => 'Mr. Aneer',
                        'send_to' => 'aneer@upcarrera.com'
                    ];

                    $name = $this->request->getPost('name');

                    $subject1 = "New Student Application Added - " . $name . " - by " . $consultant_name;
                    $body1 = view('App/Email_template/new_application', $mail_data);
                    $send_to1 = 'Support@upcarrera.com';
                    send_email($send_to1, $name, $subject1, $body1);

                    $subject2 = "New Application Submitted by {$mail_data['consultant_name']} - {$mail_data['student_name']}";
                    $body2 = view('App/Email_template/new_application_for_admin', ['mail_data' => $mail_data]);
                    $send_to2 = 'aneer@upcarrera.com';
                    send_email($send_to2, $name, $subject2, $body2);

                    session()->setFlashdata('message_success', "Application Added Successfully!");
                } else {
                    session()->setFlashdata('message_danger', "Something went wrong! Try Again");
                }
            } else {
                session()->setFlashdata('message_danger', "Phone or Email Already Exists");
            }

            return redirect()->to(base_url('app/application/index'));
        }
    }

    public function add()
    {
        // log_message('error', 'Submit type: ' . $this->request->getPost('submit_type'));
        // log_message('error', 'POST data: ' . print_r($this->request->getPost(), true));

        if ($this->request->getMethod() === 'post') {
            $submitType = $this->request->getPost('submit_type');
            if ($submitType == 'archive') {
                $save_type = 1;
            } else {
                $save_type = 0;
            }

            $check_phone_duplication = 0;
            $check_email_duplication = 0;

            // $phone_without_code = $this->request->getPost('phone');
            // if (!empty($phone_without_code)) {
            //     $check_phone_duplication = $this->users_model->get(['code' => $this->request->getPost('code'), 'phone' => $this->request->getPost('phone')])->getNumRows();
            //     $check_email_duplication = $this->users_model->get(['email' => $this->request->getPost('email')])->getNumRows();
            // }


            // if ($check_phone_duplication == 0 && $check_email_duplication == 0) {
            // echo "<pre>"; print_r($this->request->getPost()); exit;
            $data = [
                'name' => ucwords(strtolower($this->request->getPost('name'))),
                'email' => $this->request->getPost('email'),
                'code' => $this->request->getPost('code'),
                'phone' => $this->request->getPost('phone'),
                'enrollment_date' => $this->request->getPost('enrollment_date'),
                'dob' => $this->request->getPost('DOB'),
                'gender' => $this->request->getPost('gender'),
                'nationality' => $this->request->getPost('nationality'),
                'second_code' => $this->request->getPost('second_code'),
                'second_phone' => $this->request->getPost('second_phone'),
                'whatsapp_no' => $this->request->getPost('whatsapp_no'),
                'country_id' => $this->request->getPost('country_id'),
                'state' => $this->request->getPost('state'),
                'district' => $this->request->getPost('district'),
                'address' => $this->request->getPost('address'),
                'status' => $this->request->getPost('status'),
                'is_converted' => 0,
                'is_archived' => $save_type,
                'created_at' => date('Y-m-d H:i:s'),
                'created_by' => get_user_id(),
            ];


            $croppedImage = $this->request->getPost('cropped_image');
            $image = null;

            if (!empty($croppedImage)) {
                $image = $this->upload_base64_image('students', $croppedImage);
            }

            if ($image && valid_file($image['file'])) {
                $data['cropped_image'] = $image['file'];
            }


            $app_id = $this->application_model->add($data);

            if ($app_id) {
                // Add Qualifications
                $qualifications = ['10th', '12th', 'Degree'];
                $all_qualifications_added = true;

                foreach ($qualifications as $qualification) {
                    $qual_data = [
                        'application_id' => $app_id,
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

                // Add Labels/Documents if qualifications were added successfully
                if ($all_qualifications_added) {
                    $labels = ['Signature', 'Aadhar Card', 'Photo'];
                    $all_labels_added = true;

                    foreach ($labels as $label) {
                        $doc_data = [
                            'label' => $label,
                            'application_id' => $app_id,
                            'file' => null,
                            'created_by' => get_user_id(),
                            'created_at' => date('Y-m-d H:i:s')
                        ];

                        $doc_result = $this->student_document_model->add($doc_data);

                        if (!$doc_result) {
                            $all_labels_added = false;
                            break;
                        }
                    }

                    if ($all_labels_added) {

                        $consultant_name = $this->users_model->get(['id' => get_user_id()])->getRow()->name ?? '';
                        $university_name = $this->university_model->get(['id' => $this->request->getPost('university')])->getRow()->title ?? '';
                        $course_name = $this->course_model->get(['id' => $this->request->getPost('course')])->getRow()->title ?? '';

                        $mail_data = [
                            'consultant_name' => $consultant_name,
                            'student_name' => $this->request->getPost('name'),
                            'email' => $this->request->getPost('email'),
                            'phone' => $this->request->getPost('phone'),
                            'university' => $university_name,
                            'course' => $course_name,
                            'manager_name' => 'Mr. Aneer',
                            'send_to' => 'aneer@upcarrera.com'
                        ];

                        $name = $this->request->getPost('name');

                        $subject1 = "New Student Application Added - " . $name . " - by " . $consultant_name;
                        $body1 = view('App/Email_template/new_application', $mail_data);
                        $send_to1 = 'Support@upcarrera.com';
                        // send_email($send_to1, $name, $subject1, $body1);

                        $subject2 = "New Application Submitted by {$mail_data['consultant_name']} - {$mail_data['student_name']}";
                        $body2 = view('App/Email_template/new_application_for_admin', ['mail_data' => $mail_data]);
                        $send_to2 = 'aneer@upcarrera.com';
                        // send_email($send_to2, $name, $subject2, $body2);
                        session()->setFlashdata('message_success', "Application Added Successfully!");
                    } else {
                        session()->setFlashdata('message_danger', "Something went wrong while adding documents! Try Again.");
                    }
                } else {
                    session()->setFlashdata('message_danger', "Something went wrong while adding qualifications! Try Again.");
                }
                if ($save_type == 'archive') {
                    return redirect()->to(base_url('app/application/index'));
                } else {
                    return redirect()->to(base_url('app/application/edit/' . $app_id . '?active=2'));
                }
            } else {
                session()->setFlashdata('message_danger', "Something went wrong! Try Again.");
            }
            // } else {
            //     session()->setFlashdata('message_danger', "Phone or Email Already Exists");
            // }

            return redirect()->to(base_url('app/application/index'));
        }
    }

    public function edit($id)
    {

        if ($this->request->getMethod() === 'post') {
            if ($this->request->getPost('submit_type') == 'archive') {
                $save_type = 1;
            } else {
                $save_type = 0;
            }
            $data = [
                'name' => ucwords(strtolower($this->request->getPost('name'))),
                'email' => $this->request->getPost('email'),
                'code' => $this->request->getPost('code'),
                'phone' => $this->request->getPost('phone'),
                'enrollment_date' => $this->request->getPost('enrollment_date'),
                'dob' => $this->request->getPost('DOB'),
                'gender' => $this->request->getPost('gender'),
                'nationality' => $this->request->getPost('nationality'),
                'second_code' => $this->request->getPost('second_code'),
                'second_phone' => $this->request->getPost('second_phone'),
                'whatsapp_no' => $this->request->getPost('whatsapp_no'),
                'country_id' => $this->request->getPost('country_id'),
                'state' => $this->request->getPost('state'),
                'district' => $this->request->getPost('district'),
                'address' => $this->request->getPost('address'),
                'status' => $this->request->getPost('status'),
                'is_archived' => $save_type,
                'updated_by' => get_user_id(),
                'updated_at' => date('Y-m-d H:i:s')
            ];

            if ($this->request->getFile('fee_receipt')) {
                $fee_receipt = $this->upload_file('fee_receipt', 'fee_receipt');
                if ($fee_receipt && valid_file($fee_receipt['file'])) {
                    $data['fee_receipt'] = $fee_receipt['file'];
                }
            }

            $result = $this->application_model->edit($data, ['application_id' => $id]);

            if ($result) {
                session()->setFlashdata('message_success', "Application Updated Successfully!");
            } else {
                session()->setFlashdata('message_danger', "Something went wrong while updating application details! Try Again");
            }

            // return redirect()->to(base_url('app/application/index'));
            // return redirect()->to(base_url('app/application/edit/' . $id . '?active=2'));
            log_message('info', print_r($this->request->getPost('submit_type')));
            if ($this->request->getPost('submit_type') == 'archive') {
                return redirect()->to(base_url('app/application/index'));
            } else {
                return redirect()->to(base_url('app/application/edit/' . $id . '?active=2'));
            }


        } else {
            $this->data['country_code'] = get_country_code();
            $this->data['universities'] = $this->university_model->get()->getResultArray();
            $this->data['edit_data'] = $this->application_model->get(['application_id' => $id])->getRowArray();

            $this->data['edit_data'] = $this->application_model->get_join(
                [
                    ['university', 'university.id = applications.university_id'],
                    ['course', 'course.id = applications.course_id']
                ],
                ['applications.application_id' => $id],
                [
                    'applications.*',
                    'university.title as university_name',
                    'course.title as course_name',
                    'course.level as course_level',
                ]
            )->getRowArray();

            $this->data['payments'] = [];
            // echo "<pre>"; print_r($this->data['edit_data']); exit;
            $this->data['qualification'] = $this->qualification_model->get(['application_id' => $id])->getResultArray();
            // $this->data['payments'] = $this->student_fee_model->get(['student_id' => $id])->getResultArray();

            // $this->data['students'] = $this->users_model->get(['role_id' => 4], ['id', 'name'])->getResultArray();
            $this->data['universities'] = array_column($this->university_model->get()->getResultArray(), 'title', 'id');
            $this->data['country_code'] = get_country_code();
            $this->data['consultants'] = array_column($this->users_model->get(['role_id' => 6], ['id', 'name'])->getResultArray(), 'name', 'id');
            $this->data['clients'] = array_column($this->users_model->get(['role_id' => 8], ['id', 'name'])->getResultArray(), 'name', 'id');
            $this->data['countries'] = $this->country_model->get([], ['country_id', 'country'])->getResultArray();
            // $this->data['sequance'] = "UPC00" . $this->data['edit_data']['student_id'];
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

            $this->data['documents'] = $this->student_document_model->get(['application_id' => $id])->getResultArray();
            // echo"<pre>";
            // print_r($this->data['user_id']);
            // die();
            $this->data['page_title'] = 'Update Application';
            $this->data['page_name'] = 'Application/add';

            return view('App/index', $this->data);
        }
    }

    public function edit_course_fee($app_id)
    {
        // echo "<pre>";
        // print_r($this->request->getPost());
        // exit;

        $data = [
            'amount' => $this->request->getPost('amount'),
            'paid_date' => $this->request->getPost('paid_date'),
            'payment_mode' => $this->request->getPost('payment_mode'),
            'payment_to' => $this->request->getPost('payment_to'),
            'updated_at' => date('Y-m-d H:i:s'),
            'updated_by' => get_user_id(),
        ];

        if ($this->request->getFile('fee_receipt')) {
            $fee_receipt = $this->upload_file('fee_receipt', 'fee_receipt');
            if ($fee_receipt && valid_file($fee_receipt['file'])) {
                $data['fee_receipt'] = $fee_receipt['file'];
            }
        }


        $response = $this->application_model->edit($data, ['application_id' => $app_id]);

        if ($response) {
            session()->setFlashdata('message_success', "Application Course Fee Updated Successfully!");
        } else {
            session()->setFlashdata('message_danger', "Something went wrong! Try Again");
        }

        if ($save_type = 'archive') {
            return redirect()->to(base_url('app/application/index'));
        } else {
            return redirect()->to(base_url('app/application/edit/' . $app_id . '?active=2'));
        }
        return redirect()->to(base_url('app/application/edit/' . $app_id . '?active=5'));
    }

    public function academic($app_id)
    {

        if ($this->request->getMethod() === 'post') {

            // echo "<pre>";
            // print_r($this->request->getPost());
            // exit;

            $data = [
                'university_id' => $this->request->getPost('university_id'),
                'course_id' => $this->request->getPost('course_id'),
                'specialisation_id' => $this->request->getPost('specialisation_id'),
                'session_id' => $this->request->getPost('session_id'),
                'adm_pipeline' => $this->request->getPost('adm_pipeline'),
                'pipeline_user' => $this->request->getPost('pipeline_user'),
                'source' => $this->request->getPost('source'),
                'admission_status' => 0,
                // 'admission_status' => $this->request->getPost('admission_status'),
                'custom_application_id' => $this->request->getPost('custom_application_id'),
                'abc_id' => $this->request->getPost('abc_id'),
                'enrollment_id' => $this->request->getPost('enrollment_id'),
                'updated_at' => date('Y-m-d H:i:s'),
                'updated_by' => get_user_id(),
            ];




            $res = $this->application_model->edit($data, ['application_id' => $app_id]);

            if ($res) {
                session()->setFlashdata('message_success', "Application UPDATED Successfully!");
                return redirect()->to(base_url('app/application/edit/' . $app_id . '?active=3'));
            } else {
                session()->setFlashdata('message_danger', "Something went wrong! Try Again");
                return redirect()->to(base_url('app/application/index'));
            }
        }
    }

    public function edit_qualification($id)
    {
        if ($this->request->getMethod() === 'post') {
            $qualifications = $this->request->getPost('qualification');
            $boards = $this->request->getPost('board');
            $percentages = $this->request->getPost('percentage');
            $files = $this->request->getFiles();
            $update_successful = true;

            //  echo "<pre>";
            // print_r($qualifications);
            // exit;
            $this->data['qualification'] = $this->qualification_model->get(['application_id' => $id])->getResultArray();


            foreach ($qualifications as $key => $qualification) {
                $data = [
                    'board' => $boards[$key],
                    'percentage' => $percentages[$key],
                    'updated_at' => date('Y-m-d H:i:s'),
                    'updated_by' => get_user_id(),
                ];

                // Handle certificate upload
                if (isset($files['certificate'][$key]) && $files['certificate'][$key]->isValid()) {
                    $uploadedCertificate = $this->custom_upload_file('certificates', $files['certificate'][$key]);

                    if ($uploadedCertificate && isset($uploadedCertificate['file'])) {
                        $data['certificate'] = $uploadedCertificate['file'];
                    }
                }

                // Handle marksheet upload
                if (isset($files['marksheet'][$key]) && $files['marksheet'][$key]->isValid()) {
                    $uploadedMarksheet = $this->custom_upload_file('marksheets', $files['marksheet'][$key]);

                    if ($uploadedMarksheet && isset($uploadedMarksheet['file'])) {
                        $data['marksheet'] = $uploadedMarksheet['file'];
                    }
                }

                // Upload certificate
                // if (isset($files['certificate'][$key]) && $files['certificate'][$key]->isValid()) {
                //     $uploadedCertificate = $this->custom_upload_file('certificates', $files['certificate'][$key]);
                //     if ($uploadedCertificate && isset($uploadedCertificate['file'])) {
                //         $data['certificate'] = $uploadedCertificate['file'];
                //     }
                // }

                // // Upload marksheet
                // if (isset($files['marksheet'][$key]) && $files['marksheet'][$key]->isValid()) {
                //     $uploadedMarksheet = $this->custom_upload_file('marksheets', $files['marksheet'][$key]);
                //     if ($uploadedMarksheet && isset($uploadedMarksheet['file'])) {
                //         $data['marksheet'] = $uploadedMarksheet['file'];
                //     }
                // }

                // // Upload extra_file only for non-undergraduate
                // if (!$isUndergraduate && isset($files['extra_file'][$key]) && $files['extra_file'][$key]->isValid()) {
                //     $uploadedExtra = $this->custom_upload_file('extra_docs', $files['extra_file'][$key]);
                //     if ($uploadedExtra && isset($uploadedExtra['file'])) {
                //         $data['extra_file'] = $uploadedExtra['file'];
                //     }
                // }

                // Update the qualification record
                $update_result = $this->qualification_model->edit($data, [
                    'application_id' => $id,
                    'qualification' => $qualification,
                ]);

                if (!$update_result) {
                    $update_successful = false;
                    break;
                }
            }

            // Set flash messages
            if ($update_successful) {
                session()->setFlashdata('message_success', "Student Qualification Updated Successfully!");
            } else {
                session()->setFlashdata('message_danger', "Something went wrong while updating qualification details! Try Again.");
            }

            return redirect()->to(base_url('app/application/edit/' . $id . '?active=4'));
        }
    }


    public function delete($id)
    {
        if ($id > 0) {
            if ($this->application_model->remove(['application_id' => $id])) {
                session()->setFlashdata('message_success', "Application Deleted Successfully!");
            } else {
                session()->setFlashdata('message_danger', "Something went wrong! Try Again");
            }
        } else {
            session()->setFlashdata('message_danger', "Something went wrong! Try Again");
        }
        return redirect()->to(base_url('app/application/index'));
    }

    public function view($id)
    {
        $this->data['country_code'] = get_country_code();
        $this->data['universities'] = $this->university_model->get()->getResultArray();
        $this->data['edit_data'] = $this->application_model->get(['application_id' => $id])->getRowArray();

        $this->data['view_data'] = $this->application_model->get_join(
            [
                ['university', 'university.id = applications.university_id'],
                ['course', 'course.id = applications.course_id'],
                ['specialisations', 'specialisations.id = applications.specialisation_id'],
                ['sessions', 'sessions.session_id = applications.session_id'],
            ],
            ['applications.application_id' => $id],
            [
                'applications.*',
                'university.title as university_name',
                'course.title as course_name',
                'sessions.session_title',
                'specialisations.title as specialisation_name'
            ]
        )->getRowArray();

        $this->data['payments'] = [];
        // echo "<pre>"; print_r($this->data['view_data']); exit;
        $this->data['qualification'] = $this->qualification_model->get(['application_id' => $id])->getResultArray();
        // $this->data['payments'] = $this->student_fee_model->get(['student_id' => $id])->getResultArray();

        // $this->data['students'] = $this->users_model->get(['role_id' => 4], ['id', 'name'])->getResultArray();
        $this->data['universities'] = array_column($this->university_model->get()->getResultArray(), 'title', 'id');
        $this->data['country_code'] = get_country_code();
        $this->data['consultants'] = array_column($this->users_model->get(['role_id' => 6], ['id', 'name'])->getResultArray(), 'name', 'id');
        $this->data['clients'] = array_column($this->users_model->get(['role_id' => 8], ['id', 'name'])->getResultArray(), 'name', 'id');
        $this->data['countries'] = $this->country_model->get([], ['country_id', 'country'])->getResultArray();
        // $this->data['sequance'] = "UPC00" . $this->data['view_data']['student_id'];
        $this->data['sessions'] = $this->sessions_model->get()->getResultArray();

        $courses = $this->course_model->get()->getResultArray();
        $this->data['courses'] = array_column($courses, 'title', 'id');

        if (!empty($this->data['view_data']['course_id'])) {
            $this->data['course_details'] = $this->course_model->get_join(
                [
                    ['specialisations', 'specialisations.course_id = course.id']
                ],
                ['course.id' => $this->data['view_data']['course_id']],
                ['specialisations.fee_structure', 'course.title', 'specialisations.total_amount']
            )->getRowArray();

            $this->data['specialisations'] = $this->course_model->get_join(
                [
                    ['specialisations', 'specialisations.course_id = course.id']
                ],
                ['course.id' => $this->data['view_data']['course_id']],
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

        $this->data['documents'] = $this->student_document_model->get(['application_id' => $id])->getResultArray();

        // echo "<pre>"; print_r($this->data); exit;

        $this->data['page_title'] = 'View Student';
        $this->data['page_name'] = 'Application/ajax_view';
        return view('App/index', $this->data);
    }

    public function convert($id)
    {
        $application = $this->application_model->get(['application_id' => $id])->getRowArray();
        // $check_phone_duplication = $this->users_model->get(['code' => $application['code'], 'phone' => $application['phone']])->getNumRows();
        // $check_email_duplication = $this->users_model->get(['email' => $application['email']])->getNumRows();

        // if ($check_phone_duplication == 0 && $check_email_duplication == 0) {
        $data = [
            'name' => $application['name'],
            'email' => $application['email'],
            'code' => $application['code'],
            'phone' => $application['phone'],
            'university_id' => $application['university_id'],
            'gender' => $application['gender'],
            'country_id' => $application['country_id'],
            'profile_picture' => $application['cropped_image'],
            'dob' => $application['dob'],
            'role_id' => 4,
            'status' => 1,
            'password' => password_hash($application['phone'], PASSWORD_DEFAULT),
            'created_at' => date('Y-m-d H:i:s'),
            'created_by' => get_user_id(),
        ];

        $user_id = $this->users_model->add($data);
        if ($user_id) {

            $fee_data = [
                'installment_details' => 'Registration Fee',
                'amount' => $application['amount'],
                'paid_date' => $application['paid_date'],
                'payment_mode' => $application['payment_mode'],
                'payment_to' => $application['payment_to'],
                'status' => 'Paid',
                'student_id' => $user_id,
                'created_at' => $application['created_at'],
                'created_by' => $application['created_by'],
            ];

            $fee_result = $this->student_fee_model->add($fee_data);

            $created_by = $this->users_model->get(['id' => $application['created_by']], ['role_id'])->getRowArray()['role_id'];
            // echo $created_by; exit;

            $student_data = [
                'student_id' => $user_id,
                'age' => date_diff(date_create($application['dob']), date_create('today'))->y,
                'enrollment_id' => $application['enrollment_id'],
                'application_id' => $application['custom_application_id'],
                'abc_id' => $application['abc_id'],
                'dob' => $application['dob'],
                'nationality' => $application['nationality'],
                'second_code' => $application['second_code'],
                'second_phone' => $application['second_phone'],
                'whatsapp_no' => $application['whatsapp_no'],
                'state' => $application['state'],
                'district' => $application['district'],
                'address' => $application['address'],
                'session_id' => $application['session_id'],
                'pipeline_user' => $application['pipeline_user'],
                'source' => $application['source'],
                'admission_status' => $application['admission_status'],
                'consultant_id' => $application['created_by'],
                'specialisation_id' => $application['specialisation_id'],
                'course_id' => $application['course_id'],
                'enrollment_date' => $application['enrollment_date'],
                'referred_by' => $application['created_by'],
                'adm_pipeline' => 'consultant',
                'created_by' => get_user_id(),
                'created_at' => date('Y-m-d H:i:s')
            ];

            if ($created_by == '6') {
                $student_data['consultant_id'] = $application['created_by'];
                $student_data['adm_pipeline'] = 'consultant';
                $student_data['pipeline_user'] = $application['created_by'];
            } else if ($created_by == '8') {
                $student_data['adm_pipeline'] = 'client';
                $student_data['pipeline_user'] = $application['created_by'];
            }

            // echo "<pre>"; print_r($student_data); exit;

            $student_result = $this->students_model->add($student_data);

            $qualification_data = ['student_id' => $user_id, 'updated_at' => date('Y-m-d H:i:s'), 'updated_by' => get_user_id()];
            $this->qualification_model->edit($qualification_data, ['application_id' => $application['application_id']]);

            $document_data = ['student_id' => $user_id, 'updated_at' => date('Y-m-d H:i:s'), 'updated_by' => get_user_id()];
            $this->student_document_model->edit($document_data, ['application_id' => $application['application_id']]);

            $state_data = [
                'is_converted' => 1,
                'converted_by' => get_user_id(),
                'converted_at' => date('Y-m-d H:i:s')
            ];

            $state_update = $this->application_model->edit($state_data, ['application_id' => $id]);


            if ($student_result && $fee_result) {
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
                    // return redirect()->to(base_url('app/students/edit/' . $user_id .'?active=1'));
                    return redirect()->to(base_url('app/application/index'));
                } else {
                    session()->setFlashdata('message_danger', "Something went wrong while adding qualifications! Try Again.");
                }
            } else {
                session()->setFlashdata('message_danger', "Something went wrong! Try Again.");
            }
        } else {
            session()->setFlashdata('message_danger', "Something went wrong! Try Again");
        }
        // } else {
        //     session()->setFlashdata('message_danger', "Phone or Email Already Exists");
        // }

        return redirect()->to(base_url('app/application/index'));
    }

    public function test_mail()
    {
        $email = "ctansaf@gmail.com";
        $name = "John Doe";
        $subject = "Test Email Subject";
        $body = view('App/Email_template/common_template', $this->data);

        send_email($email, $name, $subject, $body);
    }


    public function get_pipe_user()
    {
        $type = $this->request->getPost('type');

        if ($type == 'consultant') {
            $users = $this->users_model->get(['role_id' => 6], ['id', 'name'])->getResultArray();
        } elseif ($type == 'client') {
            $users = $this->users_model->get(['role_id' => 8], ['id', 'name'])->getResultArray();
        } else {
            $users = [];
        }

        echo json_encode($users);
    }

    public function fetchStates()
    {
        $country = $this->request->getPost('country');
        $states = $this->states_model->get(['country' => $country])->getResultArray();
        if (!empty($states)) {
            return $this->response->setJSON([
                'error' => false,
                'states' => $states
            ]);
        } else {
            return $this->response->setJSON([
                'error' => true,
                'message' => 'No states found for the selected country.'
            ]);
        }
    }

    public function document_edit($id)
    {
        if ($this->request->getMethod() == 'post') {

            // echo "<pre>"; print_r($this->request->getFiles());exit;
            $label = $this->request->getPost('label');
            $application_id = $this->request->getPost('application_id');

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

            return redirect()->to(base_url('app/application/edit/' . $application_id . '?active=5'));
        } else {
            $application_id = $this->request->getVar('application_id');
            $this->data['application_id'] = $application_id;
            $this->data['edit_data'] = $this->student_document_model->get(['student_document_id' => $id])->getRowArray();
            return view('App/Application/document_edit', $this->data);
        }
    }
}