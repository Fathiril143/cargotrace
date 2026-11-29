<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Throwable;

class WeatherService
{
    public function current(float $latitude, float $longitude): array
    {
        try {
            $response = Http::acceptJson()->timeout(5)->get('https://api.open-meteo.com/v1/forecast', [
                'latitude' => $latitude,
                'longitude' => $longitude,
                'current' => 'temperature_2m,precipitation,wind_speed_10m,weather_code',
                'timezone' => 'auto',
            ]);
            if (! $response->successful() || ! $response->json('current')) {
                return ['ok' => false, 'message' => 'Layanan cuaca sedang tidak tersedia.'];
            }

            return [
                'ok' => true,
                'location' => ['latitude' => $response->json('latitude'), 'longitude' => $response->json('longitude'), 'timezone' => $response->json('timezone')],
                'current' => $response->json('current'),
                'attribution' => 'Weather data from Open-Meteo. Weather is contextual information and is not used as proof of shipment delay.',
            ];
        } catch (Throwable) {
            return ['ok' => false, 'message' => 'Tidak dapat terhubung ke layanan cuaca. Coba lagi nanti.'];
        }
    }
}
