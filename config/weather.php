<?php
// OpenWeatherMap API Configuration
class WeatherConfig {
    // Get your free API key from: https://openweathermap.org/api
    // Free tier includes 1,000 calls per day
    const API_KEY = '0a9171daca5d9bff811f46bf9ca6b400';
    
    // Default city for weather data
    const DEFAULT_CITY = 'Manila';
    
    // Units: 'metric' for Celsius, 'imperial' for Fahrenheit, 'kelvin' for Kelvin
    const UNITS = 'metric';
    
    // API endpoint
    const API_URL = 'https://api.openweathermap.org/data/2.5/weather';
    
    // Get weather data
    public static function getWeatherData($city = null) {
        $city = $city ?: self::DEFAULT_CITY;
        $url = self::API_URL . '?q=' . urlencode($city) . '&appid=' . self::API_KEY . '&units=' . self::UNITS;
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($httpCode === 200) {
            return json_decode($response, true);
        }
        
        return false;
    }
    
    // Get weather icon URL
    public static function getWeatherIconUrl($iconCode, $size = '2x') {
        return "https://openweathermap.org/img/wn/{$iconCode}@{$size}.png";
    }
    
    // Get wind direction from degrees
    public static function getWindDirection($degrees) {
        $directions = ['N', 'NNE', 'NE', 'ENE', 'E', 'ESE', 'SE', 'SSE', 'S', 'SSW', 'SW', 'WSW', 'W', 'WNW', 'NW', 'NNW'];
        $index = round($degrees / 22.5) % 16;
        return $directions[$index];
    }
    
    // Format temperature
    public static function formatTemperature($temp, $units = null) {
        $units = $units ?: self::UNITS;
        $symbol = $units === 'metric' ? '°C' : ($units === 'imperial' ? '°F' : 'K');
        return round($temp) . $symbol;
    }
}
?>
