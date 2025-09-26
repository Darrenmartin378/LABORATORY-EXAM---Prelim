<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');
header('Access-Control-Allow-Headers: Content-Type');

include '../config/weather.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $city = isset($_GET['city']) ? $_GET['city'] : null;
    
    $weatherData = WeatherConfig::getWeatherData($city);
    
    if ($weatherData && $weatherData['cod'] === 200) {
        // Format the response
        $response = [
            'success' => true,
            'data' => [
                'city' => $weatherData['name'],
                'country' => $weatherData['sys']['country'],
                'temperature' => round($weatherData['main']['temp']),
                'feels_like' => round($weatherData['main']['feels_like']),
                'description' => $weatherData['weather'][0]['description'],
                'icon' => $weatherData['weather'][0]['icon'],
                'icon_url' => WeatherConfig::getWeatherIconUrl($weatherData['weather'][0]['icon']),
                'humidity' => $weatherData['main']['humidity'],
                'pressure' => $weatherData['main']['pressure'],
                'wind_speed' => $weatherData['wind']['speed'],
                'wind_direction' => WeatherConfig::getWindDirection($weatherData['wind']['deg']),
                'visibility' => round($weatherData['visibility'] / 1000, 1),
                'timestamp' => time()
            ]
        ];
        
        echo json_encode($response);
    } else {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'error' => 'Unable to fetch weather data',
            'message' => 'Please check your API key and city name'
        ]);
    }
} else {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'error' => 'Method not allowed'
    ]);
}
?>
