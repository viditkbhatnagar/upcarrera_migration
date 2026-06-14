<?php namespace App\Models;

use CodeIgniter\Model;

class Student_activity_model extends Base_model
{
    protected $table         = 'student_activity';      // Database table name
    protected $primaryKey    = 'id';         // Primary key of the table
    protected $returnType    = 'App\Entities\Student_activity';  // Entity class name
    protected $useTimestamps = true;         // Auto handle timestamps
    protected $allowedFields = ['student_id', 'student_status_id', 'remarks'];  // Fields that can be manipulated

    // Optional: Define validation rules
    protected $validationRules    = [
        'lead_id' => 'required',

    ];
    
    protected $validationMessages = [
        'student_id' => [
            'required' => 'Student is Required!'
        ]
    ];







}
