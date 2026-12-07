<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\User;
use App\Notifications\ShipmentUpdateNotification;
use App\Services\BarcodeService;
use App\Services\EtaService;
use App\Services\ExceptionService;
use App\Services\PricingService;
use App\Services\ShipmentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ShipmentController extends Controller
{
    public function index(Request $request): View
    {
        $query = Shipment::with(['carrier', 'origin', 'destination', 'customer']);
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:80'],
            'status' => ['nullable', Rule::in(Shipment::STATUSES)],
            'carrier_id' => ['nullable', 'integer', 'exists:carriers,id'],
            'origin_location_id' => ['nullable', 'integer', 'exists:locations,id'],
            'destination_location_id' => ['nullable', 'integer', 'exists:locations,id'],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date'],
            'delayed' => ['nullable', Rule::in(['0', '1'])],
            'sort' => ['nullable', Rule::in(['created_at', 'expected_departure_at', 'expected_arrival_at', 'shipment_number'])],
            'direction' => ['nullable', Rule::in(['asc', 'desc'])],
        ]);
        if (! empty($filters['date_from']) && ! empty($filters['date_to']) && strtotime($filters['date_to']) < strtotime($filters['date_from'])) {
            throw ValidationException::withMessages(['date_to' => 'Tanggal akhir harus sama dengan atau sesudah tanggal awal.']);
        }
        if ($request->user()->role === 'customer') {
            $query->where('customer_id', $request->user()->id);
        }

        $query->when($filters['q'] ?? null, fn ($q, $value) => $q->where(function ($sub) use ($value) {
            $sub->where('shipment_number', 'like', '%'.$value.'%')
                ->orWhere('invoice_number', 'like', '%'.$value.'%');
        }))
            ->when($filters['status'] ?? null, fn ($q, $value) => $q->where('status', $value))
            ->when($filters['carrier_id'] ?? null, fn ($q, $value) => $q->where('carrier_id', $value))
            ->when($filters['origin_location_id'] ?? null, fn ($q, $value) => $q->where('origin_location_id', $value))
            ->when($filters['destination_location_id'] ?? null, fn ($q, $value) => $q->where('destination_location_id', $value))
            ->when($filters['date_from'] ?? null, fn ($q, $value) => $q->whereDate('expected_departure_at', '>=', $value))
            ->when($filters['date_to'] ?? null, fn ($q, $value) => $q->whereDate('expected_departure_at', '<=', $value));
        if (array_key_exists('delayed', $filters)) {
            $query->whereRaw('COALESCE(estimated_arrival_at, expected_arrival_at) '.($filters['delayed'] === '1' ? '>' : '<=').' expected_arrival_at');
        }

        $sort = $filters['sort'] ?? 'created_at';
        $direction = $filters['direction'] ?? 'desc';
        $shipments = $query->orderBy($sort, $direction)->paginate(12)->withQueryString();

        return view('shipments.index', [
            'shipments' => $shipments,
            'statusCounts' => Shipment::query()->when($request->user()->role === 'customer', fn ($q) => $q->where('customer_id', $request->user()->id))->selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status'),
            'carriers' => Carrier::where('is_active', true)->orderBy('name')->get(),
            'locations' => Location::orderBy('name')->get(),
            'statuses' => Shipment::STATUSES,
        ]);
    }

    public function create(Request $request, PricingService $pricing): View
    {
        abort_unless(in_array($request->user()->role, ['admin', 'operator'], true), 403);

        return view('shipments.create', [
            'customers' => User::where('role', 'customer')->orderBy('name')->get(),
            'carriers' => Carrier::where('is_active', true)->orderBy('name')->get(),
            'locations' => Location::orderBy('name')->get(),
            'tariffConfig' => $pricing->tariffConfig(),
        ]);
    }

    public function edit(Request $request, Shipment $shipment, PricingService $pricing): View
    {
        abort_unless(in_array($request->user()->role, ['admin', 'operator'], true), 403);

        return view('shipments.edit', [
            'shipment' => $shipment,
            'carriers' => Carrier::where('is_active', true)->orderBy('name')->get(),
            'locations' => Location::orderBy('name')->get(),
            'tariffConfig' => $pricing->tariffConfig(),
        ]);
    }

    public function update(Request $request, Shipment $shipment, PricingService $pricing): RedirectResponse
    {
        abort_unless(in_array($request->user()->role, ['admin', 'operator'], true), 403);
        $data = $request->validate([
            'carrier_id' => ['required', 'exists:carriers,id'],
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
            'weight_kg' => ['nullable', 'numeric', 'min:0'],
            'volume_m3' => ['nullable', 'numeric', 'min:0'],
            'dimensions_cm' => ['nullable', 'string', 'max:60'],
            'include_insurance' => ['nullable', 'boolean'],
            'payment_method' => ['nullable', Rule::in(Shipment::PAYMENT_METHODS)],
            'expected_departure_at' => ['required', 'date'],
            'expected_arrival_at' => ['required', 'date', 'after:expected_departure_at'],
            'estimated_arrival_at' => ['nullable', 'date'],
        ]);
        $this->ensureActiveReferences($data);

        $serviceType = $data['service_type'] ?? $shipment->service_type ?? 'REGULAR';
        $weightKg = (float) ($data['weight_kg'] ?? $shipment->weight_kg ?? 1);
        $includeInsurance = $request->has('include_insurance')
            ? $request->boolean('include_insurance')
            : ((float) $shipment->insurance_fee > 0);
        unset($data['include_insurance']);

        $calculated = $pricing->calculate($weightKg, $serviceType, $includeInsurance);
        $data = [
            ...$data,
            'service_type' => $serviceType,
            'base_rate' => $calculated['base_rate'],
            'insurance_fee' => $calculated['insurance_fee'],
            'tax_amount' => $calculated['tax_amount'],
            'total_amount' => $calculated['total_amount'],
        ];

        $before = $shipment->only(array_keys($data));
        $shipment->update($data);
        AuditLog::create(['user_id' => $request->user()->id, 'action' => 'shipment.updated', 'entity_type' => Shipment::class, 'entity_id' => $shipment->id, 'details' => ['before' => $before, 'after' => $data], 'ip_address' => $request->ip()]);

        return redirect()->route('shipments.show', $shipment)->with('success', __('Data shipment diperbarui.'));
    }

    public function destroy(Request $request, Shipment $shipment): RedirectResponse
    {
        abort_unless($request->user()->role === 'admin', 403);
        $reference = $shipment->shipment_number;
        $shipment->delete();
        AuditLog::create(['user_id' => $request->user()->id, 'action' => 'shipment.deleted', 'entity_type' => Shipment::class, 'entity_id' => $shipment->id, 'details' => ['shipment_number' => $reference], 'ip_address' => $request->ip()]);

        return redirect()->route('shipments.index')->with('success', __('Shipment diarsipkan.'));
    }

    public function store(Request $request, PricingService $pricing): RedirectResponse
    {
        abort_unless(in_array($request->user()->role, ['admin', 'operator'], true), 403);

        $rules = [
            'customer_id' => ['required', 'exists:users,id'],
            'carrier_id' => ['required', 'exists:carriers,id'],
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
            'weight_kg' => ['nullable', 'numeric', 'min:0', 'max:99999999.99'],
            'volume_m3' => ['nullable', 'numeric', 'min:0', 'max:9999999.999'],
            'dimensions_cm' => ['nullable', 'string', 'max:60'],
            'include_insurance' => ['nullable', 'boolean'],
            'payment_method' => ['nullable', Rule::in(Shipment::PAYMENT_METHODS)],
            'payment_status' => ['nullable', Rule::in(Shipment::PAYMENT_STATUSES)],
            'expected_departure_at' => ['required', 'date'],
            'expected_arrival_at' => ['required', 'date', 'after:expected_departure_at'],
            'items' => ['nullable', 'array', 'max:100'],
            'items.*.sku' => ['nullable', 'string', 'max:80'],
            'items.*.description' => ['required_with:items', 'string', 'max:255'],
            'items.*.quantity' => ['required_with:items', 'integer', 'min:1'],
            'items.*.unit' => ['nullable', 'string', 'max:24'],
            'items.*.unit_weight_kg' => ['nullable', 'numeric', 'min:0'],
            'items.*.volume_m3' => ['nullable', 'numeric', 'min:0'],
        ];
        $data = $request->validate($rules);
        $customerId = $data['customer_id'];
        $customer = User::whereKey($customerId)->where('role', 'customer')->first();
        abort_unless($customer !== null, 422, 'Akun pemilik shipment harus berperan sebagai customer.');
        unset($data['customer_id']);
        $this->ensureActiveReferences($data);
        $items = $data['items'] ?? [];
        unset($data['items'], $data['include_insurance']);

        $serviceType = $data['service_type'] ?? 'REGULAR';
        $weightKg = (float) ($data['weight_kg'] ?? 1);
        $includeInsurance = $request->boolean('include_insurance');
        $paymentMethod = $data['payment_method'] ?? 'TRANSFER';
        $paymentStatus = $data['payment_status'] ?? ($paymentMethod === 'CASH' ? 'PAID' : 'UNPAID');
        $paidAt = $paymentStatus === 'PAID' ? now() : null;

        $calculated = $pricing->calculate($weightKg, $serviceType, $includeInsurance);

        do {
            $number = 'CT-'.now()->format('ymd').'-'.Str::upper(Str::random(6));
        } while (Shipment::where('shipment_number', $number)->exists());

        do {
            $invoiceNumber = 'INV-'.now()->format('ymd').'-'.Str::upper(Str::random(6));
        } while (Shipment::where('invoice_number', $invoiceNumber)->exists());

        $shipment = DB::transaction(function () use ($data, $items, $number, $invoiceNumber, $request, $customerId, $customer, $serviceType, $paymentMethod, $paymentStatus, $paidAt, $calculated) {
            $shipment = Shipment::create([
                ...$data,
                'customer_id' => $customerId,
                'shipment_number' => $number,
                'invoice_number' => $invoiceNumber,
                'recipient_name' => $data['recipient_name'] ?? $customer->name,
                'service_type' => $serviceType,
                'base_rate' => $calculated['base_rate'],
                'insurance_fee' => $calculated['insurance_fee'],
                'tax_amount' => $calculated['tax_amount'],
                'total_amount' => $calculated['total_amount'],
                'payment_method' => $paymentMethod,
                'payment_status' => $paymentStatus,
                'paid_at' => $paidAt,
                'public_token' => Str::random(32),
            ]);
            $shipment->events()->create([
                'event_type' => 'CREATED',
                'occurred_at' => now(),
                'description' => 'Shipment dibuat oleh tim operasional untuk customer.',
                'created_by' => $request->user()->id,
            ]);
            if ($items) {
                $shipment->items()->createMany($items);
            }
            AuditLog::create([
                'user_id' => $request->user()->id,
                'action' => 'shipment.created',
                'entity_type' => Shipment::class,
                'entity_id' => $shipment->id,
                'details' => [
                    'shipment_number' => $number,
                    'invoice_number' => $invoiceNumber,
                    'total_amount' => $calculated['total_amount'],
                    'payment_status' => $paymentStatus,
                    'item_count' => count($items),
                ],
                'ip_address' => $request->ip(),
            ]);

            return $shipment->fresh(['customer']);
        });
        $shipment->customer->notify(new ShipmentUpdateNotification($shipment, 'Shipment dibuat', "Shipment {$number} sudah terdaftar di CargoTrace."));

        return redirect()->route('shipments.receipt', $shipment)->with('success', __('Shipment berhasil dibuat dan struk pembayaran siap dicetak.'));
    }

    public function show(Request $request, Shipment $shipment, EtaService $eta): View
    {
        $this->ensureVisible($request, $shipment);
        $shipment->load(['carrier', 'origin', 'destination', 'customer', 'items', 'events.location', 'events.creator', 'exceptions.creator']);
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

        return view('shipments.show', [
            'shipment' => $shipment,
            'eta' => $eta->assess($shipment),
            'mapPoints' => $mapPoints,
            'locations' => Location::orderBy('name')->get(),
        ]);
    }

    public function receipt(Request $request, Shipment $shipment, BarcodeService $barcode): View
    {
        $this->ensureVisible($request, $shipment);
        $shipment->load(['carrier', 'origin', 'destination', 'customer', 'items']);

        return view('shipments.receipt', [
            'shipment' => $shipment,
            'barcodeSvg' => $barcode->code128Svg($shipment->shipment_number),
            'publicMode' => false,
        ]);
    }

    public function confirmPayment(Request $request, Shipment $shipment): RedirectResponse
    {
        abort_unless(in_array($request->user()->role, ['admin', 'operator'], true), 403);

        if ($shipment->payment_status !== 'PAID') {
            $shipment->update([
                'payment_status' => 'PAID',
                'paid_at' => now(),
            ]);

            AuditLog::create([
                'user_id' => $request->user()->id,
                'action' => 'shipment.payment_confirmed',
                'entity_type' => Shipment::class,
                'entity_id' => $shipment->id,
                'details' => [
                    'shipment_number' => $shipment->shipment_number,
                    'invoice_number' => $shipment->invoice_number,
                    'total_amount' => $shipment->total_amount,
                    'confirmed_by_role' => $request->user()->role,
                ],
                'ip_address' => $request->ip(),
            ]);

            if ($request->user()->role !== 'customer') {
                $shipment->customer->notify(new ShipmentUpdateNotification(
                    $shipment,
                    'Pembayaran Dikonfirmasi',
                    "Pembayaran untuk shipment {$shipment->shipment_number} telah berstatus LUNAS."
                ));
            }
        }

        return back()->with('success', __('Status pembayaran berhasil diperbarui menjadi Lunas.'));
    }

    public function transition(Request $request, Shipment $shipment, ShipmentService $service): RedirectResponse
    {
        abort_unless(in_array($request->user()->role, ['admin', 'operator'], true), 403);
        $data = $request->validate([
            'status' => ['required', Rule::in(Shipment::STATUSES)],
            'occurred_at' => ['required', 'date'],
            'location_id' => ['nullable', 'exists:locations,id'],
            'description' => ['nullable', 'string', 'max:1000'],
            'estimated_arrival_at' => ['nullable', 'date'],
        ]);
        $service->transition($shipment, $data['status'], $request->user(), $data);

        return back()->with('success', __('Status shipment berhasil diperbarui.'));
    }

    public function tracking(Request $request, Shipment $shipment, ShipmentService $service): RedirectResponse
    {
        abort_unless(in_array($request->user()->role, ['admin', 'operator'], true), 403);
        $data = $request->validate([
            'event_type' => ['required', 'string', 'max:24'],
            'occurred_at' => ['required', 'date'],
            'location_id' => ['nullable', 'exists:locations,id'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90', 'required_with:longitude'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180', 'required_with:latitude'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);
        $service->recordEvent($shipment, $request->user(), $data);

        return back()->with('success', __('Tracking event berhasil ditambahkan.'));
    }

    public function openException(Request $request, Shipment $shipment, ExceptionService $service): RedirectResponse
    {
        abort_unless(in_array($request->user()->role, ['admin', 'operator'], true), 403);
        $data = $request->validate([
            'type' => ['required', Rule::in(ShipmentException::TYPES)],
            'severity' => ['required', Rule::in(ShipmentException::SEVERITIES)],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);
        $service->open($shipment, $request->user(), $data);

        return back()->with('success', __('Exception berhasil dicatat.'));
    }

    public function updateException(Request $request, ShipmentException $exception, ExceptionService $service): RedirectResponse
    {
        abort_unless(in_array($request->user()->role, ['admin', 'operator'], true), 403);
        $data = $request->validate([
            'status' => ['required', Rule::in(ShipmentException::STATUSES)],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);
        $service->update($exception, $request->user(), $data['status'], $data['description'] ?? null);

        return back()->with('success', __('Status exception diperbarui.'));
    }

    private function ensureVisible(Request $request, Shipment $shipment): void
    {
        if ($request->user()->role === 'customer' && $shipment->customer_id !== $request->user()->id) {
            abort(404);
        }
    }

    private function ensureActiveReferences(array $data): void
    {
        abort_unless(Carrier::whereKey($data['carrier_id'])->where('is_active', true)->exists(), 422, 'Carrier tidak aktif atau tidak tersedia.');
        abort_unless(Location::whereKey($data['origin_location_id'])->exists(), 422, 'Lokasi asal tidak tersedia.');
        abort_unless(Location::whereKey($data['destination_location_id'])->exists(), 422, 'Lokasi tujuan tidak tersedia.');
    }
}
