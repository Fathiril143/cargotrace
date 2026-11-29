@extends('layouts.app', ['title' => 'Jasa pengiriman'])

@section('body')
<div class="shell">
    @include('layouts.sidebar')

    <main class="main">
        <header class="topbar">
            <div class="breadcrumb">
                <a href="{{ route('admin.home') }}">Admin</a>
                <span class="breadcrumb-separator"><i data-lucide="chevron-right" style="width:14px;height:14px;"></i></span>
                <span class="breadcrumb-current">Jasa Pengiriman</span>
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
                        <i data-lucide="truck" style="width:13px;height:13px;"></i>
                        <span>Manajemen Armada & Mitra</span>
                    </div>
                    <h1 class="headline">Jasa Pengiriman (Carriers)</h1>
                    <p class="lead">Kelola daftar ekspedisi dan armada pengiriman logistik rekanan yang tersedia saat pendaftaran shipment.</p>
                </div>
            </div>

            @if(session('success'))
                <div class="alert alert-success">
                    <i data-lucide="check-circle-2" style="width:18px;height:18px;"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="alert">
                    <i data-lucide="alert-circle" style="width:18px;height:18px;"></i>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <!-- Add Carrier Form -->
            <form method="post" action="{{ route('admin.carriers.store') }}" class="panel" style="margin-top:0;">
                @csrf
                <div class="panel-header">
                    <div class="panel-title">
                        <i data-lucide="plus-circle" style="width:18px;height:18px;color:var(--primary);"></i>
                        <span>Tambah Mitra Jasa Pengiriman</span>
                    </div>
                </div>

                <div class="form-grid">
                    <div class="field">
                        <label>Nama Carrier / Vendor</label>
                        <input name="name" required placeholder="Contoh: Maersk Line, JNE Cargo, DHL Express">
                    </div>
                    <div class="field">
                        <label>Kode Unik (Alphanumeric)</label>
                        <input name="code" required maxlength="32" placeholder="Contoh: MAERSK-ID, DHL-AIR" class="font-mono">
                    </div>
                    <div class="field">
                        <label>Email Kontak Operasional</label>
                        <input type="email" name="contact_email" placeholder="ops@carrier.com">
                    </div>
                    <div class="field">
                        <label>Nomor Telepon Hotline</label>
                        <input name="phone" maxlength="32" placeholder="+62 21 ...">
                    </div>
                </div>

                <div style="margin-top:16px;">
                    <button class="button" type="submit">
                        <i data-lucide="check" style="width:15px;height:15px;"></i>
                        <span>Simpan carrier</span>
                    </button>
                </div>
            </form>

            <!-- Carriers List -->
            <article class="panel" style="padding:0;overflow:hidden;margin-top:24px;">
                <div class="panel-header" style="padding:18px 24px;margin:0;">
                    <div class="panel-title">
                        <i data-lucide="truck" style="width:18px;height:18px;color:var(--primary);"></i>
                        <span>Daftar Carrier Terdaftar</span>
                    </div>
                    <span class="chart-badge font-mono">{{ $carriers->total() }} Mitra</span>
                </div>

                <div class="table-wrap">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Nama Vendor</th>
                                <th>Kode Vendor</th>
                                <th>Email & Kontak</th>
                                <th>Status Layanan</th>
                                <th style="text-align:right;">Tindakan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($carriers as $carrier)
                                <tr>
                                    <td>
                                        <div style="display:flex;align-items:center;gap:10px;">
                                            <div class="kpi-icon-wrap kpi-icon-blue" style="width:32px;height:32px;">
                                                <i data-lucide="truck" style="width:16px;height:16px;"></i>
                                            </div>
                                            <strong style="color:var(--text-heading);font-size:13.5px;">{{ $carrier->name }}</strong>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="tracking-number">{{ $carrier->code }}</span>
                                    </td>
                                    <td>
                                        <div style="font-size:13px;color:var(--text-body);">{{ $carrier->contact_email ?? 'Tanpa email' }}</div>
                                        <div style="font-size:11.5px;color:var(--text-muted);">{{ $carrier->phone ?? '—' }}</div>
                                    </td>
                                    <td>
                                        <span class="status-pill {{ $carrier->trashed() ? 'status-pill-delayed' : ($carrier->is_active ? 'status-pill-delivered' : 'status-pill-pending') }}" style="font-size:11.5px;">
                                            {{ $carrier->trashed() ? 'Archived' : ($carrier->is_active ? 'Aktif' : 'Nonaktif') }}
                                        </span>
                                    </td>
                                    <td style="text-align:right;">
                                        @if(!$carrier->trashed())
                                            <form method="post" action="{{ route('admin.carriers.toggle', $carrier) }}" style="display:inline;">
                                                @csrf
                                                @method('PATCH')
                                                <button class="button button-secondary button-sm" type="submit">
                                                    <span>{{ $carrier->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</span>
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5">
                                        <div class="empty-state">
                                            <div class="empty-state-icon">
                                                <i data-lucide="truck" style="width:24px;height:24px;"></i>
                                            </div>
                                            <div class="empty-state-title">Belum ada carrier terdaftar</div>
                                            <div class="empty-state-desc">Tambahkan mitra jasa pengiriman menggunakan formulir di atas.</div>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($carriers->hasPages())
                    <div style="padding:16px 24px;border-top:1px solid var(--border-subtle);background:#F8FAFC;">
                        {{ $carriers->links() }}
                    </div>
                @endif
            </article>
        </section>
    </main>
</div>
@endsection
