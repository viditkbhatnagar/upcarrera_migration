<?php 
namespace App\Models;

use App\Models\Users_model;
use CodeIgniter\Model;

class Sessions_model extends Base_model
{
    protected $table         = 'sessions';      // Database table name
    protected $primaryKey    = 'session_id';         // Primary key of the table
    protected $returnType    = 'App\Entities\sessions';  // Entity class name
    protected $useTimestamps = true;         // Auto handle timestamps
    protected $allowedFields = ['title'];  // Fields that can be manipulated

    // Optional: Define validation rules
    protected $validationRules    = [
    ];

}