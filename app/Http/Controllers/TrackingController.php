<?php

namespace App\Http\Controllers;

use App\Models\ShipmentException;
use App\Models\TrackingEvent;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TrackingController extends Controller
{
    public function index(Request $request): View
    {
        $events = TrackingEvent::query()
            ->with(['shipment.origin', 'shipment.destination', 'location'])
            ->when($request->user()->role === 'customer', fn ($query) => $query->whereHas(
                'shipment', fn ($shipments) => $shipments->where('customer_id', $request->user()->id),
            ))
            ->orderByDesc('occurred_at')
            ->paginate(20);

        return view('tracking.index', compact('events'));
    }

    public function exceptions(Request $request): View
    {
        $exceptions = ShipmentException::query()
            ->with(['shipment.origin', 'shipment.destination'])
            ->when($request->user()->role === 'customer', fn ($query) => $query->whereHas(
                'shipment', fn ($shipments) => $shipments->where('customer_id', $request->user()->id),
            ))
            ->orderByDesc('detected_at')
            ->paginate(20);

        return view('exceptions.index', compact('exceptions'));
    }
}
