@extends('layouts.app', ['title' => __('Struk Pembayaran & Resi Digital').' · '.$shipment->shipment_number])

@section('head')
<style>
    .receipt-wrapper {
        max-width: 840px;
        margin: 0 auto;
    }
    .receipt-actions {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 20px;
    }
    .receipt-sheet {
        background: #FFFFFF;
        border: 1px solid var(--border-subtle);
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-float);
        overflow: hidden;
    }
    .receipt-banner {
        padding: 28px 32px;
        border-bottom: 1px solid var(--border-subtle);
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 20px;
        flex-wrap: wrap;
        background: #FFFFFF;
    }
    .receipt-tracking-band {
        padding: 20px 32px;
        background: var(--bg-page);
        border-bottom: 1px solid var(--border-subtle);
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 24px;
        flex-wrap: wrap;
    }
    .receipt-tracking-id {
        font-size: 26px;
        font-weight: 800;
        color: var(--text-heading);
        letter-spacing: -0.02em;
        margin-top: 4px;
    }
    .receipt-barcode-box {
        background: #FFFFFF;
        border: 1px solid var(--border-subtle);
        border-radius: var(--radius-md);
        padding: 10px 14px;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 4px;
    }
    .receipt-section {
        padding: 24px 32px;
        border-bottom: 1px solid var(--border-subtle);
    }
    .receipt-section:last-child {
        border-bottom: none;
    }
    .receipt-parties {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 24px;
    }
    .party-box {
        background: var(--bg-page);
        border: 1px solid var(--border-subtle);
        border-radius: var(--radius-md);
        padding: 16px 18px;
    }
    .party-role {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: var(--text-muted);
        display: flex;
        align-items: center;
        gap: 6px;
        margin-bottom: 8px;
    }
    .party-name {
        font-size: 15px;
        font-weight: 700;
        color: var(--text-heading);
    }
    .party-meta {
        font-size: 13px;
        color: var(--text-body);
        margin-top: 4px;
        line-height: 1.5;
    }
    .spec-strip {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 14px;
        margin-top: 14px;
    }
    .spec-cell {
        border: 1px solid var(--border-subtle);
        border-radius: var(--radius-sm);
        padding: 12px;
        background: #FFFFFF;
    }
    .spec-cell-label {
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        color: var(--text-muted);
    }
    .spec-cell-value {
        font-size: 13.5px;
        font-weight: 700;
        color: var(--text-heading);
        margin-top: 4px;
    }
    .billing-table {
        width: 100%;
        border-collapse: collapse;
    }
    .billing-table td {
        padding: 10px 0;
        border-bottom: 1px solid var(--border-subtle);
        font-size: 13.5px;
    }
    .billing-table tr:last-child td {
        border-bottom: none;
    }
    .billing-total-row {
        background: var(--primary-soft);
        border: 1px solid var(--primary-border);
        border-radius: var(--radius-md);
        padding: 16px 20px;
        margin-top: 14px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
    }
    .public-topbar {
        height: 64px;
        background: #FFFFFF;
        border-bottom: 1px solid var(--border-subtle);
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 28px;
    }
    @media (max-width: 768px) {
        .receipt-banner, .receipt-tracking-band, .receipt-section {
            padding: 18px 20px;
        }
        .receipt-parties {
            grid-template-columns: 1fr;
        }
        .spec-strip {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }
</style>
@endsection

@section('body')
@php
    $isPaid = $shipment->payment_status === 'PAID';
    $serviceLabels = [
        'REGULAR' => __('Layanan Regular'),
        'EXPRESS' => __('Layanan Express'),
        'CARGO_HEAVY' => __('Layanan Cargo Heavy'),
    ];
    $paymentMethodLabels = [
        'CASH' => __('Tunai di Loket'),
        'TRANSFER' => __('Transfer Bank'),
        'QRIS' => __('QRIS'),
        'VIRTUAL_ACCOUNT' => __('Virtual Account'),
    ];
    $publicReceiptUrl = route('public.receipt', $shipment->public_token);
    $publicTrackUrl = route('public.track.show', $shipment->shipment_number);
@endphp

@if(!($publicMode ?? false) && auth()->check())
<div class="shell">
    @include('layouts.sidebar')
    <main class="main">
        @include('layouts.topbar', ['current' => $shipment->shipment_number.' / '.__('Struk Pembayaran & Resi Digital')])
        <section class="content">
@else
<div style="min-height:100vh;display:flex;flex-direction:column;">
    <header class="public-topbar no-print">
        <a class="brand-container" href="{{ route('public.track') }}" style="padding:0;border:none;margin:0;">
            <div class="brand-icon">
                <i data-lucide="box" style="width:20px;height:20px;stroke-width:2.2px;"></i>
            </div>
            <div class="brand-text">
                <div class="brand-title">Cargo<span>Trace</span></div>
                <div class="brand-badge">{{ __('Logistics Visibility') }}</div>
            </div>
        </a>
        <div style="display:flex;align-items:center;gap:10px;">
            <a href="{{ $publicTrackUrl }}" class="button button-secondary button-sm">
                <i data-lucide="map-pin" style="width:14px;height:14px;color:var(--primary);"></i>
                <span>{{ __('Lacak Pengiriman') }}</span>
            </a>
            @include('layouts.lang-switcher')
            @auth
                <a href="{{ route('shipments.show', $shipment) }}" class="button button-sm">{{ __('Detail') }}</a>
            @else
                <a href="{{ route('login') }}" class="button button-sm">{{ __('Masuk') }}</a>
            @endauth
        </div>
    </header>
    <main class="main" style="flex:1;">
        <section class="content">
@endif

            <div class="receipt-wrapper">
                @if(session('success'))
                    <div class="alert alert-success no-print">
                        <i data-lucide="check-circle-2" style="width:18px;height:18px;"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                <!-- Action Toolbar (Hidden in Print) -->
                <div class="receipt-actions no-print">
                    <div style="display:flex;gap:8px;flex-wrap:wrap;">
                        @if(!($publicMode ?? false) && auth()->check())
                            <a href="{{ route('shipments.show', $shipment) }}" class="button button-secondary">
                                <i data-lucide="arrow-left" style="width:15px;height:15px;"></i>
                                <span>{{ __('Kembali ke Detail') }}</span>
                            </a>
                        @else
                            <a href="{{ $publicTrackUrl }}" class="button button-secondary">
                                <i data-lucide="arrow-left" style="width:15px;height:15px;"></i>
                                <span>{{ __('Lacak Pengiriman') }}</span>
                            </a>
                        @endif
                    </div>

                    <div style="display:flex;gap:8px;flex-wrap:wrap;">
                        @if(!$isPaid && !($publicMode ?? false) && auth()->check() && in_array(auth()->user()->role, ['admin', 'operator'], true))
                            <form method="post" action="{{ route('shipments.payment.confirm', $shipment) }}" style="margin:0;">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="button" style="background:var(--status-success);border-color:var(--status-success);">
                                    <i data-lucide="check-circle-2" style="width:15px;height:15px;"></i>
                                    <span>{{ __('Konfirmasi Pembayaran') }}</span>
                                </button>
                            </form>
                        @endif

                        <button type="button" class="button button-secondary" id="copy-link-btn" data-copy-url="{{ $publicReceiptUrl }}">
                            <i data-lucide="copy" style="width:15px;height:15px;"></i>
                            <span id="copy-link-label">{{ __('Salin Link Tracking / Struk') }}</span>
                        </button>

                        <button type="button" class="button" onclick="window.print()">
                            <i data-lucide="printer" style="width:15px;height:15px;"></i>
                            <span>{{ __('Cetak / Save PDF') }}</span>
                        </button>
                    </div>
                </div>

                <!-- Clean Enterprise White Waybill / Receipt Sheet -->
                <article class="receipt-sheet" id="digital-receipt">
                    <!-- Brand & Invoice Header -->
                    <div class="receipt-banner">
                        <div style="display:flex;align-items:center;gap:12px;">
                            <div class="brand-icon" style="width:42px;height:42px;">
                                <i data-lucide="box" style="width:22px;height:22px;stroke-width:2.2px;"></i>
                            </div>
                            <div>
                                <div class="brand-title" style="font-size:21px;">Cargo<span>Trace</span></div>
                                <div style="font-size:12px;color:var(--text-muted);">{{ __('Struk Pembayaran & Resi Digital') }}</div>
                            </div>
                        </div>

                        <div style="text-align:right;">
                            <div style="margin-bottom:8px;">
                                <span class="status-pill {{ $isPaid ? 'status-delivered' : 'status-pending' }}" style="font-size:12.5px;padding:5px 12px;">
                                    {{ $isPaid ? __('LUNAS') : __('BELUM BAYAR') }}
                                </span>
                            </div>
                            <div style="font-size:12px;color:var(--text-muted);">{{ __('Nomor Invoice') }}</div>
                            <div class="font-mono" style="font-size:14px;font-weight:700;color:var(--text-heading);">
                                {{ $shipment->invoice_number ?? 'INV-'.$shipment->id }}
                            </div>
                            <div style="font-size:11.5px;color:var(--text-muted);margin-top:4px;">
                                {{ __('Tanggal Transaksi') }}: <span class="timestamp">{{ $shipment->created_at->format('d M Y, H:i') }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Tracking Number & Scannable Barcode Band -->
                    <div class="receipt-tracking-band">
                        <div>
                            <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.06em;color:var(--text-muted);">
                                {{ __('Nomor Resi') }} (Tracking ID)
                            </div>
                            <div class="receipt-tracking-id font-mono">{{ $shipment->shipment_number }}</div>
                            <div style="font-size:12.5px;color:var(--text-muted);margin-top:6px;display:flex;align-items:center;gap:6px;">
                                <i data-lucide="truck" style="width:14px;height:14px;color:var(--primary);"></i>
                                <span>{{ $shipment->carrier->name }}</span>
                                <span style="color:var(--text-subtle);">·</span>
                                <span class="font-mono">{{ $shipment->carrier->code }}</span>
                            </div>
                        </div>

                        <div class="receipt-barcode-box">
                            {!! $barcodeSvg !!}
                            <div class="font-mono" style="font-size:11px;color:var(--text-muted);letter-spacing:0.12em;">
                                {{ $shipment->shipment_number }}
                            </div>
                        </div>
                    </div>

                    <!-- Sender & Recipient Information -->
                    <div class="receipt-section">
                        <div class="receipt-parties">
                            <div class="party-box">
                                <div class="party-role">
                                    <i data-lucide="arrow-up-right" style="width:14px;height:14px;color:var(--primary);"></i>
                                    <span>{{ __('Pengirim') }}</span>
                                </div>
                                <div class="party-name">{{ $shipment->sender_name ?: ($shipment->origin->name.' Hub') }}</div>
                                <div class="party-meta">
                                    @if($shipment->sender_phone)
                                        <div class="font-mono" style="font-size:12px;">{{ $shipment->sender_phone }}</div>
                                    @endif
                                    <div>{{ $shipment->sender_address ?: ($shipment->origin->name.($shipment->origin->city ? ', '.$shipment->origin->city : '')) }}</div>
                                    <div style="margin-top:6px;font-size:11.5px;color:var(--text-muted);">
                                        Hub: <strong>{{ $shipment->origin->name }}</strong>
                                    </div>
                                </div>
                            </div>

                            <div class="party-box">
                                <div class="party-role">
                                    <i data-lucide="arrow-down-left" style="width:14px;height:14px;color:var(--status-success);"></i>
                                    <span>{{ __('Penerima') }}</span>
                                </div>
                                <div class="party-name">{{ $shipment->recipient_name ?: ($shipment->customer->name ?? 'Customer') }}</div>
                                <div class="party-meta">
                                    @if($shipment->recipient_phone)
                                        <div class="font-mono" style="font-size:12px;">{{ $shipment->recipient_phone }}</div>
                                    @endif
                                    <div>{{ $shipment->recipient_address ?: ($shipment->destination->name.($shipment->destination->city ? ', '.$shipment->destination->city : '')) }}</div>
                                    <div style="margin-top:6px;font-size:11.5px;color:var(--text-muted);">
                                        Hub: <strong>{{ $shipment->destination->name }}</strong>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Cargo & Service Specs -->
                    <div class="receipt-section">
                        <div style="font-size:13px;font-weight:700;color:var(--text-heading);display:flex;align-items:center;gap:8px;">
                            <i data-lucide="package" style="width:16px;height:16px;color:var(--primary);"></i>
                            <span>{{ __('Detail Muatan & Layanan') }}</span>
                        </div>

                        <div class="spec-strip">
                            <div class="spec-cell">
                                <div class="spec-cell-label">{{ __('Jenis Layanan') }}</div>
                                <div class="spec-cell-value">{{ $serviceLabels[$shipment->service_type ?? 'REGULAR'] ?? ($shipment->service_type ?? 'REGULAR') }}</div>
                            </div>
                            <div class="spec-cell">
                                <div class="spec-cell-label">{{ __('Deskripsi Muatan Kargo') }}</div>
                                <div class="spec-cell-value">{{ $shipment->cargo_type }}</div>
                            </div>
                            <div class="spec-cell">
                                <div class="spec-cell-label">{{ __('Berat Total (kg)') }}</div>
                                <div class="spec-cell-value font-mono">{{ number_format((float) ($shipment->weight_kg ?? 1), 2) }} kg</div>
                            </div>
                            <div class="spec-cell">
                                <div class="spec-cell-label">{{ __('Dimensi Paket (Opsional)') }}</div>
                                <div class="spec-cell-value font-mono">{{ $shipment->dimensions_cm ?: ($shipment->volume_m3 ? $shipment->volume_m3.' m³' : '—') }}</div>
                            </div>
                        </div>

                        @if($shipment->items->isNotEmpty())
                            <div style="margin-top:14px;border:1px solid var(--border-subtle);border-radius:var(--radius-sm);overflow:hidden;">
                                <table class="data-table" style="min-width:100%;">
                                    <thead>
                                        <tr>
                                            <th style="padding:8px 12px;">SKU</th>
                                            <th style="padding:8px 12px;">Item</th>
                                            <th style="padding:8px 12px;text-align:right;">Qty</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($shipment->items as $item)
                                            <tr>
                                                <td style="padding:8px 12px;" class="font-mono">{{ $item->sku ?? '—' }}</td>
                                                <td style="padding:8px 12px;">{{ $item->description }}</td>
                                                <td style="padding:8px 12px;text-align:right;" class="font-mono">{{ $item->quantity }} {{ $item->unit }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>

                    <!-- Billing Breakdown -->
                    <div class="receipt-section">
                        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;flex-wrap:wrap;gap:8px;">
                            <div style="font-size:13px;font-weight:700;color:var(--text-heading);display:flex;align-items:center;gap:8px;">
                                <i data-lucide="receipt" style="width:16px;height:16px;color:var(--primary);"></i>
                                <span>{{ __('Rincian Biaya') }}</span>
                            </div>
                            <div style="font-size:12px;color:var(--text-muted);">
                                {{ __('Metode Pembayaran') }}:
                                <strong style="color:var(--text-heading);">{{ $paymentMethodLabels[$shipment->payment_method ?? 'TRANSFER'] ?? $shipment->payment_method }}</strong>
                            </div>
                        </div>

                        <table class="billing-table">
                            <tr>
                                <td style="color:var(--text-muted);">{{ __('Biaya Pengiriman Dasar') }}</td>
                                <td class="font-mono" style="text-align:right;font-weight:600;color:var(--text-heading);">
                                    Rp {{ number_format((float) $shipment->base_rate, 0, ',', '.') }}
                                </td>
                            </tr>
                            <tr>
                                <td style="color:var(--text-muted);">{{ __('Biaya Asuransi Kargo') }}</td>
                                <td class="font-mono" style="text-align:right;font-weight:600;color:var(--text-heading);">
                                    Rp {{ number_format((float) $shipment->insurance_fee, 0, ',', '.') }}
                                </td>
                            </tr>
                            <tr>
                                <td style="color:var(--text-muted);">{{ __('Pajak PPN (11%)') }}</td>
                                <td class="font-mono" style="text-align:right;font-weight:600;color:var(--text-heading);">
                                    Rp {{ number_format((float) $shipment->tax_amount, 0, ',', '.') }}
                                </td>
                            </tr>
                        </table>

                        <div class="billing-total-row">
                            <div>
                                <div style="font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:0.05em;color:var(--primary-text);">
                                    {{ __('Total Tagihan') }}
                                </div>
                                <div style="font-size:12px;color:var(--text-muted);margin-top:2px;">
                                    @if($isPaid && $shipment->paid_at)
                                        {{ __('Waktu Pembayaran') }}: <span class="timestamp">{{ $shipment->paid_at->format('d M Y, H:i') }}</span>
                                    @else
                                        {{ __('Status Pembayaran') }}: {{ __('Menunggu Pembayaran') }}
                                    @endif
                                </div>
                            </div>
                            <div class="font-mono" style="font-size:24px;font-weight:800;color:var(--primary);">
                                Rp {{ number_format((float) $shipment->total_amount, 0, ',', '.') }}
                            </div>
                        </div>
                    </div>

                    <!-- Footer Verification Note -->
                    <div class="receipt-section" style="background:var(--bg-page);padding:16px 32px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;font-size:11.5px;color:var(--text-muted);">
                        <div>
                            <span>CargoTrace Enterprise Logistics · Digital Waybill & Official Invoice</span>
                        </div>
                        <div class="font-mono">
                            {{ $shipment->shipment_number }} · {{ $shipment->invoice_number ?? 'INV' }}
                        </div>
                    </div>
                </article>
            </div>

        </section>
    </main>
</div>

<script>
document.getElementById('copy-link-btn')?.addEventListener('click', async function () {
    const url = this.getAttribute('data-copy-url');
    const label = document.getElementById('copy-link-label');
    const original = label.textContent;
    try {
        if (navigator.clipboard && navigator.clipboard.writeText) {
            await navigator.clipboard.writeText(url);
        } else {
            const ta = document.createElement('textarea');
            ta.value = url;
            document.body.appendChild(ta);
            ta.select();
            document.execCommand('copy');
            document.body.removeChild(ta);
        }
        label.textContent = @js(__('Tautan disalin'));
        setTimeout(() => { label.textContent = original; }, 2200);
    } catch (e) {
        prompt('Copy link:', url);
    }
});
</script>
@endsection
