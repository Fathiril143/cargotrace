@extends('layouts.app', ['title' => __('Buat shipment baru')])

@section('head')
<style>
    .create-layout {
        display: grid;
        grid-template-columns: minmax(0, 1.55fr) minmax(300px, 1fr);
        gap: 24px;
        align-items: start;
    }
    .pricing-sticky {
        position: sticky;
        top: 84px;
        background: #FFFFFF;
        border: 1px solid var(--border-subtle);
        border-top: 4px solid var(--primary);
        border-radius: var(--radius-lg);
        padding: 24px;
        box-shadow: var(--shadow-float);
    }
    .price-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 0;
        border-bottom: 1px solid var(--border-subtle);
        font-size: 13.5px;
    }
    .price-row:last-of-type {
        border-bottom: none;
    }
    .price-label {
        color: var(--text-muted);
    }
    .price-val {
        font-weight: 600;
        color: var(--text-heading);
    }
    .price-total-box {
        margin-top: 14px;
        padding: 16px;
        background: var(--primary-soft);
        border: 1px solid var(--primary-border);
        border-radius: var(--radius-md);
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
    }
    .price-total-label {
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: var(--primary-text);
    }
    .price-total-amount {
        font-size: 22px;
        font-weight: 800;
        color: var(--primary);
    }
    .section-divider {
        margin-top: 22px;
        padding-top: 20px;
        border-top: 1px solid var(--border-subtle);
    }
    .sub-card {
        background: var(--bg-page);
        border: 1px solid var(--border-subtle);
        border-radius: var(--radius-md);
        padding: 16px;
    }
    .sub-card-title {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 13.5px;
        font-weight: 700;
        color: var(--text-heading);
        margin-bottom: 12px;
    }
    @media (max-width: 1024px) {
        .create-layout {
            grid-template-columns: 1fr;
        }
        .pricing-sticky {
            position: static;
        }
    }
</style>
@endsection

@section('body')
<div class="shell">
    @include('layouts.sidebar')

    <main class="main">
        @include('layouts.topbar', ['current' => __('Buat shipment baru')])

        <section class="content">
            <div class="page-header">
                <div>
                    <div class="welcome-badge">
                        <i data-lucide="box" style="width:13px;height:13px;"></i>
                        <span>{{ __('Operasional Kargo Baru') }}</span>
                    </div>
                    <h1 class="headline">{{ __('Buat shipment untuk customer') }}</h1>
                    <p class="lead">{{ __('Pilih akun customer tujuan dan lengkapi detail logistik pengiriman. Customer dapat langsung melacak pergerakan resi secara transparan setelah data disimpan.') }}</p>
                </div>
            </div>

            @if ($errors->any())
                <div class="alert">
                    <i data-lucide="alert-circle" style="width:18px;height:18px;"></i>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            @if ($customers->isEmpty())
                <div class="alert" style="background:#FFFBEB;border-color:#FDE68A;color:#B45309;">
                    <i data-lucide="alert-triangle" style="width:18px;height:18px;"></i>
                    <span>Belum ada akun customer. {{ auth()->user()->role === 'admin' ? 'Buat akun customer di menu Pengguna sebelum membuat shipment.' : 'Minta admin membuat akun customer terlebih dahulu.' }}</span>
                </div>
            @endif

            <form method="post" action="{{ route('shipments.store') }}" id="shipment-create-form">
                @csrf
                <div class="create-layout">
                    <!-- Left Column: Route, Contacts, Package & Schedule -->
                    <div style="display:flex;flex-direction:column;gap:20px;">
                        <!-- 1. Customer, Carrier & Service Tier -->
                        <article class="panel" style="margin-top:0;">
                            <div class="panel-header">
                                <div class="panel-title">
                                    <i data-lucide="truck" style="width:18px;height:18px;color:var(--primary);"></i>
                                    <span>{{ __('Informasi Rute & Customer') }}</span>
                                </div>
                            </div>

                            <div class="form-grid">
                                <div class="field">
                                    <label for="customer_id">{{ __('Akun Customer Tujuan') }}</label>
                                    <select id="customer_id" name="customer_id" required>
                                        <option value="">-- {{ __('Akun Customer Tujuan') }} --</option>
                                        @foreach ($customers as $customer)
                                            <option value="{{ $customer->id }}" @selected(old('customer_id') == $customer->id)>
                                                {{ $customer->name }} · {{ $customer->email }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="field">
                                    <label for="carrier_id">{{ __('Jasa Pengiriman (Carrier)') }}</label>
                                    <select id="carrier_id" name="carrier_id" required>
                                        <option value="">-- {{ __('Jasa Pengiriman (Carrier)') }} --</option>
                                        @foreach ($carriers as $carrier)
                                            <option value="{{ $carrier->id }}" @selected(old('carrier_id') == $carrier->id)>
                                                {{ $carrier->name }} ({{ $carrier->code }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="field" style="grid-column:span 2;">
                                    <label for="service_type">{{ __('Jenis Layanan') }}</label>
                                    <select id="service_type" name="service_type" required>
                                        <option value="REGULAR" @selected(old('service_type', 'REGULAR') === 'REGULAR')>{{ __('Layanan Regular') }} — Rp 15.000 + Rp 8.000/kg</option>
                                        <option value="EXPRESS" @selected(old('service_type') === 'EXPRESS')>{{ __('Layanan Express') }} — Rp 35.000 + Rp 16.000/kg</option>
                                        <option value="CARGO_HEAVY" @selected(old('service_type') === 'CARGO_HEAVY')>{{ __('Layanan Cargo Heavy') }} — Rp 85.000 + Rp 12.000/kg (Min 10kg)</option>
                                    </select>
                                </div>
                            </div>
                        </article>

                        <!-- 2. Sender & Recipient Details + Map Locations -->
                        <article class="panel" style="margin-top:0;">
                            <div class="panel-header">
                                <div class="panel-title">
                                    <i data-lucide="map-pin" style="width:18px;height:18px;color:var(--primary);"></i>
                                    <span>{{ __('Data Pengirim & Penerima') }}</span>
                                </div>
                            </div>

                            <div class="form-grid">
                                <!-- Sender -->
                                <div class="sub-card">
                                    <div class="sub-card-title">
                                        <i data-lucide="arrow-up-right" style="width:15px;height:15px;color:var(--primary);"></i>
                                        <span>{{ __('Pengirim') }}</span>
                                    </div>
                                    <div class="field">
                                        <label for="origin_location_id">{{ __('Lokasi Penjemputan / Asal') }}</label>
                                        <select id="origin_location_id" name="origin_location_id" required>
                                            <option value="">-- {{ __('Lokasi Penjemputan / Asal') }} --</option>
                                            @foreach ($locations as $location)
                                                <option value="{{ $location->id }}" @selected(old('origin_location_id') == $location->id)>
                                                    {{ $location->name }}{{ $location->city ? ' · '.$location->city : '' }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="field">
                                        <label for="sender_name">{{ __('Nama Pengirim') }}</label>
                                        <input id="sender_name" name="sender_name" value="{{ old('sender_name') }}" maxlength="120" placeholder="PT / Nama Pengirim">
                                    </div>
                                    <div class="field">
                                        <label for="sender_phone">{{ __('Telepon Pengirim') }}</label>
                                        <input id="sender_phone" name="sender_phone" value="{{ old('sender_phone') }}" maxlength="40" placeholder="+62 812...">
                                    </div>
                                    <div class="field" style="margin-bottom:0;">
                                        <label for="sender_address">{{ __('Alamat Pengirim') }}</label>
                                        <textarea id="sender_address" name="sender_address" rows="2" maxlength="500" placeholder="Alamat lengkap penjemputan">{{ old('sender_address') }}</textarea>
                                    </div>
                                </div>

                                <!-- Recipient -->
                                <div class="sub-card">
                                    <div class="sub-card-title">
                                        <i data-lucide="arrow-down-left" style="width:15px;height:15px;color:var(--status-success);"></i>
                                        <span>{{ __('Penerima') }}</span>
                                    </div>
                                    <div class="field">
                                        <label for="destination_location_id">{{ __('Lokasi Pengantaran / Tujuan') }}</label>
                                        <select id="destination_location_id" name="destination_location_id" required>
                                            <option value="">-- {{ __('Lokasi Pengantaran / Tujuan') }} --</option>
                                            @foreach ($locations as $location)
                                                <option value="{{ $location->id }}" @selected(old('destination_location_id') == $location->id)>
                                                    {{ $location->name }}{{ $location->city ? ' · '.$location->city : '' }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="field">
                                        <label for="recipient_name">{{ __('Nama Penerima') }}</label>
                                        <input id="recipient_name" name="recipient_name" value="{{ old('recipient_name') }}" maxlength="120" placeholder="PT / Nama Penerima">
                                    </div>
                                    <div class="field">
                                        <label for="recipient_phone">{{ __('Telepon Penerima') }}</label>
                                        <input id="recipient_phone" name="recipient_phone" value="{{ old('recipient_phone') }}" maxlength="40" placeholder="+62 813...">
                                    </div>
                                    <div class="field" style="margin-bottom:0;">
                                        <label for="recipient_address">{{ __('Alamat Penerima') }}</label>
                                        <textarea id="recipient_address" name="recipient_address" rows="2" maxlength="500" placeholder="Alamat lengkap tujuan">{{ old('recipient_address') }}</textarea>
                                    </div>
                                </div>
                            </div>
                        </article>

                        <!-- 3. Package Specs & Schedule -->
                        <article class="panel" style="margin-top:0;">
                            <div class="panel-header">
                                <div class="panel-title">
                                    <i data-lucide="package" style="width:18px;height:18px;color:var(--primary);"></i>
                                    <span>{{ __('Detail Paket & Jadwal') }}</span>
                                </div>
                            </div>

                            <div class="form-grid">
                                <div class="field" style="grid-column:span 2;">
                                    <label for="cargo_type">{{ __('Deskripsi Muatan Kargo') }}</label>
                                    <input id="cargo_type" name="cargo_type" value="{{ old('cargo_type') }}" required maxlength="120" placeholder="Contoh: Suku cadang mesin, tekstil garmen, elektronik">
                                </div>

                                <div class="field">
                                    <label for="weight_kg">{{ __('Berat Total (kg)') }}</label>
                                    <input id="weight_kg" type="number" step="0.01" min="0" name="weight_kg" value="{{ old('weight_kg', '1') }}" placeholder="1.00">
                                </div>

                                <div class="field">
                                    <label for="dimensions_cm">{{ __('Dimensi Paket (Opsional)') }}</label>
                                    <input id="dimensions_cm" name="dimensions_cm" value="{{ old('dimensions_cm') }}" maxlength="60" placeholder="40 x 30 x 25 cm">
                                </div>

                                <div class="field">
                                    <label for="volume_m3">{{ __('Estimasi Volume Total (m³)') }}</label>
                                    <input id="volume_m3" type="number" step="0.001" min="0" name="volume_m3" value="{{ old('volume_m3') }}" placeholder="0.000">
                                </div>

                                <div class="field">
                                    <label for="expected_departure_at">{{ __('Perkiraan Waktu Berangkat') }}</label>
                                    <input id="expected_departure_at" type="datetime-local" name="expected_departure_at" value="{{ old('expected_departure_at', now()->addHour()->format('Y-m-d\TH:i')) }}" required>
                                </div>

                                <div class="field" style="grid-column:span 2;">
                                    <label for="expected_arrival_at">{{ __('Perkiraan Waktu Tiba (ETA Awal)') }}</label>
                                    <input id="expected_arrival_at" type="datetime-local" name="expected_arrival_at" value="{{ old('expected_arrival_at', now()->addDays(2)->format('Y-m-d\TH:i')) }}" required>
                                </div>
                            </div>

                            <div class="section-divider">
                                <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:12px;">
                                    <div>
                                        <h2 style="font-size:15px;font-weight:700;color:var(--text-heading);margin:0;">Rincian Barang (Itemized Manifest - Opsional)</h2>
                                        <p style="margin:3px 0 0;font-size:12.5px;color:var(--text-muted);">Tambahkan spesifikasi per item jika muatan kargo terdiri dari beberapa SKU terpisah.</p>
                                    </div>
                                    <button class="button button-secondary button-sm" type="button" id="add-item">
                                        <i data-lucide="plus" style="width:14px;height:14px;"></i>
                                        <span>Tambah Rincian Item</span>
                                    </button>
                                </div>
                                <div id="item-list"></div>
                            </div>
                        </article>
                    </div>

                    <!-- Right Column: Real-Time Tariff Calculator & Payment -->
                    <aside class="pricing-sticky">
                        <div class="panel-header" style="margin-bottom:14px;">
                            <div class="panel-title">
                                <i data-lucide="receipt" style="width:18px;height:18px;color:var(--primary);"></i>
                                <span>{{ __('Kalkulasi Tarif & Pembayaran') }}</span>
                            </div>
                        </div>

                        <div class="field" style="display:flex;align-items:center;gap:8px;padding:10px 12px;background:var(--bg-page);border:1px solid var(--border-subtle);border-radius:var(--radius-sm);">
                            <input type="checkbox" name="include_insurance" id="include_insurance" value="1" @checked(old('include_insurance')) style="width:auto;min-height:auto;">
                            <label for="include_insurance" style="margin:0;cursor:pointer;font-size:13px;font-weight:600;color:var(--text-heading);">
                                {{ __('Sertakan Asuransi Pengiriman') }}
                            </label>
                        </div>

                        <div class="field">
                            <label for="payment_method">{{ __('Metode Pembayaran') }}</label>
                            <select id="payment_method" name="payment_method" required>
                                <option value="TRANSFER" @selected(old('payment_method', 'TRANSFER') === 'TRANSFER')>{{ __('Transfer Bank') }}</option>
                                <option value="CASH" @selected(old('payment_method') === 'CASH')>{{ __('Tunai di Loket') }}</option>
                                <option value="QRIS" @selected(old('payment_method') === 'QRIS')>{{ __('QRIS') }}</option>
                                <option value="VIRTUAL_ACCOUNT" @selected(old('payment_method') === 'VIRTUAL_ACCOUNT')>{{ __('Virtual Account') }}</option>
                            </select>
                        </div>

                        <div class="field">
                            <label for="payment_status">{{ __('Status Pembayaran Awal') }}</label>
                            <select id="payment_status" name="payment_status" required>
                                <option value="UNPAID" @selected(old('payment_status', 'UNPAID') === 'UNPAID')>{{ __('Menunggu Pembayaran') }} (UNPAID)</option>
                                <option value="PAID" @selected(old('payment_status') === 'PAID')>{{ __('Lunas') }} (PAID)</option>
                            </select>
                        </div>

                        <div style="margin-top:16px;padding-top:14px;border-top:1px dashed var(--border-subtle);">
                            <div style="font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:0.05em;color:var(--text-muted);margin-bottom:8px;">
                                {{ __('Rincian Tarif Otomatis') }}
                            </div>
                            <div class="price-row">
                                <span class="price-label">{{ __('Berat Terhitung') }}</span>
                                <span class="price-val font-mono" id="calc-weight">1.00 kg</span>
                            </div>
                            <div class="price-row">
                                <span class="price-label">{{ __('Biaya Pengiriman Dasar') }}</span>
                                <span class="price-val font-mono" id="calc-base">Rp 23.000</span>
                            </div>
                            <div class="price-row">
                                <span class="price-label">{{ __('Biaya Asuransi Kargo') }}</span>
                                <span class="price-val font-mono" id="calc-insurance">Rp 0</span>
                            </div>
                            <div class="price-row">
                                <span class="price-label">{{ __('Pajak PPN (11%)') }}</span>
                                <span class="price-val font-mono" id="calc-tax">Rp 2.530</span>
                            </div>

                            <div class="price-total-box">
                                <div>
                                    <div class="price-total-label">{{ __('Total Tagihan') }}</div>
                                    <div style="font-size:11px;color:var(--primary-text);">IDR (Indonesian Rupiah)</div>
                                </div>
                                <div class="price-total-amount font-mono" id="calc-total">Rp 25.530</div>
                            </div>
                        </div>

                        <div style="display:flex;flex-direction:column;gap:10px;margin-top:20px;">
                            <button class="button" type="submit" style="width:100%;height:42px;">
                                <i data-lucide="check" style="width:16px;height:16px;"></i>
                                <span>{{ __('Simpan & Daftarkan Shipment') }}</span>
                            </button>
                            <a class="button button-secondary" href="{{ route('shipments.index') }}" style="width:100%;">
                                {{ __('Batal') }}
                            </a>
                        </div>
                    </aside>
                </div>
            </form>
        </section>
    </main>
</div>

<script>
const tariffConfig = @js($tariffConfig);

function formatIdr(amount) {
    return 'Rp ' + Math.round(amount).toLocaleString('id-ID');
}

function recalculateTariff() {
    const serviceType = document.getElementById('service_type').value || 'REGULAR';
    const rawWeight = parseFloat(document.getElementById('weight_kg').value || '0');
    const includeInsurance = document.getElementById('include_insurance').checked;

    const tier = tariffConfig.tiers[serviceType] || tariffConfig.tiers['REGULAR'];
    const chargeableWeight = Math.max(tier.min_weight_kg, Math.max(0, isNaN(rawWeight) ? 0 : rawWeight));

    const baseRate = Math.round(tier.base_fee + (chargeableWeight * tier.per_kg));
    const insuranceFee = includeInsurance ? Math.round(Math.max(tariffConfig.insurance_min, baseRate * tariffConfig.insurance_rate)) : 0;
    const taxAmount = Math.round((baseRate + insuranceFee) * tariffConfig.tax_rate);
    const totalAmount = baseRate + insuranceFee + taxAmount;

    document.getElementById('calc-weight').textContent = chargeableWeight.toFixed(2) + ' kg';
    document.getElementById('calc-base').textContent = formatIdr(baseRate);
    document.getElementById('calc-insurance').textContent = formatIdr(insuranceFee);
    document.getElementById('calc-tax').textContent = formatIdr(taxAmount);
    document.getElementById('calc-total').textContent = formatIdr(totalAmount);
}

['service_type', 'weight_kg', 'include_insurance'].forEach(id => {
    const el = document.getElementById(id);
    if (el) {
        el.addEventListener('input', recalculateTariff);
        el.addEventListener('change', recalculateTariff);
    }
});

document.getElementById('payment_method').addEventListener('change', function () {
    const statusEl = document.getElementById('payment_status');
    if (this.value === 'CASH') {
        statusEl.value = 'PAID';
    }
});

recalculateTariff();

let itemIndex = 0;
document.getElementById('add-item').addEventListener('click', () => {
    const index = itemIndex++;
    const row = document.createElement('div');
    row.className = 'form-grid';
    row.style.cssText = 'gap:12px;padding:14px;margin-top:10px;background:#F8FAFC;border:1px solid var(--border-subtle);border-radius:var(--radius-md);';
    row.innerHTML = `
        <div class="field" style="margin:0;"><label style="font-size:12px;">Nama Item / Deskripsi</label><input name="items[${index}][description]" required maxlength="255" placeholder="Deskripsi barang..."></div>
        <div class="field" style="margin:0;"><label style="font-size:12px;">Jumlah</label><input name="items[${index}][quantity]" type="number" min="1" value="1" required></div>
        <div class="field" style="margin:0;"><label style="font-size:12px;">Satuan Unit</label><input name="items[${index}][unit]" value="pcs" maxlength="24"></div>
    `;
    document.getElementById('item-list').appendChild(row);
    if (typeof lucide !== 'undefined') lucide.createIcons();
});
</script>
@endsection
