<?php 
namespace App\Models;

use App\Models\Users_model;
use CodeIgniter\Model;

class Session_attendance_teacher_model extends Base_model
{
    protected $table         = 'session_attendance_teacher';      // Database table name
    protected $primaryKey    = 'id';         // Primary key of the table
    protected $returnType    = 'App\Entities\Session_attendance_teacher';  // Entity class name
    protected $useTimestamps = true;         // Auto handle timestamps
    protected $allowedFields = [];  // Fields that can be manipulated

    // Optional: Define validation rules
    protected $validationRules    = [
    ];
    
    
}