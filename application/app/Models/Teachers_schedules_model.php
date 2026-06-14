<?php namespace App\Models;

use CodeIgniter\Model;

class Teachers_schedules_model extends Base_model
{
    protected $table         = 'teachers_schedules';      // Database table name
    protected $primaryKey    = 'id';         // Primary key of the table
    protected $returnType    = 'App\Entities\Teachers_schedules';  // Entity class name
    protected $useTimestamps = true;         // Auto handle timestamps
    protected $allowedFields = ['title'];  // Fields that can be manipulated

    // Optional: Define validation rules
    protected $validationRules    = [
  
    ];


}