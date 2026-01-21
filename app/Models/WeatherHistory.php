<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WeatherHistory extends Model
{
    protected $fillable = [
        'city',
        'temperature',
        'condition',
        'food'
    ];
}
