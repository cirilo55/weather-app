<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\WeatherData;
use Carbon\Carbon;

class WeatherDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Sample weather data for demonstration
        $sampleData = [
            [
                'city_name' => 'São Paulo',
                'country_code' => 'BR',
                'latitude' => -23.5505,
                'longitude' => -46.6333,
                'weather_main' => 'Clear',
                'weather_description' => 'clear sky',
                'weather_icon' => '01d',
                'temperature' => 25.5,
                'feels_like' => 27.2,
                'temp_min' => 22.0,
                'temp_max' => 28.0,
                'pressure' => 1013,
                'humidity' => 65,
                'visibility' => 10000,
                'wind_speed' => 3.5,
                'wind_deg' => 180,
                'cloudiness' => 0,
                'weather_timestamp' => Carbon::now()->subHours(1),
            ],
            [
                'city_name' => 'Rio de Janeiro',
                'country_code' => 'BR',
                'latitude' => -22.9068,
                'longitude' => -43.1729,
                'weather_main' => 'Clouds',
                'weather_description' => 'few clouds',
                'weather_icon' => '02d',
                'temperature' => 28.0,
                'feels_like' => 30.5,
                'temp_min' => 25.0,
                'temp_max' => 31.0,
                'pressure' => 1015,
                'humidity' => 70,
                'visibility' => 10000,
                'wind_speed' => 2.1,
                'wind_deg' => 120,
                'cloudiness' => 20,
                'weather_timestamp' => Carbon::now()->subHours(2),
            ],
            [
                'city_name' => 'Brasília',
                'country_code' => 'BR',
                'latitude' => -15.7939,
                'longitude' => -47.8828,
                'weather_main' => 'Rain',
                'weather_description' => 'light rain',
                'weather_icon' => '10d',
                'temperature' => 22.0,
                'feels_like' => 23.5,
                'temp_min' => 19.0,
                'temp_max' => 24.0,
                'pressure' => 1018,
                'humidity' => 85,
                'visibility' => 8000,
                'wind_speed' => 4.2,
                'wind_deg' => 200,
                'cloudiness' => 75,
                'weather_timestamp' => Carbon::now()->subMinutes(30),
            ]
        ];

        foreach ($sampleData as $data) {
            WeatherData::create($data);
        }

        $this->command->info('Sample weather data created successfully!');
    }
}
