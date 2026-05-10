<?php
require __DIR__ . '/../vendor/autoload.php';

use GuzzleHttp\Client;

$client = new Client();

$data = null;

try {
    $response = $client->request('GET', 'https://api.openweathermap.org/data/2.5/weather', [
        'query' => [
            'q' => 'Nanterre',
            'lang' => 'fr',
            'units' => 'metric',
            'appid' => 'cbda8177ce90be28ce2ebba9f3847ef7'
        ]
    ]);

    $statusCode = $response->getStatusCode();

    if ($statusCode !== 200) {
        http_response_code($statusCode);
        $data = ['error' => 'Unable to fetch weather data'];
    } else {
        $data = json_decode($response->getBody(), true);
        $data = [
            'city' => $data['name'],
            'temperature' => $data['main']['temp'],
            'humidity' => $data['main']['humidity'],
            'description' => $data['weather'][0]['description']
        ];
    }
} catch (Exception $e) {
    http_response_code(500);
    $data = ['error' => 'Unable to fetch weather data'];
}

header('Content-Type: application/json');
echo json_encode($data);