<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('weather_data', function (Blueprint $table) {
            $table->id();
            $table->string('city_name');
            $table->string('country_code', 2);
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            $table->string('weather_main'); // Clear, Clouds, Rain, etc.
            $table->string('weather_description');
            $table->string('weather_icon', 10);
            $table->decimal('temperature', 5, 2); // in Celsius
            $table->decimal('feels_like', 5, 2); // in Celsius
            $table->decimal('temp_min', 5, 2); // in Celsius
            $table->decimal('temp_max', 5, 2); // in Celsius
            $table->integer('pressure'); // hPa
            $table->integer('humidity'); // %
            $table->decimal('visibility', 8, 2)->nullable(); // in meters
            $table->decimal('wind_speed', 5, 2)->nullable(); // m/s
            $table->integer('wind_deg')->nullable(); // degrees
            $table->integer('cloudiness')->nullable(); // %
            $table->timestamp('weather_timestamp'); // when the weather data was recorded
            $table->timestamps();
            
            // Indexes for better performance
            $table->index(['city_name', 'country_code']);
            $table->index('weather_timestamp');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('weather_data');
    }
};
