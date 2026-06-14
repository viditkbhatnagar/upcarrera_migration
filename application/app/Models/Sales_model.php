<?php namespace App\Models;

use CodeIgniter\Model;

class Sales_model extends Base_model
{
    protected $table         = 'sales_team';      // Database table name
    protected $primaryKey    = 'id';         // Primary key of the table
    protected $returnType    = 'App\Entities\Sales';  // Entity class name
    protected $useTimestamps = true;         // Auto handle timestamps
    protected $allowedFields = ['name','leader','members','university_id','course_id','created_by','updated_by','deleted_by','updated_at','created_at','deleted_at'];  // Fields that can be manipulated

    // Optional: Define validation rules
    protected $validationRules    = [
        'name' => 'required|min_length[2]',
        'university_id' => 'required|min_length[2]',
        'course_id' => 'required|min_length[2]'
    ];
}