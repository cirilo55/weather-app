<?php

namespace App\Http\Controllers;

use App\Models\WeatherData;
use App\Services\WeatherService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

class WeatherController extends Controller
{
    private WeatherService $weatherService;

    public function __construct(WeatherService $weatherService)
    {
        $this->weatherService = $weatherService;
    }

    /**
     * Display the main weather dashboard
     */
    public function index(Request $request): View
    {
        $query = WeatherData::query();

        // Filter by city name if provided
        if ($request->filled('city')) {
            $query->where('city_name', 'like', '%' . $request->city . '%');
        }

        // Filter by country if provided
        if ($request->filled('country')) {
            $query->where('country_code', $request->country);
        }

        // Sort by specified column
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        
        // Validate sort parameters
        $allowedSortColumns = [
            'city_name', 'country_code', 'temperature', 'humidity', 
            'pressure', 'wind_speed', 'weather_timestamp', 'created_at'
        ];
        
        if (in_array($sortBy, $allowedSortColumns)) {
            $query->orderBy($sortBy, $sortOrder);
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $weatherData = $query->paginate(15)->appends($request->query());

        $popularCities = $this->weatherService->getPopularCities();

        return view('weather.index', compact('weatherData', 'popularCities'));
    }

    /**
     * Fetch weather data for a specific city
     */
    public function fetchByCity(Request $request): RedirectResponse
    {
        $request->validate([
            'city' => 'required|string|max:100',
        ]);

        $cityName = $request->input('city');
        $weatherData = $this->weatherService->fetchWeatherByCity($cityName);

        if ($weatherData) {
            return redirect()->route('weather.index')
                ->with('success', "Dados meteorológicos de {$cityName} foram atualizados com sucesso!");
        } else {
            return redirect()->route('weather.index')
                ->with('error', "Não foi possível buscar dados meteorológicos para {$cityName}. Verifique o nome da cidade e tente novamente.");
        }
    }

    /**
     * Fetch weather data by coordinates
     */
    public function fetchByCoordinates(Request $request): JsonResponse
    {
        $request->validate([
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
        ]);

        $latitude = $request->input('latitude');
        $longitude = $request->input('longitude');

        $weatherData = $this->weatherService->fetchWeatherByCoordinates($latitude, $longitude);

        if ($weatherData) {
            return response()->json([
                'success' => true,
                'message' => 'Dados meteorológicos obtidos com sucesso!',
                'data' => $weatherData
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Não foi possível buscar dados meteorológicos para as coordenadas fornecidas.'
            ], 422);
        }
    }

    /**
     * Fetch weather data for popular cities
     */
    public function fetchPopularCities(): RedirectResponse
    {
        $cities = $this->weatherService->getPopularCities();
        $results = $this->weatherService->fetchWeatherForMultipleCities($cities);

        $count = count($results);
        
        if ($count > 0) {
            return redirect()->route('weather.index')
                ->with('success', "Dados meteorológicos atualizados para {$count} cidades!");
        } else {
            return redirect()->route('weather.index')
                ->with('error', 'Não foi possível atualizar os dados meteorológicos. Verifique sua chave da API.');
        }
    }

    /**
     * Show weather data in JSON format
     */
    public function api(Request $request): JsonResponse
    {
        $query = WeatherData::query();

        if ($request->filled('city')) {
            $query->where('city_name', 'like', '%' . $request->city . '%');
        }

        if ($request->filled('country')) {
            $query->where('country_code', $request->country);
        }

        $weatherData = $query->orderBy('created_at', 'desc')->paginate(10);

        return response()->json($weatherData);
    }

    /**
     * Delete a weather record
     */
    public function destroy(WeatherData $weatherData): RedirectResponse
    {
        $cityName = $weatherData->city_name;
        $weatherData->delete();

        return redirect()->route('weather.index')
            ->with('success', "Registro de {$cityName} foi removido com sucesso!");
    }
}
