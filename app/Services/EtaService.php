<?php

namespace App\Services;

use App\Models\Shipment;

class EtaService
{
    public function assess(Shipment $shipment): array
    {
        $eta = $shipment->estimated_arrival_at ?? $shipment->expected_arrival_at;
        $delayMinutes = $eta->gt($shipment->expected_arrival_at)
            ? (int) $shipment->expected_arrival_at->diffInMinutes($eta)
            : 0;
        $hoursLate = $delayMinutes / 60;
        $threshold = max(0, (int) config('cargotrace.delay_threshold_hours', 12));

        return [
            'eta' => $eta,
            'expected_arrival_at' => $shipment->expected_arrival_at,
            'is_delayed' => $eta->gt($shipment->expected_arrival_at),
            'delay_minutes' => $delayMinutes,
            'severity' => $hoursLate <= 6 ? 'LOW' : ($hoursLate <= 24 ? 'MEDIUM' : 'HIGH'),
            'threshold_hours' => $threshold,
            'threshold_breached' => $hoursLate > $threshold,
        ];
    }
}
