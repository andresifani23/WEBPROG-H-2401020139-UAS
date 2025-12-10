<?php

use App\Http\Controllers\WeatherController;

Route::get('/', [WeatherController::class, 'index']);
Route::get('/weather', [WeatherController::class, 'index']);