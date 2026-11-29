@extends('layouts.app', ['title' => 'Dashboard Admin'])

@section('head')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4"></script>
<style>
    .admin-hero-card {
        background: #FFFFFF;
        border: 1px solid var(--border-subtle);
        border-radius: var(--radius-lg);
        padding: 24px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        box-shadow: var(--shadow-card);
        margin-bottom: 24px;
        border-left: 4px solid var(--primary);
        flex-wrap: wrap;
    }
    .admin-charts-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
        margin-top: 16px;
    }
    .admin-chart-box {
        position: relative;
        height: 240px;
        width: 100%;
    }
    .admin-chart-empty {
        display: none;
        padding: 40px;
        text-align: center;
        color: var(--text-muted);
        font-size: 13px;
    }
    .admin-charts-grid.no-chart .admin-chart-box { display: none; }
    .admin-charts-grid.no-chart .admin-chart-empty { display: block; }

    .admin-split-layout {
        display: grid;
        grid-template-columns: minmax(0, 1.7fr) minmax(280px, 1fr);
        gap: 20px;
        align-items: start;
        margin-top: 16px;
    }
    .action-tiles-grid {
        display: grid;
        gap: 12px;
    }
    .action-tile {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 16px;
        border: 1px solid var(--border-subtle);
        border-radius: var(--radius-md);
        background: #FFFFFF;
        color: var(--text-heading);
        text-decoration: none;
        box-shadow: var(--shadow-subtle);
        transition: all 0.15s ease;
    }
    .action-tile:hover {
        border-color: var(--primary);
        background: #F8FAFC;
        transform: translateY(-1px);
        box-shadow: var(--shadow-card);
    }
    .action-tile-title {
        font-size: 13.5px;
        font-weight: 700;
        color: var(--text-heading);
    }
    .action-tile-sub {
        font-size: 12px;
        color: var(--text-muted);
        margin-top: 2px;
    }

    .status-count-grid {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 12px;
        margin-top: 16px;
    }
    .status-count-item {
        background: #FFFFFF;
        border: 1px solid var(--border-subtle);
        border-radius: var(--radius-md);
        padding: 16px;
        box-shadow: var(--shadow-subtle);
    }
    .status-count-num {
        font-size: 22px;
        font-weight: 800;
        color: var(--text-heading);
    }
    .status-count-label {
        font-size: 11.5px;
        color: var(--text-muted);
        font-weight: 600;
        margin-top: 4px;
    }

    .config-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 14px;
        margin-top: 16px;
    }

    @media (max-width: 1024px) {
        .admin-split-layout { grid-template-columns: 1fr; }
        .status-count-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
    }
    @media (max-width: 768px) {
        .admin-charts-grid { grid-template-columns: 1fr; }
        .status-count-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
</style>
@endsection

@section('body')
@php
    $statusLabels = [
        'CREATED' => 'Menunggu diproses',
        'BOOKED' => 'Sudah dipesan',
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
                <a href="{{ route('admin.home') }}">CargoTrace</a>
                <span class="breadcrumb-separator"><i data-lucide="chevron-right" style="width:14px;height:14px;"></i></span>
                <span class="breadcrumb-current">Dashboard Admin</span>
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
            <!-- Enterprise Light Hero Banner -->
            <div class="admin-hero-card">
                <div>
                    <div class="welcome-badge">
                        <i data-lucide="shield" style="width:13px;height:13px;"></i>
                        <span>Konsol Eksekutif & Manajemen Kargo</span>
                    </div>
                    <h1 class="headline">Dashboard Admin</h1>
                    <p class="lead">Buat shipment untuk customer, awasi operasional armada, dan pantau seluruh pergerakan logistik B2B secara terpusat.</p>
                </div>
                <a class="button" href="{{ route('shipments.create') }}">
                    <i data-lucide="plus" style="width:16px;height:16px;"></i>
                    <span>Buat shipment baru</span>
                </a>
            </div>

            <!-- KPI Metric Cards -->
            <div class="kpi-grid">
                <article class="kpi-card">
                    <div class="kpi-top">
                        <span class="kpi-label">Total Pesanan</span>
                        <div class="kpi-icon-wrap kpi-icon-blue">
                            <i data-lucide="package" style="width:18px;height:18px;"></i>
                        </div>
                    </div>
                    <div>
                        <div class="kpi-value font-mono">{{ number_format($totalShipments) }}</div>
                        <div class="kpi-subtitle">Semua pengiriman tercatat</div>
                    </div>
                </article>

                <article class="kpi-card">
                    <div class="kpi-top">
                        <span class="kpi-label">Menunggu Diproses</span>
                        <div class="kpi-icon-wrap kpi-icon-amber">
                            <i data-lucide="clock" style="width:18px;height:18px;"></i>
                        </div>
                    </div>
                    <div>
                        <div class="kpi-value font-mono">{{ number_format($pendingShipments) }}</div>
                        <div class="kpi-subtitle">Perlu diperiksa admin atau staf</div>
                    </div>
                </article>

                <article class="kpi-card">
                    <div class="kpi-top">
                        <span class="kpi-label">Dalam Perjalanan</span>
                        <div class="kpi-icon-wrap kpi-icon-blue">
                            <i data-lucide="truck" style="width:18px;height:18px;"></i>
                        </div>
                    </div>
                    <div>
                        <div class="kpi-value font-mono">{{ number_format($inTransitShipments) }}</div>
                        <div class="kpi-subtitle">Berstatus dalam perjalanan</div>
                    </div>
                </article>

                <article class="kpi-card">
                    <div class="kpi-top">
                        <span class="kpi-label">Kendala Terbuka</span>
                        <div class="kpi-icon-wrap kpi-icon-rose">
                            <i data-lucide="alert-triangle" style="width:18px;height:18px;"></i>
                        </div>
                    </div>
                    <div>
                        <div class="kpi-value font-mono">{{ number_format($openExceptions) }}</div>
                        <div class="kpi-subtitle">Perlu tindak lanjut cepat</div>
                    </div>
                </article>
            </div>

            <!-- Pending Orders & Attention Tiles -->
            <section style="margin-top:24px;">
                <div class="panel-header" style="padding-bottom:12px;border:none;margin-bottom:0;">
                    <div>
                        <h2 style="font-size:16px;font-weight:700;color:var(--text-heading);margin:0;">Shipment yang Baru Dibuat</h2>
                        <p style="font-size:12.5px;color:var(--text-muted);margin:3px 0 0;">Buka shipment untuk memeriksa kelengkapan data dan memperbarui statusnya.</p>
                    </div>
                    <a href="{{ route('shipments.index', ['status'=>'CREATED']) }}" class="table-link" style="font-size:13px;">
                        <span>Lihat semua</span>
                        <i data-lucide="arrow-right" style="width:13px;height:13px;"></i>
                    </a>
                </div>

                <div class="admin-split-layout">
                    <article class="panel" style="padding:0;overflow:hidden;margin-top:0;">
                        <div class="table-wrap">
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <th>Nomor</th>
                                        <th>Customer</th>
                                        <th>Rute</th>
                                        <th>Dibuat</th>
                                        <th style="text-align:right;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($pendingOrders as $order)
                                        <tr>
                                            <td>
                                                <a href="{{ route('shipments.show', $order) }}" class="tracking-number">
                                                    {{ $order->shipment_number }}
                                                </a>
                                            </td>
                                            <td style="font-weight:600;color:var(--text-heading);">{{ $order->customer->name }}</td>
                                            <td>
                                                <div style="display:flex;align-items:center;gap:5px;">
                                                    <span>{{ $order->origin->city ?? $order->origin->name }}</span>
                                                    <i data-lucide="arrow-right" style="width:12px;height:12px;color:var(--primary);"></i>
                                                    <span>{{ $order->destination->city ?? $order->destination->name }}</span>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="timestamp" style="color:var(--text-muted);">
                                                    {{ $order->created_at->format('d M Y') }}
                                                </span>
                                            </td>
                                            <td style="text-align:right;">
                                                <a class="button button-secondary button-sm" href="{{ route('shipments.show', $order) }}">
                                                    <span>Proses</span>
                                                    <i data-lucide="chevron-right" style="width:13px;height:13px;"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5">
                                                <div class="empty-state" style="padding:32px 0;">
                                                    <div class="empty-state-icon">
                                                        <i data-lucide="inbox" style="width:20px;height:20px;"></i>
                                                    </div>
                                                    <div class="empty-state-title">Belum ada shipment baru</div>
                                                    <div class="empty-state-desc">Pesanan berstatus Created akan ditampilkan di sini untuk segera diproses.</div>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </article>

                    <!-- Attention Tiles -->
                    <article class="panel" style="margin-top:0;padding:20px;">
                        <div class="panel-title" style="margin-bottom:14px;">
                            <i data-lucide="alert-circle" style="width:16px;height:16px;color:var(--alert-amber);"></i>
                            <span>Perlu Perhatian</span>
                        </div>
                        <div class="action-tiles-grid">
                            <a class="action-tile" href="{{ route('shipments.index', ['delayed'=>'1']) }}">
                                <div>
                                    <div class="action-tile-title">Pengiriman Terlambat</div>
                                    <div class="action-tile-sub">{{ number_format($delayedShipments) }} pengiriman melewati estimasi tiba</div>
                                </div>
                                <i data-lucide="chevron-right" style="width:16px;height:16px;color:var(--text-muted);"></i>
                            </a>
                            <a class="action-tile" href="{{ route('exceptions.index') }}">
                                <div>
                                    <div class="action-tile-title">Kendala Pengiriman</div>
                                    <div class="action-tile-sub">{{ number_format($openExceptions) }} exception masih berstatus terbuka</div>
                                </div>
                                <i data-lucide="chevron-right" style="width:16px;height:16px;color:var(--text-muted);"></i>
                            </a>
                        </div>
                    </article>
                </div>
            </section>

            <!-- Status Distribution Counts -->
            <section style="margin-top:28px;">
                <div class="panel-header" style="padding-bottom:12px;border:none;margin-bottom:0;">
                    <div>
                        <h2 style="font-size:16px;font-weight:700;color:var(--text-heading);margin:0;">Status Semua Pengiriman</h2>
                        <p style="font-size:12.5px;color:var(--text-muted);margin:3px 0 0;">Volume muatan pada setiap tahap lifecycle pengiriman.</p>
                    </div>
                </div>
                <div class="status-count-grid">
                    @foreach($statusLabels as $status => $label)
                        <div class="status-count-item">
                            <div class="status-count-num font-mono">{{ number_format($statusCounts[$status] ?? 0) }}</div>
                            <div class="status-count-label">{{ $label }}</div>
                        </div>
                    @endforeach
                </div>
            </section>

            <!-- Operational Charts -->
            <section style="margin-top:28px;">
                <div class="panel-header" style="padding-bottom:12px;border:none;margin-bottom:0;">
                    <div>
                        <h2 style="font-size:16px;font-weight:700;color:var(--text-heading);margin:0;">Grafik Operasional Sistem</h2>
                        <p style="font-size:12.5px;color:var(--text-muted);margin:3px 0 0;">Analisis visual sebaran status dan vendor logistik.</p>
                    </div>
                </div>

                <div class="admin-charts-grid" id="admin-charts">
                    <article class="panel" style="margin-top:0;">
                        <div class="panel-header">
                            <div class="panel-title">
                                <i data-lucide="pie-chart" style="width:16px;height:16px;color:var(--primary);"></i>
                                <span>Pesanan Menurut Status</span>
                            </div>
                        </div>
                        <div class="admin-chart-box">
                            <canvas id="admin-status-chart" aria-label="Grafik jumlah pesanan menurut status"></canvas>
                        </div>
                        <p class="admin-chart-empty">Grafik tidak dapat dimuat. Jumlah per status tetap tersedia di atas.</p>
                    </article>

                    <article class="panel" style="margin-top:0;">
                        <div class="panel-header">
                            <div class="panel-title">
                                <i data-lucide="bar-chart-2" style="width:16px;height:16px;color:var(--primary);"></i>
                                <span>Pesanan Menurut Jasa Pengiriman</span>
                            </div>
                        </div>
                        <div class="admin-chart-box">
                            <canvas id="admin-carrier-chart" aria-label="Grafik jumlah pesanan menurut jasa pengiriman"></canvas>
                        </div>
                        <p class="admin-chart-empty">Grafik vendor kargo tidak dapat dimuat saat ini.</p>
                    </article>
                </div>
            </section>

            <!-- Operational Configurations Links -->
            <section style="margin-top:28px;">
                <div class="panel-header" style="padding-bottom:12px;border:none;margin-bottom:0;">
                    <div>
                        <h2 style="font-size:16px;font-weight:700;color:var(--text-heading);margin:0;">Pengaturan Operasional</h2>
                        <p style="font-size:12.5px;color:var(--text-muted);margin:3px 0 0;">Kelola master data pengguna, armada vendor, dan master titik koordinat lokasi.</p>
                    </div>
                </div>
                <div class="config-grid">
                    <a class="action-tile" href="{{ route('admin.users') }}">
                        <div style="display:flex;align-items:center;gap:12px;">
                            <div class="kpi-icon-wrap kpi-icon-blue" style="width:34px;height:34px;">
                                <i data-lucide="users" style="width:16px;height:16px;"></i>
                            </div>
                            <div>
                                <div class="action-tile-title">Pengguna</div>
                                <div class="action-tile-sub">{{ number_format($totalUsers) }} akun ({{ number_format($totalCustomers) }} customer, {{ number_format($totalOperators) }} staf)</div>
                            </div>
                        </div>
                        <i data-lucide="chevron-right" style="width:16px;height:16px;color:var(--text-muted);"></i>
                    </a>

                    <a class="action-tile" href="{{ route('admin.carriers') }}">
                        <div style="display:flex;align-items:center;gap:12px;">
                            <div class="kpi-icon-wrap kpi-icon-amber" style="width:34px;height:34px;">
                                <i data-lucide="truck" style="width:16px;height:16px;"></i>
                            </div>
                            <div>
                                <div class="action-tile-title">Jasa Pengiriman</div>
                                <div class="action-tile-sub">Atur mitra carrier dan kode tracking vendor</div>
                            </div>
                        </div>
                        <i data-lucide="chevron-right" style="width:16px;height:16px;color:var(--text-muted);"></i>
                    </a>

                    <a class="action-tile" href="{{ route('admin.locations') }}">
                        <div style="display:flex;align-items:center;gap:12px;">
                            <div class="kpi-icon-wrap kpi-icon-emerald" style="width:34px;height:34px;">
                                <i data-lucide="map-pin" style="width:16px;height:16px;"></i>
                            </div>
                            <div>
                                <div class="action-tile-title">Master Lokasi</div>
                                <div class="action-tile-sub">Kelola koordinat GPS hub dan titik rute</div>
                            </div>
                        </div>
                        <i data-lucide="chevron-right" style="width:16px;height:16px;color:var(--text-muted);"></i>
                    </a>

                    <a class="action-tile" href="{{ route('admin.audit') }}">
                        <div style="display:flex;align-items:center;gap:12px;">
                            <div class="kpi-icon-wrap kpi-icon-blue" style="width:34px;height:34px;">
                                <i data-lucide="shield-check" style="width:16px;height:16px;"></i>
                            </div>
                            <div>
                                <div class="action-tile-title">Riwayat Aktivitas</div>
                                <div class="action-tile-sub">Audit log perubahan sistem dan keamanan</div>
                            </div>
                        </div>
                        <i data-lucide="chevron-right" style="width:16px;height:16px;color:var(--text-muted);"></i>
                    </a>
                </div>
            </section>

            <!-- Recent Shipments Table -->
            <section style="margin-top:28px;">
                <div class="panel-header" style="padding-bottom:12px;border:none;margin-bottom:0;">
                    <div>
                        <h2 style="font-size:16px;font-weight:700;color:var(--text-heading);margin:0;">Pengiriman Terbaru</h2>
                        <p style="font-size:12.5px;color:var(--text-muted);margin:3px 0 0;">Shipment terkini yang didaftarkan untuk customer.</p>
                    </div>
                    <a href="{{ route('shipments.index') }}" class="table-link" style="font-size:13px;">
                        <span>Buka daftar lengkap</span>
                        <i data-lucide="arrow-right" style="width:13px;height:13px;"></i>
                    </a>
                </div>

                <article class="panel" style="padding:0;overflow:hidden;margin-top:0;">
                    <div class="table-wrap">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Nomor</th>
                                    <th>Customer</th>
                                    <th>Status</th>
                                    <th>Perkiraan Tiba</th>
                                    <th style="text-align:right;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentShipments as $shipment)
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
                                            <a href="{{ route('shipments.show', $shipment) }}" class="tracking-number">
                                                {{ $shipment->shipment_number }}
                                            </a>
                                        </td>
                                        <td style="font-weight:600;color:var(--text-heading);">{{ $shipment->customer->name }}</td>
                                        <td>
                                            <span class="status-pill {{ $statusClass }}">
                                                {{ $statusLabels[$shipment->status] ?? $shipment->status }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="timestamp" style="color:var(--text-muted);">
                                                {{ ($shipment->estimated_arrival_at ?? $shipment->expected_arrival_at)->format('d M Y, H:i') }}
                                            </span>
                                        </td>
                                        <td style="text-align:right;">
                                            <a class="button button-secondary button-sm" href="{{ route('shipments.show', $shipment) }}">
                                                <span>Detail</span>
                                                <i data-lucide="chevron-right" style="width:13px;height:13px;"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5">
                                            <div class="empty-state">
                                                <div class="empty-state-icon">
                                                    <i data-lucide="inbox" style="width:24px;height:24px;"></i>
                                                </div>
                                                <div class="empty-state-title">Belum ada pengiriman</div>
                                                <div class="empty-state-desc">Belum ada kargo aktif yang didaftarkan pada sistem.</div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </article>
            </section>
        </section>
    </main>
</div>

<script>
if (typeof Chart === 'undefined') {
    document.getElementById('admin-charts').classList.add('no-chart');
} else {
    const statusLabels = @js(array_values($statusLabels));
    const statusValues = @js(array_map(fn ($status) => (int) ($statusCounts[$status] ?? 0), array_keys($statusLabels)));
    const carrierLabels = @js($carrierCounts->pluck('label')->values());
    const carrierValues = @js($carrierCounts->pluck('total')->values());

    new Chart(document.getElementById('admin-status-chart'), {
        type: 'doughnut',
        data: {
            labels: statusLabels,
            datasets: [{
                data: statusValues,
                backgroundColor: ['#D97706', '#2563EB', '#38BDF8', '#059669', '#64748B'],
                borderWidth: 2,
                borderColor: '#FFFFFF'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '70%',
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        boxWidth: 10,
                        boxHeight: 10,
                        padding: 10,
                        font: { size: 11, family: "'Plus Jakarta Sans', sans-serif" },
                        color: '#475569'
                    }
                }
            }
        }
    });

    new Chart(document.getElementById('admin-carrier-chart'), {
        type: 'bar',
        data: {
            labels: carrierLabels,
            datasets: [{
                data: carrierValues,
                backgroundColor: '#2563EB',
                borderRadius: 6,
                barThickness: 16
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            indexAxis: 'y',
            plugins: { legend: { display: false } },
            scales: {
                x: {
                    beginAtZero: true,
                    ticks: { precision: 0, font: { size: 11, family: "'JetBrains Mono', monospace" }, color: '#64748B' },
                    grid: { color: '#F1F5F9' }
                },
                y: {
                    grid: { display: false },
                    ticks: { font: { size: 11, family: "'Plus Jakarta Sans', sans-serif" }, color: '#475569' }
                }
            }
        }
    });
}
</script>
@endsection
