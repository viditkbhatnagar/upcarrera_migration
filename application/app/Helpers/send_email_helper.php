<?php


use GuzzleHttp\Client;

    if (!function_exists('send_email')) {
    function send_email($email, $name, $subject, $body)
    {
            $apiKey = env('BREVO_API_KEY', '');
            $url = 'https://api.brevo.com/v3/smtp/email';

            // $client = new Client();

            $data = [
                'sender' => [
                    'name' => 'upCarrera',
                    'email' => 'noreply@upcarrera.com',
                ],
                'to' => [
                    [
                        'email' => $email,
                        'name' => $name
                    ]
                ],
                'subject' => $subject,
                'htmlContent' =>   $body,
            ];
            
            $result = sendEmail($data);

            // $response = $client->post($url, [
            //     'headers' => [
            //         'accept' => 'application/json',
            //         'api-key' => $apiKey,
            //         'content-type' => 'application/json',
            //     ],
            //     'json' => $data,
            // ]);

    }
}