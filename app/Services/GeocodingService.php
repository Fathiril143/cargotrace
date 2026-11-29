<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Throwable;

class GeocodingService
{
    public function search(string $query): array
    {
        try {
            $response = Http::acceptJson()->timeout(5)->get('https://geocoding-api.open-meteo.com/v1/search', [
                'name' => $query, 'count' => 5, 'language' => 'en', 'format' => 'json',
            ]);
            if (! $response->successful()) {
                return ['ok' => false, 'message' => 'Layanan geocoding sedang tidak tersedia.', 'results' => []];
            }

            $results = collect($response->json('results', []))->map(fn (array $item) => [
                'name' => $item['name'] ?? null,
                'admin1' => $item['admin1'] ?? null,
                'country' => $item['country'] ?? null,
                'country_code' => $item['country_code'] ?? null,
                'latitude' => $item['latitude'] ?? null,
                'longitude' => $item['longitude'] ?? null,
                'timezone' => $item['timezone'] ?? null,
            ])->values()->all();

            return ['ok' => true, 'results' => $results, 'attribution' => 'Location data based on GeoNames via Open-Meteo.'];
        } catch (Throwable) {
            return ['ok' => false, 'message' => 'Tidak dapat terhubung ke layanan geocoding. Coba lagi nanti.', 'results' => []];
        }
    }
}
