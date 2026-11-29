@extends('layouts.app', ['title' => 'Ringkasan'])

@section('head')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4"></script>
    <style>
        .dashboard-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 24px;
            flex-wrap: wrap;
        }
        .action-banner {
            background: #FFFFFF;
            border: 1px solid var(--border-subtle);
            border-left: 4px solid var(--primary);
            border-radius: var(--radius-lg);
            padding: 18px 24px;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            box-shadow: var(--shadow-card);
        }
        .action-banner h2 {
            font-size: 15px;
            font-weight: 700;
            color: var(--text-heading);
            margin-bottom: 4px;
        }
        .action-banner p {
            color: var(--text-muted);
            font-size: 13px;
            margin: 0;
            line-height: 1.5;
        }
        .charts-row {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
            margin-bottom: 24px;
        }
        .chart-card {
            background: #FFFFFF;
            border: 1px solid var(--border-subtle);
            border-radius: var(--radius-lg);
            padding: 20px;
            box-shadow: var(--shadow-card);
        }
        .chart-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 16px;
            padding-bottom: 12px;
            border-bottom: 1px solid var(--border-subtle);
        }
        .chart-title {
            font-size: 14px;
            font-weight: 700;
            color: var(--text-heading);
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .chart-badge {
            font-size: 11px;
            font-weight: 600;
            color: var(--text-muted);
            background: var(--bg-page-subtle);
            padding: 3px 8px;
            border-radius: 999px;
            border: 1px solid var(--border-subtle);
        }
        .chart-canvas-container {
            position: relative;
            height: 220px;
            width: 100%;
        }
        .chart-empty {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 220px;
            color: var(--text-muted);
            border: 1px dashed var(--border-subtle);
            border-radius: var(--radius-md);
            font-size: 13px;
            gap: 8px;
            background: var(--bg-page);
        }
        .chart-fallback {
            display: none;
            padding: 20px;
            text-align: center;
            color: var(--text-muted);
            font-size: 13px;
        }
        .chart-card.chart-unavailable .chart-canvas-container { display: none; }
        .chart-card.chart-unavailable .chart-fallback { display: block; }
        .table-panel {
            padding: 0;
            overflow: hidden;
            background: #FFFFFF;
            border: 1px solid var(--border-subtle);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-card);
        }
        .table-panel-header {
            padding: 18px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid var(--border-subtle);
        }
        .table-panel-title h2 {
            font-size: 15px;
            font-weight: 700;
            color: var(--text-heading);
            margin: 0;
        }
        .table-panel-title p {
            font-size: 12.5px;
            color: var(--text-muted);
            margin: 3px 0 0;
        }
        @media (max-width: 900px) {
            .charts-row {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endsection

@section('body')
@php
    $isCustomer = auth()->user()->role === 'customer';
    $statusLabels = [
        'CREATED' => 'Menunggu proses',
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
                <span class="breadcrumb-current">Ringkasan</span>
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
            <div class="dashboard-header">
                <div>
                    <div class="welcome-badge">
                        <i data-lucide="sparkles" style="width:13px;height:13px;"></i>
                        <span>Portal Enterprise Logistik</span>
                    </div>
                    <h1 class="headline">{{ $isCustomer ? 'Pesanan saya' : 'Ringkasan pengiriman' }}</h1>
                    <p class="lead">{{ $isCustomer ? 'Pantau shipment yang dibuat tim CargoTrace untukmu: status, perkiraan tiba, dan perjalanan barang.' : 'Pantau status pengiriman, keterlambatan, dan kendala operasional secara real-time.' }}</p>
                </div>
                @if ($isCustomer)
                    <a class="button" href="{{ route('shipments.index') }}">
                        <i data-lucide="package" style="width:16px;height:16px;"></i>
                        <span>Lihat shipment saya</span>
                    </a>
                @elseif (auth()->user()->role === 'admin' || auth()->user()->role === 'operator')
                    <a class="button" href="{{ route('shipments.create') }}">
                        <i data-lucide="plus" style="width:16px;height:16px;"></i>
                        <span>Buat shipment baru</span>
                    </a>
                @endif
            </div>

            @if ($isCustomer)
                <div class="action-banner">
                    <div>
                        <h2>Pantau pengirimanmu</h2>
                        <p>Shipment dibuat oleh tim operasional CargoTrace. Pilih salah satu pengiriman untuk melihat status live, rute perjalanan pada peta, dan riwayat checkpoint.</p>
                    </div>
                    <a class="button button-secondary" href="{{ route('tracking.index') }}">
                        <span>Lihat riwayat tracking</span>
                        <i data-lucide="arrow-right" style="width:15px;height:15px;"></i>
                    </a>
                </div>
            @elseif (auth()->user()->role === 'admin')
                <div class="action-banner">
                    <div>
                        <h2>Konsol Administrasi CargoTrace</h2>
                        <p>Kelola akun pengguna, armada jasa pengiriman rekanan, database lokasi, dan audit log keamanan operasional.</p>
                    </div>
                    <a class="button button-secondary" href="{{ route('admin.home') }}">
                        <i data-lucide="settings" style="width:15px;height:15px;"></i>
                        <span>Buka Admin Console</span>
                    </a>
                </div>
            @endif

            <!-- KPI Metric Cards with Vector Icons and Soft Pastel Boxes -->
            <div class="kpi-grid">
                <article class="kpi-card">
                    <div class="kpi-top">
                        <span class="kpi-label">{{ $isCustomer ? 'Total Pesanan' : 'Total Shipment' }}</span>
                        <div class="kpi-icon-wrap kpi-icon-blue">
                            <i data-lucide="package" style="width:18px;height:18px;"></i>
                        </div>
                    </div>
                    <div>
                        <div class="kpi-value font-mono">{{ number_format($total) }}</div>
                        <div class="kpi-subtitle">Semua order terdaftar</div>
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
                        <div class="kpi-value font-mono">{{ number_format($inTransit) }}</div>
                        <div class="kpi-subtitle">Aktif menuju tujuan</div>
                    </div>
                </article>

                <article class="kpi-card">
                    <div class="kpi-top">
                        <span class="kpi-label">Terlambat</span>
                        <div class="kpi-icon-wrap kpi-icon-amber">
                            <i data-lucide="clock" style="width:18px;height:18px;"></i>
                        </div>
                    </div>
                    <div>
                        <div class="kpi-value font-mono">{{ number_format($delayed) }}</div>
                        <div class="kpi-subtitle">{{ number_format($delayRate, 1) }}% dari seluruh pengiriman</div>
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
                        <div class="kpi-subtitle">{{ number_format($exceptionRate, 1) }}% order terdampak</div>
                    </div>
                </article>
            </div>

            <!-- Operational Charts -->
            <div class="charts-row">
                <article class="chart-card">
                    <div class="chart-header">
                        <div class="chart-title">
                            <i data-lucide="pie-chart" style="width:16px;height:16px;color:var(--primary);"></i>
                            <span>{{ $isCustomer ? 'Status Pesanan' : 'Distribusi Status Pengiriman' }}</span>
                        </div>
                        <span class="chart-badge font-mono">{{ number_format($total) }} total</span>
                    </div>
                    @if ($total > 0)
                        <div class="chart-canvas-container">
                            <canvas id="status-chart" aria-label="Grafik jumlah pengiriman menurut status"></canvas>
                        </div>
                        <div class="chart-fallback">Grafik status belum dapat dimuat.</div>
                    @else
                        <div class="chart-empty">
                            <i data-lucide="inbox" style="width:28px;height:28px;"></i>
                            <span>Belum ada pesanan untuk ditampilkan dalam grafik.</span>
                        </div>
                    @endif
                </article>

                <article class="chart-card">
                    <div class="chart-header">
                        <div class="chart-title">
                            <i data-lucide="bar-chart-2" style="width:16px;height:16px;color:var(--primary);"></i>
                            <span>{{ $isCustomer ? 'Jasa Pengiriman Digunakan' : 'Volume Per Jasa Pengiriman' }}</span>
                        </div>
                        <span class="chart-badge font-mono">{{ $byCarrier->count() }} vendor</span>
                    </div>
                    @if ($byCarrier->isNotEmpty())
                        <div class="chart-canvas-container">
                            <canvas id="carrier-chart" aria-label="Grafik jumlah pengiriman menurut jasa"></canvas>
                        </div>
                        <div class="chart-fallback">Grafik vendor belum dapat dimuat.</div>
                    @else
                        <div class="chart-empty">
                            <i data-lucide="truck" style="width:28px;height:28px;"></i>
                            <span>Data vendor akan muncul setelah pesanan dibuat.</span>
                        </div>
                    @endif
                </article>
            </div>

            <!-- Recent Shipments Table -->
            <article class="table-panel">
                <div class="table-panel-header">
                    <div class="table-panel-title">
                        <h2>{{ $isCustomer ? 'Pesanan terbaru' : 'Pengiriman terbaru' }}</h2>
                        <p>Daftar shipment paling mutakhir yang terdaftar pada sistem.</p>
                    </div>
                    <a href="{{ route('shipments.index') }}" class="button button-secondary button-sm">
                        <span>Lihat semua</span>
                        <i data-lucide="arrow-right" style="width:14px;height:14px;"></i>
                    </a>
                </div>
                <div class="table-wrap">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Tracking ID</th>
                                <th>Rute Perjalanan</th>
                                <th>Status</th>
                                <th>Estimasi Tiba (ETA)</th>
                                <th style="text-align:right;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recent as $shipment)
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
                                    <td>
                                        <div style="font-weight:600;color:var(--text-heading);display:flex;align-items:center;gap:6px;">
                                            <span>{{ $shipment->origin->city ?? $shipment->origin->name }}</span>
                                            <i data-lucide="arrow-right" style="width:13px;height:13px;color:var(--text-muted);"></i>
                                            <span>{{ $shipment->destination->city ?? $shipment->destination->name }}</span>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="status-pill {{ $statusClass }}">
                                            {{ $isCustomer && $shipment->status === 'CREATED' ? 'Menunggu diproses' : ($statusLabels[$shipment->status] ?? $shipment->status) }}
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
                                            <div class="empty-state-desc">
                                                {{ $isCustomer ? 'Belum ada shipment yang ditugaskan ke akunmu. Admin atau staf operasional akan menambahkan order untukmu.' : 'Belum ada transaksi pengiriman barang yang tercatat pada sistem.' }}
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </article>
        </section>
    </main>
</div>

<script>
if (typeof Chart === 'undefined') {
    document.querySelectorAll('.chart-card:has(canvas)').forEach(panel => panel.classList.add('chart-unavailable'));
} else {
    // Enterprise B2B Soft & Contrasting Palette
    const corporateColors = ['#2563EB', '#38BDF8', '#059669', '#D97706', '#64748B'];
    const statusCanvas = document.getElementById('status-chart');
    if (statusCanvas) {
        const statusLabels = @js(array_map(fn ($status) => $statusLabels[$status] ?? str_replace('_', ' ', $status), array_keys($byStatus)));
        new Chart(statusCanvas, {
            type: 'doughnut',
            data: {
                labels: statusLabels,
                datasets: [{
                    data: @js(array_values($byStatus)),
                    backgroundColor: corporateColors,
                    borderWidth: 2,
                    borderColor: '#FFFFFF',
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '72%',
                plugins: {
                    legend: {
                        position: 'right',
                        labels: {
                            boxWidth: 10,
                            boxHeight: 10,
                            padding: 12,
                            font: { size: 11, family: "'Plus Jakarta Sans', sans-serif" },
                            color: '#475569'
                        }
                    }
                }
            }
        });
    }

    const carrierCanvas = document.getElementById('carrier-chart');
    if (carrierCanvas) {
        new Chart(carrierCanvas, {
            type: 'bar',
            data: {
                labels: @js($byCarrier->pluck('label')),
                datasets: [{
                    data: @js($byCarrier->pluck('total')),
                    backgroundColor: '#2563EB',
                    borderRadius: 6,
                    barThickness: 16
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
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
}
</script>
@endsection
