<?php namespace App\Models;

use CodeIgniter\Model;

class Course_model extends Base_model
{
    protected $table         = 'course';      // Database table name
    protected $primaryKey    = 'id';         // Primary key of the table
    protected $returnType    = 'App\Entities\course';  // Entity class name
    protected $useTimestamps = true;         // Auto handle timestamps
    protected $allowedFields = ['title','duration','title','level','universities','credits','fee_structure','study_mode','status'];  // Fields that can be manipulated

    // Optional: Define validation rules
    protected $validationRules    = [
        'title' => 'required|min_length[5]',
        'duration' => 'required|min_length[2]',
        'level' => 'required|min_length[2]',
        'credits' => 'required|min_length[2]',
        'fee_structure' => 'required|min_length[2]',
        'study_mode' => 'required|min_length[2]',
        'status' => 'required|min_length[1]',
  
    ];





}