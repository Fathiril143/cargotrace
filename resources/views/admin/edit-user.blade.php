@extends('layouts.app', ['title' => 'Edit pengguna'])

@section('body')
<div class="shell">
    @include('layouts.sidebar')

    <main class="main">
        <header class="topbar">
            <div class="breadcrumb">
                <a href="{{ route('admin.home') }}">Admin</a>
                <span class="breadcrumb-separator"><i data-lucide="chevron-right" style="width:14px;height:14px;"></i></span>
                <a href="{{ route('admin.users') }}">Pengguna</a>
                <span class="breadcrumb-separator"><i data-lucide="chevron-right" style="width:14px;height:14px;"></i></span>
                <span class="breadcrumb-current">Edit</span>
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

        <section class="content" style="max-width:800px;">
            <div class="page-header">
                <div>
                    <div class="welcome-badge">
                        <i data-lucide="user-cog" style="width:13px;height:13px;"></i>
                        <span>Pengaturan Akun</span>
                    </div>
                    <h1 class="headline">Edit Pengguna</h1>
                    <p class="lead">Perbarui data profil akun {{ $user->name }}. Kosongkan kolom kata sandi jika tidak ingin menggantinya.</p>
                </div>
            </div>

            @if ($errors->any())
                <div class="alert">
                    <i data-lucide="alert-circle" style="width:18px;height:18px;"></i>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <form method="post" action="{{ route('admin.users.update', $user) }}" class="panel" style="margin-top:0;">
                @csrf
                @method('PATCH')

                <div class="panel-header">
                    <div class="panel-title">
                        <i data-lucide="user" style="width:18px;height:18px;color:var(--primary);"></i>
                        <span>Informasi Profil</span>
                    </div>
                </div>

                <div class="form-grid">
                    <div class="field">
                        <label for="name">Nama Lengkap</label>
                        <input id="name" name="name" value="{{ old('name', $user->name) }}" required maxlength="120">
                    </div>
                    <div class="field">
                        <label for="email">Alamat Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required maxlength="255">
                    </div>
                    <div class="field" style="grid-column:span 2;">
                        <label for="role">Hak Akses / Peran</label>
                        <select id="role" name="role" required>
                            <option value="customer" @selected(old('role', $user->role) === 'customer')>Customer</option>
                            <option value="operator" @selected(old('role', $user->role) === 'operator')>Logistics Operator (Staf)</option>
                            <option value="admin" @selected(old('role', $user->role) === 'admin')>Administrator</option>
                        </select>
                    </div>
                </div>

                <div style="border-top:1px solid var(--border-subtle);padding-top:20px;margin-top:16px;">
                    <h2 style="font-size:15px;font-weight:700;color:var(--text-heading);margin-bottom:12px;display:flex;align-items:center;gap:6px;">
                        <i data-lucide="key" style="width:16px;height:16px;color:var(--text-muted);"></i>
                        <span>Ganti Kata Sandi (Opsional)</span>
                    </h2>
                    <div class="form-grid">
                        <div class="field">
                            <label for="password">Kata Sandi Baru</label>
                            <input id="password" type="password" name="password" minlength="8" autocomplete="new-password" placeholder="Kosongkan jika tidak diubah">
                        </div>
                        <div class="field">
                            <label for="password_confirmation">Ulangi Kata Sandi Baru</label>
                            <input id="password_confirmation" type="password" name="password_confirmation" minlength="8" autocomplete="new-password" placeholder="Ulangi kata sandi baru">
                        </div>
                    </div>
                </div>

                <div style="display:flex;gap:12px;align-items:center;margin-top:24px;border-top:1px solid var(--border-subtle);padding-top:20px;">
                    <button class="button" type="submit">
                        <i data-lucide="check" style="width:16px;height:16px;"></i>
                        <span>Simpan Perubahan</span>
                    </button>
                    <a class="button button-secondary" href="{{ route('admin.users') }}">Batal</a>
                </div>
            </form>
        </section>
    </main>
</div>
@endsection
