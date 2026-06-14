<?php

use GuzzleHttp\Client;

function sendEmail($data)
{
    $apiKey = env('BREVO_API_KEY', '');
    $url = 'https://api.brevo.com/v3/smtp/email';

    $client = new Client();

    $response = $client->post($url, [
        'headers' => [
            'accept' => 'application/json',
            'api-key' => $apiKey,
            'content-type' => 'application/json',
        ],
        'json' => $data,
    ]);

    return json_decode($response->getBody(), true);
}