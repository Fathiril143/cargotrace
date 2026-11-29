<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use App\Models\ShipmentException;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View|RedirectResponse
    {
        if ($request->user()->role === 'admin') {
            return redirect()->route('admin.home');
        }
        $shipments = Shipment::query();
        if ($request->user()->role === 'customer') {
            $shipments->where('customer_id', $request->user()->id);
        }

        $total = (clone $shipments)->count();
        $inTransit = (clone $shipments)->where('status', 'IN_TRANSIT')->count();
        $delayed = (clone $shipments)->whereRaw('COALESCE(estimated_arrival_at, expected_arrival_at) > expected_arrival_at')->count();
        $openExceptions = ShipmentException::query()
            ->whereIn('shipment_id', (clone $shipments)->select('id'))
            ->where('status', '!=', 'RESOLVED')->count();
        $exceptionShipments = ShipmentException::query()
            ->whereIn('shipment_id', (clone $shipments)->select('id'))
            ->where('status', '!=', 'RESOLVED')->distinct()->count('shipment_id');
        $delayRate = $total > 0 ? round($delayed / $total * 100, 1) : 0;
        $exceptionRate = $total > 0 ? round($exceptionShipments / $total * 100, 1) : 0;
        $byStatus = (clone $shipments)->selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status')->all();
        $byCarrier = (clone $shipments)
            ->join('carriers', 'shipments.carrier_id', '=', 'carriers.id')
            ->selectRaw('carriers.name as label, COUNT(*) as total')
            ->groupBy('carriers.name')->orderByDesc('total')->limit(6)->get();
        $recent = (clone $shipments)->with(['carrier', 'origin', 'destination'])->latest()->limit(5)->get();

        return view('dashboard', compact('total', 'inTransit', 'delayed', 'openExceptions', 'delayRate', 'exceptionRate', 'byStatus', 'byCarrier', 'recent'));
    }
}
