<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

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

    public const SERVICE_TYPES = ['REGULAR', 'EXPRESS', 'CARGO_HEAVY'];

    public const PAYMENT_METHODS = ['CASH', 'TRANSFER', 'QRIS', 'VIRTUAL_ACCOUNT'];

    public const PAYMENT_STATUSES = ['UNPAID', 'PAID'];

    protected $fillable = [
        'shipment_number', 'invoice_number', 'customer_id', 'carrier_id',
        'origin_location_id', 'destination_location_id',
        'sender_name', 'sender_phone', 'sender_address',
        'recipient_name', 'recipient_phone', 'recipient_address',
        'cargo_type', 'service_type', 'weight_kg', 'volume_m3', 'dimensions_cm',
        'base_rate', 'insurance_fee', 'tax_amount', 'total_amount',
        'payment_method', 'payment_status', 'paid_at', 'public_token',
        'expected_departure_at', 'expected_arrival_at', 'estimated_arrival_at', 'status',
    ];

    protected function casts(): array
    {
        return [
            'weight_kg' => 'decimal:2',
            'volume_m3' => 'decimal:3',
            'base_rate' => 'decimal:2',
            'insurance_fee' => 'decimal:2',
            'tax_amount' => 'decimal:2',
            'total_amount' => 'decimal:2',
            'paid_at' => 'datetime',
            'expected_departure_at' => 'datetime',
            'expected_arrival_at' => 'datetime',
            'estimated_arrival_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Shipment $shipment): void {
            if (empty($shipment->invoice_number)) {
                do {
                    $invoice = 'INV-'.now()->format('ymd').'-'.Str::upper(Str::random(6));
                } while (static::where('invoice_number', $invoice)->exists());
                $shipment->invoice_number = $invoice;
            }

            if (empty($shipment->public_token)) {
                $shipment->public_token = Str::random(32);
            }

            if (empty($shipment->service_type)) {
                $shipment->service_type = 'REGULAR';
            }

            if (empty($shipment->payment_method)) {
                $shipment->payment_method = 'TRANSFER';
            }

            if (empty($shipment->payment_status)) {
                $shipment->payment_status = 'UNPAID';
            }
        });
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
