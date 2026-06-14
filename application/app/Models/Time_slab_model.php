<?php namespace App\Models;

use CodeIgniter\Model;

class Time_slab_model extends Base_model
{
    protected $table         = 'time_slab';      // Database table name
    protected $primaryKey    = 'id';         // Primary key of the table
    protected $returnType    = 'App\Entities\Time_slab';  // Entity class name
    protected $useTimestamps = true;         // Auto handle timestamps
    protected $allowedFields = [];  // Fields that can be manipulated

    // Optional: Define validation rules
    protected $validationRules    = [
    ];
    
    protected $validationMessages = [
    ];
    
}
