<?php namespace App\Models;

use CodeIgniter\Model;

class University_commision_model extends Base_model
{
    protected $table         = 'commission_plan';      // Database table name
    protected $primaryKey    = 'id';         // Primary key of the table
    protected $returnType    = 'App\Entities\University_commision';  // Entity class name
    protected $useTimestamps = true;         // Auto handle timestamps
    protected $allowedFields = ['title', 'team_manager_id', 'team_lead_id'];  // Fields that can be manipulated

    // Optional: Define validation rules
    protected $validationRules    = [
        'title' => 'required',

    ];
    
    protected $validationMessages = [
        'title' => [
            'required' => 'Teams Title is Required!'
        ]
    ];
    


    public function get_commission_by_university($where_params, $commission_filter, $where_clause){
        
        // Optimized query using SQL aggregation
        $sql = "
            SELECT 
                university.id as university_id,
                university.title as university_title,
                COUNT(users.id) as total_students,
                SUM(CASE WHEN students.upcarrera_commission IS NOT NULL THEN 1 ELSE 0 END) as commission_added_students,
                SUM(CASE WHEN students.upcarrera_commission IS NULL THEN 1 ELSE 0 END) as commission_pending_students,
                SUM(COALESCE(students.upcarrera_commission, 0)) as total_commission_amount,
                SUM(COALESCE(commission_summary.total_received, 0)) as total_commission_received,
                (SUM(COALESCE(students.upcarrera_commission, 0)) - SUM(COALESCE(commission_summary.total_received, 0))) as total_balance_commission
            FROM users
            INNER JOIN students ON students.student_id = users.id
            INNER JOIN university ON university.id = users.university_id
            LEFT JOIN (
                SELECT 
                    student_id, 
                    SUM(amount_received) as total_received 
                FROM commission_plan 
                GROUP BY student_id
            ) commission_summary ON commission_summary.student_id = users.id
            WHERE {$where_clause}
            GROUP BY university.id, university.title
            {$commission_filter}
            ORDER BY university.title ASC
        ";
    
        return $universities_data = $this->db->query($sql, $where_params)->getResultArray();
    }


}
