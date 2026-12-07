@extends('layouts.app', ['title' => __('Masuk')])

@section('body')
<main class="auth-wrap">
    <!-- Strict Light Enterprise Story Panel -->
    <section class="auth-story">
        <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;">
            <a class="brand-container" href="/" style="padding:0;border:none;margin-bottom:0;">
                <div class="brand-icon">
                    <i data-lucide="box" style="width:20px;height:20px;stroke-width:2.2px;"></i>
                </div>
                <div class="brand-text">
                    <div class="brand-title">Cargo<span>Trace</span></div>
                    <div class="brand-badge">Enterprise Visibility Platform</div>
                </div>
            </a>
            <div style="display:flex;align-items:center;gap:8px;">
                <a href="{{ route('public.track') }}" class="button button-secondary button-sm">
                    <i data-lucide="search" style="width:14px;height:14px;color:var(--primary);"></i>
                    <span>{{ __('Cek Resi Publik') }}</span>
                </a>
                @include('layouts.lang-switcher')
            </div>
        </div>

        <div style="margin:48px 0;">
            <div class="welcome-badge">
                <i data-lucide="globe" style="width:13px;height:13px;"></i>
                <span>Next-Gen B2B Logistics Visibility</span>
            </div>
            <h1 style="color:var(--text-heading);">
                Every shipment.<br>
                <span style="color:var(--primary);">In clear view.</span>
            </h1>
            <p>
                Platform visibility logistik real-time terpadu untuk melacak pergerakan kargo, status checkpoint, telemetri cuaca rute, dan mitigasi kendala operasional dalam satu konsol cerdas.
            </p>

            <div style="display:grid;grid-template-columns:repeat(2, 1fr);gap:16px;margin-top:32px;">
                <div style="background:var(--bg-page);border:1px solid var(--border-subtle);border-radius:var(--radius-md);padding:14px;">
                    <div style="display:flex;align-items:center;gap:8px;font-weight:700;color:var(--text-heading);font-size:13px;">
                        <i data-lucide="map-pin" style="width:16px;height:16px;color:var(--primary);"></i>
                        <span>Live GPS Tracking</span>
                    </div>
                    <div style="font-size:12px;color:var(--text-muted);margin-top:4px;">Pemetaan checkpoint rute dan estimasi tiba (ETA) akurat.</div>
                </div>
                <div style="background:var(--bg-page);border:1px solid var(--border-subtle);border-radius:var(--radius-md);padding:14px;">
                    <div style="display:flex;align-items:center;gap:8px;font-weight:700;color:var(--text-heading);font-size:13px;">
                        <i data-lucide="shield-check" style="width:16px;height:16px;color:var(--status-success);"></i>
                        <span>Enterprise Grade</span>
                    </div>
                    <div style="font-size:12px;color:var(--text-muted);margin-top:4px;">Audit trail lengkap, multi-role access control, dan data terproteksi.</div>
                </div>
            </div>
        </div>

        <div style="display:flex;align-items:center;justify-content:space-between;border-top:1px solid var(--border-subtle);padding-top:20px;font-size:11.5px;color:var(--text-subtle);">
            <span>CARGOTRACE LOGISTICS SYSTEM</span>
            <span>SECURE B2B PORTAL</span>
        </div>
    </section>

    <!-- Auth Form Panel -->
    <section class="auth-form-wrap">
        <form class="auth-form" method="post" action="{{ route('login.store') }}">
            @csrf
            <h2>{{ __('Selamat Datang') }}</h2>
            <p class="sub">{{ __('Masuk ke akun CargoTrace untuk mengelola atau memantau pengiriman.') }}</p>

            @if ($errors->any())
                <div class="alert">
                    <i data-lucide="alert-circle" style="width:16px;height:16px;"></i>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <div class="field">
                <label for="email">{{ __('Alamat Email') }}</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" placeholder="nama@perusahaan.com" required autofocus>
                @error('email')<div class="error"><i data-lucide="alert-circle" style="width:12px;height:12px;"></i> {{ $message }}</div>@enderror
            </div>

            <div class="field">
                <label for="password">{{ __('Kata Sandi') }}</label>
                <input id="password" type="password" name="password" autocomplete="current-password" placeholder="••••••••" required>
            </div>

            <div class="field" style="display:flex;align-items:center;gap:8px;">
                <input type="checkbox" name="remember" id="remember" value="1" style="width:auto;min-height:auto;">
                <label for="remember" style="font-weight:500;margin-bottom:0;cursor:pointer;font-size:13px;color:var(--text-muted);">
                    {{ __('Ingat sesi saya di perangkat ini') }}
                </label>
            </div>

            <button class="button" type="submit" style="width:100%;height:42px;margin-top:8px;">
                <i data-lucide="log-in" style="width:16px;height:16px;"></i>
                <span>{{ __('Masuk ke Konsol') }}</span>
            </button>

            <div class="small-link">
                {{ __('Belum punya akun kargo?') }} <a href="{{ route('register') }}">{{ __('Daftar sebagai customer') }}</a>
            </div>

            @if (app()->environment('local'))
                <div style="margin-top:24px;padding-top:20px;border-top:1px dashed var(--border-subtle);">
                    <p style="font-size:12.5px;color:var(--text-muted);line-height:1.5;margin-bottom:10px;">
                        Ingin mencoba alur pemesanan langsung sebagai akun customer?
                    </p>
                    <button type="submit" form="demo-login-form" class="button button-secondary" style="width:100%;height:40px;">
                        <i data-lucide="user-check" style="width:15px;height:15px;color:var(--primary);"></i>
                        <span>{{ __('Masuk sebagai Customer Demo') }}</span>
                    </button>
                    <p style="font-size:11.5px;color:var(--text-subtle);margin-top:6px;text-align:center;">
                        Khusus lingkungan lokal. Akses instan tanpa password.
                    </p>
                </div>
            @endif
        </form>

        @if (app()->environment('local'))
            <form id="demo-login-form" method="post" action="{{ route('demo.customer-login') }}" style="display:none;">
                @csrf
            </form>
        @endif
    </section>
</main>
@endsection
