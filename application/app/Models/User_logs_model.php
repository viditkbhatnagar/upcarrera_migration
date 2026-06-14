<?php namespace App\Models;

use CodeIgniter\Model;

class User_logs_model extends Base_model
{
    protected $table         = 'user_logs';      // Database table name
    protected $primaryKey    = 'id';         // Primary key of the table
    protected $returnType    = 'App\Entities\User_logs';  // Entity class name
    protected $useTimestamps = true;         // Auto handle timestamps
    protected $allowedFields = [];  // Fields that can be manipulated

    // Optional: Define validation rules
    protected $validationRules    = [
        'title' => 'required',

    ];
    
    public function add_user_logs($user_id, $role_id, $status)
    {
        // Get the IP address
        $ip = get_ip_address();
        
        // Prepare the data to be inserted
        $data = [
            'user_id'    => $user_id,
            'role_id'    => $role_id,
            'ip'         => $ip,
            'date'       => date('Y-m-d'),
            'time'       => date('H:i:s'),
            'status'     => $status,
            'created_at' => date('Y-m-d H:i:s'),
            'created_by' => $user_id, // Assuming the user_id is the creator
            'updated_at' => date('Y-m-d H:i:s'),
            'updated_by' => $user_id, // Assuming the user_id is the updater
        ];
        
        // Insert the data into the table
        return $this->add($data);
    }
    
    public function get_user_log_data($user_id)
    {
        // Get the last success log
        $success_attempt = $this->get(
            ['user_id' => $user_id, 'status' => 1],
            null, 
            ['created_at', 'DESC'], 
            1
        )->getRowArray();
        
        // Get the last failed log
        $failed_attempt = $this->get(
            ['user_id' => $user_id, 'status' => 0],
            null, 
            ['created_at', 'DESC'], 
            1
        )->getRowArray();
        
        // Prepare the result array
        $result = [
            'success_attempt' => $success_attempt,
            'failed_attempt' => $failed_attempt
        ];
        
        return $result;
    }

}
