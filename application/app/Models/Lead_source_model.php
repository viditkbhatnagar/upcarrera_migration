<?php namespace App\Models;

use CodeIgniter\Model;

class Lead_source_model extends Base_model
{
    protected $table         = 'lead_source';      // Database table name
    protected $primaryKey    = 'id';         // Primary key of the table
    protected $returnType    = 'App\Entities\Lead_source';  // Entity class name
    protected $useTimestamps = true;         // Auto handle timestamps
    protected $allowedFields = ['title'];  // Fields that can be manipulated

    // Optional: Define validation rules
    protected $validationRules    = [
        'title' => 'required',
    ];

    public function lead_source_with_count(){ 
        $this->lead_source_model = new Lead_source_model();
        $this->leads_model = new Leads_model();
        $leads = $this->leads_model->get()->getResultArray();
        $sources = $this->get()->getResultArray();
        
        $leadSources = [];
        foreach($sources as $source) {
            $leadSources[$source['id']] = [
                'id' => $source['id'],
                'title' => $source['title'],
                'count' => 0 
            ];
        }
        
        foreach($leads as $lead) {
            $sourceId = $lead['lead_source_id'];
            if (array_key_exists($sourceId, $leadSources)) {
                $leadSources[$sourceId]['count']++;
            }
        }
        
        $data = array_values($leadSources);

        // Filter out entries with count <= 0
        $dataFiltered = array_filter($data, function($value) {
            return $value['count'] > 0;
        });
        
        // Sort the filtered array based on the 'count' field in descending order
        usort($dataFiltered, function($a, $b) {
            return $b['count'] <=> $a['count'];
        });
        
        // Select the first 5 elements
        $topFive = array_slice($dataFiltered, 0, 5);
         
        return $topFive;
    }


}
