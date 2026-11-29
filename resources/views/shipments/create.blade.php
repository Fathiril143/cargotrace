@extends('layouts.app', ['title' => 'Shipment Baru'])

@section('body')
<div class="shell">
    @include('layouts.sidebar')

    <main class="main">
        <header class="topbar">
            <div class="breadcrumb">
                <a href="{{ route('shipments.index') }}">Shipments</a>
                <span class="breadcrumb-separator"><i data-lucide="chevron-right" style="width:14px;height:14px;"></i></span>
                <span class="breadcrumb-current">Buat Baru</span>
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
                        <i data-lucide="box" style="width:13px;height:13px;"></i>
                        <span>Operasional Kargo Baru</span>
                    </div>
                    <h1 class="headline">Buat shipment untuk customer</h1>
                    <p class="lead">Pilih akun customer tujuan dan lengkapi detail logistik pengiriman. Customer dapat langsung melacak pergerakan resi secara transparan setelah data disimpan.</p>
                </div>
            </div>

            @if ($errors->any())
                <div class="alert">
                    <i data-lucide="alert-circle" style="width:18px;height:18px;"></i>
                    <span>Periksa kembali isian formulir: {{ $errors->first() }}</span>
                </div>
            @endif

            @if ($customers->isEmpty())
                <div class="alert" style="background:#FFFBEB;border-color:#FDE68A;color:#B45309;">
                    <i data-lucide="alert-triangle" style="width:18px;height:18px;"></i>
                    <span>Belum ada akun customer. {{ auth()->user()->role === 'admin' ? 'Buat akun customer di menu Pengguna sebelum membuat shipment.' : 'Minta admin membuat akun customer terlebih dahulu.' }}</span>
                </div>
            @endif

            <form class="panel" method="post" action="{{ route('shipments.store') }}" style="margin-top:0;">
                @csrf
                <div class="panel-header">
                    <div class="panel-title">
                        <i data-lucide="truck" style="width:18px;height:18px;color:var(--primary);"></i>
                        <span>Informasi Rute & Customer</span>
                    </div>
                </div>

                <div class="form-grid">
                    <div class="field">
                        <label for="customer_id">Akun Customer Tujuan</label>
                        <select id="customer_id" name="customer_id" required>
                            <option value="">Pilih customer yang ditugaskan</option>
                            @foreach ($customers as $customer)
                                <option value="{{ $customer->id }}" @selected(old('customer_id') == $customer->id)>
                                    {{ $customer->name }} · {{ $customer->email }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="field">
                        <label for="carrier_id">Jasa Pengiriman (Carrier)</label>
                        <select id="carrier_id" name="carrier_id" required>
                            <option value="">Pilih vendor kargo</option>
                            @foreach ($carriers as $carrier)
                                <option value="{{ $carrier->id }}" @selected(old('carrier_id') == $carrier->id)>
                                    {{ $carrier->name }} ({{ $carrier->code }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="field">
                        <label for="origin_location_id">Lokasi Penjemputan / Asal</label>
                        <select id="origin_location_id" name="origin_location_id" required>
                            <option value="">Pilih titik asal</option>
                            @foreach ($locations as $location)
                                <option value="{{ $location->id }}" @selected(old('origin_location_id') == $location->id)>
                                    {{ $location->name }}{{ $location->city ? ' · '.$location->city : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="field">
                        <label for="destination_location_id">Lokasi Pengantaran / Tujuan</label>
                        <select id="destination_location_id" name="destination_location_id" required>
                            <option value="">Pilih titik destinasi</option>
                            @foreach ($locations as $location)
                                <option value="{{ $location->id }}" @selected(old('destination_location_id') == $location->id)>
                                    {{ $location->name }}{{ $location->city ? ' · '.$location->city : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="field">
                        <label for="cargo_type">Deskripsi Muatan Kargo</label>
                        <input id="cargo_type" name="cargo_type" value="{{ old('cargo_type') }}" required maxlength="120" placeholder="Contoh: Suku cadang mesin, tekstil garmen, elektronik">
                    </div>

                    <div class="field">
                        <label for="weight_kg">Estimasi Berat Total (kg)</label>
                        <input id="weight_kg" type="number" step="0.01" min="0" name="weight_kg" value="{{ old('weight_kg') }}" placeholder="0.00">
                    </div>

                    <div class="field">
                        <label for="volume_m3">Estimasi Volume Total (m³)</label>
                        <input id="volume_m3" type="number" step="0.001" min="0" name="volume_m3" value="{{ old('volume_m3') }}" placeholder="0.000">
                    </div>

                    <div class="field">
                        <label for="expected_departure_at">Perkiraan Waktu Berangkat</label>
                        <input id="expected_departure_at" type="datetime-local" name="expected_departure_at" value="{{ old('expected_departure_at') }}" required>
                    </div>

                    <div class="field">
                        <label for="expected_arrival_at">Perkiraan Waktu Tiba (ETA Awal)</label>
                        <input id="expected_arrival_at" type="datetime-local" name="expected_arrival_at" value="{{ old('expected_arrival_at') }}" required>
                    </div>
                </div>

                <div style="border-top:1px solid var(--border-subtle);padding-top:20px;margin-top:20px;">
                    <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:12px;">
                        <div>
                            <h2 style="font-size:15px;font-weight:700;color:var(--text-heading);margin:0;">Rincian Barang (Itemized Manifest - Opsional)</h2>
                            <p style="margin:3px 0 0;font-size:12.5px;color:var(--text-muted);">Tambahkan spesifikasi per item jika muatan kargo terdiri dari beberapa SKU atau kategori terpisah.</p>
                        </div>
                        <button class="button button-secondary button-sm" type="button" id="add-item">
                            <i data-lucide="plus" style="width:14px;height:14px;"></i>
                            <span>Tambah Rincian Item</span>
                        </button>
                    </div>
                    <div id="item-list"></div>
                </div>

                <div style="display:flex;gap:12px;align-items:center;margin-top:24px;border-top:1px solid var(--border-subtle);padding-top:20px;">
                    <button class="button" type="submit">
                        <i data-lucide="check" style="width:16px;height:16px;"></i>
                        <span>Simpan & Daftarkan Shipment</span>
                    </button>
                    <a class="button button-secondary" href="{{ route('shipments.index') }}">Batal</a>
                </div>
            </form>
        </section>
    </main>
</div>

<script>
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
