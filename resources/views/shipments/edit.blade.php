@extends('layouts.app', ['title' => 'Edit '.$shipment->shipment_number])

@section('body')
<div class="shell">
    @include('layouts.sidebar')

    <main class="main">
        <header class="topbar">
            <div class="breadcrumb">
                <a href="{{ route('shipments.index') }}">Shipments</a>
                <span class="breadcrumb-separator"><i data-lucide="chevron-right" style="width:14px;height:14px;"></i></span>
                <a href="{{ route('shipments.show', $shipment) }}" class="font-mono">{{ $shipment->shipment_number }}</a>
                <span class="breadcrumb-separator"><i data-lucide="chevron-right" style="width:14px;height:14px;"></i></span>
                <span class="breadcrumb-current">Edit</span>
            </div>
            <div class="user-menu">
                <div class="user-info">
                    <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                    <div class="user-meta">
                        <span class="user-name">{{ auth()->user()->name }}</span>
                        <span class="user-role-badge">{{ ucfirst(auth()->user()->role) }}</span>
                    </div>
                </div>
                <form method="post" action="{{ route('logout') }}" style="margin:0;">
                    @csrf
                    <button class="button button-secondary button-sm" type="submit">
                        <i data-lucide="log-out" style="width:14px;height:14px;"></i>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </header>

        <section class="content" style="max-width:960px;">
            <div class="page-header">
                <div>
                    <div class="welcome-badge">
                        <i data-lucide="edit-3" style="width:13px;height:13px;"></i>
                        <span>Koreksi Data Pengiriman</span>
                    </div>
                    <h1 class="headline">Edit Data Shipment</h1>
                    <p class="lead">Perbarui rincian muatan kargo, koordinat rute asal/tujuan, atau jadwal estimasi. Nomor shipment dan riwayat lifecycle status tidak dapat diubah di formulir ini.</p>
                </div>
            </div>

            @if($errors->any())
                <div class="alert">
                    <i data-lucide="alert-circle" style="width:18px;height:18px;"></i>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <form class="panel" method="post" action="{{ route('shipments.update', $shipment) }}" style="margin-top:0;">
                @csrf
                @method('PATCH')

                <div class="panel-header">
                    <div class="panel-title">
                        <i data-lucide="sliders" style="width:18px;height:18px;color:var(--primary);"></i>
                        <span>Parameter Kargo & Jadwal</span>
                    </div>
                    <span class="tracking-number">{{ $shipment->shipment_number }}</span>
                </div>

                <div class="form-grid">
                    <div class="field">
                        <label>Jasa Pengiriman (Carrier)</label>
                        <select name="carrier_id" required>
                            @foreach($carriers as $carrier)
                                <option value="{{ $carrier->id }}" @selected(old('carrier_id', $shipment->carrier_id) == $carrier->id)>
                                    {{ $carrier->name }} ({{ $carrier->code }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="field">
                        <label>Jenis Kargo</label>
                        <input name="cargo_type" value="{{ old('cargo_type', $shipment->cargo_type) }}" required maxlength="120">
                    </div>

                    <div class="field">
                        <label>Lokasi Asal</label>
                        <select name="origin_location_id" required>
                            @foreach($locations as $location)
                                <option value="{{ $location->id }}" @selected(old('origin_location_id', $shipment->origin_location_id) == $location->id)>
                                    {{ $location->name }}{{ $location->city ? ' · '.$location->city : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="field">
                        <label>Lokasi Tujuan</label>
                        <select name="destination_location_id" required>
                            @foreach($locations as $location)
                                <option value="{{ $location->id }}" @selected(old('destination_location_id', $shipment->destination_location_id) == $location->id)>
                                    {{ $location->name }}{{ $location->city ? ' · '.$location->city : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="field">
                        <label>Berat Total (kg)</label>
                        <input type="number" step="0.01" min="0" name="weight_kg" value="{{ old('weight_kg', $shipment->weight_kg) }}">
                    </div>

                    <div class="field">
                        <label>Volume Total (m³)</label>
                        <input type="number" step="0.001" min="0" name="volume_m3" value="{{ old('volume_m3', $shipment->volume_m3) }}">
                    </div>

                    <div class="field">
                        <label>Perkiraan Waktu Keberangkatan</label>
                        <input type="datetime-local" name="expected_departure_at" value="{{ old('expected_departure_at', $shipment->expected_departure_at?->format('Y-m-d\TH:i')) }}" required>
                    </div>

                    <div class="field">
                        <label>Perkiraan Waktu Tiba (Awal)</label>
                        <input type="datetime-local" name="expected_arrival_at" value="{{ old('expected_arrival_at', $shipment->expected_arrival_at?->format('Y-m-d\TH:i')) }}" required>
                    </div>

                    <div class="field" style="grid-column: span 2;">
                        <label>ETA Terbaru (Terkini)</label>
                        <input type="datetime-local" name="estimated_arrival_at" value="{{ old('estimated_arrival_at', $shipment->estimated_arrival_at?->format('Y-m-d\TH:i')) }}">
                    </div>
                </div>

                <div style="display:flex;gap:12px;align-items:center;margin-top:24px;border-top:1px solid var(--border-subtle);padding-top:20px;">
                    <button class="button" type="submit">
                        <i data-lucide="check" style="width:16px;height:16px;"></i>
                        <span>Simpan Perubahan</span>
                    </button>
                    <a class="button button-secondary" href="{{ route('shipments.show', $shipment) }}">Batal</a>
                </div>
            </form>
        </section>
    </main>
</div>
@endsection
