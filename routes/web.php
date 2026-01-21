<?php

use App\Http\Controllers\WeatherController;

Route::get('/', [WeatherController::class, 'index']);
Route::get('/weather', [WeatherController::class, 'index']);
Route::post('/weather/save', [WeatherController::class, 'save']);
Route::delete('/weather/clear', [WeatherController::class, 'clear'])->name('weather.clear');
