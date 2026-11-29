@extends('layouts.app', ['title' => 'Live Tracking'])

@section('body')
<div class="shell">
    @include('layouts.sidebar')

    <main class="main">
        <header class="topbar">
            <div class="breadcrumb">
                <a href="{{ route('dashboard') }}">CargoTrace</a>
                <span class="breadcrumb-separator"><i data-lucide="chevron-right" style="width:14px;height:14px;"></i></span>
                <span class="breadcrumb-current">Live Tracking</span>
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
            <div class="page-header">
                <div>
                    <div class="welcome-badge">
                        <i data-lucide="radio" style="width:13px;height:13px;"></i>
                        <span>Stream Telemetri Operasional</span>
                    </div>
                    <h1 class="headline">Live Tracking</h1>
                    <p class="lead">Audit riwayat pergerakan kargo dan checkpoint transit yang tercatat pada sistem secara berkala.</p>
                </div>
            </div>

            <article class="panel" style="padding:0;overflow:hidden;">
                <div class="panel-header" style="padding:18px 24px;margin:0;">
                    <div class="panel-title">
                        <i data-lucide="activity" style="width:18px;height:18px;color:var(--primary);"></i>
                        <span>Daftar Log Event Checkpoint</span>
                    </div>
                    <span class="chart-badge font-mono">{{ $events->total() }} Log Kejadian</span>
                </div>

                <div class="table-wrap">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Timestamp</th>
                                <th>Tracking ID</th>
                                <th>Event Type</th>
                                <th>Lokasi / Koordinat</th>
                                <th>Keterangan</th>
                                <th style="text-align:right;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($events as $event)
                                <tr>
                                    <td>
                                        <div class="timestamp" style="color:var(--text-muted);font-size:12.5px;">
                                            {{ $event->occurred_at->format('d M Y, H:i') }}
                                        </div>
                                    </td>
                                    <td>
                                        <a href="{{ route('shipments.show', $event->shipment) }}" class="tracking-number">
                                            {{ $event->shipment->shipment_number }}
                                        </a>
                                    </td>
                                    <td>
                                        <span class="status-pill status-pill-in-transit" style="font-size:11.5px;">
                                            {{ str_replace('_', ' ', $event->event_type) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div style="display:flex;align-items:center;gap:6px;">
                                            <i data-lucide="map-pin" style="width:13px;height:13px;color:var(--primary);flex-shrink:0;"></i>
                                            <span class="{{ ($event->latitude !== null) ? 'font-mono' : '' }}" style="font-size:13px;">
                                                {{ $event->location?->name ?? ($event->latitude !== null && $event->longitude !== null ? number_format($event->latitude, 4).', '.number_format($event->longitude, 4) : '—') }}
                                            </span>
                                        </div>
                                    </td>
                                    <td>
                                        <span style="color:var(--text-body);font-size:13px;">
                                            {{ $event->description ?? '—' }}
                                        </span>
                                    </td>
                                    <td style="text-align:right;">
                                        <a class="button button-secondary button-sm" href="{{ route('shipments.show', $event->shipment) }}">
                                            <span>Lihat Peta</span>
                                            <i data-lucide="chevron-right" style="width:13px;height:13px;"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6">
                                        <div class="empty-state">
                                            <div class="empty-state-icon">
                                                <i data-lucide="map-pin-off" style="width:24px;height:24px;"></i>
                                            </div>
                                            <div class="empty-state-title">Belum ada data tracking</div>
                                            <div class="empty-state-desc">Belum ada tracking event yang dicatat oleh tim staf operasional untuk shipment kargo Anda.</div>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($events->hasPages())
                    <div style="padding:16px 24px;border-top:1px solid var(--border-subtle);background:#F8FAFC;">
                        {{ $events->links() }}
                    </div>
                @endif
            </article>
        </section>
    </main>
</div>
@endsection
