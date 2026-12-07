@extends('layouts.app', ['title' => 'Edit '.$shipment->shipment_number])

@section('body')
<div class="shell">
    @include('layouts.sidebar')

    <main class="main">
        @include('layouts.topbar', ['current' => $shipment->shipment_number.' / Edit'])

        <section class="content" style="max-width:960px;">
            <div class="page-header">
                <div>
                    <div class="welcome-badge">
                        <i data-lucide="edit-3" style="width:13px;height:13px;"></i>
                        <span>{{ __('Edit shipment') }}</span>
                    </div>
                    <h1 class="headline">{{ __('Edit shipment') }}</h1>
                    <p class="lead">Perbarui rincian muatan kargo, data pengirim/penerima, layanan, atau jadwal estimasi. Nomor resi dan status lifecycle tidak diubah dari formulir ini.</p>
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
                        <span>{{ __('Parameter Kargo & Jadwal') }}</span>
                    </div>
                    <span class="tracking-number">{{ $shipment->shipment_number }}</span>
                </div>

                <div class="form-grid">
                    <div class="field">
                        <label>{{ __('Jasa Pengiriman (Carrier)') }}</label>
                        <select name="carrier_id" required>
                            @foreach($carriers as $carrier)
                                <option value="{{ $carrier->id }}" @selected(old('carrier_id', $shipment->carrier_id) == $carrier->id)>
                                    {{ $carrier->name }} ({{ $carrier->code }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="field">
                        <label>{{ __('Jenis Layanan') }}</label>
                        <select name="service_type" required>
                            <option value="REGULAR" @selected(old('service_type', $shipment->service_type) === 'REGULAR')>{{ __('Layanan Regular') }}</option>
                            <option value="EXPRESS" @selected(old('service_type', $shipment->service_type) === 'EXPRESS')>{{ __('Layanan Express') }}</option>
                            <option value="CARGO_HEAVY" @selected(old('service_type', $shipment->service_type) === 'CARGO_HEAVY')>{{ __('Layanan Cargo Heavy') }}</option>
                        </select>
                    </div>

                    <div class="field">
                        <label>{{ __('Lokasi Penjemputan / Asal') }}</label>
                        <select name="origin_location_id" required>
                            @foreach($locations as $location)
                                <option value="{{ $location->id }}" @selected(old('origin_location_id', $shipment->origin_location_id) == $location->id)>
                                    {{ $location->name }}{{ $location->city ? ' · '.$location->city : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="field">
                        <label>{{ __('Lokasi Pengantaran / Tujuan') }}</label>
                        <select name="destination_location_id" required>
                            @foreach($locations as $location)
                                <option value="{{ $location->id }}" @selected(old('destination_location_id', $shipment->destination_location_id) == $location->id)>
                                    {{ $location->name }}{{ $location->city ? ' · '.$location->city : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="field">
                        <label>{{ __('Nama Pengirim') }}</label>
                        <input name="sender_name" value="{{ old('sender_name', $shipment->sender_name) }}" maxlength="120">
                    </div>

                    <div class="field">
                        <label>{{ __('Telepon Pengirim') }}</label>
                        <input name="sender_phone" value="{{ old('sender_phone', $shipment->sender_phone) }}" maxlength="40">
                    </div>

                    <div class="field" style="grid-column:span 2;">
                        <label>{{ __('Alamat Pengirim') }}</label>
                        <input name="sender_address" value="{{ old('sender_address', $shipment->sender_address) }}" maxlength="500">
                    </div>

                    <div class="field">
                        <label>{{ __('Nama Penerima') }}</label>
                        <input name="recipient_name" value="{{ old('recipient_name', $shipment->recipient_name) }}" maxlength="120">
                    </div>

                    <div class="field">
                        <label>{{ __('Telepon Penerima') }}</label>
                        <input name="recipient_phone" value="{{ old('recipient_phone', $shipment->recipient_phone) }}" maxlength="40">
                    </div>

                    <div class="field" style="grid-column:span 2;">
                        <label>{{ __('Alamat Penerima') }}</label>
                        <input name="recipient_address" value="{{ old('recipient_address', $shipment->recipient_address) }}" maxlength="500">
                    </div>

                    <div class="field">
                        <label>{{ __('Deskripsi Muatan Kargo') }}</label>
                        <input name="cargo_type" value="{{ old('cargo_type', $shipment->cargo_type) }}" required maxlength="120">
                    </div>

                    <div class="field">
                        <label>{{ __('Berat Total (kg)') }}</label>
                        <input type="number" step="0.01" min="0" name="weight_kg" value="{{ old('weight_kg', $shipment->weight_kg) }}">
                    </div>

                    <div class="field">
                        <label>{{ __('Dimensi Paket (Opsional)') }}</label>
                        <input name="dimensions_cm" value="{{ old('dimensions_cm', $shipment->dimensions_cm) }}" maxlength="60">
                    </div>

                    <div class="field">
                        <label>{{ __('Estimasi Volume Total (m³)') }}</label>
                        <input type="number" step="0.001" min="0" name="volume_m3" value="{{ old('volume_m3', $shipment->volume_m3) }}">
                    </div>

                    <div class="field">
                        <label>{{ __('Perkiraan Waktu Berangkat') }}</label>
                        <input type="datetime-local" name="expected_departure_at" value="{{ old('expected_departure_at', $shipment->expected_departure_at?->format('Y-m-d\TH:i')) }}" required>
                    </div>

                    <div class="field">
                        <label>{{ __('Perkiraan Waktu Tiba (ETA Awal)') }}</label>
                        <input type="datetime-local" name="expected_arrival_at" value="{{ old('expected_arrival_at', $shipment->expected_arrival_at?->format('Y-m-d\TH:i')) }}" required>
                    </div>

                    <div class="field">
                        <label>ETA Terbaru (Terkini)</label>
                        <input type="datetime-local" name="estimated_arrival_at" value="{{ old('estimated_arrival_at', $shipment->estimated_arrival_at?->format('Y-m-d\TH:i')) }}">
                    </div>

                    <div class="field" style="display:flex;align-items:center;gap:8px;padding-top:26px;">
                        <input type="checkbox" name="include_insurance" id="include_insurance" value="1" @checked(old('include_insurance', (float) $shipment->insurance_fee > 0)) style="width:auto;min-height:auto;">
                        <label for="include_insurance" style="margin:0;cursor:pointer;">{{ __('Sertakan Asuransi Pengiriman') }}</label>
                    </div>
                </div>

                <div style="display:flex;gap:12px;align-items:center;margin-top:24px;border-top:1px solid var(--border-subtle);padding-top:20px;">
                    <button class="button" type="submit">
                        <i data-lucide="check" style="width:16px;height:16px;"></i>
                        <span>Simpan Perubahan</span>
                    </button>
                    <a class="button button-secondary" href="{{ route('shipments.show', $shipment) }}">{{ __('Batal') }}</a>
                </div>
            </form>
        </section>
    </main>
</div>
@endsection
