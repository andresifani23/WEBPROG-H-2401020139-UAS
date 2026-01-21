<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller; 
use Illuminate\Http\Request;
use App\Models\WeatherHistory;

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

$history = WeatherHistory::latest()->take(5)->get();

return view('weather', compact('weather', 'food', 'history', 'condition'));

}

public function save(Request $request)
{
    $request->validate([
        'city' => 'required|string|max:100',
        'temperature' => 'required|numeric',
        'condition' => 'required|string',
        'food' => 'required|string'
    ]);

    WeatherHistory::create([
        'city' => $request->city,
        'temperature' => $request->temperature,
        'condition' => $request->condition,
        'food' => $request->food
    ]);

    return redirect('/weather')->with('success', 'Data berhasil disimpan');
}

public function clear()
{
    WeatherHistory::truncate();

    return redirect()->back()->with('success', 'Data cuaca berhasil direset');
}

}