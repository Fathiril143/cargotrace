@extends('layouts.app', ['title' => 'Kendala Pengiriman'])

@section('body')
<div class="shell">
    @include('layouts.sidebar')

    <main class="main">
        <header class="topbar">
            <div class="breadcrumb">
                <a href="{{ route('dashboard') }}">CargoTrace</a>
                <span class="breadcrumb-separator"><i data-lucide="chevron-right" style="width:14px;height:14px;"></i></span>
                <span class="breadcrumb-current">Kendala Pengiriman</span>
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
                        <i data-lucide="alert-triangle" style="width:13px;height:13px;color:var(--alert-amber);"></i>
                        <span>Pusat Resolusi Masalah</span>
                    </div>
                    <h1 class="headline">Kendala Pengiriman</h1>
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
