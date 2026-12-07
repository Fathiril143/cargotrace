@extends('layouts.app', ['title' => __('Live Tracking')])

@section('body')
<div class="shell">
    @include('layouts.sidebar')

    <main class="main">
        @include('layouts.topbar', ['current' => __('Live Tracking')])

        <section class="content">
            <div class="page-header">
                <div>
                    <div class="welcome-badge">
                        <i data-lucide="radio" style="width:13px;height:13px;"></i>
                        <span>Stream Telemetri Operasional</span>
                    </div>
                    <h1 class="headline">{{ __('Live Tracking') }}</h1>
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
