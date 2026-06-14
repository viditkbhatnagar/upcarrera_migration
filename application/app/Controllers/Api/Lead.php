<?php
//File: app/Controllers/Api/Team.php

namespace App\Controllers\Api;

use App\Controllers\Api\Api;
use App\Models\Leads_model;
use App\Models\Lead_status_model;
use App\Models\Lead_source_model;
use App\Models\Lead_activity_model;
use App\Models\Country_model;
use App\Models\Users_model;
use App\Models\Course_model;

class Lead extends Api
{
    private $users_model;
    public function __construct()
    {
        $this->leads_model = new Leads_model();
        $this->lead_status_model = new Lead_status_model();
        $this->lead_source_model = new Lead_source_model();
        $this->lead_activity_model = new Lead_activity_model();
        $this->country_model = new Country_model();
        $this->users_model = new Users_model();
        $this->course_model = new Course_model();
    }

    public function index()
    {
        $logger = service('logger');
        $this->is_valid_request(['GET']);

        $country = $this->country_model->get(NULL, ['id', 'title'])->getResultArray();
        $country_name = array_column($country, 'title', 'id');

        $lead_status = $this->lead_status_model->get(NULL, ['id', 'title'])->getResultArray();
        $lead_status_name = array_column($lead_status, 'title', 'id');

        $lead_source = $this->lead_source_model->get(NULL, ['id', 'title'])->getResultArray();
        $lead_source_name = array_column($lead_source, 'title', 'id');

        $courses = $this->course_model->get(NULL, ['id', 'title'])->getResultArray();
        // array_unshift($courses, ["id" => "0", "title" => "all"]);
        $courses_name = array_column($lead_status, 'title', 'id');

        $education_manager = $this->users_model->get(['role_id' => 2], ['id', 'name'])->getResultArray();
        $education_manager_name = array_column($education_manager, 'name', 'id');
        // array_unshift($education_manager, ["id" => "0", "name" => "all"]);


        $filter_where = [];
        $limit = NULL;

        if ($this->role_id == 2) {
            $filter_where['education_manager_id'] = $this->user_id;
        }

        if ($this->role_id == 1) {
            if ($this->request->getGet('member_id') > 1) {
                $filter_where['education_manager_id'] = $this->request->getGet('member_id');
            }
        }

        if ($this->request->getGet('from_date') != NULL) {
            $filter_where['DATE(created_at) >='] = date('Y-m-d', strtotime($this->request->getGet('from_date')));
        }
        // else{
        //     $limit =50;  
        // }

        if ($this->request->getGet('to_date') != NULL) {
            $filter_where['DATE(created_at) <='] = date('Y-m-d', strtotime($this->request->getGet('to_date')));
        }
        // else{
        //     $limit =50;  
        // }

        if ($this->request->getGet('status_id') != NULL) {
            $filter_where['lead_status_id'] = $this->request->getGet('status_id');
        }

        if ($this->request->getGet('source_id') != NULL) {
            $filter_where['lead_source_id'] = $this->request->getGet('source_id');
        }

        if ($this->request->getGet('country_id') != NULL) {
            $filter_where['country_id'] = $this->request->getGet('country_id');
        }

        if ($this->request->getGet('course_id') > 0) {
            $filter_where['course_id'] = $this->request->getGet('course_id');
        }

        if ($this->request->getGet('education_manager_id') != NULL) {
            $filter_where['education_manager_id'] = $this->request->getGet('education_manager_id');
        }

        $filter_where['is_converted'] = 0;
        $lead_array = $this->leads_model->get($filter_where, null, ['id', 'desc'], $limit)->getResultArray();
        // echo '<pre>';
        // print_r(db_connect()->getLastQuery());die();
        // $logger->error('Database Error: ' . db_connect()->getLastQuery() . ' | productive User Apps: ' . print_r($lead_array, true));



        $leads = [];
        foreach ($lead_array as $lead) {


            $items = [];
            $items['id'] = $lead['id'];
            $items['title'] = $lead['title'];
            $items['gender'] = $lead['gender'];
            $items['age'] = $lead['age'];
            $items['code'] = $lead['code'];
            $items['phone'] = $lead['phone'];
            $items['syllabus'] = $lead['syllabus'];
            $items['class'] = $lead['class'];
            if ($lead['whatsapp'] == null) {
                $items['whatsapp'] = $lead['code'] . $lead['phone'];
            } else {
                $items['whatsapp'] = $lead['whatsapp_code'] . $lead['whatsapp'];
            }
            $items['email'] = $lead['email'];
            $items['qualification'] = $lead['qualification'];
            $items['country_id'] = $lead['country_id'];
            // $items['country'] = $country_name[$lead['country_id']] !=NULL ? $country_name[$lead['country_id']] : '';
            $items['country'] = '';
            // $items['university_id'] = $lead['university_id'];
            // $items['university'] = $university_name[$lead['university_id']] !=NULL ? $university_name[$lead['university_id']] : '';
            $items['university'] = '';
            $items['interest_status'] = $lead['interest_status'];
            $items['lead_status_id'] = $lead['lead_status_id'];
            $items['lead_status'] = ($lead['lead_status_id'] != NULL && $lead['lead_status_id'] != 0) ? $lead_status_name[$lead['lead_status_id']] : '';
            // $items['lead_status'] = '';
            $items['remarks'] = $lead['remarks'];
            $items['followup_date'] = $lead['followup_date'];
            $items['lead_source_id'] = $lead['lead_source_id'];
            // $items['lead_source'] = $lead_source_name[$lead['lead_source_id']] !=NULL ? $lead_source_name[$lead['lead_source_id']] : '';
            $items['lead_source'] = '';
            $items['address'] = $lead['address'];
            $items['education_manager_id'] = $lead['education_manager_id'];
            $items['education_manager'] = isset($education_manager_name[$lead['education_manager_id']]) ? $education_manager_name[$lead['education_manager_id']] : '';
            // $items['education_manager'] = '';
            $items['place'] = $lead['place'];
            $items['created_at'] = date('d-m-Y h:i A', strtotime($lead['created_at']));
            $items['updated_at'] = date('d-m-Y h:i A', strtotime($lead['updated_at']));
            $leads[] = $items;
        }

        $this->response_data = [
            'status' => true,
            'message' => 'Success',
            'data' => [
                    'leads' => $leads,
                    'country' => $country,
                    'lead_status' => $lead_status,
                    'lead_source' => $lead_source,
                    'courses' => $courses,
                    'education_manager' => $education_manager,
                ]
        ];
        return $this->set_response();
    }

    public function add()
    {
        $this->is_valid_request(['POST']);

        $code = $this->request->getPost('code');
        $phone = $this->request->getPost('phone');
        $email = $this->request->getPost('email');

        $check_phone_dublication = $this->leads_model->get(['code' => $code, 'phone' => $phone])->getNumRows();
        $check_email_dublication = $this->leads_model->get(['email' => $email])->getNumRows();
        if (!empty($phone)) {
            if ($check_phone_dublication == 0) {
                $data = [
                    'title' => $this->request->getPost('title'),
                    'gender' => $this->request->getPost('gender') ? 'male' : 'female',
                    'syllabus' => $this->request->getPost('syllabus'),
                    'class' => $this->request->getPost('class'),
                    // 'age' => $this->request->getPost('age'), 
                    'code' => $this->request->getPost('code'),
                    'phone' => $this->request->getPost('phone'),
                    'whatsapp' => $this->request->getPost('whatsapp'),
                    'email' => $this->request->getPost('email'),
                    'qualification' => $this->request->getPost('qualification'),
                    'country_id' => $this->request->getPost('country_id'),
                    'interest_status' => $this->request->getPost('interest_status'),
                    'lead_status_id' => $this->request->getPost('lead_status_id'),
                    'course_id' => $this->request->getPost('course_id'),
                    'subject_id' => $this->request->getPost('subject_id'),
                    'is_converted' => 0,
                    'remarks' => $this->request->getPost('remarks'),
                    // 'followup_date' => date('Y-m-d', strtotime($this->request->getPost('next_followup_date'))),
                    'lead_source_id' => $this->request->getPost('lead_source_id'),
                    'address' => $this->request->getPost('address'),
                    'education_manager_id' => $this->request->getPost('education_manager_id'),
                    // 'place' => $this->request->getPost('place'), 
                    'created_by' => $this->user_id,
                    'updated_by' => $this->user_id,
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s'),
                ];
                $next_followup_date = $this->request->getPost('next_followup_date');
                if ($next_followup_date != '') {
                    $data['followup_date'] = date('Y-m-d', strtotime($next_followup_date));
                }
                $Leads_id = $this->leads_model->add($data);

                $activity_data = [
                    'lead_status_id' => $this->request->getPost('lead_status_id'),
                    'lead_id' => $Leads_id,
                    'remarks' => $this->request->getPost('remarks'),
                    // 'followup_date' => date('Y-m-d', strtotime($this->request->getPost('next_followup_date'))),
                    'created_by' => $this->user_id,
                    'created_at' => date('Y-m-d H:i:s'),
                ];
                // $next_followup_date = $this->request->getPost('next_followup_date');
                if ($next_followup_date != '') {
                    $activity_data['followup_date'] = date('Y-m-d', strtotime($next_followup_date));
                }

                $lead_activity_id = $this->lead_activity_model->add($activity_data);
            }


            if ($Leads_id > 0) {
                $this->response_data = [
                    'status' => true,
                    'message' => 'Success',
                    'data' => [
                        'lead_id' => $Leads_id
                    ]
                ];
            } else {
                $this->response_data = [
                    'status' => false,
                    'message' => 'Something Went Wrong',
                    'data' => [
                    ]
                ];
            }

        } else {
            $this->response_data = [
                'status' => false,
                'message' => 'Please Enter a valid number',
                'data' => [
                ]
            ];
        }
        return $this->set_response();
    }

    public function update()
    {
        $this->is_valid_request(['POST']);
        $id = $this->request->getPost('lead_id');
        $status_edit = $this->request->getPost('status_edit');
        // log_message('error','lead update - '.print_r($_POST,true));
        if ($status_edit == 1) {

            $data = [
                'lead_status_id' => $this->request->getPost('lead_status_id'),
                'lead_id' => $this->request->getPost('lead_id'),
                'remarks' => $this->request->getPost('remarks'),
                // 'followup_date' => date('Y-m-d', strtotime($this->request->getPost('next_followup_date'))),
                'created_by' => $this->user_id,
                'updated_by' => $this->user_id,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ];
            $next_followup_date = $this->request->getPost('next_followup_date');
            if ($next_followup_date != '') {
                $data['followup_date'] = date('Y-m-d', strtotime($next_followup_date));
            }

            // log_message('error','lead update - '.print_r($_POST,true));

            $lead_activity_id = $this->lead_activity_model->add($data);
            // $lead_id = $this->request->getPost('lead_id');

            $lead_data = [
                'lead_status_id' => $this->request->getPost('lead_status_id'),
                'remarks' => $this->request->getPost('remarks'),
                // 'followup_date' => date('Y-m-d', strtotime($this->request->getPost('next_followup_date'))),
                'updated_by' => $this->user_id,
                'updated_at' => date('Y-m-d H:i:s'),
            ];
            if ($next_followup_date != '') {
                $lead_data['followup_date'] = date('Y-m-d', strtotime($next_followup_date));
            }
            $response = $this->leads_model->edit($lead_data, ['id' => $id]);

        } else {
            $data = [
                'title' => $this->request->getPost('title'),
                'gender' => $this->request->getPost('gender') ? 'male' : 'female',
                'syllabus' => $this->request->getPost('syllabus'),
                'class' => $this->request->getPost('class'),
                // 'age' => $this->request->getPost('age'), 
                'code' => $this->request->getPost('code'),
                'phone' => $this->request->getPost('phone'),
                'whatsapp' => $this->request->getPost('whatsapp'),
                'email' => $this->request->getPost('email'),
                'qualification' => $this->request->getPost('qualification'),
                'country_id' => $this->request->getPost('country_id'),
                'course_id' => $this->request->getPost('course_id'),
                'subject_id' => $this->request->getPost('subject_id'),
                'interest_status' => $this->request->getPost('interest_status'),
                'lead_status_id' => $this->request->getPost('lead_status_id'),
                'remarks' => $this->request->getPost('remarks'),
                // 'followup_date' => ($this->request->getPost('next_followup_date') != '') ? date('Y-m-d', strtotime($this->request->getPost('next_followup_date'))) : '',
                'lead_source_id' => $this->request->getPost('lead_source_id'),
                'address' => $this->request->getPost('address'),
                'education_manager_id' => $this->request->getPost('education_manager_id'),
                // 'place' => $this->request->getPost('place'), 
                'updated_by' => $this->user_id,
                'updated_at' => date('Y-m-d H:i:s'),
            ];
            $next_followup_date = $this->request->getPost('next_followup_date');
            if ($next_followup_date != '') {
                $data['followup_date'] = date('Y-m-d', strtotime($next_followup_date));
            }
            $response = $this->leads_model->edit($data, ['id' => $id]);
        }

        if ($response) {
            $this->response_data = [
                'status' => true,
                'message' => 'Success',
                'data' => [
                ]
            ];
        } else {
            $this->response_data = [
                'status' => false,
                'message' => 'Something Went Wrong',
                'data' => [
                ]
            ];
        }

        return $this->set_response();
    }

    public function convert_lead_to_student()
    {
        $this->is_valid_request(['POST']);
        $name = $this->request->getPost('name');
        $lead_id = $this->request->getPost('lead_id');
        $code = $this->request->getPost('code');
        $phone = $this->request->getPost('phone');
        $email = $this->request->getPost('email');
        $course_id = $this->request->getPost('course_id');
        $subjects = json_decode($this->request->getPost('subjects'), true);
        // $teacher_id = $this->request->getPost('teacher_id');
        $sessions = $this->request->getPost('sessions');
        $check_phone_duplication = $this->users_model->get(['code' => $code, 'phone' => $phone])->getNumRows();
        $check_email_duplication = $this->users_model->get(['email' => $email])->getNumRows();
        if ($check_phone_duplication > 0) {
            $this->response_data = [
                'status' => false,
                'message' => 'Phone Number Already Exist!',
                'data' => [
                ]
            ];
        }
        if ($check_email_duplication > 0) {
            $this->response_data = [
                'status' => false,
                'message' => 'Email Already Exist!',
                'data' => [
                ]
            ];
        }

        $response = $this->leads_model->convert_lead_to_student($lead_id, $name, $code, $phone, $email, $course_id, $subjects, $this->user_id);


        if ($response) {
            $this->response_data = [
                'status' => true,
                'message' => 'Success',
                'data' => [
                ]
            ];
        } else {
            $this->response_data = [
                'status' => false,
                'message' => 'Something Went Wrong',
                'data' => [
                ]
            ];
        }
        return $this->set_response();
    }

    public function delete()
    {
        $this->is_valid_request(['GET']);
        $id = $this->request->getGet('lead_id');
        if ($id > 0) {
            if ($this->leads_model->remove(['id' => $id])) {
                $this->response_data = [
                    'status' => true,
                    'message' => 'Success',
                    'data' => [
                    ]
                ];
            } else {
                $this->response_data = [
                    'status' => false,
                    'message' => 'Something Went Wrong',
                    'data' => [
                    ]
                ];
            }
        } else {
            $this->response_data = [
                'status' => false,
                'message' => 'Something Went Wrong',
                'data' => [
                ]
            ];
        }
        return $this->set_response();
    }

    public function history()
    {
        $this->is_valid_request(['GET']);
        $id = $this->request->getGet('lead_id');

        $lead_data = $this->lead_activity_model->get_join(
            [
                ['lead_status', 'lead_status.id = lead_activity.lead_status_id'],
            ],
            ['lead_activity.lead_id' => $id],
            [
                'lead_activity.*',
                'lead_status.title as lead_status'
            ]

        )->getResultArray();

        $user_name = $this->users_model->get_array_column([], 'id', 'name');

        foreach ($lead_data as $key => $data) {
            $lead_data[$key]['updated_by'] = $user_name[$this->user_id];
            $lead_data[$key]['updated_at'] = date('d-m-Y h:i A', strtotime($data['updated_at']));
        }

        $this->response_data = [
            'status' => true,
            'message' => 'Success',
            'data' => [
                'history' => $lead_data
            ]
        ];
        return $this->set_response();
    }

    public function followups()
    {
        $this->is_valid_request(['GET']);
        $search = $this->request->getGet('search');

        $logger = service('logger');
        $country = $this->country_model->get(NULL, ['id', 'title'])->getResultArray();
        $country_name = array_column($country, 'title', 'id');

        $lead_status = $this->lead_status_model->get(NULL, ['id', 'title'])->getResultArray();
        $lead_status_name = array_column($lead_status, 'title', 'id');

        $lead_source = $this->lead_source_model->get(NULL, ['id', 'title'])->getResultArray();
        $lead_source_name = array_column($lead_source, 'title', 'id');

        $course = $this->course_model->get(NULL, ['id', 'title'])->getResultArray();
        array_unshift($course, ["id" => "0", "title" => "all"]);
        $course_name = array_column($course, 'title', 'id');

        $education_manager = $this->users_model->get(['role_id' => 2], ['id', 'name'])->getResultArray();
        array_unshift($education_manager, ["id" => "0", "name" => "all"]);
        $education_manager_name = array_column($education_manager, 'name', 'id');

        $filter_where = [];
        $limit = NULL;

        if ($this->role_id == 2) {
            $filter_where['education_manager_id'] = $this->user_id;
        }

        if ($this->role_id == 1 && $this->request->getGet('member_id') > 1) {
            $filter_where['education_manager_id'] = $this->request->getGet('member_id');
        }

        if ($this->request->getGet('member_id') != $this->user_id) {
            $filter_where['education_manager_id'] = $this->request->getGet('member_id');
        }


        if ($this->request->getGet('from_date') != NULL) {
            $filter_where['DATE(created_at) >='] = date('Y-m-d', strtotime($this->request->getGet('from_date')));
        } else {
            $limit = 50;
        }

        if ($this->request->getGet('to_date') != NULL) {
            $filter_where['DATE(created_at) <='] = date('Y-m-d', strtotime($this->request->getGet('to_date')));
        } else {
            $limit = 50;
        }

        $filter_where['lead_status_id'] = 3;


        if ($this->request->getGet('source_id') != NULL) {
            $filter_where['lead_source_id'] = $this->request->getGet('source_id');
        }

        if ($this->request->getGet('country_id') != NULL) {
            $filter_where['country_id'] = $this->request->getGet('country_id');
        }

        if ($this->request->getGet('course_id') != NULL) {
            $filter_where['course_id'] = $this->request->getGet('course_id');
        }

        if ($this->request->getGet('education_manager_id') != NULL) {
            $filter_where['education_manager_id'] = $this->request->getGet('education_manager_id');
        }
        $filter_where['is_converted'] = 0;
        $current_where = $filter_where;
        // $current_where['date(followup_date)'] = date('Y-m-d');
        // $current_lead_array = $this->leads_model->get($current_where,null,['id','desc'],$limit)->getResultArray();
        $current_lead_array = $this->leads_model->get($current_where, null, ['id', 'desc'])->getResultArray();
        // $logger->error('Database Error: ' . ' | Current: ' . db_connect()->getLastQuery());

        $current_leads = [];
        foreach ($current_lead_array as $current_lead) {
            $current_items = [];
            $current_items['id'] = $current_lead['id'];
            $current_items['title'] = $current_lead['title'];
            $current_items['gender'] = $current_lead['gender'];
            $current_items['age'] = $current_lead['age'];
            $current_items['code'] = $current_lead['code'];
            $current_items['phone'] = $current_lead['phone'];
            $current_items['whatsapp'] = $current_lead['whatsapp'];
            $current_items['email'] = $current_lead['email'];
            $current_items['qualification'] = $current_lead['qualification'];
            $current_items['country_id'] = $current_lead['country_id'];
            // $current_items['country'] = $country_name[$current_lead['country_id']] !=NULL ? $country_name[$current_lead['country_id']] : '';
            $current_items['country'] = '';
            // $current_items['university'] = $university_name[$current_lead['university_id']] !=NULL ? $university_name[$current_lead['university_id']] : '';
            $current_items['interest_status'] = $current_lead['interest_status'];
            $current_items['lead_status_id'] = $current_lead['lead_status_id'];
            // $current_items['lead_status'] = $lead_status_name[$current_lead['lead_status_id']] !=NULL ? $lead_status_name[$current_lead['lead_status_id']] : '';
            $current_items['lead_status'] = '';
            $current_items['remarks'] = $current_lead['remarks'];
            $current_items['followup_date'] = $current_lead['followup_date'];
            $current_items['lead_source_id'] = $current_lead['lead_source_id'];
            // $current_items['lead_source'] = $lead_source_name[$current_lead['lead_source_id']] !=NULL ? $lead_source_name[$current_lead['lead_source_id']] : '';
            $current_items['lead_source'] = '';
            $current_items['address'] = $current_lead['address'];
            $current_items['education_manager_id'] = $current_lead['education_manager_id'];
            $current_items['education_manager'] = $education_manager_name[$current_lead['education_manager_id']] != NULL ? $education_manager_name[$current_lead['education_manager_id']] : '';
            // $current_items['education_manager'] = '';
            $current_items['place'] = $current_lead['place'];
            $current_items['created_at'] = $current_lead['created_at'];
            $current_items['updated_at'] = $current_lead['updated_at'];
            $current_leads[] = $current_items;
        }


        $upcoming_where = $filter_where;
        $upcoming_where['date(followup_date) > '] = date('Y-m-d');
        $upcoming_lead_array = $this->leads_model->get($upcoming_where, null, ['id', 'desc'])->getResultArray();
        // $logger->error('Database Error: ' . ' | Upcoming: ' . db_connect()->getLastQuery() );

        $upcoming_leads = [];
        foreach ($upcoming_lead_array as $up_coming_lead) {
            $upcoming_items = [];
            $upcoming_items['id'] = $up_coming_lead['id'];
            $upcoming_items['title'] = $up_coming_lead['title'];
            $upcoming_items['gender'] = $up_coming_lead['gender'];
            $upcoming_items['age'] = $up_coming_lead['age'];
            $upcoming_items['code'] = $up_coming_lead['code'];
            $upcoming_items['phone'] = $up_coming_lead['phone'];
            $upcoming_items['whatsapp'] = $up_coming_lead['whatsapp'];
            $upcoming_items['email'] = $up_coming_lead['email'];
            $upcoming_items['qualification'] = $up_coming_lead['qualification'];
            $upcoming_items['country_id'] = $up_coming_lead['country_id'];
            // $upcoming_items['country'] = $country_name[$up_coming_lead['country_id']] !=NULL ? $country_name[$up_coming_lead['country_id']] : '';
            $upcoming_items['country'] = '';
            // $upcoming_items['university'] = $university_name[$up_coming_lead['university_id']] !=NULL ? $university_name[$up_coming_lead['university_id']] : '';
            $upcoming_items['interest_status'] = $up_coming_lead['interest_status'];
            $upcoming_items['lead_status_id'] = $up_coming_lead['lead_status_id'];
            // $upcoming_items['lead_status'] = $lead_status_name[$up_coming_lead['lead_status_id']] !=NULL ? $lead_status_name[$up_coming_lead['lead_status_id']] : '';
            $upcoming_items['lead_status'] = '';
            $upcoming_items['remarks'] = $up_coming_lead['remarks'];
            $upcoming_items['followup_date'] = $up_coming_lead['followup_date'];
            $upcoming_items['lead_source_id'] = $up_coming_lead['lead_source_id'];
            // $upcoming_items['lead_source'] = $lead_source_name[$up_coming_lead['lead_source_id']] !=NULL ? $lead_source_name[$up_coming_lead['lead_source_id']] : '';
            $upcoming_items['lead_source'] = '';
            $upcoming_items['address'] = $up_coming_lead['address'];
            $upcoming_items['education_manager_id'] = $up_coming_lead['education_manager_id'];
            $upcoming_items['education_manager'] = $education_manager_name[$up_coming_lead['education_manager_id']] != NULL ? $education_manager_name[$up_coming_lead['education_manager_id']] : '';
            // $upcoming_items['education_manager'] = '';
            $upcoming_items['place'] = $up_coming_lead['place'];
            $upcoming_items['created_at'] = $up_coming_lead['created_at'];
            $upcoming_items['updated_at'] = $up_coming_lead['updated_at'];
            $upcoming_leads[] = $upcoming_items;
        }

        $this->response_data = [
            'status' => true,
            'message' => 'Success',
            'data' => [
                'current' => $current_leads,
                'upcoming' => $upcoming_leads,
                'education_manager' => $education_manager,
                'country' => $country,
                'lead_status' => $lead_status,
                'lead_source' => $lead_source,
                'courses' => $course,
            ]
        ];
        return $this->set_response();
    }

    public function lead_form()
    {
        $this->is_valid_request(['GET']);

        $this->response_data = [
            'status' => true,
            'message' => 'Success',
            'data' => [
                'courses' => $this->course_model->get(NULL, ['id', 'title'])->getResultArray(),
                'country' => $this->country_model->get(NULL, ['id', 'title'])->getResultArray(),
                'education_manager' => $this->users_model->get(['role_id' => 2], ['id', 'name'])->getResultArray(),
                'lead_status' => $this->lead_status_model->get(NULL, ['id', 'title'])->getResultArray(),
                'lead_source' => $this->lead_source_model->get(NULL, ['id', 'title'])->getResultArray(),
            ]
        ];
        return $this->set_response();
    }

    public function syllabus()
    {
        $this->response_data = [
            'status' => true,
            'message' => 'Success',
            'data' => [
                [
                    'id' => 'state',
                    'title' => 'State'
                ],
                [
                    'id' => 'cbse',
                    'title' => 'CBSE'
                ],
                [
                    'id' => 'icse',
                    'title' => 'ICSE'
                ],
                [
                    'id' => 'igcse',
                    'title' => 'IGCSE'
                ]
            ]
        ];
        return $this->set_response();
    }


    public function classes()
    {
        $this->response_data = [
            'status' => true,
            'message' => 'Success',
            'data' => [
                ['id' => 'early_learning', 'title' => 'Early Learning'],
                ['id' => 'kg1', 'title' => 'KG1'],
                ['id' => 'kg2', 'title' => 'KG2'],
                ['id' => '1', 'title' => '1'],
                ['id' => '2', 'title' => '2'],
                ['id' => '3', 'title' => '3'],
                ['id' => '4', 'title' => '4'],
                ['id' => '5', 'title' => '5'],
                ['id' => '6', 'title' => '6'],
                ['id' => '7', 'title' => '7'],
                ['id' => '8', 'title' => '8'],
                ['id' => '9', 'title' => '9'],
                ['id' => '10', 'title' => '10'],
                ['id' => '+1', 'title' => '+1'],
                ['id' => '+2', 'title' => '+2']
            ]
        ];
        return $this->set_response();
    }


}
