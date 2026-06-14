<?php

namespace App\Models;

use CodeIgniter\Model;

class States_model extends Base_model
{
    protected $table         = 'states';      // Database table name
    protected $primaryKey    = 'id';         // Primary key of the table
    protected $useTimestamps = true;         // Auto handle timestamps
    protected $allowedFields = [];  // Fields that can be manipulated

    // Optional: Define validation rules
    protected $validationRules  = [];
}
