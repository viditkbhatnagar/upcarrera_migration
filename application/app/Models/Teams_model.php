<?php namespace App\Models;

use CodeIgniter\Model;

class Teams_model extends Base_model
{
    protected $table         = 'teams';      // Database table name
    protected $primaryKey    = 'id';         // Primary key of the table
    protected $returnType    = 'App\Entities\Teams';  // Entity class name
    protected $useTimestamps = true;         // Auto handle timestamps
    protected $allowedFields = ['title', 'team_manager_id', 'team_lead_id'];  // Fields that can be manipulated

    // Optional: Define validation rules
    protected $validationRules    = [
        'title' => 'required',

    ];
    
    protected $validationMessages = [
        'title' => [
            'required' => 'Teams Title is Required!'
        ]
    ];
    





}
