<?php namespace App\Models;

use CodeIgniter\Model;

class Installment_model extends Base_model
{
    protected $table         = 'installments';      // Database table name
    protected $primaryKey    = 'installment_id';         // Primary key of the table
    protected $useTimestamps = true;         // Auto handle timestamps
    protected $allowedFields = [];  // Fields that can be manipulated

    // Optional: Define validation rules
    protected $validationRules  = [];

}