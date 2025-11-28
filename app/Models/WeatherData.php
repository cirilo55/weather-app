<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class WeatherData extends Model
{
    use HasFactory;

    protected $fillable = [
        'city_name',
        'country_code',
        'latitude',
        'longitude',
        'weather_main',
        'weather_description',
        'weather_icon',
        'temperature',
        'feels_like',
        'temp_min',
        'temp_max',
        'pressure',
        'humidity',
        'visibility',
        'wind_speed',
        'wind_deg',
        'cloudiness',
        'weather_timestamp',
    ];

    protected $casts = [
        'weather_timestamp' => 'datetime',
        'latitude' => 'decimal:7',
        'longitude' => 'decimal:7',
        'temperature' => 'decimal:2',
        'feels_like' => 'decimal:2',
        'temp_min' => 'decimal:2',
        'temp_max' => 'decimal:2',
        'wind_speed' => 'decimal:2',
        'visibility' => 'decimal:2',
    ];
}
