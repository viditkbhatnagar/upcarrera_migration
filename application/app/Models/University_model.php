<?php namespace App\Models;

use CodeIgniter\Model;

class University_model extends Base_model
{
    protected $table         = 'university';      // Database table name
    protected $primaryKey    = 'id';         // Primary key of the table
    protected $returnType    = 'App\Entities\university';  // Entity class name
    protected $useTimestamps = true;         // Auto handle timestamps
    protected $allowedFields = ['title','location','accreditation','website','phone','email','courses','status'];  // Fields that can be manipulated

    // Optional: Define validation rules
    protected $validationRules    = [
        'title' => 'required|min_length[2]',
        'email'    => 'required|valid_email',
        'location' => 'required|min_length[2]',
        'accreditation' => 'required|min_length[2]',
        'website' => 'required|min_length[2]',
        'phone' => 'required|min_length[2]',
        'status' => 'required|min_length[1]',
  
    ];





}