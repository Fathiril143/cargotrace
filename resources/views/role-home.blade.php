@extends('layouts.app', ['title' => $title])

@section('body')
<div class="shell">
    @include('layouts.sidebar')

    <main class="main">
        <header class="topbar">
            <div class="breadcrumb">
                <a href="{{ route('dashboard') }}">CargoTrace</a>
                <span class="breadcrumb-separator"><i data-lucide="chevron-right" style="width:14px;height:14px;"></i></span>
                <span class="breadcrumb-current">{{ $title }}</span>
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

        <section class="content" style="max-width:800px;">
            <div class="page-header">
                <div>
                    <div class="welcome-badge">
                        <i data-lucide="shield" style="width:13px;height:13px;"></i>
                        <span>Workspace Peran</span>
                    </div>
                    <h1 class="headline">{{ $title }}</h1>
                    <p class="lead">Workspace operasional khusus pengguna dengan hak akses yang terotorisasi.</p>
                </div>
            </div>

            <article class="panel" style="margin-top:0;">
                <div class="panel-header">
                    <div class="panel-title">
                        <i data-lucide="box" style="width:18px;height:18px;color:var(--primary);"></i>
                        <span>Operasional Kargo & Logistik</span>
                    </div>
                </div>
                <p style="font-size:13.5px;color:var(--text-body);line-height:1.6;margin-bottom:18px;">
                    Kelola riwayat perjalanan kargo, checkpoint status, telemetri pelacakan, dan mitigasi exception yang menjadi tanggung jawab akun Anda.
                </p>
                <div>
                    <a class="button" href="{{ route('shipments.index') }}">
                        <i data-lucide="package" style="width:16px;height:16px;"></i>
                        <span>Buka Daftar Shipments</span>
                    </a>
                </div>
            </article>
        </section>
    </main>
</div>
@endsection
