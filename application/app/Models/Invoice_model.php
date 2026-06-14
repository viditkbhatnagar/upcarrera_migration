<?php namespace App\Models;

use CodeIgniter\Model;
use App\Models\Subjects_model;

class Invoice_model extends Base_model
{
    protected $table         = 'invoice';      // Database table name
    protected $primaryKey    = 'id';         // Primary key of the table
    protected $returnType    = 'App\Entities\course';  // Entity class name
    protected $useTimestamps = true;         // Auto handle timestamps
    protected $allowedFields = ['title'];  // Fields that can be manipulated

    // Optional: Define validation rules
    protected $validationRules    = [
        'title' => 'required|min_length[2]',
  
    ];
    
    
    public function get_invoicebyuser($id)
    {
        
        $query = $this->db->table('invoice')
        ->select('*')
        ->where('user_id', $id)
        ->groupBy('invoice.id')
        ->get()
        ->getResultArray();
        
        return $query ;
        
    }
    
    public function generate_invoice($student_id, $course_id,$user_id,$university_id,$semesters) {
        
        foreach($semesters as $semester){
            $invoice_data = [
                'student_id' => $student_id,
                'semester_id' => $semester['id'],
                'course_id' => $course_id,
                'university_id' => $university_id,
                'total_amount' => $semester['semester_fee'],
                'discount_amount' => 0,
                'payable_amount' => $semester['semester_fee'],
                'date' => date('Y-m-d'),
                'created_at' => date('Y-m-d H:i:s'),
                'created_by' => $user_id,
                'updated_at' => date('Y-m-d H:i:s'),
                'updated_by' => $user_id,
            ];
             $this->add($invoice_data);
        }
        return true;
    }

}