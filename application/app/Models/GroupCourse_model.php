<?php
namespace App\Models;

use CodeIgniter\Model;

class GroupCourse_model extends Base_model
{
    protected $table = 'group_courses';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'group_name',
        'description',
        'course_ids',
        'created_by',
        'updated_by'
    ];

    protected $validationRules = [
        'group_name' => 'required|min_length[3]|max_length[255]',
        'course_ids' => 'required'
    ];

    protected $validationMessages = [
        'group_name' => [
            'required' => 'Group name is required',
            'min_length' => 'Group name must be at least 3 characters long',
            'max_length' => 'Group name cannot exceed 255 characters'
        ],
        'course_ids' => [
            'required' => 'At least one course must be selected'
        ]
    ];

    public function getGroupsWithCourses($where = null)
    {
        $groups = $this->get($where)->getResultArray();

        if (!empty($groups)) {
            $courseModel = new Course_model();

            foreach ($groups as &$group) {
                if (!empty($group['course_ids'])) {
                    $courseIds = json_decode($group['course_ids'], true);
                    if (is_array($courseIds) && !empty($courseIds)) {
                        // Fetch courses with university information using common function
                        $joins = [
                            ['university', 'course.university_id = university.id', 'left']
                        ];
                        $where = [
                            'course.id' => $courseIds
                        ];
                        $select = 'course.id, course.title, course.university_id, university.title as university_title';
                        
                        $courses = $courseModel->get_join($joins, $where, $select)->getResultArray();
                        $group['courses'] = $courses;
                    } else {
                        $group['courses'] = [];
                    }
                } else {
                    $group['courses'] = [];
                }
            }
        }

        return $groups;
    }

    public function getGroupCourseCount($groupId)
    {
        $group = $this->get(['id' => $groupId])->getRowArray();

        if ($group && !empty($group['course_ids'])) {
            $courseIds = json_decode($group['course_ids'], true);
            return is_array($courseIds) ? count($courseIds) : 0;
        }

        return 0;
    }
}