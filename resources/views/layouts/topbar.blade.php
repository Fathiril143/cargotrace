@php
    $homeRoute = auth()->check() && auth()->user()->role === 'admin' ? 'admin.home' : 'dashboard';
@endphp
<header class="topbar no-print">
    <div class="breadcrumb">
        @isset($breadcrumbs)
            {{ $breadcrumbs }}
        @else
            <a href="{{ auth()->check() ? route($homeRoute) : route('public.track') }}">CargoTrace</a>
            <span class="breadcrumb-separator"><i data-lucide="chevron-right" style="width:14px;height:14px;"></i></span>
            <span class="breadcrumb-current">{{ $current ?? __('Ringkasan') }}</span>
        @endisset
    </div>

    <div class="user-menu">
        <a href="{{ route('public.track') }}" class="button button-secondary button-sm" title="{{ __('Cek Resi Publik') }}">
            <i data-lucide="search" style="width:14px;height:14px;color:var(--primary);"></i>
            <span>{{ __('Cek Resi Publik') }}</span>
        </a>

        @include('layouts.lang-switcher')

        @auth
            <div class="user-info">
                <div class="user-avatar" style="{{ auth()->user()->role === 'admin' ? 'background:#DBEAFE;color:var(--primary);' : '' }}">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <div class="user-meta">
                    <span class="user-name">{{ auth()->user()->name }}</span>
                    <span class="user-role-badge">{{ ucfirst(auth()->user()->role) }}</span>
                </div>
            </div>
            <form method="post" action="{{ route('logout') }}" style="margin:0;">
                @csrf
                <button class="button button-secondary button-sm" type="submit">
                    <i data-lucide="log-out" style="width:14px;height:14px;"></i>
                    <span>{{ __('Keluar') }}</span>
                </button>
            </form>
        @else
            <a href="{{ route('login') }}" class="button button-sm">
                <i data-lucide="log-in" style="width:14px;height:14px;"></i>
                <span>{{ __('Masuk') }}</span>
            </a>
        @endauth
    </div>
</header>
