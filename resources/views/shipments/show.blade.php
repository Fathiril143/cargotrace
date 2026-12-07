@extends('layouts.app', ['title' => $shipment->shipment_number])

@section('head')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
<style>
    /* Live Map Split & Overlay Layout */
    .map-section {
        background: #FFFFFF;
        border: 1px solid var(--border-subtle);
        border-radius: var(--radius-lg);
        overflow: hidden;
        box-shadow: var(--shadow-card);
        margin-top: 20px;
    }
    .map-header {
        padding: 16px 20px;
        background: #FFFFFF;
        border-bottom: 1px solid var(--border-subtle);
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
    }
    .map-title {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 15px;
        font-weight: 700;
        color: var(--text-heading);
    }
    .map-container-wrap {
        position: relative;
        width: 100%;
        height: 480px;
        background: #F1F5F9;
    }
    #shipment-map {
        width: 100%;
        height: 100%;
        z-index: 1;
    }
    .leaflet-container {
        font-family: inherit;
    }
    .map-overlay-panel {
        position: absolute;
        top: 16px;
        left: 16px;
        z-index: 1000;
        background: rgba(255, 255, 255, 0.96);
        backdrop-filter: blur(8px);
        border: 1px solid var(--border-subtle);
        border-radius: var(--radius-md);
        padding: 14px 16px;
        max-width: 290px;
        box-shadow: var(--shadow-float);
    }
    .map-overlay-title {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: var(--text-muted);
        margin-bottom: 4px;
    }
    .map-overlay-route {
        font-size: 13.5px;
        font-weight: 700;
        color: var(--text-heading);
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .map-footer {
        padding: 12px 20px;
        background: #F8FAFC;
        border-top: 1px solid var(--border-subtle);
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        font-size: 12px;
        color: var(--text-muted);
    }
    #weather-result:not(:empty) {
        background: #EFF6FF;
        border: 1px solid var(--primary-border);
        color: var(--primary-text);
        padding: 10px 14px;
        border-radius: var(--radius-sm);
        font-size: 12.5px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    /* Quick Anchors Nav */
    .detail-nav {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        margin: 18px 0;
    }
    .detail-nav-item {
        background: #FFFFFF;
        border: 1px solid var(--border-subtle);
        color: var(--text-muted);
        padding: 8px 14px;
        border-radius: var(--radius-sm);
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.15s ease;
    }
    .detail-nav-item:hover {
        border-color: var(--primary);
        color: var(--primary);
        background: var(--primary-soft);
    }

    /* Timeline Stepper */
    .stepper-list {
        position: relative;
        padding-left: 32px;
        margin-top: 18px;
    }
    .stepper-list::before {
        content: '';
        position: absolute;
        top: 14px;
        bottom: 14px;
        left: 11px;
        width: 2px;
        background: var(--border-subtle);
    }
    .stepper-item {
        position: relative;
        padding-bottom: 24px;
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
        background: #FFFFFF;
        border: 2px solid var(--primary);
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--primary);
        z-index: 2;
        box-shadow: 0 0 0 3px #EFF6FF;
    }
    .stepper-marker.completed {
        background: var(--primary);
        color: #FFFFFF;
    }
    .stepper-content {
        background: #F8FAFC;
        border: 1px solid var(--border-subtle);
        border-radius: var(--radius-md);
        padding: 14px 16px;
    }
    .stepper-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 4px;
        flex-wrap: wrap;
    }
    .stepper-event {
        font-size: 13.5px;
        font-weight: 700;
        color: var(--text-heading);
    }
    .stepper-time {
        font-size: 12px;
        color: var(--text-muted);
    }
    .stepper-location {
        display: flex;
        align-items: center;
        gap: 5px;
        font-size: 12.5px;
        color: var(--text-body);
        margin-top: 4px;
    }
    .stepper-desc {
        font-size: 12.5px;
        color: var(--text-muted);
        margin-top: 6px;
        line-height: 1.45;
    }

    /* Spec badges */
    .specs-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 12px;
        margin: 14px 0 18px;
    }
    .spec-item {
        background: #F8FAFC;
        border: 1px solid var(--border-subtle);
        border-radius: var(--radius-sm);
        padding: 12px 14px;
    }
    .spec-label {
        font-size: 11px;
        font-weight: 600;
        color: var(--text-muted);
        text-transform: uppercase;
    }
    .spec-value {
        font-size: 14px;
        font-weight: 700;
        color: var(--text-heading);
        margin-top: 4px;
    }
    @media (max-width: 768px) {
        .specs-grid {
            grid-template-columns: 1fr;
        }
        .map-overlay-panel {
            position: static;
            max-width: 100%;
            border-radius: 0;
            border-left: none;
            border-right: none;
        }
        .map-container-wrap {
            height: 380px;
        }
    }
</style>
@endsection

@section('body')
@php
    $isCustomer = auth()->user()->role === 'customer';
    $canManage = in_array(auth()->user()->role, ['admin', 'operator'], true);
    $statusLabels = [
        'CREATED' => __('Menunggu diproses'),
        'BOOKED' => __('Sudah dipesan'),
        'PICKED_UP' => __('Sudah dijemput'),
        'IN_TRANSIT' => __('Dalam perjalanan'),
        'DELIVERED' => __('Terkirim')
    ];
    $isPaid = $shipment->payment_status === 'PAID';
    $statusClass = match($shipment->status) {
        'DELIVERED' => 'status-delivered',
        'IN_TRANSIT' => 'status-in-transit',
        'CREATED', 'BOOKED' => 'status-pending',
        default => 'status-pending'
    };
@endphp

<div class="shell">
    @include('layouts.sidebar')

    <main class="main">
        @include('layouts.topbar', ['current' => $shipment->shipment_number])

        <section class="content">
            @if(session('success'))
                <div class="alert alert-success">
                    <i data-lucide="check-circle-2" style="width:18px;height:18px;"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="alert">
                    <i data-lucide="alert-circle" style="width:18px;height:18px;"></i>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <!-- Page Title & Route -->
            <div class="page-header">
                <div>
                    <div class="welcome-badge">
                        <i data-lucide="box" style="width:13px;height:13px;"></i>
                        <span>{{ __('Detail Kargo & Live Tracking') }}</span>
                    </div>
                    <h1 class="headline font-mono" style="font-size:30px;">{{ $shipment->shipment_number }}</h1>
                    <p class="lead" style="display:flex;align-items:center;gap:8px;font-weight:500;">
                        <span>{{ $shipment->origin->name }}</span>
                        <i data-lucide="arrow-right" style="width:15px;height:15px;color:var(--primary);"></i>
                        <span>{{ $shipment->destination->name }}</span>
                        <span style="color:var(--text-subtle);">·</span>
                        <span style="color:var(--text-heading);font-weight:600;">{{ $shipment->carrier->name }}</span>
                    </p>
                </div>

                <div style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;">
                    <a class="button" href="{{ route('shipments.receipt', $shipment) }}">
                        <i data-lucide="receipt" style="width:15px;height:15px;"></i>
                        <span>{{ __('Lihat Struk / Cetak Invoice') }}</span>
                    </a>
                    @if(!$isPaid)
                        <form method="post" action="{{ route('shipments.payment.confirm', $shipment) }}" style="margin:0;">
                            @csrf
                            @method('PATCH')
                            <button class="button" type="submit" style="background:var(--status-success);border-color:var(--status-success);">
                                <i data-lucide="check-circle-2" style="width:15px;height:15px;"></i>
                                <span>{{ $canManage ? __('Konfirmasi Pembayaran') : __('Simulasi Bayar Sekarang') }}</span>
                            </button>
                        </form>
                    @endif
                    @if($canManage)
                        <a class="button button-secondary" href="{{ route('shipments.edit', $shipment) }}">
                            <i data-lucide="edit-3" style="width:15px;height:15px;"></i>
                            <span>{{ __('Edit shipment') }}</span>
                        </a>
                        @if(auth()->user()->role === 'admin')
                            <form method="post" action="{{ route('shipments.destroy', $shipment) }}" onsubmit="return confirm('Arsipkan shipment ini?')" style="margin:0;">
                                @csrf
                                @method('DELETE')
                                <button class="button button-danger" type="submit">
                                    <i data-lucide="trash-2" style="width:15px;height:15px;"></i>
                                    <span>{{ __('Arsipkan') }}</span>
                                </button>
                            </form>
                        @endif
                    @endif
                </div>
            </div>

            <!-- Role Context Alert -->
            @if($isCustomer)
                <div style="background:#FFFFFF;border:1px solid var(--border-subtle);border-left:4px solid var(--primary);border-radius:var(--radius-md);padding:14px 18px;margin-bottom:20px;box-shadow:var(--shadow-card);">
                    <div style="font-weight:700;color:var(--text-heading);font-size:13.5px;margin-bottom:3px;">
                        {{ $shipment->status === 'CREATED' ? 'Shipment Anda telah terdaftar' : 'Pantau perjalanan kargo secara real-time' }}
                    </div>
                    <div style="font-size:13px;color:var(--text-muted);line-height:1.5;">
                        {{ $shipment->status === 'CREATED' ? 'Pesanan ini telah dibuat oleh tim logistik CargoTrace. Checkpoint lokasi dan perubahan status akan diperbarui otomatis oleh operator.' : 'Gunakan peta interaktif di bawah untuk melihat rute yang dilalui serta estimasi ketepatan waktu pengiriman.' }}
                    </div>
                </div>
            @else
                <div style="background:#FFFFFF;border:1px solid var(--border-subtle);border-left:4px solid var(--alert-amber);border-radius:var(--radius-md);padding:14px 18px;margin-bottom:20px;box-shadow:var(--shadow-card);">
                    <div style="font-weight:700;color:var(--text-heading);font-size:13.5px;margin-bottom:3px;">
                        Petunjuk Operasional Operator
                    </div>
                    <div style="font-size:13px;color:var(--text-muted);line-height:1.5;">
                        Periksa rincian data muatan, perbarui status ke tahapan berikutnya saat barang berpindah, dan catat koordinat checkpoint agar visibilitas live kargo tetap akurat.
                    </div>
                </div>
            @endif

            <!-- Quick Jump Nav -->
            <nav class="detail-nav" aria-label="Bagian detail">
                <a class="detail-nav-item" href="#peta">
                    <i data-lucide="map" style="width:14px;height:14px;"></i>
                    <span>Peta Lokasi</span>
                </a>
                <a class="detail-nav-item" href="#riwayat">
                    <i data-lucide="clock" style="width:14px;height:14px;"></i>
                    <span>Riwayat Perjalanan</span>
                </a>
                <a class="detail-nav-item" href="#data-barang">
                    <i data-lucide="package" style="width:14px;height:14px;"></i>
                    <span>Data Muatan</span>
                </a>
                <a class="detail-nav-item" href="#kendala">
                    <i data-lucide="alert-triangle" style="width:14px;height:14px;"></i>
                    <span>Kendala (Exceptions)</span>
                </a>
                @if($canManage)
                    <a class="detail-nav-item" href="#proses-pesanan">
                        <i data-lucide="settings" style="width:14px;height:14px;"></i>
                        <span>Proses Pesanan</span>
                    </a>
                @endif
            </nav>

            <!-- Key Status Indicators (KPI Summary Style) -->
            <div class="kpi-grid">
                <article class="kpi-card">
                    <div class="kpi-top">
                        <span class="kpi-label">Status Saat Ini</span>
                        <div class="kpi-icon-wrap kpi-icon-blue">
                            <i data-lucide="activity" style="width:18px;height:18px;"></i>
                        </div>
                    </div>
                    <div>
                        <div style="margin-top:10px;">
                            <span class="status-pill {{ $statusClass }}" style="font-size:13px;padding:5px 12px;">
                                {{ $statusLabels[$shipment->status] ?? $shipment->status }}
                            </span>
                        </div>
                        <div class="kpi-subtitle">Tahap pengiriman kargo</div>
                    </div>
                </article>

                <article class="kpi-card">
                    <div class="kpi-top">
                        <span class="kpi-label">Estimasi Tiba (ETA)</span>
                        <div class="kpi-icon-wrap kpi-icon-emerald">
                            <i data-lucide="calendar" style="width:18px;height:18px;"></i>
                        </div>
                    </div>
                    <div>
                        <div class="kpi-value font-mono" style="font-size:18px;">{{ $eta['eta']->format('d M Y, H:i') }}</div>
                        <div class="kpi-subtitle">Berdasarkan jadwal rute</div>
                    </div>
                </article>

                <article class="kpi-card">
                    <div class="kpi-top">
                        <span class="kpi-label">Ketepatan Jadwal</span>
                        <div class="kpi-icon-wrap {{ $eta['is_delayed'] ? 'kpi-icon-rose' : 'kpi-icon-emerald' }}">
                            <i data-lucide="{{ $eta['is_delayed'] ? 'clock' : 'check-circle' }}" style="width:18px;height:18px;"></i>
                        </div>
                    </div>
                    <div>
                        <div class="kpi-value font-mono" style="font-size:18px;color:{{ $eta['is_delayed'] ? 'var(--status-danger)' : 'var(--status-success)' }};">
                            {{ $eta['is_delayed'] ? 'Terlambat '.number_format($eta['delay_minutes']/60, 1).' jam' : 'Sesuai Jadwal' }}
                        </div>
                        <div class="kpi-subtitle">{{ $eta['is_delayed'] ? 'Membutuhkan perhatian operasional' : 'Perjalanan lancar tanpa penundaan' }}</div>
                    </div>
                </article>

                <article class="kpi-card">
                    <div class="kpi-top">
                        <span class="kpi-label">{{ __('Status Pembayaran') }}</span>
                        <div class="kpi-icon-wrap {{ $isPaid ? 'kpi-icon-emerald' : 'kpi-icon-amber' }}">
                            <i data-lucide="credit-card" style="width:18px;height:18px;"></i>
                        </div>
                    </div>
                    <div>
                        <div style="display:flex;align-items:center;gap:8px;margin-top:8px;flex-wrap:wrap;">
                            <span class="status-pill {{ $isPaid ? 'status-delivered' : 'status-pending' }}" style="font-size:12px;">
                                {{ $isPaid ? __('LUNAS') : __('BELUM BAYAR') }}
                            </span>
                            <span class="font-mono" style="font-size:15px;font-weight:700;color:var(--text-heading);">
                                Rp {{ number_format((float) $shipment->total_amount, 0, ',', '.') }}
                            </span>
                        </div>
                        <div class="kpi-subtitle font-mono">{{ $shipment->invoice_number ?? 'INV' }} · {{ $shipment->carrier->name }}</div>
                    </div>
                </article>
            </div>

            <!-- DOMINANT LIVE MAP TRACKING SECTION -->
            <section class="map-section" id="peta">
                <div class="map-header">
                    <div class="map-title">
                        <i data-lucide="compass" style="width:18px;height:18px;color:var(--primary);"></i>
                        <span>Live Route & Checkpoint Tracking Map</span>
                    </div>
                    <button class="button button-secondary button-sm" type="button" id="weather-button">
                        <i data-lucide="cloud-sun" style="width:14px;height:14px;"></i>
                        <span>Cek cuaca di lokasi terakhir</span>
                    </button>
                </div>

                <div class="map-container-wrap">
                    <!-- Floating Route Overlay Panel -->
                    <div class="map-overlay-panel">
                        <div class="map-overlay-title">Rute Pengiriman Aktif</div>
                        <div class="map-overlay-route">
                            <span>{{ $shipment->origin->city ?? $shipment->origin->name }}</span>
                            <i data-lucide="arrow-right" style="width:14px;height:14px;color:var(--primary);"></i>
                            <span>{{ $shipment->destination->city ?? $shipment->destination->name }}</span>
                        </div>
                        <div style="font-size:11.5px;color:var(--text-muted);margin-top:6px;display:flex;align-items:center;gap:4px;">
                            <i data-lucide="map-pin" style="width:12px;height:12px;color:var(--primary);"></i>
                            <span>Total titik waypoint: {{ count($mapPoints) }} lokasi</span>
                        </div>
                    </div>

                    <!-- Map Container Bound to Leaflet JS -->
                    <div id="shipment-map"></div>
                </div>

                <div class="map-footer">
                    <div>
                        <p id="map-empty" style="margin:0;display:none;color:var(--status-danger);">
                            Koordinat rute belum tersedia pada database lokasi.
                        </p>
                        <div id="weather-result"></div>
                    </div>
                    <div>
                        <span>Peta OpenStreetMap · Telemetri Cuaca Open-Meteo API</span>
                    </div>
                </div>
            </section>

            <!-- VERTICAL TIMELINE / STEPPER SECTION -->
            <article class="panel" id="riwayat">
                <div class="panel-header">
                    <div class="panel-title">
                        <i data-lucide="milestone" style="width:18px;height:18px;color:var(--primary);"></i>
                        <span>Riwayat Perjalanan (Checkpoint Stepper)</span>
                    </div>
                    <span class="chart-badge font-mono">{{ $shipment->events->count() }} Checkpoints</span>
                </div>

                @if($shipment->events->isNotEmpty())
                    <div class="stepper-list">
                        @foreach($shipment->events as $event)
                            <div class="stepper-item">
                                <div class="stepper-marker completed">
                                    <i data-lucide="check" style="width:13px;height:13px;stroke-width:3px;"></i>
                                </div>
                                <div class="stepper-content">
                                    <div class="stepper-header">
                                        <div class="stepper-event">{{ str_replace('_', ' ', $event->event_type) }}</div>
                                        <div class="stepper-time font-mono">{{ $event->occurred_at->format('d M Y, H:i') }}</div>
                                    </div>
                                    <div class="stepper-location">
                                        <i data-lucide="map-pin" style="width:13px;height:13px;color:var(--primary);flex-shrink:0;"></i>
                                        <span>
                                            {{ $event->location?->name ?? ($event->latitude ? number_format($event->latitude, 4).', '.number_format($event->longitude, 4) : 'Lokasi checkpoint belum dicatat') }}
                                        </span>
                                    </div>
                                    @if($event->description)
                                        <div class="stepper-desc">
                                            {{ $event->description }}
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="empty-state">
                        <div class="empty-state-icon">
                            <i data-lucide="map-pin-off" style="width:24px;height:24px;"></i>
                        </div>
                        <div class="empty-state-title">Belum ada riwayat checkpoint</div>
                        <div class="empty-state-desc">Operator akan memperbarui lokasi saat muatan barang berpindah tempat atau tiba di fasilitas hub transit.</div>
                    </div>
                @endif
            </article>

            <!-- CARGO SPECIFICATIONS & ITEM LIST -->
            <article class="panel" id="data-barang">
                <div class="panel-header">
                    <div class="panel-title">
                        <i data-lucide="package" style="width:18px;height:18px;color:var(--primary);"></i>
                        <span>Spesifikasi & Rincian Muatan Kargo</span>
                    </div>
                </div>

                <div class="specs-grid">
                    <div class="spec-item">
                        <div class="spec-label">Jenis Muatan</div>
                        <div class="spec-value">{{ $shipment->cargo_type }}</div>
                    </div>
                    <div class="spec-item">
                        <div class="spec-label">Total Berat</div>
                        <div class="spec-value font-mono">{{ $shipment->weight_kg ? number_format($shipment->weight_kg, 2).' kg' : '—' }}</div>
                    </div>
                    <div class="spec-item">
                        <div class="spec-label">Total Volume</div>
                        <div class="spec-value font-mono">{{ $shipment->volume_m3 ? number_format($shipment->volume_m3, 3).' m³' : '—' }}</div>
                    </div>
                </div>

                @if($shipment->items->isNotEmpty())
                    <div class="table-wrap">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>SKU Barang</th>
                                    <th>Deskripsi Item</th>
                                    <th>Kuantitas</th>
                                    <th>Berat Satuan</th>
                                    <th>Volume Satuan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($shipment->items as $item)
                                    <tr>
                                        <td><span class="tracking-number">{{ $item->sku ?? '—' }}</span></td>
                                        <td style="font-weight:600;color:var(--text-heading);">{{ $item->description }}</td>
                                        <td class="font-mono">{{ $item->quantity }} {{ $item->unit }}</td>
                                        <td class="font-mono">{{ $item->unit_weight_kg ? $item->unit_weight_kg.' kg' : '—' }}</td>
                                        <td class="font-mono">{{ $item->volume_m3 ? $item->volume_m3.' m³' : '—' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </article>

            <!-- EXCEPTIONS & ALERTS -->
            <article class="panel" id="kendala">
                <div class="panel-header">
                    <div class="panel-title">
                        <i data-lucide="alert-triangle" style="width:18px;height:18px;color:var(--alert-amber);"></i>
                        <span>Kendala Pengiriman (Exceptions)</span>
                    </div>
                    <span class="chart-badge font-mono">{{ $shipment->exceptions->count() }} Kasus</span>
                </div>

                @forelse($shipment->exceptions as $exception)
                    <div style="padding:16px 0;border-bottom:1px solid var(--border-subtle);display:flex;justify-content:space-between;align-items:flex-start;gap:16px;flex-wrap:wrap;">
                        <div>
                            <div style="display:flex;align-items:center;gap:8px;">
                                <strong style="font-size:14px;color:var(--text-heading);">{{ str_replace('_', ' ', $exception->type) }}</strong>
                                <span class="status-pill status-pill-delayed font-mono" style="font-size:11px;">{{ $exception->severity }}</span>
                                <span class="status-pill status-pill-pending font-mono" style="font-size:11px;">{{ $exception->status }}</span>
                            </div>
                            <p style="margin:6px 0;color:var(--text-muted);font-size:13px;line-height:1.5;">
                                {{ $exception->description }}
                            </p>
                            <span class="timestamp" style="font-size:11.5px;color:var(--text-subtle);">
                                Terdeteksi: {{ $exception->detected_at->format('d M Y, H:i') }}
                            </span>
                        </div>

                        @if($canManage && $exception->status !== 'RESOLVED')
                            <form method="post" action="{{ route('shipments.exceptions.update', $exception) }}" style="display:flex;gap:8px;align-items:center;">
                                @csrf
                                @method('PATCH')
                                <select name="status" style="padding:6px 10px;border:1px solid var(--border-subtle);border-radius:var(--radius-sm);font-size:12.5px;">
                                    <option value="INVESTIGATING">Investigating</option>
                                    <option value="RESOLVED">Resolved</option>
                                </select>
                                <button class="button button-sm" type="submit">Perbarui</button>
                            </form>
                        @endif
                    </div>
                @empty
                    <div class="empty-state" style="padding:28px 0;">
                        <div class="empty-state-icon" style="background:#ECFDF5;color:var(--status-success);border-color:#A7F3D0;">
                            <i data-lucide="shield-check" style="width:24px;height:24px;"></i>
                        </div>
                        <div class="empty-state-title">Tidak ada kendala aktif</div>
                        <div class="empty-state-desc">Pengiriman ini berjalan normal tanpa ada catatan exception dari tim operasional.</div>
                    </div>
                @endforelse
            </article>

            <!-- STAFF ACTIONS PANEL -->
            @if($canManage)
                <div id="proses-pesanan" style="margin-top:24px;">
                    <div class="form-grid">
                        <!-- Transition Status -->
                        <article class="panel" style="margin-top:0;">
                            <div class="panel-header">
                                <div class="panel-title">
                                    <i data-lucide="refresh-cw" style="width:16px;height:16px;color:var(--primary);"></i>
                                    <span>1. Perbarui Status Pesanan</span>
                                </div>
                            </div>
                            <p style="font-size:13px;color:var(--text-muted);margin-bottom:14px;">
                                Pilih status berikutnya setelah kejadian tersebut benar-benar tervalidasi.
                            </p>
                            <form method="post" action="{{ route('shipments.transition', $shipment) }}">
                                @csrf
                                @method('PATCH')
                                <div class="field">
                                    <label>Status Berikutnya</label>
                                    <select name="status" required>
                                        <option value="">Pilih transisi status</option>
                                        @foreach(\App\Models\Shipment::TRANSITIONS[$shipment->status] ?? [] as $status)
                                            <option value="{{ $status }}">{{ str_replace('_', ' ', $status) }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="field">
                                    <label>Waktu Kejadian</label>
                                    <input type="datetime-local" name="occurred_at" value="{{ now()->format('Y-m-d\TH:i') }}" required>
                                </div>
                                <div class="field">
                                    <label>Estimasi Tiba Terbaru (ETA Opsional)</label>
                                    <input type="datetime-local" name="estimated_arrival_at" value="{{ $shipment->estimated_arrival_at?->format('Y-m-d\TH:i') }}">
                                </div>
                                <div class="field">
                                    <label>Catatan Operasional</label>
                                    <input name="description" maxlength="1000" placeholder="Keterangan perubahan status...">
                                </div>
                                <button class="button" type="submit" style="width:100%;">
                                    <i data-lucide="check" style="width:15px;height:15px;"></i>
                                    <span>Simpan Perubahan Status</span>
                                </button>
                            </form>
                        </article>

                        <!-- Record Location -->
                        <article class="panel" style="margin-top:0;">
                            <div class="panel-header">
                                <div class="panel-title">
                                    <i data-lucide="map-pin" style="width:16px;height:16px;color:var(--primary);"></i>
                                    <span>2. Catat Checkpoint Lokasi</span>
                                </div>
                            </div>
                            <p style="font-size:13px;color:var(--text-muted);margin-bottom:14px;">
                                Masukkan waypoint rute agar customer dapat memantau pergerakan pada peta.
                            </p>
                            <form method="post" action="{{ route('shipments.tracking', $shipment) }}">
                                @csrf
                                <div class="field">
                                    <label>Jenis Event Checkpoint</label>
                                    <input name="event_type" maxlength="24" required placeholder="Contoh: IN_TRANSIT_HUB">
                                </div>
                                <div class="field">
                                    <label>Lokasi Master (Opsional)</label>
                                    <select name="location_id">
                                        <option value="">Pilih lokasi tersimpan</option>
                                        @foreach($locations as $location)
                                            <option value="{{ $location->id }}">{{ $location->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="field">
                                    <label>Waktu Checkpoint</label>
                                    <input type="datetime-local" name="occurred_at" value="{{ now()->format('Y-m-d\TH:i') }}" required>
                                </div>
                                <div class="field">
                                    <label>Deskripsi Tambahan</label>
                                    <input name="description" maxlength="1000" placeholder="Paket tiba di sorting hub...">
                                </div>
                                <button class="button" type="submit" style="width:100%;">
                                    <i data-lucide="plus" style="width:15px;height:15px;"></i>
                                    <span>Tambah Checkpoint Lokasi</span>
                                </button>
                            </form>
                        </article>
                    </div>

                    <!-- Record Exception Form -->
                    <article class="panel">
                        <div class="panel-header">
                            <div class="panel-title">
                                <i data-lucide="alert-octagon" style="width:16px;height:16px;color:var(--alert-amber);"></i>
                                <span>3. Catat Kendala Operasional Baru</span>
                            </div>
                        </div>
                        <form method="post" action="{{ route('shipments.exceptions.store', $shipment) }}" style="display:grid;grid-template-columns:repeat(auto-fit, minmax(200px, 1fr)) auto;gap:12px;align-items:end;">
                            @csrf
                            <div class="field" style="margin:0;">
                                <label>Jenis Kendala</label>
                                <select name="type" required>
                                    @foreach(\App\Models\ShipmentException::TYPES as $type)
                                        <option value="{{ $type }}">{{ str_replace('_', ' ', $type) }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="field" style="margin:0;">
                                <label>Tingkat Severity</label>
                                <select name="severity" required>
                                    @foreach(\App\Models\ShipmentException::SEVERITIES as $severity)
                                        <option value="{{ $severity }}">{{ $severity }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="field" style="margin:0;grid-column:span 2;">
                                <label>Deskripsi Kendala</label>
                                <input name="description" maxlength="2000" placeholder="Penyebab kendala atau penundaan..." required>
                            </div>
                            <button class="button" type="submit" style="height:40px;">
                                <i data-lucide="alert-circle" style="width:15px;height:15px;"></i>
                                <span>Simpan Kendala</span>
                            </button>
                        </form>
                    </article>
                </div>
            @endif
        </section>
    </main>
</div>

<!-- Leaflet JS & Map Script -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script>
const points = @js($mapPoints);
if (typeof L === 'undefined') {
    document.getElementById('shipment-map').textContent = 'Peta tidak dapat dimuat saat ini.';
} else {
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
            L.polyline(bounds, { color: '#2563EB', weight: 4, opacity: 0.85, lineJoin: 'round' }).addTo(map);
            map.fitBounds(bounds, { padding: [30, 30] });
        } else {
            map.setView(bounds[0], 10);
        }
    } else {
        map.setView([0, 0], 2);
        document.getElementById('map-empty').style.display = 'block';
    }
}

document.getElementById('weather-button').addEventListener('click', async () => {
    const target = document.getElementById('weather-result');
    const button = document.getElementById('weather-button');
    button.disabled = true;
    target.textContent = 'Memuat informasi cuaca dari Open-Meteo...';
    try {
        const response = await fetch(@js(route('shipments.weather', $shipment)));
        const result = await response.json();
        if (!response.ok || !result.ok) throw new Error(result.message || 'Layanan cuaca tidak tersedia.');
        const w = result.current;
        target.textContent = `${w.time}: Suhu ${w.temperature_2m}°C · Presipitasi ${w.precipitation} mm · Angin ${w.wind_speed_10m} km/j (Code ${w.weather_code}). ${result.attribution}`;
    } catch (error) {
        target.textContent = error.message;
    } finally {
        button.disabled = false;
    }
});
</script>
@endsection
