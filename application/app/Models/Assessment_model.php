<?php namespace App\Models;

use CodeIgniter\Model;

class Assessment_model extends Base_model
{
    protected $table         = 'assessment';      // Database table name
    protected $primaryKey    = 'id';         // Primary key of the table
    protected $returnType    = 'App\Entities\Assessment';  // Entity class name
    protected $useTimestamps = true;         // Auto handle timestamps
    protected $allowedFields = ['title'];  // Fields that can be manipulated

    // Optional: Define validation rules
    protected $validationRules    = [
        'title' => 'required|min_length[2]',
  
    ];
    
    public function get_assessment_report($filter_where = [])
    {
        $builder = $this->db->table($this->table);
        
        // Apply filters if they exist
        if (!empty($filter_where)) {
            $builder->where($filter_where);
        }

        $builder->select('
            users.name as student_name,
            COUNT(assessment.id) as total_count, 
            SUM(CASE WHEN assessment.student_status = 1 THEN 1 ELSE 0 END) as completed_count,
            SUM(CASE WHEN assessment.student_status = 0 THEN 1 ELSE 0 END) as pending_count
        ');
        
        // Join with the users table
        $builder->join('users', 'users.id = assessment.student_id');
        $builder->groupBy('users.id, users.name');
        
        $query = $builder->get();
        return $query->getResultArray();
    }

}