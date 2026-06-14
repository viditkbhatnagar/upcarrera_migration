<?php

namespace App\Libraries;

use GuzzleHttp\Client;
use \Firebase\JWT\JWT;

class ZoomService
{
    private $client;
    private $apiKey;
    private $apiSecret;

    public function __construct()
    {
        // Load your Zoom API credentials from .env or any other configuration file.
        $this->apiKey = getenv('zoom_api_key');   // or hard-code it for testing
        $this->apiSecret = getenv('zoom_api_secret'); // or hard-code it for testing
        $this->client = new Client([
            'base_uri' => 'https://api.zoom.us/v2/',
            'headers' => [
                'Authorization' => 'Bearer ' . $this->generateJwtToken(),
                'Content-Type' => 'application/json',
            ]
        ]);
    }

    // Method to generate JWT token (for JWT apps)
    private function generateJwtToken()
    {
        $payload = [
            'iss' => $this->apiKey,
            'exp' => time() + 3600 // Token valid for 1 hour
        ];

        return \Firebase\JWT\JWT::encode($payload, $this->apiSecret, 'HS256');
    }

    // Function to create a user
    public function addUser($email, $firstName, $lastName)
    {
        try {
            $response = $this->client->post('users', [
                'json' => [
                    'action' => 'create',
                    'user_info' => [
                        'email' => $email,
                        'type' => 1, // Basic user; 2 for Licensed, 3 for On-prem
                        'first_name' => $firstName,
                        'last_name' => $lastName,
                    ]
                ]
            ]);

            return json_decode($response->getBody(), true);
        } catch (\Exception $e) {
            // Handle exception and return error message
            return ['error' => $e->getMessage()];
        }
    }
}
