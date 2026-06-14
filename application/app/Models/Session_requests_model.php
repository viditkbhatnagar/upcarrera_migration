<?php 
namespace App\Models;

use App\Models\Users_model;
use CodeIgniter\Model;

class Session_requests_model extends Base_model
{
    protected $table         = 'session_requests';      // Database table name
    protected $primaryKey    = 'id';         // Primary key of the table
    protected $returnType    = 'App\Entities\Session_requests';  // Entity class name
    protected $useTimestamps = true;         // Auto handle timestamps
    protected $allowedFields = [];  // Fields that can be manipulated

    // Optional: Define validation rules
    protected $validationRules    = [
    ];
    
    
}