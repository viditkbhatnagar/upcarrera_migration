<?php namespace App\Models;

use CodeIgniter\Model;

class Role_permissions_model extends Base_model
{
    protected $table         = 'role_permissions';      // Database table name
    protected $primaryKey    = 'id';         // Primary key of the table
    protected $returnType    = 'App\Entities\Role_permissions';  // Entity class name
    protected $useTimestamps = true;         // Auto handle timestamps
    protected $allowedFields = ['role_id','permission_id'];  // Fields that can be manipulated

    // Optional: Define validation rules
    protected $validationRules    = [
        'role_id' => 'required',
        'permission_id' => 'required',
  
    ];





}