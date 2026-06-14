<?php namespace App\Models;

use CodeIgniter\Model;

class Students_model extends Base_model
{
    protected $table         = 'students';      // Database table name
    protected $primaryKey    = 'id';         // Primary key of the table
    protected $returnType    = 'App\Entities\Students';  // Entity class name
    protected $useTimestamps = true;         // Auto handle timestamps
    protected $allowedFields = ['student_id', 'enrollment_id','dob','gender','address','consultant_id','fee','academic_summaries.','documents','student_status','created_by','updated_by','created_at','updated_at','deleted_at'];  // Fields that can be manipulated

    // Optional: Define validation rules
    protected $validationRules    = [
        'student_id' => 'required|min_length[1]',
        'enrollment_id' => 'required|min_length[1]',
        'dob' => 'required|min_length[1]',
        'gender' => 'required|min_length[1]',
        'address' => 'required|min_length[1]',
        'consultant_id' => 'required|min_length[1]',
        'fee' => 'required|min_length[1]',
        'academic_summaries' => 'required|min_length[1]',
        'student_status' => 'required|min_length[1]'
    ];

    protected $validationMessages = [
        'email' => [
            'is_unique' => 'This email address is already registered. Please use a different email.'
        ],
        'phone' => [
            'is_unique' => 'This phone number is already registered. Please use a different phone number.'
        ]
    ];
    
    
    public function status_with_count(){ 
        $this->candidate_status_model = new Candidate_status_model();
        $leads = $this->get(['is_converted' => 1])->getResultArray();
        $candidate_status = $this->candidate_status_model->get()->getResultArray();
        
        $candidateStatuses = [];
        foreach($candidate_status as $status) {
            $candidateStatuses[$status['id']] = [
                'title' => $status['title'],
                'count' => 0 
            ];
        }
        
        foreach($leads as $lead) {
            $statusId = $lead['candidate_status_id'];
            if (array_key_exists($statusId, $candidateStatuses)) {
                $candidateStatuses[$statusId]['count']++;
            }
        }
        
        return array_values($candidateStatuses);
    }
    
    public function get_students_by_pipeline($year){
        return $this->db->query(
                "SELECT 
                    DATE_FORMAT(enrollment_date, '%Y-%m') as month,
                    CASE 
                        WHEN adm_pipeline IS NULL OR adm_pipeline = '' 
                        THEN 'Other' 
                        ELSE adm_pipeline 
                    END as pipeline,
                    COUNT(id) as student_count
                FROM students 
                WHERE YEAR(enrollment_date) = ? 
                    AND deleted_at IS NULL
                GROUP BY 
                    month, 
                    CASE 
                        WHEN adm_pipeline IS NULL OR adm_pipeline = '' 
                        THEN 'Other' 
                        ELSE adm_pipeline 
                    END
                ORDER BY month ASC",
                [$year]
            )->getResultArray();
    }
    
    public function get_available_years(){
        return $this->db->query(
            "SELECT DISTINCT YEAR(enrollment_date) as year 
             FROM students 
             WHERE deleted_at IS NULL AND enrollment_date IS NOT NULL 
             ORDER BY year DESC"
        )->getResultArray();
    }
    
    
     public function get_students_by_course(){
        return $this->db->query("
            SELECT 
                COALESCE(c.title, 'Others (No Course)') as course_name,
                COUNT(s.id) as student_count
            FROM students s
            LEFT JOIN course c ON s.course_id = c.id
            WHERE s.deleted_at IS NULL
            AND c.deleted_at IS NULL
            GROUP BY COALESCE(c.id, 0), COALESCE(c.title, 'Others (No Course)')
            HAVING student_count > 0
            ORDER BY student_count DESC
        ")->getResultArray();
    }
}
