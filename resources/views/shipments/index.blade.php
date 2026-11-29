@extends('layouts.app', ['title' => auth()->user()->role === 'customer' ? 'Pesanan saya' : 'Shipments'])

@section('head')
<style>
    .filter-card {
        background: #FFFFFF;
        border: 1px solid var(--border-subtle);
        border-radius: var(--radius-lg);
        padding: 20px;
        box-shadow: var(--shadow-card);
        margin-bottom: 20px;
    }
    .filters-main-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 16px;
    }
    .filters-extended-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
        margin-top: 16px;
        padding-top: 16px;
        border-top: 1px dashed var(--border-subtle);
    }
    .filter-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-top: 16px;
        padding-top: 16px;
        border-top: 1px solid var(--border-subtle);
        flex-wrap: wrap;
    }
    .status-summary-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 14px;
        margin-bottom: 20px;
    }
    .summary-card-link {
        background: #FFFFFF;
        border: 1px solid var(--border-subtle);
        border-radius: var(--radius-md);
        padding: 16px 18px;
        text-decoration: none;
        color: var(--text-heading);
        box-shadow: var(--shadow-card);
        display: flex;
        flex-direction: column;
        transition: all 0.15s ease;
    }
    .summary-card-link:hover {
        border-color: var(--primary);
        transform: translateY(-1px);
        box-shadow: var(--shadow-float);
    }
    .summary-card-link.selected {
        border-color: var(--primary);
        background: var(--primary-soft);
        box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.18);
    }
    .summary-card-num {
        font-size: 24px;
        font-weight: 800;
        color: var(--text-heading);
        line-height: 1.1;
    }
    .summary-card-label {
        font-size: 12px;
        font-weight: 600;
        color: var(--text-muted);
        margin-top: 6px;
    }
    details summary {
        cursor: pointer;
        font-weight: 600;
        color: var(--primary);
        font-size: 13px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        margin-top: 12px;
        user-select: none;
    }
    @media (max-width: 900px) {
        .filters-main-grid, .filters-extended-grid, .status-summary-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection

@section('body')
@php
    $isCustomer = auth()->user()->role === 'customer';
    $statusLabels = [
        'CREATED' => 'Menunggu diproses',
        'BOOKED' => 'Dipesan',
        'PICKED_UP' => 'Sudah dijemput',
        'IN_TRANSIT' => 'Dalam perjalanan',
        'DELIVERED' => 'Terkirim'
    ];
@endphp

<div class="shell">
    @include('layouts.sidebar')

    <main class="main">
        <header class="topbar">
            <div class="breadcrumb">
                <a href="{{ route('dashboard') }}">CargoTrace</a>
                <span class="breadcrumb-separator"><i data-lucide="chevron-right" style="width:14px;height:14px;"></i></span>
                <span class="breadcrumb-current">{{ $isCustomer ? 'Pesanan saya' : 'Shipments' }}</span>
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

        <section class="content">
            @if (session('success'))
                <div class="alert alert-success">
                    <i data-lucide="check-circle-2" style="width:18px;height:18px;"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif
            @if ($errors->any())
                <div class="alert">
                    <i data-lucide="alert-circle" style="width:18px;height:18px;"></i>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <div class="page-header">
                <div>
                    <div class="welcome-badge">
                        <i data-lucide="package" style="width:13px;height:13px;"></i>
                        <span>{{ $isCustomer ? 'Pengiriman milikmu' : 'Operasional pengiriman' }}</span>
                    </div>
                    <h1 class="headline">{{ $isCustomer ? 'Pesanan saya' : 'Kelola pesanan' }}</h1>
                    <p class="lead">{{ $isCustomer ? 'Lihat pesanan dan perkembangan pengiriman barangmu.' : 'Pilih pesanan untuk memeriksa detail, mengubah status, dan mencatat lokasi.' }}</p>
                </div>
                @unless ($isCustomer)
                    <a class="button" href="{{ route('shipments.create') }}">
                        <i data-lucide="plus" style="width:16px;height:16px;"></i>
                        <span>Buat shipment untuk customer</span>
                    </a>
                @endunless
            </div>

            <!-- Quick Status Filters for Operators / Admin -->
            @if (! $isCustomer)
                <div class="status-summary-grid">
                    <a href="{{ route('shipments.index') }}" class="summary-card-link {{ request('status') ? '' : 'selected' }}">
                        <span class="summary-card-num font-mono">{{ number_format($statusCounts->sum()) }}</span>
                        <span class="summary-card-label">Semua pesanan</span>
                    </a>
                    <a href="{{ route('shipments.index', ['status'=>'CREATED']) }}" class="summary-card-link {{ request('status') === 'CREATED' ? 'selected' : '' }}">
                        <span class="summary-card-num font-mono">{{ number_format($statusCounts['CREATED'] ?? 0) }}</span>
                        <span class="summary-card-label">Menunggu diproses</span>
                    </a>
                    <a href="{{ route('shipments.index', ['status'=>'IN_TRANSIT']) }}" class="summary-card-link {{ request('status') === 'IN_TRANSIT' ? 'selected' : '' }}">
                        <span class="summary-card-num font-mono">{{ number_format($statusCounts['IN_TRANSIT'] ?? 0) }}</span>
                        <span class="summary-card-label">Dalam perjalanan</span>
                    </a>
                    <a href="{{ route('shipments.index', ['status'=>'DELIVERED']) }}" class="summary-card-link {{ request('status') === 'DELIVERED' ? 'selected' : '' }}">
                        <span class="summary-card-num font-mono">{{ number_format($statusCounts['DELIVERED'] ?? 0) }}</span>
                        <span class="summary-card-label">Terkirim</span>
                    </a>
                </div>
            @endif

            <!-- Search and Filter Panel -->
            <form method="get" class="filter-card">
                <div class="filters-main-grid">
                    <div class="field" style="margin:0;">
                        <label for="q">Cari nomor pesanan</label>
                        <div style="position:relative;">
                            <input id="q" type="search" name="q" value="{{ request('q') }}" placeholder="Ketik nomor resi / shipment ID..." maxlength="80">
                        </div>
                    </div>
                    <div class="field" style="margin:0;">
                        <label for="status">Filter Status</label>
                        <select id="status" name="status">
                            <option value="">Semua status</option>
                            @foreach ($statuses as $status)
                                <option value="{{ $status }}" @selected(request('status') === $status)>
                                    {{ $statusLabels[$status] ?? $status }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <details @if(request()->hasAny(['carrier_id','origin_location_id','destination_location_id','date_from','date_to','delayed','sort','direction'])) open @endif>
                    <summary>
                        <i data-lucide="sliders-horizontal" style="width:14px;height:14px;"></i>
                        <span>Filter lanjutan & pengurutan</span>
                    </summary>
                    <div class="filters-extended-grid">
                        <div class="field" style="margin:0;">
                            <label for="carrier_id">Jasa pengiriman</label>
                            <select id="carrier_id" name="carrier_id">
                                <option value="">Semua jasa</option>
                                @foreach ($carriers as $carrier)
                                    <option value="{{ $carrier->id }}" @selected((string)request('carrier_id') === (string)$carrier->id)>{{ $carrier->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="field" style="margin:0;">
                            <label for="origin_location_id">Lokasi asal</label>
                            <select id="origin_location_id" name="origin_location_id">
                                <option value="">Semua lokasi asal</option>
                                @foreach ($locations as $location)
                                    <option value="{{ $location->id }}" @selected((string)request('origin_location_id') === (string)$location->id)>{{ $location->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="field" style="margin:0;">
                            <label for="destination_location_id">Lokasi tujuan</label>
                            <select id="destination_location_id" name="destination_location_id">
                                <option value="">Semua lokasi tujuan</option>
                                @foreach ($locations as $location)
                                    <option value="{{ $location->id }}" @selected((string)request('destination_location_id') === (string)$location->id)>{{ $location->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="field" style="margin:0;">
                            <label for="delayed">Keterlambatan</label>
                            <select id="delayed" name="delayed">
                                <option value="">Semua status jadwal</option>
                                <option value="1" @selected(request('delayed') === '1')>Terlambat</option>
                                <option value="0" @selected(request('delayed') === '0')>Sesuai jadwal</option>
                            </select>
                        </div>
                        <div class="field" style="margin:0;">
                            <label for="date_from">Berangkat mulai</label>
                            <input id="date_from" name="date_from" type="date" value="{{ request('date_from') }}">
                        </div>
                        <div class="field" style="margin:0;">
                            <label for="date_to">Berangkat sampai</label>
                            <input id="date_to" name="date_to" type="date" value="{{ request('date_to') }}">
                        </div>
                        <div class="field" style="margin:0;">
                            <label for="sort">Urutkan berdasarkan</label>
                            <select id="sort" name="sort">
                                <option value="created_at" @selected(request('sort', 'created_at') === 'created_at')>Tanggal dibuat</option>
                                <option value="expected_departure_at" @selected(request('sort') === 'expected_departure_at')>Tanggal berangkat</option>
                                <option value="expected_arrival_at" @selected(request('sort') === 'expected_arrival_at')>Perkiraan tiba</option>
                                <option value="shipment_number" @selected(request('sort') === 'shipment_number')>Nomor pesanan</option>
                            </select>
                        </div>
                        <div class="field" style="margin:0;">
                            <label for="direction">Arah urutan</label>
                            <select id="direction" name="direction">
                                <option value="desc" @selected(request('direction', 'desc') === 'desc')>Terbaru (Desc)</option>
                                <option value="asc" @selected(request('direction') === 'asc')>Terlama (Asc)</option>
                            </select>
                        </div>
                    </div>
                </details>

                <div class="filter-actions">
                    <button class="button" type="submit">
                        <i data-lucide="filter" style="width:14px;height:14px;"></i>
                        <span>Terapkan filter</span>
                    </button>
                    <a class="button button-secondary" href="{{ route('shipments.index') }}">
                        <i data-lucide="rotate-ccw" style="width:14px;height:14px;"></i>
                        <span>Reset filter</span>
                    </a>
                </div>
            </form>

            <!-- Table of Shipments -->
            <article class="panel" style="padding:0;overflow:hidden;margin-top:0;">
                <div class="panel-header" style="padding:18px 24px;margin:0;">
                    <div class="panel-title">
                        <i data-lucide="list" style="width:18px;height:18px;color:var(--primary);"></i>
                        <span>{{ $isCustomer ? 'Daftar pesanan saya' : 'Daftar pesanan customer' }}</span>
                    </div>
                    <span class="chart-badge font-mono">{{ number_format($shipments->total()) }} Hasil</span>
                </div>

                <div class="table-wrap">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>{{ $isCustomer ? 'Nomor pesanan' : 'Nomor shipment' }}</th>
                                @if (! $isCustomer)<th>Customer</th>@endif
                                <th>Rute Perjalanan</th>
                                <th>Jasa Pengiriman</th>
                                <th>Status</th>
                                <th>Perkiraan tiba</th>
                                <th style="text-align:right;">Tindakan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($shipments as $shipment)
                                @php
                                    $statusClass = match($shipment->status) {
                                        'DELIVERED' => 'status-delivered',
                                        'IN_TRANSIT' => 'status-in-transit',
                                        'CREATED', 'BOOKED' => 'status-pending',
                                        default => 'status-pending'
                                    };
                                @endphp
                                <tr>
                                    <td>
                                        <a class="tracking-number" href="{{ route('shipments.show', $shipment) }}">
                                            {{ $shipment->shipment_number }}
                                        </a>
                                    </td>
                                    @if (! $isCustomer)
                                        <td style="font-weight:600;color:var(--text-heading);">
                                            {{ $shipment->customer->name }}
                                        </td>
                                    @endif
                                    <td>
                                        <div style="display:flex;align-items:center;gap:6px;font-weight:500;">
                                            <span>{{ $shipment->origin->city ?? $shipment->origin->name }}</span>
                                            <i data-lucide="arrow-right" style="width:13px;height:13px;color:var(--primary);"></i>
                                            <span>{{ $shipment->destination->city ?? $shipment->destination->name }}</span>
                                        </div>
                                    </td>
                                    <td>
                                        <div style="display:flex;align-items:center;gap:6px;">
                                            <i data-lucide="truck" style="width:13px;height:13px;color:var(--text-muted);"></i>
                                            <span>{{ $shipment->carrier->name }}</span>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="status-pill {{ $statusClass }}">
                                            {{ $statusLabels[$shipment->status] ?? $shipment->status }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="timestamp" style="color:var(--text-muted);">
                                            {{ $shipment->estimated_arrival_at?->format('d M Y, H:i') ?? $shipment->expected_arrival_at->format('d M Y, H:i') }}
                                        </span>
                                    </td>
                                    <td style="text-align:right;">
                                        <a class="button button-secondary button-sm" href="{{ route('shipments.show', $shipment) }}">
                                            <span>{{ $isCustomer ? 'Detail' : ($shipment->status === 'CREATED' ? 'Proses' : 'Kelola') }}</span>
                                            <i data-lucide="chevron-right" style="width:13px;height:13px;"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ $isCustomer ? 6 : 7 }}">
                                        <div class="empty-state">
                                            <div class="empty-state-icon">
                                                <i data-lucide="package-x" style="width:24px;height:24px;"></i>
                                            </div>
                                            <div class="empty-state-title">Tidak ada shipment yang sesuai</div>
                                            <div class="empty-state-desc">
                                                {{ $isCustomer ? 'Belum ada shipment yang ditugaskan ke akunmu. Admin atau staf akan menambahkannya.' : 'Belum ada shipment yang cocok dengan kriteria filter pencarian. Coba ubah kata kunci atau reset filter.' }}
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($shipments->hasPages())
                    <div style="padding:16px 24px;border-top:1px solid var(--border-subtle);background:#F8FAFC;">
                        {{ $shipments->links() }}
                    </div>
                @endif
            </article>
        </section>
    </main>
</div>
@endsection
