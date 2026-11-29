<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\Shipment;
use App\Models\TrackingEvent;
use App\Models\User;
use App\Notifications\ShipmentUpdateNotification;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ShipmentService
{
    public function transition(Shipment $shipment, string $nextStatus, User $actor, array $event = []): Shipment
    {
        $nextStatus = strtoupper($nextStatus);
        $occurredAt = Carbon::parse($event['occurred_at'] ?? now());
        return DB::transaction(function () use ($shipment, $nextStatus, $actor, $event, $occurredAt) {
            $shipment = Shipment::query()->lockForUpdate()->findOrFail($shipment->id);
            $previousStatus = $shipment->status;
            $latestAt = $shipment->events()->max('occurred_at');
            if ($latestAt && $occurredAt->lt(Carbon::parse($latestAt))) {
                throw ValidationException::withMessages(['occurred_at' => 'Waktu status tidak boleh lebih awal dari tracking event sebelumnya.']);
            }

            $allowed = Shipment::TRANSITIONS[$previousStatus] ?? [];
            if (! in_array($nextStatus, $allowed, true)) {
                throw ValidationException::withMessages(['status' => "Transisi status dari {$previousStatus} ke {$nextStatus} tidak diizinkan."]);
            }

            $shipment->status = $nextStatus;
            if (array_key_exists('estimated_arrival_at', $event)) {
                $shipment->estimated_arrival_at = $event['estimated_arrival_at'];
            }
            $shipment->save();

            TrackingEvent::create([
                'shipment_id' => $shipment->id,
                'event_type' => $nextStatus,
                'occurred_at' => $occurredAt,
                'location_id' => $event['location_id'] ?? null,
                'latitude' => $event['latitude'] ?? null,
                'longitude' => $event['longitude'] ?? null,
                'description' => $event['description'] ?? "Status shipment berubah menjadi {$nextStatus}.",
                'created_by' => $actor->id,
            ]);

            AuditLog::create([
                'user_id' => $actor->id,
                'action' => 'shipment.status_changed',
                'entity_type' => Shipment::class,
                'entity_id' => $shipment->id,
                'details' => ['from' => $previousStatus, 'to' => $nextStatus],
            ]);

            $shipment = $shipment->fresh(['carrier', 'origin', 'destination', 'customer']);
            $shipment->customer->notify(new ShipmentUpdateNotification($shipment, 'Status shipment berubah', "Status shipment {$shipment->shipment_number} sekarang {$nextStatus}."));

            return $shipment;
        });
    }

    public function recordEvent(Shipment $shipment, User $actor, array $data): TrackingEvent
    {
        return DB::transaction(function () use ($shipment, $actor, $data) {
            $shipment = Shipment::query()->lockForUpdate()->findOrFail($shipment->id);
            $occurredAt = Carbon::parse($data['occurred_at']);
            $latestAt = $shipment->events()->max('occurred_at');
            if ($latestAt && $occurredAt->lt(Carbon::parse($latestAt))) {
                throw ValidationException::withMessages(['occurred_at' => 'Waktu event tidak boleh lebih awal dari tracking event sebelumnya.']);
            }

            $event = $shipment->events()->create([
                ...$data,
                'occurred_at' => $occurredAt,
                'created_by' => $actor->id,
            ]);

            if (in_array($event->event_type, Shipment::STATUSES, true) && $event->event_type !== $shipment->status) {
                $allowed = Shipment::TRANSITIONS[$shipment->status] ?? [];
                if (! in_array($event->event_type, $allowed, true)) {
                    throw ValidationException::withMessages(['event_type' => 'Event tersebut menghasilkan transisi status yang tidak valid.']);
                }
                $shipment->update(['status' => $event->event_type]);
            }

            AuditLog::create([
                'user_id' => $actor->id,
                'action' => 'tracking_event.created',
                'entity_type' => Shipment::class,
                'entity_id' => $shipment->id,
                'details' => ['event_type' => $event->event_type, 'occurred_at' => $occurredAt->toIso8601String()],
            ]);

            $shipment->customer->notify(new ShipmentUpdateNotification($shipment, 'Tracking diperbarui', "Ada update tracking baru untuk shipment {$shipment->shipment_number}."));

            return $event->load('location');
        });
    }
}
