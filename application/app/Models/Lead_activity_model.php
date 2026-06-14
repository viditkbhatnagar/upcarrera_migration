<?php namespace App\Models;

use CodeIgniter\Model;

class Lead_activity_model extends Base_model
{
    protected $table         = 'lead_activity';      // Database table name
    protected $primaryKey    = 'id';         // Primary key of the table
    protected $returnType    = 'App\Entities\Lead_activity';  // Entity class name
    protected $useTimestamps = true;         // Auto handle timestamps
    protected $allowedFields = ['lead_id', 'lead_status_id', 'remarks'];  // Fields that can be manipulated

    // Optional: Define validation rules
    protected $validationRules    = [
        'lead_id' => 'required',

    ];
    
    protected $validationMessages = [
        'lead_id' => [
            'required' => 'Lead is Required!'
        ]
    ];







}
