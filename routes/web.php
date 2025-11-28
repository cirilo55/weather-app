<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WeatherController;

Route::get('/', [WeatherController::class, 'index'])->name('weather.index');

Route::prefix('weather')->name('weather.')->group(function () {
    Route::post('/fetch-by-city', [WeatherController::class, 'fetchByCity'])->name('fetch.city');
    Route::post('/fetch-by-coordinates', [WeatherController::class, 'fetchByCoordinates'])->name('fetch.coordinates');
    Route::post('/fetch-popular', [WeatherController::class, 'fetchPopularCities'])->name('fetch.popular');
    Route::get('/api', [WeatherController::class, 'api'])->name('api');
    Route::delete('/{weatherData}', [WeatherController::class, 'destroy'])->name('destroy');
});
