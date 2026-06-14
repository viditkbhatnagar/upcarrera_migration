<?php namespace App\Models;

use CodeIgniter\Model;
use App\Models\Subjects_model;

class Invoice_crone_job_model extends Base_model
{
    protected $table         = 'invoice_crone_job';      // Database table name
    protected $primaryKey    = 'id';         // Primary key of the table
    protected $returnType    = 'App\Entities\course';  // Entity class name
    protected $useTimestamps = true;         // Auto handle timestamps
    protected $allowedFields = ['title'];  // Fields that can be manipulated

    // Optional: Define validation rules
    protected $validationRules    = [
        'title' => 'required|min_length[2]',
  
    ];
    

}