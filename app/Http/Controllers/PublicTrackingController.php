<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use App\Services\BarcodeService;
use App\Services\EtaService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicTrackingController extends Controller
{
    public function index(Request $request, EtaService $eta): View
    {
        $query = trim((string) $request->query('q', ''));
        $shipment = null;
        $notFound = false;

        if ($query !== '') {
            $shipment = Shipment::with(['carrier', 'origin', 'destination', 'events.location', 'items'])
                ->where('shipment_number', $query)
                ->orWhere('invoice_number', $query)
                ->first();
            $notFound = $shipment === null;
        }

        return $this->renderTrackingView($shipment, $query, $notFound, $eta);
    }

    public function show(string $shipmentNumber, EtaService $eta): View
    {
        $shipment = Shipment::with(['carrier', 'origin', 'destination', 'events.location', 'items'])
            ->where('shipment_number', $shipmentNumber)
            ->firstOrFail();

        return $this->renderTrackingView($shipment, $shipmentNumber, false, $eta);
    }

    public function receipt(string $publicToken, BarcodeService $barcode): View
    {
        $shipment = Shipment::with(['carrier', 'origin', 'destination', 'customer', 'items'])
            ->where('public_token', $publicToken)
            ->firstOrFail();

        return view('shipments.receipt', [
            'shipment' => $shipment,
            'barcodeSvg' => $barcode->code128Svg($shipment->shipment_number),
            'publicMode' => true,
        ]);
    }

    private function renderTrackingView(?Shipment $shipment, string $query, bool $notFound, EtaService $eta): View
    {
        $mapPoints = collect();
        $etaInfo = null;

        if ($shipment) {
            $etaInfo = $eta->assess($shipment);
            $mapPoints = collect([[
                'label' => 'Origin · '.$shipment->origin->name,
                'latitude' => $shipment->origin->latitude,
                'longitude' => $shipment->origin->longitude,
            ]])->merge($shipment->events->map(fn ($event) => [
                'label' => $event->event_type.' · '.$event->occurred_at->format('d M Y H:i'),
                'latitude' => $event->latitude ?? $event->location?->latitude,
                'longitude' => $event->longitude ?? $event->location?->longitude,
            ]))->push([
                'label' => 'Destination · '.$shipment->destination->name,
                'latitude' => $shipment->destination->latitude,
                'longitude' => $shipment->destination->longitude,
            ])->filter(fn ($point) => $point['latitude'] !== null && $point['longitude'] !== null)->values();
        }

        return view('tracking.public', [
            'query' => $query,
            'shipment' => $shipment,
            'notFound' => $notFound,
            'eta' => $etaInfo,
            'mapPoints' => $mapPoints,
        ]);
    }
}
