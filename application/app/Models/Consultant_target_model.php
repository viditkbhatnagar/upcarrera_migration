<?php namespace App\Models;

use CodeIgniter\Model;

class Consultant_target_model extends Base_model
{
    protected $table         = 'consultant_target';      // Database table name
    protected $primaryKey    = 'consultant_target_id';         // Primary key of the table
    // protected $returnType    = 'App\Entities\Country';  // Entity class name
    protected $useTimestamps = true;         // Auto handle timestamps
    protected $allowedFields = [];  // Fields that can be manipulated

    // Optional: Define validation rules
    protected $validationRules    = [];

}