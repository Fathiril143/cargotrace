<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Shipment extends Model
{
    use SoftDeletes;

    public const STATUSES = ['CREATED', 'BOOKED', 'PICKED_UP', 'IN_TRANSIT', 'DELIVERED'];

    public const TRANSITIONS = [
        'CREATED' => ['BOOKED'],
        'BOOKED' => ['PICKED_UP'],
        'PICKED_UP' => ['IN_TRANSIT'],
        'IN_TRANSIT' => ['DELIVERED'],
        'DELIVERED' => [],
    ];

    protected $fillable = [
        'shipment_number', 'customer_id', 'carrier_id', 'origin_location_id', 'destination_location_id',
        'cargo_type', 'weight_kg', 'volume_m3', 'expected_departure_at', 'expected_arrival_at',
        'estimated_arrival_at', 'status',
    ];

    protected function casts(): array
    {
        return [
            'weight_kg' => 'decimal:2',
            'volume_m3' => 'decimal:3',
            'expected_departure_at' => 'datetime',
            'expected_arrival_at' => 'datetime',
            'estimated_arrival_at' => 'datetime',
        ];
    }

    public function customer(): BelongsTo { return $this->belongsTo(User::class, 'customer_id'); }
    public function carrier(): BelongsTo { return $this->belongsTo(Carrier::class); }
    public function origin(): BelongsTo { return $this->belongsTo(Location::class, 'origin_location_id'); }
    public function destination(): BelongsTo { return $this->belongsTo(Location::class, 'destination_location_id'); }
    public function events(): HasMany { return $this->hasMany(TrackingEvent::class)->orderBy('occurred_at'); }
    public function exceptions(): HasMany { return $this->hasMany(ShipmentException::class); }
    public function items(): HasMany { return $this->hasMany(ShipmentItem::class); }

    public function latestEvent(): HasMany
    {
        return $this->hasMany(TrackingEvent::class)->latestOfMany('occurred_at');
    }
}
