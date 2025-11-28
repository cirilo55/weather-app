<?php

namespace App\Services;

use App\Models\WeatherData;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class WeatherService
{
    private string $apiKey;
    private string $baseUrl25;
    private string $baseUrl30;

    public function __construct()
    {
        $this->apiKey = config('services.openweathermap.api_key');
        $this->baseUrl25 = config('services.openweathermap.base_url') . '/data/2.5';
        $this->baseUrl30 = config('services.openweathermap.base_url') . '/data/3.0';
    }

    /**
     * Fetch weather data for a specific city
     */
    public function fetchWeatherByCity(string $cityName): ?WeatherData
    {
        try {
            $response = Http::get("{$this->baseUrl25}/weather", [
                'q' => $cityName,
                'appid' => $this->apiKey,
                'units' => 'metric',
                'lang' => 'pt_br',
            ]);

            if (!$response->successful()) {
                Log::error('OpenWeatherMap API error', [
                    'status' => $response->status(),
                    'response' => $response->body(),
                    'city' => $cityName
                ]);
                return null;
            }

            $data = $response->json();

            return $this->storeWeatherData($data);

        } catch (\Exception $e) {
            Log::error('Error fetching weather data', [
                'message' => $e->getMessage(),
                'city' => $cityName
            ]);
            return null;
        }
    }

    /**
     * Fetch weather data by coordinates (One Call 3.0)
     */
    public function fetchWeatherByCoordinates(float $lat, float $lon): ?array
    {
        try {
            $response = Http::get("{$this->baseUrl30}/onecall", [
                'lat' => $lat,
                'lon' => $lon,
                'appid' => $this->apiKey,
                'units' => 'metric',
                // 'exclude' => 'minutely,hourly,alerts', // opcional
                // 'lang' => 'pt_br', // opcional
            ]);

            if (!$response->successful()) {
                Log::error('OpenWeatherMap One Call API error', [
                    'status' => $response->status(),
                    'response' => $response->body(),
                    'coordinates' => ['lat' => $lat, 'lon' => $lon]
                ]);
                return null;
            }

            $data = $response->json();
            return $data;
        } catch (\Exception $e) {
            Log::error('Error fetching One Call weather data by coordinates', [
                'message' => $e->getMessage(),
                'coordinates' => ['lat' => $lat, 'lon' => $lon]
            ]);
            return null;
        }
    }

    /**
     * Store weather data in database
     */
    private function storeWeatherData(array $data): WeatherData
    {
        $weatherData = WeatherData::create([
            'city_name' => $data['name'],
            'country_code' => $data['sys']['country'],
            'latitude' => $data['coord']['lat'],
            'longitude' => $data['coord']['lon'],
            'weather_main' => $data['weather'][0]['main'],
            'weather_description' => $data['weather'][0]['description'],
            'weather_icon' => $data['weather'][0]['icon'],
            'temperature' => $data['main']['temp'],
            'feels_like' => $data['main']['feels_like'],
            'temp_min' => $data['main']['temp_min'],
            'temp_max' => $data['main']['temp_max'],
            'pressure' => $data['main']['pressure'],
            'humidity' => $data['main']['humidity'],
            'visibility' => $data['visibility'] ?? null,
            'wind_speed' => $data['wind']['speed'] ?? null,
            'wind_deg' => $data['wind']['deg'] ?? null,
            'cloudiness' => $data['clouds']['all'] ?? null,
            'weather_timestamp' => Carbon::createFromTimestamp($data['dt']),
        ]);

        Log::info('Weather data stored successfully', [
            'id' => $weatherData->id,
            'city' => $weatherData->city_name,
            'country' => $weatherData->country_code
        ]);

        return $weatherData;
    }

    /**
     * Get popular cities for demonstration
     */
    public function getPopularCities(): array
    {
        return [
            'São Paulo',
            'Rio de Janeiro',
            'Brasília',
            'Salvador',
            'Fortaleza',
            'Belo Horizonte',
            'Manaus',
            'Curitiba',
            'Recife',
            'Porto Alegre'
        ];
    }

    /**
     * Fetch weather data for multiple cities
     */
    public function fetchWeatherForMultipleCities(array $cities): array
    {
        $results = [];

        foreach ($cities as $city) {
            $weatherData = $this->fetchWeatherByCity($city);
            if ($weatherData) {
                $results[] = $weatherData;
            }

            // Rate limiting - sleep for 0.1 seconds between requests
            usleep(100000);
        }

        return $results;
    }
}
