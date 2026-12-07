<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Services\ExceptionService;
use App\Services\PricingService;
use App\Services\ShipmentService;
use App\Notifications\ShipmentUpdateNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ShipmentController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Shipment::with(['carrier', 'origin', 'destination']);
        if ($request->user()->role === 'customer') {
            $query->where('customer_id', $request->user()->id);
        }
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:80'],
            'status' => ['nullable', Rule::in(Shipment::STATUSES)],
            'carrier_id' => ['nullable', 'integer', 'exists:carriers,id'],
            'origin_location_id' => ['nullable', 'integer', 'exists:locations,id'],
            'destination_location_id' => ['nullable', 'integer', 'exists:locations,id'],
            'date_from' => ['nullable', 'date'], 'date_to' => ['nullable', 'date'],
            'delayed' => ['nullable', Rule::in(['0', '1'])],
            'sort' => ['nullable', Rule::in(['created_at', 'expected_departure_at', 'expected_arrival_at', 'shipment_number'])],
            'direction' => ['nullable', Rule::in(['asc', 'desc'])],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:50'],
        ]);
        if (! empty($filters['date_from']) && ! empty($filters['date_to']) && strtotime($filters['date_to']) < strtotime($filters['date_from'])) {
            throw ValidationException::withMessages(['date_to' => 'Tanggal akhir harus sama dengan atau sesudah tanggal awal.']);
        }
        $query->when($filters['q'] ?? null, fn ($builder, $q) => $builder->where('shipment_number', 'like', "%{$q}%"))
            ->when($filters['status'] ?? null, fn ($builder, $status) => $builder->where('status', $status))
            ->when($filters['carrier_id'] ?? null, fn ($builder, $carrier) => $builder->where('carrier_id', $carrier))
            ->when($filters['origin_location_id'] ?? null, fn ($builder, $origin) => $builder->where('origin_location_id', $origin))
            ->when($filters['destination_location_id'] ?? null, fn ($builder, $destination) => $builder->where('destination_location_id', $destination))
            ->when($filters['date_from'] ?? null, fn ($builder, $date) => $builder->whereDate('expected_departure_at', '>=', $date))
            ->when($filters['date_to'] ?? null, fn ($builder, $date) => $builder->whereDate('expected_departure_at', '<=', $date));
        if (array_key_exists('delayed', $filters)) {
            $query->whereRaw('COALESCE(estimated_arrival_at, expected_arrival_at) '.($filters['delayed'] === '1' ? '>' : '<=').' expected_arrival_at');
        }

        $page = $query->orderBy($filters['sort'] ?? 'created_at', $filters['direction'] ?? 'desc')->paginate($filters['per_page'] ?? 15);

        return response()->json(['data' => $page->items(), 'meta' => [
            'current_page' => $page->currentPage(), 'last_page' => $page->lastPage(), 'per_page' => $page->perPage(), 'total' => $page->total(),
        ]]);
    }

    public function store(Request $request, PricingService $pricing): JsonResponse
    {
        abort_unless(in_array($request->user()->role, ['admin', 'operator'], true), 403);
        $data = $request->validate([
            'customer_id' => ['required', 'exists:users,id'], 'carrier_id' => ['required', 'exists:carriers,id'],
            'origin_location_id' => ['required', 'exists:locations,id', 'different:destination_location_id'],
            'destination_location_id' => ['required', 'exists:locations,id'],
            'sender_name' => ['nullable', 'string', 'max:120'],
            'sender_phone' => ['nullable', 'string', 'max:40'],
            'sender_address' => ['nullable', 'string', 'max:500'],
            'recipient_name' => ['nullable', 'string', 'max:120'],
            'recipient_phone' => ['nullable', 'string', 'max:40'],
            'recipient_address' => ['nullable', 'string', 'max:500'],
            'cargo_type' => ['required', 'string', 'max:120'],
            'service_type' => ['nullable', Rule::in(Shipment::SERVICE_TYPES)],
            'weight_kg' => ['nullable', 'numeric', 'min:0'], 'volume_m3' => ['nullable', 'numeric', 'min:0'],
            'dimensions_cm' => ['nullable', 'string', 'max:60'],
            'include_insurance' => ['nullable', 'boolean'],
            'payment_method' => ['nullable', Rule::in(Shipment::PAYMENT_METHODS)],
            'payment_status' => ['nullable', Rule::in(Shipment::PAYMENT_STATUSES)],
            'expected_departure_at' => ['required', 'date'], 'expected_arrival_at' => ['required', 'date', 'after:expected_departure_at'],
            'items' => ['nullable', 'array', 'max:100'], 'items.*.sku' => ['nullable', 'string', 'max:80'],
            'items.*.description' => ['required_with:items', 'string', 'max:255'], 'items.*.quantity' => ['required_with:items', 'integer', 'min:1'],
            'items.*.unit' => ['nullable', 'string', 'max:24'], 'items.*.unit_weight_kg' => ['nullable', 'numeric', 'min:0'], 'items.*.volume_m3' => ['nullable', 'numeric', 'min:0'],
        ]);
        abort_unless(\App\Models\User::whereKey($data['customer_id'])->where('role', 'customer')->exists(), 422);
        abort_unless(Carrier::whereKey($data['carrier_id'])->where('is_active', true)->exists(), 422, 'Carrier tidak aktif atau tidak tersedia.');
        abort_unless(Location::whereKey($data['origin_location_id'])->exists(), 422, 'Lokasi asal tidak tersedia.');
        abort_unless(Location::whereKey($data['destination_location_id'])->exists(), 422, 'Lokasi tujuan tidak tersedia.');
        $items = $data['items'] ?? [];
        unset($data['items'], $data['include_insurance']);
        $serviceType = $data['service_type'] ?? 'REGULAR';
        $weightKg = (float) ($data['weight_kg'] ?? 1);
        $includeInsurance = $request->boolean('include_insurance');
        $paymentMethod = $data['payment_method'] ?? 'TRANSFER';
        $paymentStatus = $data['payment_status'] ?? ($paymentMethod === 'CASH' ? 'PAID' : 'UNPAID');
        $calculated = $pricing->calculate($weightKg, $serviceType, $includeInsurance);

        do { $number = 'CT-'.now()->format('ymd').'-'.Str::upper(Str::random(6)); } while (Shipment::where('shipment_number', $number)->exists());
        do { $invoiceNumber = 'INV-'.now()->format('ymd').'-'.Str::upper(Str::random(6)); } while (Shipment::where('invoice_number', $invoiceNumber)->exists());
        $shipment = DB::transaction(function () use ($data, $items, $number, $invoiceNumber, $request, $serviceType, $paymentMethod, $paymentStatus, $calculated) {
            $shipment = Shipment::create([
                ...$data,
                'shipment_number' => $number,
                'invoice_number' => $invoiceNumber,
                'service_type' => $serviceType,
                'base_rate' => $calculated['base_rate'],
                'insurance_fee' => $calculated['insurance_fee'],
                'tax_amount' => $calculated['tax_amount'],
                'total_amount' => $calculated['total_amount'],
                'payment_method' => $paymentMethod,
                'payment_status' => $paymentStatus,
                'paid_at' => $paymentStatus === 'PAID' ? now() : null,
                'public_token' => Str::random(32),
            ]);
            $shipment->events()->create([
                'event_type' => 'CREATED',
                'occurred_at' => now(),
                'description' => 'Shipment dibuat oleh tim operasional untuk customer.',
                'created_by' => $request->user()->id,
            ]);
            if ($items) { $shipment->items()->createMany($items); }
            AuditLog::create(['user_id' => $request->user()->id, 'action' => 'shipment.created', 'entity_type' => Shipment::class, 'entity_id' => $shipment->id, 'details' => ['shipment_number' => $number, 'invoice_number' => $invoiceNumber, 'total_amount' => $calculated['total_amount'], 'item_count' => count($items)], 'ip_address' => $request->ip()]);

            return $shipment->fresh(['customer', 'items', 'carrier', 'origin', 'destination']);
        });
        $shipment->customer->notify(new ShipmentUpdateNotification($shipment, 'Shipment dibuat', "Shipment {$number} sudah terdaftar di CargoTrace."));

        return response()->json(['data' => $shipment->load(['carrier', 'origin', 'destination'])], 201);
    }

    public function show(Request $request, Shipment $shipment): JsonResponse
    {
        $this->ensureVisible($request, $shipment);

        return response()->json(['data' => $shipment->load(['carrier', 'origin', 'destination', 'items', 'events.location', 'exceptions'])]);
    }

    public function update(Request $request, Shipment $shipment): JsonResponse
    {
        abort_unless(in_array($request->user()->role, ['admin', 'operator'], true), 403);
        $data = $request->validate([
            'cargo_type' => ['sometimes', 'string', 'max:120'], 'weight_kg' => ['sometimes', 'nullable', 'numeric', 'min:0'],
            'volume_m3' => ['sometimes', 'nullable', 'numeric', 'min:0'], 'expected_departure_at' => ['sometimes', 'nullable', 'date'],
            'expected_arrival_at' => ['sometimes', 'date'],
            'estimated_arrival_at' => ['sometimes', 'nullable', 'date'],
        ]);
        $departure = array_key_exists('expected_departure_at', $data)
            ? ($data['expected_departure_at'] ? Carbon::parse($data['expected_departure_at']) : null)
            : $shipment->expected_departure_at;
        $arrival = array_key_exists('expected_arrival_at', $data)
            ? Carbon::parse($data['expected_arrival_at'])
            : $shipment->expected_arrival_at;
        if ($departure && $arrival && $arrival->lessThanOrEqualTo($departure)) {
            throw ValidationException::withMessages(['expected_arrival_at' => 'Perkiraan tiba harus sesudah perkiraan keberangkatan.']);
        }
        $shipment->update($data);
        AuditLog::create(['user_id' => $request->user()->id, 'action' => 'shipment.updated', 'entity_type' => Shipment::class, 'entity_id' => $shipment->id, 'details' => $data, 'ip_address' => $request->ip()]);

        return response()->json(['data' => $shipment->fresh(['carrier', 'origin', 'destination'])]);
    }

    public function destroy(Request $request, Shipment $shipment): JsonResponse
    {
        abort_unless($request->user()->role === 'admin', 403);
        $shipment->delete();
        AuditLog::create(['user_id' => $request->user()->id, 'action' => 'shipment.deleted', 'entity_type' => Shipment::class, 'entity_id' => $shipment->id, 'ip_address' => $request->ip()]);

        return response()->json(['message' => 'Shipment dihapus.']);
    }

    public function tracking(Request $request, Shipment $shipment, ShipmentService $service): JsonResponse
    {
        $this->ensureVisible($request, $shipment);

        return response()->json(['data' => $shipment->events()->with(['location', 'creator'])->get()]);
    }

    public function addTracking(Request $request, Shipment $shipment, ShipmentService $service): JsonResponse
    {
        abort_unless(in_array($request->user()->role, ['admin', 'operator'], true), 403);
        $data = $request->validate([
            'event_type' => ['required', 'string', 'max:24'], 'occurred_at' => ['required', 'date'],
            'location_id' => ['nullable', 'exists:locations,id'], 'latitude' => ['nullable', 'numeric', 'between:-90,90', 'required_with:longitude'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180', 'required_with:latitude'], 'description' => ['nullable', 'string', 'max:1000'],
        ]);

        return response()->json(['data' => $service->recordEvent($shipment, $request->user(), $data)], 201);
    }

    public function exceptions(Request $request, Shipment $shipment): JsonResponse
    {
        $this->ensureVisible($request, $shipment);

        return response()->json(['data' => $shipment->exceptions()->latest()->get()]);
    }

    public function addException(Request $request, Shipment $shipment, ExceptionService $service): JsonResponse
    {
        abort_unless(in_array($request->user()->role, ['admin', 'operator'], true), 403);
        $data = $request->validate([
            'type' => ['required', Rule::in(ShipmentException::TYPES)], 'severity' => ['required', Rule::in(ShipmentException::SEVERITIES)],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        return response()->json(['data' => $service->open($shipment, $request->user(), $data)], 201);
    }

    public function updateException(Request $request, ShipmentException $exception, ExceptionService $service): JsonResponse
    {
        abort_unless(in_array($request->user()->role, ['admin', 'operator'], true), 403);
        $data = $request->validate(['status' => ['required', Rule::in(ShipmentException::STATUSES)], 'description' => ['nullable', 'string', 'max:2000']]);

        return response()->json(['data' => $service->update($exception, $request->user(), $data['status'], $data['description'] ?? null)]);
    }

    public function carriers(Request $request): JsonResponse
    {
        $query = Carrier::query()->where('is_active', true)->orderBy('name');
        if ($request->user()->role === 'admin') { $query = Carrier::query()->orderBy('name'); }

        return response()->json(['data' => $query->paginate(20)]);
    }

    public function addCarrier(Request $request): JsonResponse
    {
        abort_unless($request->user()->role === 'admin', 403);
        $data = $request->validate(['name' => ['required', 'string', 'max:160'], 'code' => ['required', 'alpha_dash', 'max:32', 'unique:carriers,code'], 'contact_email' => ['nullable', 'email'], 'phone' => ['nullable', 'string', 'max:32']]);
        $carrier = Carrier::create($data);
        AuditLog::create(['user_id' => $request->user()->id, 'action' => 'carrier.created', 'entity_type' => Carrier::class, 'entity_id' => $carrier->id, 'details' => ['code' => $carrier->code], 'ip_address' => $request->ip()]);

        return response()->json(['data' => $carrier], 201);
    }

    public function locations(Request $request): JsonResponse
    {
        $query = Location::query()->orderBy('name');

        return response()->json(['data' => $query->paginate(30)]);
    }

    public function addLocation(Request $request): JsonResponse
    {
        abort_unless($request->user()->role === 'admin', 403);
        $data = $request->validate(['name' => ['required', 'string', 'max:160'], 'city' => ['nullable', 'string', 'max:100'], 'country' => ['nullable', 'string', 'size:2'], 'latitude' => ['nullable', 'numeric', 'between:-90,90'], 'longitude' => ['nullable', 'numeric', 'between:-180,180']]);
        $location = Location::create($data);
        AuditLog::create(['user_id' => $request->user()->id, 'action' => 'location.created', 'entity_type' => Location::class, 'entity_id' => $location->id, 'details' => ['name' => $location->name], 'ip_address' => $request->ip()]);

        return response()->json(['data' => $location], 201);
    }

    private function ensureVisible(Request $request, Shipment $shipment): void
    {
        if ($request->user()->role === 'customer' && $shipment->customer_id !== $request->user()->id) {
            abort(404);
        }
    }
}
