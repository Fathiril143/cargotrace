@extends('layouts.app', ['title' => 'Pengguna'])

@section('body')
<div class="shell">
    @include('layouts.sidebar')

    <main class="main">
        <header class="topbar">
            <div class="breadcrumb">
                <a href="{{ route('admin.home') }}">Admin</a>
                <span class="breadcrumb-separator"><i data-lucide="chevron-right" style="width:14px;height:14px;"></i></span>
                <span class="breadcrumb-current">Pengguna</span>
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
                        <i data-lucide="users" style="width:13px;height:13px;"></i>
                        <span>Manajemen Akses & Akun</span>
                    </div>
                    <h1 class="headline">Pengguna Sistem</h1>
                    <p class="lead">Kelola hak akses pengguna, tambahkan akun operator kargo atau customer, dan kelola kata sandi akun.</p>
                </div>
            </div>

            @if (session('success'))
                <div class="alert alert-success">
                    <i data-lucide="check-circle-2" style="width:18px;height:18px;"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert">
                    <i data-lucide="alert-circle" style="width:18px;height:18px;"></i>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <!-- Create Account Panel -->
            <form method="post" action="{{ route('admin.users.store') }}" class="panel" style="margin-top:0;">
                @csrf
                <div class="panel-header">
                    <div class="panel-title">
                        <i data-lucide="user-plus" style="width:18px;height:18px;color:var(--primary);"></i>
                        <span>Tambah Akun Baru</span>
                    </div>
                </div>

                <div class="form-grid">
                    <div class="field">
                        <label for="name">Nama Lengkap / Instansi</label>
                        <input id="name" name="name" value="{{ old('name') }}" required maxlength="120" placeholder="Nama pengguna...">
                    </div>
                    <div class="field">
                        <label for="email">Alamat Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required placeholder="email@domain.com">
                    </div>
                    <div class="field">
                        <label for="role">Hak Akses / Peran</label>
                        <select id="role" name="role" required>
                            <option value="customer">Customer</option>
                            <option value="operator">Logistics Operator (Staf)</option>
                            <option value="admin">Administrator</option>
                        </select>
                    </div>
                    <div class="field">
                        <label for="password">Kata Sandi Sementara</label>
                        <input id="password" type="password" name="password" required minlength="8" autocomplete="new-password" placeholder="Minimal 8 karakter...">
                    </div>
                    <div class="field" style="grid-column: span 2;">
                        <label for="password_confirmation">Ulangi Kata Sandi</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" required minlength="8" autocomplete="new-password" placeholder="Konfirmasi kata sandi...">
                    </div>
                </div>

                <div style="margin-top:16px;">
                    <button class="button" type="submit">
                        <i data-lucide="user-check" style="width:15px;height:15px;"></i>
                        <span>Buat akun</span>
                    </button>
                </div>
            </form>

            <!-- Users List Table -->
            <article class="panel" style="padding:0;overflow:hidden;margin-top:24px;">
                <div class="panel-header" style="padding:18px 24px;margin:0;">
                    <div class="panel-title">
                        <i data-lucide="users" style="width:18px;height:18px;color:var(--primary);"></i>
                        <span>Daftar Akun Terdaftar</span>
                    </div>
                    <span class="chart-badge font-mono">{{ $users->total() }} Pengguna</span>
                </div>

                <div class="table-wrap">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Nama Pengguna</th>
                                <th>Email Bisnis</th>
                                <th>Hak Akses / Peran</th>
                                <th>Tanggal Dibuat</th>
                                <th style="text-align:right;">Tindakan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($users as $user)
                                <tr>
                                    <td>
                                        <div style="display:flex;align-items:center;gap:10px;">
                                            <div class="user-avatar" style="width:30px;height:30px;font-size:12px;">
                                                {{ strtoupper(substr($user->name, 0, 1)) }}
                                            </div>
                                            <strong style="color:var(--text-heading);font-size:13.5px;">{{ $user->name }}</strong>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="font-mono" style="color:var(--text-body);font-size:13px;">{{ $user->email }}</span>
                                    </td>
                                    <td>
                                        <span class="status-pill {{ $user->role === 'admin' ? 'status-pill-in-transit' : ($user->role === 'operator' ? 'status-pill-pending' : 'status-pill-delivered') }}" style="font-size:11.5px;">
                                            {{ ucfirst($user->role) }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="timestamp" style="font-size:12px;color:var(--text-muted);">
                                            {{ $user->created_at->format('d M Y') }}
                                        </span>
                                    </td>
                                    <td style="text-align:right;">
                                        <a class="button button-secondary button-sm" href="{{ route('admin.users.edit', $user) }}">
                                            <i data-lucide="edit-3" style="width:13px;height:13px;"></i>
                                            <span>Edit pengguna</span>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if($users->hasPages())
                    <div style="padding:16px 24px;border-top:1px solid var(--border-subtle);background:#F8FAFC;">
                        {{ $users->links() }}
                    </div>
                @endif
            </article>
        </section>
    </main>
</div>
@endsection
