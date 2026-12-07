@php
    $role = auth()->user()->role;
    $isAdmin = $role === 'admin';
    $isCustomer = $role === 'customer';
    $home = $isAdmin ? 'admin.home' : 'dashboard';
@endphp
<aside class="sidebar no-print" aria-label="Menu utama">
    <a class="brand-container" href="{{ route($home) }}">
        <div class="brand-icon">
            <i data-lucide="box" style="width:20px;height:20px;stroke-width:2.2px;"></i>
        </div>
        <div class="brand-text">
            <div class="brand-title">Cargo<span>Trace</span></div>
            <div class="brand-badge">{{ __('Logistics Visibility') }}</div>
        </div>
    </a>

    <div class="side-label">{{ $isAdmin ? __('Panel Admin') : ($isCustomer ? __('Portal Customer') : __('Panel Staf')) }}</div>
    <nav class="nav-list">
        <a class="nav-item {{ request()->routeIs('admin.home') || request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route($home) }}">
            <i data-lucide="layout-dashboard"></i>
            <span>{{ $isAdmin ? __('Dashboard Admin') : __('Ringkasan') }}</span>
        </a>
        <a class="nav-item {{ request()->routeIs('shipments.*') ? 'active' : '' }}" href="{{ route('shipments.index') }}">
            <i data-lucide="package"></i>
            <span>{{ $isCustomer ? __('Pesanan Saya') : __('Semua Pesanan') }}</span>
        </a>
        <a class="nav-item {{ request()->routeIs('tracking.*') ? 'active' : '' }}" href="{{ route('tracking.index') }}">
            <i data-lucide="map-pin"></i>
            <span>{{ __('Live Tracking') }}</span>
        </a>
        <a class="nav-item {{ request()->routeIs('public.track*') ? 'active' : '' }}" href="{{ route('public.track') }}">
            <i data-lucide="search"></i>
            <span>{{ __('Cek Resi Publik') }}</span>
        </a>
        <a class="nav-item {{ request()->routeIs('exceptions.*') ? 'active' : '' }}" href="{{ route('exceptions.index') }}">
            <i data-lucide="alert-triangle"></i>
            <span>{{ __('Kendala') }}</span>
        </a>
        <a class="nav-item {{ request()->routeIs('notifications.*') ? 'active' : '' }}" href="{{ route('notifications.index') }}">
            <i data-lucide="bell"></i>
            <span>{{ __('Notifikasi') }}</span>
        </a>

        @if ($isAdmin)
            <div class="side-label" style="margin-top:10px;">{{ __('Pengaturan Sistem') }}</div>
            <a class="nav-item {{ request()->routeIs('admin.users*') ? 'active' : '' }}" href="{{ route('admin.users') }}">
                <i data-lucide="users"></i>
                <span>{{ __('Pengguna') }}</span>
            </a>
            <a class="nav-item {{ request()->routeIs('admin.carriers*') ? 'active' : '' }}" href="{{ route('admin.carriers') }}">
                <i data-lucide="truck"></i>
                <span>{{ __('Jasa Pengiriman') }}</span>
            </a>
            <a class="nav-item {{ request()->routeIs('admin.locations*') ? 'active' : '' }}" href="{{ route('admin.locations') }}">
                <i data-lucide="map"></i>
                <span>{{ __('Titik Lokasi') }}</span>
            </a>
            <a class="nav-item {{ request()->routeIs('admin.audit') ? 'active' : '' }}" href="{{ route('admin.audit') }}">
                <i data-lucide="shield-check"></i>
                <span>{{ __('Audit Log') }}</span>
            </a>
        @endif
    </nav>

    <div class="sidebar-footer">
        <div class="sidebar-card">
            <div class="sidebar-card-title">
                <i data-lucide="info" style="width:14px;height:14px;color:var(--primary);"></i>
                <span>{{ __('Workspace Operasional') }}</span>
            </div>
            <div>
                {{ $isCustomer ? 'Pantau pergerakan kargo, estimasi waktu tiba (ETA), dan struk pembayaran secara real-time.' : ($isAdmin ? 'Kelola konfigurasi sistem, armada pengiriman, tarif kargo, dan seluruh shipment.' : 'Buat shipment dengan kalkulasi tarif otomatis, perbarui status, dan catat checkpoint rute.') }}
            </div>
        </div>
    </div>
</aside>
