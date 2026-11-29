<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use App\Services\GeocodingService;
use App\Services\WeatherService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class IntegrationController extends Controller
{
    public function geocode(Request $request, GeocodingService $service): JsonResponse
    {
        $data = $request->validate(['q' => ['required', 'string', 'min:2', 'max:120']]);
        $result = $service->search($data['q']);

        return response()->json($result, $result['ok'] ? 200 : 503);
    }

    public function weather(Request $request, Shipment $shipment, WeatherService $service): JsonResponse
    {
        if ($request->user()->role === 'customer' && $shipment->customer_id !== $request->user()->id) {
            abort(404);
        }
        $event = $shipment->events()->with('location')->latest('occurred_at')->first();
        $latitude = $event?->latitude ?? $event?->location?->latitude ?? $shipment->destination->latitude;
        $longitude = $event?->longitude ?? $event?->location?->longitude ?? $shipment->destination->longitude;
        if ($latitude === null || $longitude === null) {
            return response()->json(['ok' => false, 'message' => 'Koordinat tujuan belum tersedia untuk melihat cuaca.'], 422);
        }

        $result = $service->current((float) $latitude, (float) $longitude);

        return response()->json($result, $result['ok'] ? 200 : 503);
    }
}
