<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class WeatherController extends Controller
{
    public function index(Request $request)
{
    $city = $request->input('city', 'Jakarta');
    $apiKey = env('OPENWEATHER_API_KEY');
    
    $url = "https://api.openweathermap.org/data/2.5/weather?q={$city}&appid={$apiKey}&units=metric";

    $response = file_get_contents($url);
    $data = json_decode($response, true);

    $weather = [
        'city' => $data['name'],
        'temperature' => floatval($data['main']['temp']),
        'description' => $data['weather'][0]['description'],
        'icon' => $data['weather'][0]['icon']
    ];
   $condition = strtolower($data['weather'][0]['main']);

$food = "Nasi Goreng"; // default

if ($condition == 'rain') {
    $food = "Bakso panas";
} elseif ($condition == 'clouds') {
    $food = "Mie ayam";
} elseif ($condition == 'clear') {
    $food = "Es teh manis";
} elseif ($condition == 'thunderstorm') {
    $food = "Soto hangat";
} elseif ($condition == 'mist' || $condition == 'haze' || $condition == 'fog') {
    $food = "Kopi hangat";
}

    return view('weather', [
    'weather' => $weather,
    'food' => $food
]);

}
}