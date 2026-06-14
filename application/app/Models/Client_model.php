<?php

namespace App\Models;

use CodeIgniter\Model;

class Client_model extends Base_model
{
    protected $table         = 'clients';      // Database table name
    protected $primaryKey    = 'client_id';         // Primary key of the table
    protected $useTimestamps = true;         // Auto handle timestamps
    protected $allowedFields = [];  // Fields that can be manipulated

    // Optional: Define validation rules
    protected $validationRules  = [];
}
