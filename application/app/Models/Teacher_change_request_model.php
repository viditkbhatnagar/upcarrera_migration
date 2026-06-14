<?php 
namespace App\Models;

use App\Models\Users_model;
use CodeIgniter\Model;

class Teacher_change_request_model extends Base_model
{
    protected $table         = 'teacher_change_request';      // Database table name
    protected $primaryKey    = 'id';         // Primary key of the table
    protected $returnType    = 'App\Entities\Teacher_change_request';  // Entity class name
    protected $useTimestamps = true;         // Auto handle timestamps
    protected $allowedFields = [];  // Fields that can be manipulated

    // Optional: Define validation rules
    protected $validationRules    = [
    ];
    
    
}