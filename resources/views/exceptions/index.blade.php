@extends('layouts.app', ['title' => __('Kendala')])

@section('body')
<div class="shell">
    @include('layouts.sidebar')

    <main class="main">
        @include('layouts.topbar', ['current' => __('Kendala')])

        <section class="content">
            <div class="page-header">
                <div>
                    <div class="welcome-badge">
                        <i data-lucide="alert-triangle" style="width:13px;height:13px;color:var(--alert-amber);"></i>
                        <span>{{ __('Kendala (Exceptions)') }}</span>
                    </div>
                    <h1 class="headline">{{ __('Kendala') }}</h1>
                    <p class="lead">Daftar kendala perjalanan, anomali status, dan perkembangan penanganan kasus operasional kargo.</p>
                </div>
            </div>

            <article class="panel" style="padding:0;overflow:hidden;">
                <div class="panel-header" style="padding:18px 24px;margin:0;">
                    <div class="panel-title">
                        <i data-lucide="alert-circle" style="width:18px;height:18px;color:var(--alert-amber);"></i>
                        <span>Daftar Log Exception & Status Penanganan</span>
                    </div>
                    <span class="chart-badge font-mono">{{ $exceptions->total() }} Kendala Tercatat</span>
                </div>

                <div class="table-wrap">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Timestamp</th>
                                <th>Tracking ID</th>
                                <th>Jenis Kendala</th>
                                <th>Tingkat Severity</th>
                                <th>Status Kasus</th>
                                <th>Keterangan / Investigasi</th>
                                <th style="text-align:right;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($exceptions as $exception)
                                <tr>
                                    <td>
                                        <span class="timestamp" style="font-size:12.5px;color:var(--text-muted);">
                                            {{ $exception->detected_at->format('d M Y, H:i') }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('shipments.show', $exception->shipment) }}" class="tracking-number">
                                            {{ $exception->shipment->shipment_number }}
                                        </a>
                                    </td>
                                    <td>
                                        <strong style="color:var(--text-heading);font-size:13px;">
                                            {{ str_replace('_', ' ', $exception->type) }}
                                        </strong>
                                    </td>
                                    <td>
                                        <span class="status-pill status-pill-delayed font-mono" style="font-size:11.5px;">
                                            {{ $exception->severity }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="status-pill {{ $exception->status === 'RESOLVED' ? 'status-pill-delivered' : 'status-pill-pending' }}" style="font-size:11.5px;">
                                            {{ $exception->status }}
                                        </span>
                                    </td>
                                    <td>
                                        <span style="color:var(--text-body);font-size:13px;">
                                            {{ $exception->description ?? '—' }}
                                        </span>
                                    </td>
                                    <td style="text-align:right;">
                                        <a class="button button-secondary button-sm" href="{{ route('shipments.show', $exception->shipment) }}#kendala">
                                            <span>Buka</span>
                                            <i data-lucide="chevron-right" style="width:13px;height:13px;"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7">
                                        <div class="empty-state">
                                            <div class="empty-state-icon" style="background:#ECFDF5;color:var(--status-success);border-color:#A7F3D0;">
                                                <i data-lucide="shield-check" style="width:24px;height:24px;"></i>
                                            </div>
                                            <div class="empty-state-title">Semua pengiriman normal</div>
                                            <div class="empty-state-desc">Belum ada kendala atau exception yang dilaporkan pada transaksi pengiriman Anda.</div>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($exceptions->hasPages())
                    <div style="padding:16px 24px;border-top:1px solid var(--border-subtle);background:#F8FAFC;">
                        {{ $exceptions->links() }}
                    </div>
                @endif
            </article>
        </section>
    </main>
</div>
@endsection
