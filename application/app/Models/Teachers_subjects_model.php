<?php namespace App\Models;

use CodeIgniter\Model;

class Teachers_subjects_model extends Base_model
{
    protected $table         = 'teachers_subjects';      // Database table name
    protected $primaryKey    = 'id';         // Primary key of the table
    protected $returnType    = 'App\Entities\Teachers_subjects';  // Entity class name
    protected $useTimestamps = true;         // Auto handle timestamps
    protected $allowedFields = ['title'];  // Fields that can be manipulated

    // Optional: Define validation rules
    protected $validationRules    = [
        'title' => 'required|min_length[2]',
  
    ];

    public function get_teacher_enrolments($teacher_id) {
        $query = $this->db->table('teachers_subjects')
                ->select('course.title as course_name, subjects.title as subject_name, teachers_subjects.id')
                ->join('course', 'teachers_subjects.course_id = course.id')
                ->join('subjects', 'teachers_subjects.subject_id = subjects.id')
                ->where('teachers_subjects.user_id', $teacher_id)
                ->where('teachers_subjects.deleted_at IS NULL')
                ->where('subjects.deleted_at IS NULL')
                ->where('course.deleted_at IS NULL')
                ->get();
    
        return $query->getResultArray();
    }

}