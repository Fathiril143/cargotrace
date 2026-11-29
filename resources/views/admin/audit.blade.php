@extends('layouts.app', ['title' => 'Riwayat aktivitas'])

@section('body')
<div class="shell">
    @include('layouts.sidebar')

    <main class="main">
        <header class="topbar">
            <div class="breadcrumb">
                <a href="{{ route('admin.home') }}">Admin</a>
                <span class="breadcrumb-separator"><i data-lucide="chevron-right" style="width:14px;height:14px;"></i></span>
                <span class="breadcrumb-current">Audit Log</span>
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
                        <i data-lucide="shield-check" style="width:13px;height:13px;"></i>
                        <span>Keamanan & Jejak Operasional</span>
                    </div>
                    <h1 class="headline">Riwayat Aktivitas (Audit Trail)</h1>
                    <p class="lead">Log transaksi, audit trail sistem, dan rekaman perubahan entitas penting yang dilakukan oleh aktor sistem atau operator.</p>
                </div>
            </div>

            <article class="panel" style="padding:0;overflow:hidden;margin-top:0;">
                <div class="panel-header" style="padding:18px 24px;margin:0;">
                    <div class="panel-title">
                        <i data-lucide="history" style="width:18px;height:18px;color:var(--primary);"></i>
                        <span>Log Aktivitas Sistem</span>
                    </div>
                    <span class="chart-badge font-mono">{{ $logs->total() }} Entri Log</span>
                </div>

                <div class="table-wrap">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Timestamp</th>
                                <th>Aktor / Pengguna</th>
                                <th>Aksi Transaksi</th>
                                <th>Entitas Target</th>
                                <th>Detail Payload</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($logs as $log)
                                <tr>
                                    <td>
                                        <span class="timestamp" style="font-size:12px;color:var(--text-muted);">
                                            {{ $log->created_at->format('d M Y, H:i:s') }}
                                        </span>
                                    </td>
                                    <td>
                                        <div style="display:flex;align-items:center;gap:6px;">
                                            <i data-lucide="user" style="width:13px;height:13px;color:var(--primary);"></i>
                                            <strong style="color:var(--text-heading);font-size:13px;">
                                                {{ $log->user?->name ?? 'System' }}
                                            </strong>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="status-pill status-pill-in-transit font-mono" style="font-size:11px;">
                                            {{ $log->action }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="tracking-number">
                                            {{ class_basename($log->entity_type) }} #{{ $log->entity_id }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="font-mono" style="font-size:11.5px;color:var(--text-body);background:#F8FAFC;padding:6px 10px;border-radius:6px;border:1px solid var(--border-subtle);max-width:380px;overflow-x:auto;white-space:nowrap;">
                                            {{ json_encode($log->details, JSON_UNESCAPED_UNICODE) }}
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5">
                                        <div class="empty-state">
                                            <div class="empty-state-icon">
                                                <i data-lucide="shield" style="width:24px;height:24px;"></i>
                                            </div>
                                            <div class="empty-state-title">Belum ada aktivitas tercatat</div>
                                            <div class="empty-state-desc">Setiap aksi signifikan dari admin atau staf akan dicatat otomatis di sini.</div>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($logs->hasPages())
                    <div style="padding:16px 24px;border-top:1px solid var(--border-subtle);background:#F8FAFC;">
                        {{ $logs->links() }}
                    </div>
                @endif
            </article>
        </section>
    </main>
</div>
@endsection
