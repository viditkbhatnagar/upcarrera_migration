<?php namespace App\Models;

use CodeIgniter\Model;
use App\Models\Users_model;

class Enrol_model extends Base_model
{
    protected $table         = 'enrol';      // Database table name
    protected $primaryKey    = 'id';         // Primary key of the table
    protected $returnType    = 'App\Entities\Enrol';  // Entity class name
    protected $useTimestamps = true;         // Auto handle timestamps
    protected $allowedFields = [];  // Fields that can be manipulated

    // Optional: Define validation rules
    protected $validationRules    = [

    ];
    
    protected $validationMessages = [
        
    ];
    

    public function get_students_by_teacher($teacher_id)
    {
        $this->users_model = new Users_model();
        
        // Fetch student IDs from enrol table by teacher_id
        $student_ids = array_column($this->get(
            ['teacher_id' => $teacher_id],
            'student_id'
        )->getResultArray(), 'student_id');
        
        if (!empty($student_ids)) {
            $select = ['id as student_id', 'name as student_name', 'CONCAT("+", code, " ", phone) as phone_number', 'email', 'username', 'status', 'drop_out_at'];
    
            // Fetch student details
            $student_details = $this->users_model->get(['id' => $student_ids], $select)->getResultArray();
    
            // Count active and discontinued students
            $active_students_count = count(array_filter($student_details, function($student) {
                return $student['status'] == 1; // Active students
            }));
    
            $discontinued_students_count = count(array_filter($student_details, function($student) {
                return $student['status'] == 0; // Discontinued students
            }));
    
            return [
                'student_details' => $student_details,
                'total_students'  => count($student_details), // Count of total students
                'active_students_count' => $active_students_count, // Count of active students
                'discontinued_students_count' => $discontinued_students_count // Count of discontinued students
            ];
        }
    
        return [
            'student_details' => [],
            'total_students'  => 0,
            'active_students_count' => 0, // Count of active students
            'discontinued_students_count' => 0 // Count of discontinued students
        ];
    }


}
