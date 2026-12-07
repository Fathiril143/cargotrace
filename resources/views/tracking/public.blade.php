@extends('layouts.app', ['title' => __('Cek Resi & Tracking Publik')])

@section('head')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
<style>
    .public-topbar {
        height: 64px;
        background: #FFFFFF;
        border-bottom: 1px solid var(--border-subtle);
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 28px;
        position: sticky;
        top: 0;
        z-index: 30;
    }
    .track-hero {
        background: #FFFFFF;
        border: 1px solid var(--border-subtle);
        border-top: 4px solid var(--primary);
        border-radius: var(--radius-lg);
        padding: 28px;
        box-shadow: var(--shadow-card);
        margin-bottom: 24px;
    }
    .track-search-bar {
        display: flex;
        gap: 10px;
        margin-top: 16px;
        flex-wrap: wrap;
    }
    .track-search-bar input {
        flex: 1;
        min-width: 240px;
        min-height: 44px;
        padding: 10px 14px;
        border: 1px solid var(--border-subtle);
        border-radius: var(--radius-sm);
        font-family: 'JetBrains Mono', monospace;
        font-size: 14px;
    }
    #shipment-map {
        width: 100%;
        height: 400px;
        border-radius: var(--radius-md);
        border: 1px solid var(--border-subtle);
        z-index: 1;
    }
    .stepper-list {
        position: relative;
        padding-left: 32px;
        margin-top: 16px;
    }
    .stepper-list::before {
        content: '';
        position: absolute;
        top: 12px;
        bottom: 12px;
        left: 11px;
        width: 2px;
        background: var(--border-subtle);
    }
    .stepper-item {
        position: relative;
        padding-bottom: 20px;
    }
    .stepper-item:last-child {
        padding-bottom: 0;
    }
    .stepper-marker {
        position: absolute;
        left: -32px;
        top: 2px;
        width: 24px;
        height: 24px;
        border-radius: 50%;
        background: var(--primary);
        color: #FFFFFF;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 0 0 3px #EFF6FF;
    }
    .stepper-content {
        background: var(--bg-page);
        border: 1px solid var(--border-subtle);
        border-radius: var(--radius-md);
        padding: 14px 16px;
    }
</style>
@endsection

@section('body')
@php
    $statusLabels = [
        'CREATED' => __('Menunggu diproses'),
        'BOOKED' => __('Sudah dipesan'),
        'PICKED_UP' => __('Sudah dijemput'),
        'IN_TRANSIT' => __('Dalam perjalanan'),
        'DELIVERED' => __('Terkirim'),
    ];
@endphp

<div style="min-height:100vh;display:flex;flex-direction:column;">
    <header class="public-topbar">
        <a class="brand-container" href="{{ route('public.track') }}" style="padding:0;border:none;margin:0;">
            <div class="brand-icon">
                <i data-lucide="box" style="width:20px;height:20px;stroke-width:2.2px;"></i>
            </div>
            <div class="brand-text">
                <div class="brand-title">Cargo<span>Trace</span></div>
                <div class="brand-badge">{{ __('Logistics Visibility') }}</div>
            </div>
        </a>

        <div style="display:flex;align-items:center;gap:12px;">
            @include('layouts.lang-switcher')
            @auth
                <a href="{{ route('dashboard') }}" class="button button-secondary button-sm">{{ __('Ringkasan') }}</a>
            @else
                <a href="{{ route('login') }}" class="button button-sm">{{ __('Masuk') }}</a>
            @endauth
        </div>
    </header>

    <main class="main" style="flex:1;">
        <section class="content" style="max-width:1040px;">
            <div class="track-hero">
                <div class="welcome-badge">
                    <i data-lucide="compass" style="width:13px;height:13px;"></i>
                    <span>{{ __('Cek Resi & Tracking Publik') }}</span>
                </div>
                <h1 class="headline">{{ __('Lacak Pengiriman') }}</h1>
                <p class="lead">{{ __('Masukkan Nomor Resi atau Nomor Invoice') }}</p>

                <form method="get" action="{{ route('public.track') }}" class="track-search-bar">
                    <input
                        type="search"
                        name="q"
                        value="{{ $query }}"
                        placeholder="CT-261207-XXXXXX / INV-261207-XXXXXX"
                        required
                    >
                    <button type="submit" class="button" style="min-height:44px;padding:0 22px;">
                        <i data-lucide="search" style="width:16px;height:16px;"></i>
                        <span>{{ __('Lacak Sekarang') }}</span>
                    </button>
                </form>
            </div>

            @if($notFound)
                <div class="alert">
                    <i data-lucide="alert-circle" style="width:18px;height:18px;"></i>
                    <span>{{ __('Resi tidak ditemukan') }}</span>
                </div>
            @endif

            @if($shipment)
                @php
                    $isPaid = $shipment->payment_status === 'PAID';
                    $statusClass = match($shipment->status) {
                        'DELIVERED' => 'status-delivered',
                        'IN_TRANSIT' => 'status-in-transit',
                        default => 'status-pending'
                    };
                @endphp

                <div class="panel" style="margin-top:0;">
                    <div class="panel-header" style="flex-wrap:wrap;">
                        <div>
                            <div style="font-size:12px;color:var(--text-muted);">{{ __('Nomor Resi') }}</div>
                            <div class="font-mono" style="font-size:22px;font-weight:800;color:var(--text-heading);">
                                {{ $shipment->shipment_number }}
                            </div>
                        </div>
                        <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
                            <span class="status-pill {{ $statusClass }}">
                                {{ $statusLabels[$shipment->status] ?? $shipment->status }}
                            </span>
                            <span class="status-pill {{ $isPaid ? 'status-delivered' : 'status-pending' }}">
                                {{ $isPaid ? __('LUNAS') : __('BELUM BAYAR') }}
                            </span>
                        </div>
                    </div>

                    <div class="kpi-grid" style="margin-bottom:20px;">
                        <div class="kpi-card" style="min-height:95px;">
                            <div class="kpi-label">{{ __('Rute Perjalanan') }}</div>
                            <div style="font-weight:700;color:var(--text-heading);margin-top:8px;">
                                {{ $shipment->origin->city ?? $shipment->origin->name }} -> {{ $shipment->destination->city ?? $shipment->destination->name }}
                            </div>
                        </div>
                        <div class="kpi-card" style="min-height:95px;">
                            <div class="kpi-label">{{ __('Jasa Pengiriman (Carrier)') }}</div>
                            <div style="font-weight:700;color:var(--text-heading);margin-top:8px;">{{ $shipment->carrier->name }}</div>
                        </div>
                        <div class="kpi-card" style="min-height:95px;">
                            <div class="kpi-label">{{ __('Estimasi Tiba (ETA)') }}</div>
                            <div class="font-mono" style="font-weight:700;color:var(--text-heading);margin-top:8px;">
                                {{ $eta['eta']->format('d M Y, H:i') }}
                            </div>
                        </div>
                        <div class="kpi-card" style="min-height:95px;">
                            <div class="kpi-label">{{ __('Total Tagihan') }}</div>
                            <div class="font-mono" style="font-weight:700;color:var(--primary);margin-top:8px;">
                                Rp {{ number_format((float) $shipment->total_amount, 0, ',', '.') }}
                            </div>
                        </div>
                    </div>

                    <!-- Live Route Map -->
                    <div style="margin-bottom:24px;">
                        <div style="font-size:14px;font-weight:700;color:var(--text-heading);margin-bottom:10px;display:flex;align-items:center;gap:8px;">
                            <i data-lucide="map" style="width:16px;height:16px;color:var(--primary);"></i>
                            <span>{{ __('Peta Lokasi') }}</span>
                        </div>
                        <div id="shipment-map"></div>
                        <p id="map-empty" style="margin-top:8px;display:none;font-size:12.5px;color:var(--text-muted);">
                            Koordinat lokasi belum tersedia.
                        </p>
                    </div>

                    <!-- Vertical Timeline Stepper -->
                    <div>
                        <div style="font-size:14px;font-weight:700;color:var(--text-heading);margin-bottom:10px;display:flex;align-items:center;gap:8px;">
                            <i data-lucide="milestone" style="width:16px;height:16px;color:var(--primary);"></i>
                            <span>{{ __('Riwayat Perjalanan') }}</span>
                        </div>
                        <div class="stepper-list">
                            @forelse($shipment->events as $event)
                                <div class="stepper-item">
                                    <div class="stepper-marker">
                                        <i data-lucide="check" style="width:13px;height:13px;stroke-width:3px;"></i>
                                    </div>
                                    <div class="stepper-content">
                                        <div style="display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap;">
                                            <strong style="font-size:13.5px;color:var(--text-heading);">{{ str_replace('_', ' ', $event->event_type) }}</strong>
                                            <span class="timestamp" style="font-size:12px;color:var(--text-muted);">{{ $event->occurred_at->format('d M Y, H:i') }}</span>
                                        </div>
                                        <div style="font-size:12.5px;color:var(--text-body);margin-top:4px;">
                                            {{ $event->location?->name ?? ($event->latitude ? number_format($event->latitude, 4).', '.number_format($event->longitude, 4) : $shipment->origin->name) }}
                                        </div>
                                        @if($event->description)
                                            <div style="font-size:12.5px;color:var(--text-muted);margin-top:4px;">{{ $event->description }}</div>
                                        @endif
                                    </div>
                                </div>
                            @empty
                                <p style="color:var(--text-muted);font-size:13px;">Belum ada checkpoint tercatat.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            @endif
        </section>
    </main>
</div>

@if($shipment)
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script>
const points = @js($mapPoints);
if (typeof L !== 'undefined') {
    const map = L.map('shipment-map');
    L.tileLayer(@js(config('cargotrace.map_tile_url')), {
        maxZoom: 19,
        attribution: @js(config('cargotrace.map_attribution'))
    }).addTo(map);

    if (points.length) {
        const bounds = [];
        points.forEach((point) => {
            const pos = [Number(point.latitude), Number(point.longitude)];
            bounds.push(pos);
            L.marker(pos).addTo(map).bindPopup(document.createTextNode(point.label));
        });
        if (bounds.length > 1) {
            L.polyline(bounds, { color: '#2563EB', weight: 4, opacity: 0.85 }).addTo(map);
            map.fitBounds(bounds, { padding: [28, 28] });
        } else {
            map.setView(bounds[0], 10);
        }
    } else {
        map.setView([0, 0], 2);
        document.getElementById('map-empty').style.display = 'block';
    }
}
</script>
@endif
@endsection
