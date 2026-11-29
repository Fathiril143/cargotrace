@extends('layouts.app', ['title' => 'Lokasi'])

@section('body')
<div class="shell">
    @include('layouts.sidebar')

    <main class="main">
        <header class="topbar">
            <div class="breadcrumb">
                <a href="{{ route('admin.home') }}">Admin</a>
                <span class="breadcrumb-separator"><i data-lucide="chevron-right" style="width:14px;height:14px;"></i></span>
                <span class="breadcrumb-current">Titik Lokasi</span>
            </div>
            <div class="user-menu">
                <div class="user-info">
                    <div class="user-avatar" style="background:#DBEAFE;color:var(--primary);">A</div>
                    <div class="user-meta">
                        <span class="user-name">{{ auth()->user()->name }}</span>
                        <span class="user-role-badge">Administrator</span>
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

        <section class="content">
            <div class="page-header">
                <div>
                    <div class="welcome-badge">
                        <i data-lucide="map-pin" style="width:13px;height:13px;"></i>
                        <span>Geocoding & Master Lokasi</span>
                    </div>
                    <h1 class="headline">Titik Lokasi & Checkpoint</h1>
                    <p class="lead">Kelola basis data titik asal, pelabuhan, bandara, hub transit, dan koordinat GPS rute peta. Pencarian otomatis didukung oleh Open-Meteo Geocoding.</p>
                </div>
            </div>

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

            <!-- Geocoding Search Panel -->
            <article class="panel" style="margin-top:0;">
                <div class="panel-header">
                    <div class="panel-title">
                        <i data-lucide="search" style="width:18px;height:18px;color:var(--primary);"></i>
                        <span>Cari Koordinat Lokasi Otomatis (Geocoding)</span>
                    </div>
                </div>
                <p style="font-size:13px;color:var(--text-muted);margin-bottom:14px;">
                    Ketik nama kota, pelabuhan, atau wilayah untuk mengambil titik lintang (latitude) dan bujur (longitude) secara akurat.
                </p>
                <div style="display:flex;gap:12px;flex-wrap:wrap;">
                    <div style="flex:1;min-width:260px;">
                        <input id="geo-query" placeholder="Contoh: Tanjung Priok, Surabaya, Singapore Port, Frankfurt..." style="width:100%;min-height:40px;padding:8px 12px;border:1px solid var(--border-subtle);border-radius:var(--radius-sm);">
                    </div>
                    <button class="button" id="geo-search" type="button">
                        <i data-lucide="search" style="width:15px;height:15px;"></i>
                        <span>Cari koordinat</span>
                    </button>
                </div>
                <div id="geo-results" style="margin-top:14px;"></div>
                <p style="font-size:11px;color:var(--text-subtle);margin-top:10px;">
                    Location data based on GeoNames via <a href="https://open-meteo.com/en/docs/geocoding-api" target="_blank" rel="noopener">Open-Meteo Geocoding</a>.
                </p>
            </article>

            <!-- Add Location Form -->
            <form method="post" action="{{ route('admin.locations.store') }}" class="panel">
                @csrf
                <div class="panel-header">
                    <div class="panel-title">
                        <i data-lucide="map" style="width:18px;height:18px;color:var(--primary);"></i>
                        <span>Simpan Titik Lokasi Baru</span>
                    </div>
                </div>

                <div class="form-grid">
                    <div class="field">
                        <label>Nama Tempat / Fasilitas</label>
                        <input name="name" id="loc-name" required maxlength="160" placeholder="Nama hub, pelabuhan, atau gudang">
                    </div>
                    <div class="field">
                        <label>Kota</label>
                        <input name="city" id="loc-city" maxlength="100" placeholder="Nama kota">
                    </div>
                    <div class="field">
                        <label>Kode Negara (ISO 2 Huruf)</label>
                        <input name="country" id="loc-country" maxlength="2" placeholder="ID, SG, US, dll." class="font-mono">
                    </div>
                    <div class="field">
                        <label>Latitude (Garis Lintang)</label>
                        <input name="latitude" id="loc-lat" type="number" step="any" placeholder="-6.1751" class="font-mono">
                    </div>
                    <div class="field" style="grid-column:span 2;">
                        <label>Longitude (Garis Bujur)</label>
                        <input name="longitude" id="loc-lon" type="number" step="any" placeholder="106.8650" class="font-mono">
                    </div>
                </div>

                <div style="margin-top:16px;">
                    <button class="button" type="submit">
                        <i data-lucide="check" style="width:15px;height:15px;"></i>
                        <span>Simpan lokasi</span>
                    </button>
                </div>
            </form>

            <!-- Locations List Table -->
            <article class="panel" style="padding:0;overflow:hidden;margin-top:24px;">
                <div class="panel-header" style="padding:18px 24px;margin:0;">
                    <div class="panel-title">
                        <i data-lucide="navigation" style="width:18px;height:18px;color:var(--primary);"></i>
                        <span>Daftar Titik Lokasi Terdaftar</span>
                    </div>
                    <span class="chart-badge font-mono">{{ $locations->total() }} Titik</span>
                </div>

                <div class="table-wrap">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Nama Fasilitas</th>
                                <th>Kota & Negara</th>
                                <th>Koordinat GPS</th>
                                <th>Status Master</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($locations as $location)
                                <tr>
                                    <td>
                                        <div style="display:flex;align-items:center;gap:10px;">
                                            <div class="kpi-icon-wrap kpi-icon-emerald" style="width:32px;height:32px;">
                                                <i data-lucide="map-pin" style="width:16px;height:16px;"></i>
                                            </div>
                                            <strong style="color:var(--text-heading);font-size:13.5px;">{{ $location->name }}</strong>
                                        </div>
                                    </td>
                                    <td>
                                        <span style="color:var(--text-body);font-size:13px;">
                                            {{ $location->city ? $location->city.', ' : '' }}{{ $location->country ?? '—' }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="geo-coord" style="font-size:12.5px;color:var(--text-muted);background:#F1F5F9;padding:2px 6px;border-radius:4px;border:1px solid var(--border-subtle);">
                                            {{ $location->latitude !== null && $location->longitude !== null ? number_format($location->latitude, 4).', '.number_format($location->longitude, 4) : 'Koordinat belum diset' }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="status-pill {{ $location->trashed() ? 'status-pill-delayed' : 'status-pill-delivered' }}" style="font-size:11.5px;">
                                            {{ $location->trashed() ? 'Archived' : 'Aktif' }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4">
                                        <div class="empty-state">
                                            <div class="empty-state-icon">
                                                <i data-lucide="map-pin-off" style="width:24px;height:24px;"></i>
                                            </div>
                                            <div class="empty-state-title">Belum ada lokasi</div>
                                            <div class="empty-state-desc">Gunakan fitur geocoding atau formulir di atas untuk mendaftarkan titik origin dan destinasi.</div>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($locations->hasPages())
                    <div style="padding:16px 24px;border-top:1px solid var(--border-subtle);background:#F8FAFC;">
                        {{ $locations->links() }}
                    </div>
                @endif
            </article>
        </section>
    </main>
</div>

<script>
document.getElementById('geo-search').addEventListener('click', async () => {
    const query = document.getElementById('geo-query').value.trim();
    const results = document.getElementById('geo-results');
    if (query.length < 2) {
        results.textContent = 'Masukkan minimal dua karakter pencarian.';
        return;
    }
    results.textContent = 'Mencari koordinat ke Open-Meteo...';
    try {
        const response = await fetch(@js(route('locations.geocode')) + '?q=' + encodeURIComponent(query));
        const data = await response.json();
        if (!response.ok || !data.ok) throw new Error(data.message || 'Geocoding tidak tersedia.');
        results.innerHTML = '';
        if (!data.results.length) {
            results.textContent = 'Lokasi tidak ditemukan.';
            return;
        }
        data.results.forEach((item) => {
            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'button button-secondary';
            button.style.cssText = 'display:block;width:100%;margin:6px 0;text-align:left;font-size:13px;padding:8px 14px;';
            button.textContent = [item.name, item.admin1, item.country].filter(Boolean).join(', ') + ' · ' + item.latitude.toFixed(4) + ', ' + item.longitude.toFixed(4);
            button.addEventListener('click', () => {
                document.getElementById('loc-name').value = item.name;
                document.getElementById('loc-city').value = item.name;
                document.getElementById('loc-country').value = item.country_code || '';
                document.getElementById('loc-lat').value = item.latitude;
                document.getElementById('loc-lon').value = item.longitude;
            });
            results.appendChild(button);
        });
    } catch (error) {
        results.textContent = error.message;
    }
});
</script>
@endsection
