<?php namespace App\Models;

use CodeIgniter\Model;
use App\Models\Users_model;
use App\Models\Enrol_model;
use App\Models\Invoice_model;

class Application_model extends Base_model
{
    protected $table         = 'applications';      // Database table name
    protected $primaryKey    = 'application_id';         // Primary key of the table
    // protected $returnType    = 'App\Entities\Leads';  // Entity class name
    protected $useTimestamps = true;         // Auto handle timestamps
    protected $allowedFields = [];  // Fields that can be manipulated

    // Optional: Define validation rules
    protected $validationRules    = [];

     
}
