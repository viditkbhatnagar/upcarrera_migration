<?php 
namespace App\Models;

use App\Models\Leads_model;
use CodeIgniter\Model;

class Demo_sessions_model extends Base_model
{
    protected $table         = 'demo_sessions';      // Database table name
    protected $primaryKey    = 'id';         // Primary key of the table
    protected $returnType    = 'App\Entities\demo_sessions';  // Entity class name
    protected $useTimestamps = true;         // Auto handle timestamps
    protected $allowedFields = ['title'];  // Fields that can be manipulated

    // Optional: Define validation rules
    protected $validationRules    = [
        'title' => 'required|min_length[2]',
    ];
    
    public function get_current_day_demo_count($user_id = 0, $is_manager = false)
    {
        $this->leads_model = new Leads_model();
        
        // Get the current date in Y-m-d format
        $currentDate = date('Y-m-d');
    
        // Initialize an empty array for lead IDs
        $lead_ids = [];
    
        if ($is_manager && $user_id > 0) {
            // Retrieve lead IDs associated with the manager
            $lead_id_results = $this->leads_model->get(['education_manager_id' => $user_id], ['id'])->getResultArray();
            
            // Extract lead IDs into a flat array
            $lead_ids = array_column($lead_id_results, 'id');
        }
    
        // Build the query
        $query = $this->where('DATE(scheduled_date)', $currentDate)
                      ->where('deleted_at', NULL);
    
        // Add the where_in condition if there are lead IDs
        if (!empty($lead_ids)) {
            $query->whereIn('lead_id', $lead_ids);
        }
    
        // Count the number of sessions scheduled for today
        return $query->countAllResults();
    }

}