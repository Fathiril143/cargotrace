@extends('layouts.app', ['title' => 'Daftar'])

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
                <i data-lucide="user-plus" style="width:13px;height:13px;"></i>
                <span>Registrasi Akun Kargo Baru</span>
            </div>
            <h1 style="color:var(--text-heading);">
                Know where<br>
                <span style="color:var(--primary);">your cargo is.</span>
            </h1>
            <p>
                Daftarkan akun customer untuk mengakses pelacakan kargo terintegrasi, estimasi waktu tiba (ETA) presisi, dan visualisasi rute interaktif secara real-time.
            </p>

            <div style="background:var(--bg-page);border:1px solid var(--border-subtle);border-radius:var(--radius-md);padding:18px;margin-top:28px;">
                <div style="display:flex;align-items:center;gap:8px;font-weight:700;color:var(--text-heading);font-size:13.5px;">
                    <i data-lucide="check-circle-2" style="width:18px;height:18px;color:var(--status-success);"></i>
                    <span>Portal Transparansi Logistik B2B</span>
                </div>
                <p style="font-size:12.5px;color:var(--text-muted);margin:6px 0 0;line-height:1.5;">
                    Setiap order yang diterbitkan oleh tim operasional CargoTrace akan langsung tersinkronisasi ke portal akun Anda.
                </p>
            </div>
        </div>

        <div style="display:flex;align-items:center;justify-content:space-between;border-top:1px solid var(--border-subtle);padding-top:20px;font-size:11.5px;color:var(--text-subtle);">
            <span>CARGOTRACE LOGISTICS SYSTEM</span>
            <span>CUSTOMER REGISTRATION</span>
        </div>
    </section>

    <!-- Registration Form -->
    <section class="auth-form-wrap">
        <form class="auth-form" method="post" action="{{ route('register.store') }}">
            @csrf
            <h2>{{ __('Buat Akun Customer') }}</h2>
            <p class="sub">Pendaftaran mandiri khusus customer korporat dan perorangan.</p>

            <div class="field">
                <label for="name">Nama Lengkap / Perusahaan</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" autocomplete="name" placeholder="Nama Anda atau PT/CV..." required autofocus>
                @error('name')<div class="error"><i data-lucide="alert-circle" style="width:12px;height:12px;"></i> {{ $message }}</div>@enderror
            </div>

            <div class="field">
                <label for="email">{{ __('Alamat Email') }}</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" placeholder="nama@perusahaan.com" required>
                @error('email')<div class="error"><i data-lucide="alert-circle" style="width:12px;height:12px;"></i> {{ $message }}</div>@enderror
            </div>

            <div class="field">
                <label for="password">{{ __('Kata Sandi') }}</label>
                <input id="password" type="password" name="password" autocomplete="new-password" placeholder="••••••••" required>
                @error('password')<div class="error"><i data-lucide="alert-circle" style="width:12px;height:12px;"></i> {{ $message }}</div>@enderror
            </div>

            <div class="field">
                <label for="password_confirmation">Konfirmasi Kata Sandi</label>
                <input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" placeholder="••••••••" required>
            </div>

            <button class="button" type="submit" style="width:100%;height:42px;margin-top:8px;">
                <i data-lucide="user-check" style="width:16px;height:16px;"></i>
                <span>{{ __('Buat Akun Customer') }}</span>
            </button>

            <div class="small-link">
                {{ __('Sudah memiliki akun CargoTrace?') }} <a href="{{ route('login') }}">{{ __('Masuk sekarang') }}</a>
            </div>
        </form>
    </section>
</main>
@endsection
