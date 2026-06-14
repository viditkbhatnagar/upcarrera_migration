<?php namespace App\Models;

use CodeIgniter\Model;

class Finance_model extends Base_model
{
    protected $table         = 'finance';      // Database table name
    protected $primaryKey    = 'id';         // Primary key of the table
    protected $useTimestamps = true;         // Auto handle timestamps
    protected $allowedFields = ['student_id','tuitionFees','examFees','miscFees','payment_status','created_by','updated_by','created_at','updated_at','deleted_at'];  // Fields that can be manipulated

    // Optional: Define validation rules
    protected $validationRules    = [
        'student_id' => 'required|min_length[2]',
        'tuitionFees' => 'required|min_length[1]',
        'examFees' => 'required|min_length[1]',
  
    ];

}