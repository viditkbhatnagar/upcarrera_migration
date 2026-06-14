<?php
namespace App\Controllers\App;
use App\Models\GroupCourse_model;
use App\Models\Course_model;
use App\Models\University_model;

class Group_course extends AppBaseController
{
    private $groupCourse_model;
    private $course_model;
    private $university_model;

    public function __construct()
    {
        parent::__construct();
        $this->groupCourse_model = new GroupCourse_model();
        $this->course_model = new Course_model();
        $this->university_model = new University_model();
    }

    public function index()
    {
        $filter_where = [];

        if (!empty($this->request->getGet('from_date')) && !empty($this->request->getGet('to_date'))) {
            $filter_where = [
                'group_courses.created_at >=' => $this->request->getGet('from_date') . ' 00:00:00',
                'group_courses.created_at <=' => $this->request->getGet('to_date') . ' 23:59:59'
            ];
        }


        $this->data['list_items'] = $this->groupCourse_model->getGroupsWithCourses($filter_where);
        $this->data['page_title'] = 'Group Courses';
        $this->data['page_name'] = 'Group_course/index';
        return view('App/index', $this->data);
    }

    public function ajax_add()
    {
        $this->data['courses'] = $this->course_model->get()->getResultArray();
        $this->data['universities'] = $this->university_model->get()->getResultArray();
        echo view('App/Group_course/ajax_add', $this->data);
    }

    public function add()
    {
        if ($this->request->getMethod() === 'post') {
            $courseIds = $this->request->getPost('course_ids');

            if (empty($courseIds)) {
                session()->setFlashdata('message_danger', "Please select at least one course!");
                return redirect()->to(base_url('app/group_course/index'));
            }

            $data = [
                'group_name' => $this->request->getPost('group_name'),
                'description' => $this->request->getPost('description'),
                'course_ids' => json_encode($courseIds),
                'created_by' => get_user_id(),
                'created_at' => date('Y-m-d H:i:s'),
            ];

            $groupId = $this->groupCourse_model->add($data);

            if ($groupId) {
                session()->setFlashdata('message_success', "Group Course Added Successfully!");
            } else {
                session()->setFlashdata('message_danger', "Something went wrong! Try Again");
            }
        }
        return redirect()->to(base_url('app/group_course/index'));
    }

    public function ajax_edit($id)
    {
        $this->data['courses'] = $this->course_model->get()->getResultArray();
        $this->data['universities'] = $this->university_model->get()->getResultArray();
        $this->data['edit_data'] = $this->groupCourse_model->get(['id' => $id])->getRowArray();

        if ($this->data['edit_data'] && !empty($this->data['edit_data']['course_ids'])) {
            $this->data['edit_data']['selected_courses'] = json_decode($this->data['edit_data']['course_ids'], true);
        }

        echo view('App/Group_course/ajax_edit', $this->data);
    }

    public function edit($id)
    {
        if ($this->request->getMethod() === 'post') {
            $courseIds = $this->request->getPost('course_ids');

            if (empty($courseIds)) {
                session()->setFlashdata('message_danger', "Please select at least one course!");
                return redirect()->to(base_url('app/group_course/index'));
            }

            $data = [
                'group_name' => $this->request->getPost('group_name'),
                'description' => $this->request->getPost('description'),
                'course_ids' => json_encode($courseIds),
                'updated_by' => get_user_id(),
                'updated_at' => date('Y-m-d H:i:s'),
            ];

            $response = $this->groupCourse_model->edit($data, ['id' => $id]);

            if ($response) {
                session()->setFlashdata('message_success', "Group Course Updated Successfully!");
            } else {
                session()->setFlashdata('message_danger', "Something went wrong! Try Again");
            }
        }
        return redirect()->to(base_url('app/group_course/index'));
    }

    public function ajax_view($id)
    {
        $this->data['view_data'] = $this->groupCourse_model->getGroupsWithCourses(['id' => $id]);
        $this->data['view_data'] = !empty($this->data['view_data']) ? $this->data['view_data'][0] : null;
        echo view('App/Group_course/ajax_view', $this->data);
    }

    public function delete($id)
    {
        if ($id > 0) {
            if ($this->groupCourse_model->remove(['id' => $id])) {
                session()->setFlashdata('message_success', "Group Course Deleted Successfully!");
            } else {
                session()->setFlashdata('message_danger', "Something went wrong! Try Again");
            }
        } else {
            session()->setFlashdata('message_danger', "Invalid group course ID!");
        }
        return redirect()->to(base_url('app/group_course/index'));
    }


    public function fetch_courses_by_university()
    {
        $university_id = $this->request->getPost('university_id');
        $selected_course_ids = $this->request->getPost('selected_course_ids');

        if (empty($university_id)) {
            $courses = $this->course_model->get()->getResultArray();
        } else {
            $courses = $this->course_model->get(['university_id' => $university_id])->getResultArray();
        }

        $options = '';
        foreach ($courses as $course) {
            $selected = '';
            if (!empty($selected_course_ids) && in_array($course['id'], $selected_course_ids)) {
                $selected = ' selected';
            }
            $options .= '<option value="' . $course['id'] . '"' . $selected . '>' . $course['title'] . '</option>';
        }

        echo $options;
    }
}