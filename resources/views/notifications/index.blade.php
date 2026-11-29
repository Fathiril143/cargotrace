@extends('layouts.app', ['title' => 'Notifikasi'])

@section('body')
<div class="shell">
    @include('layouts.sidebar')

    <main class="main">
        <header class="topbar">
            <div class="breadcrumb">
                <a href="{{ route('dashboard') }}">CargoTrace</a>
                <span class="breadcrumb-separator"><i data-lucide="chevron-right" style="width:14px;height:14px;"></i></span>
                <span class="breadcrumb-current">Notifikasi</span>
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
                        <i data-lucide="bell" style="width:13px;height:13px;"></i>
                        <span>Pemberitahuan Sistem</span>
                    </div>
                    <h1 class="headline">Notifikasi Pengiriman</h1>
                    <p class="lead">{{ $unreadCount }} notifikasi belum dibaca mengenai pembaruan status dan perpindahan barang kargo.</p>
                </div>
            </div>

            <article class="panel" style="padding:0;overflow:hidden;">
                <div class="panel-header" style="padding:18px 24px;margin:0;">
                    <div class="panel-title">
                        <i data-lucide="inbox" style="width:18px;height:18px;color:var(--primary);"></i>
                        <span>Pusat Notifikasi</span>
                    </div>
                    <span class="chart-badge font-mono">{{ $notifications->total() }} Pesan</span>
                </div>

                @forelse($notifications as $notification)
                    <div style="padding:18px 24px;border-bottom:1px solid var(--border-subtle);display:flex;justify-content:space-between;gap:18px;align-items:center;background:{{ $notification->read_at ? '#FFFFFF' : '#F8FAFC' }};transition:background 0.15s ease;">
                        <div style="display:flex;align-items:flex-start;gap:14px;">
                            <div style="width:36px;height:36px;border-radius:10px;background:{{ $notification->read_at ? '#F1F5F9' : '#EFF6FF' }};color:{{ $notification->read_at ? 'var(--text-muted)' : 'var(--primary)' }};display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                <i data-lucide="{{ $notification->read_at ? 'bell-off' : 'bell' }}" style="width:18px;height:18px;"></i>
                            </div>
                            <div>
                                <div style="display:flex;align-items:center;gap:8px;">
                                    <strong style="font-size:14px;color:var(--text-heading);">
                                        {{ $notification->data['title'] ?? 'CargoTrace update' }}
                                    </strong>
                                    @if(!$notification->read_at)
                                        <span class="status-pill status-pill-in-transit" style="font-size:10.5px;padding:2px 7px;">Baru</span>
                                    @endif
                                </div>
                                <p style="margin:4px 0 8px;color:var(--text-body);font-size:13px;line-height:1.5;">
                                    {{ $notification->data['message'] ?? '' }}
                                </p>
                                <div style="display:flex;align-items:center;gap:12px;">
                                    @if(!empty($notification->data['url']))
                                        <a href="{{ $notification->data['url'] }}" class="table-link" style="font-size:12.5px;">
                                            <span>{{ $notification->data['shipment_number'] ?? 'Lihat shipment' }}</span>
                                            <i data-lucide="arrow-right" style="width:12px;height:12px;"></i>
                                        </a>
                                    @endif
                                    <span class="timestamp" style="font-size:11.5px;color:var(--text-subtle);">
                                        {{ $notification->created_at->diffForHumans() }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        @if(!$notification->read_at)
                            <form method="post" action="{{ route('notifications.read', $notification->id) }}" style="margin:0;flex-shrink:0;">
                                @csrf
                                @method('PATCH')
                                <button class="button button-secondary button-sm" type="submit">
                                    <i data-lucide="check" style="width:14px;height:14px;"></i>
                                    <span>Tandai dibaca</span>
                                </button>
                            </form>
                        @endif
                    </div>
                @empty
                    <div class="empty-state">
                        <div class="empty-state-icon">
                            <i data-lucide="bell-off" style="width:24px;height:24px;"></i>
                        </div>
                        <div class="empty-state-title">Tidak ada notifikasi</div>
                        <div class="empty-state-desc">Pemberitahuan perubahan status kargo atau mitigasi exception akan muncul di sini.</div>
                    </div>
                @endforelse

                @if($notifications->hasPages())
                    <div style="padding:16px 24px;background:#F8FAFC;">
                        {{ $notifications->links() }}
                    </div>
                @endif
            </article>
        </section>
    </main>
</div>
@endsection
