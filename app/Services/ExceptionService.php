<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\User;
use App\Notifications\ShipmentUpdateNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ExceptionService
{
    public function open(Shipment $shipment, User $actor, array $data): ShipmentException
    {
        return DB::transaction(function () use ($shipment, $actor, $data) {
            $exception = $shipment->exceptions()->create([
                ...$data,
                'status' => 'OPEN',
                'detected_at' => $data['detected_at'] ?? now(),
                'created_by' => $actor->id,
            ]);

            AuditLog::create([
                'user_id' => $actor->id,
                'action' => 'shipment_exception.created',
                'entity_type' => ShipmentException::class,
                'entity_id' => $exception->id,
                'details' => ['shipment_id' => $shipment->id, 'type' => $exception->type, 'severity' => $exception->severity],
            ]);

            $shipment->customer->notify(new ShipmentUpdateNotification($shipment, 'Exception shipment', "Exception {$exception->type} tercatat untuk shipment {$shipment->shipment_number}."));

            return $exception;
        });
    }

    public function update(ShipmentException $exception, User $actor, string $status, ?string $description = null): ShipmentException
    {
        if (! in_array($status, ShipmentException::STATUSES, true)) {
            throw ValidationException::withMessages(['status' => 'Status exception tidak valid.']);
        }

        return DB::transaction(function () use ($exception, $actor, $status, $description) {
            $previous = $exception->status;
            $exception->status = $status;
            if ($description !== null) {
                $exception->description = $description;
            }
            $exception->resolved_at = $status === 'RESOLVED' ? ($exception->resolved_at ?? now()) : null;
            $exception->save();

            AuditLog::create([
                'user_id' => $actor->id,
                'action' => 'shipment_exception.status_changed',
                'entity_type' => ShipmentException::class,
                'entity_id' => $exception->id,
                'details' => ['from' => $previous, 'to' => $status],
            ]);

            if ($previous !== $status) {
                $shipment = $exception->shipment;
                $shipment->customer->notify(new ShipmentUpdateNotification($shipment, 'Exception diperbarui', "Status exception {$exception->type} untuk {$shipment->shipment_number} sekarang {$status}."));
            }

            return $exception;
        });
    }
}
