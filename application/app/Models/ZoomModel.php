<?php

namespace App\Models;

use Firebase\JWT\JWT;
use GuzzleHttp\Client;

class ZoomModel
{
    private $client;
    private $apiKey;
    private $apiSecret;

    public function __construct()
    {
        // Fetch API Key and Secret from environment variables
        $this->apiKey = getenv('zoom_api_key');
        $this->apiSecret = getenv('zoom_api_secret');
        $this->client = new Client();

        // Debugging: Ensure API Key and Secret are correctly loaded
        // echo "API Key: " . $this->apiKey . "\n"; 
        // echo "API Secret: " . $this->apiSecret . "\n"; 
    }

    private function generateJwtToken()
    {
        // Payload for the JWT token
        $payload = [
            'iss' => 'yynC13ipQ96RAtfNKe8lkg',
            'exp' => time() + 3600, // Token valid for 1 hour
        ];

        // Generate JWT token
        $token = JWT::encode($payload, 'u6Ui21H8aTqWxUfHnfsAgOYled7ca6nt', 'HS256');
        // echo "Generated JWT Token: " . $token . "\n"; // Debugging line to print the token
        return $token;
    }

    public function createUser($email, $firstName, $lastName, $displayName, $password)
    {
        $token = $this->generateJwtToken();

        try {
            $response = $this->client->request('POST', 'https://api.zoom.us/v2/users', [
                'json' => [
                    'action' => 'create',
                    'user_info' => [
                        'email' => $email,
                        'first_name' => $firstName,
                        'last_name' => $lastName,
                        'display_name' => $displayName,
                        'password' => $password,
                        'type' => 1,
                        'feature' => [
                            'zoom_phone' => true,
                            'zoom_one_type' => 64,
                        ],
                        'plan_united_type' => '1',
                    ],
                ],
                'headers' => [
                    'Authorization' => 'Bearer ' . $token,
                    'Content-Type' => 'application/json',
                ],
            ]);

            return json_decode($response->getBody()->getContents(), true);

        } catch (\GuzzleHttp\Exception\ClientException $e) {
            // Logs the error message for debugging
            echo "Error: " . $e->getResponse()->getBody()->getContents();
        }
    }
}
