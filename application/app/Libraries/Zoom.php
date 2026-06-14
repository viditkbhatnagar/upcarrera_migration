<?php
// app/Libraries/Zoom.php
namespace App\Libraries;

use App\Config\Zoom as ZoomConfig;

class Zoom
{
    protected $clientId;
    protected $clientSecret;
    protected $accountId;
    protected $oauthTokenUrl;

    public function __construct()
    {
        $config = new ZoomConfig();
        $this->clientId = $config->clientId;
        $this->clientSecret = $config->clientSecret;
        $this->accountId = $config->accountId;
        $this->oauthTokenUrl = $config->oauthTokenUrl;
    }

    public function getOAuthToken()
    {
        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, $this->oauthTokenUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/x-www-form-urlencoded',
            'Authorization: Basic ' . base64_encode("$this->clientId:$this->clientSecret"),
        ]);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
            'grant_type' => 'account_credentials',
            'account_id' => $this->accountId
        ]));

        $response = curl_exec($ch);
        curl_close($ch);

        $responseData = json_decode($response, true);
        return $responseData['access_token'] ?? null;
    }
    
    
    public function addUser($email, $firstName, $lastName)
    {
        $token = $this->getOAuthToken();
        if (!$token) {
            return [
                'status' => 'error',
                'message' => 'Unable to retrieve OAuth token.'
            ];
        }
    
        $url = 'https://api.zoom.us/v2/users';
        $data = [
            'action' => 'create',
            'user_info' => [
                'email' => $email,
                'type' => 1,
                'first_name' => $firstName,
                'last_name' => $lastName,
            ]
        ];
    
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Authorization: Bearer $token",
            'Content-Type: application/json',
        ]);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    
        $response = curl_exec($ch);
        curl_close($ch);
    
        return json_decode($response, true);
    }
    
    public function listUsers()
    {
        $token = $this->getOAuthToken(); // Get the OAuth token
        if (!$token) {
            return [
                'status' => 'error',
                'message' => 'Unable to retrieve OAuth token.'
            ];
        }
    
        $allUsers = []; // Array to store all users
        $pageNumber = 1; // Start at the first page
        $pageSize = 30; // Number of users per page
    
        do {
            $url = "https://api.zoom.us/v2/users?page_size=$pageSize&page_number=$pageNumber"; // Zoom pagination parameters
    
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                "Authorization: Bearer $token",
                'Content-Type: application/json',
            ]);
            curl_setopt($ch, CURLOPT_HTTPGET, true); // Set to GET request
    
            $response = curl_exec($ch);
            curl_close($ch);
    
            $responseData = json_decode($response, true); // Decode the JSON response
    
            // Check if 'users' key exists in response data
            if (isset($responseData['users'])) {
                // Add this page's users to allUsers
                $allUsers = array_merge($allUsers, $responseData['users']);
                $pageNumber++; // Move to the next page
            } else {
                break; // Exit if no more users or an error occurs
            }
    
        } while (count($responseData['users']) === $pageSize); // Continue while each page is full (indicating more pages)
    
        return $allUsers; // Return the full list of users
    }
    
    
    public function listPendingUsers()
    {
        $token = $this->getOAuthToken(); // Get the OAuth token
        if (!$token) {
            return [
                'status' => 'error',
                'message' => 'Unable to retrieve OAuth token.'
            ];
        }
    
        $allPendingUsers = [];
        $pageNumber = 1;
        $pageSize = 30;
    
        do {
            $url = "https://api.zoom.us/v2/users?status=pending&page_size=$pageSize&page_number=$pageNumber";
    
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                "Authorization: Bearer $token",
                'Content-Type: application/json',
            ]);
            curl_setopt($ch, CURLOPT_HTTPGET, true);
    
            $response = curl_exec($ch);
            curl_close($ch);
    
            $responseData = json_decode($response, true);
    
            if (isset($responseData['users'])) {
                $allPendingUsers = array_merge($allPendingUsers, $responseData['users']);
                $pageNumber++;
            } else {
                break;
            }
    
        } while (count($responseData['users']) === $pageSize);
    
        return $allPendingUsers;
    }


    
  
  
    
    public function deleteUser($userId)
    {
        $token = $this->getOAuthToken(); // Get the OAuth token
        if (!$token) {
            return [
                'status' => 'error',
                'message' => 'Unable to retrieve OAuth token.'
            ];
        }
    
        $url = "https://api.zoom.us/v2/users/{$userId}"; // Construct the URL
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Authorization: Bearer $token",
            'Content-Type: application/json',
        ]);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'DELETE'); // Set to DELETE request
    
        $response = curl_exec($ch);
        curl_close($ch);
    
        return json_decode($response, true); // Decode the JSON response
    }



}
