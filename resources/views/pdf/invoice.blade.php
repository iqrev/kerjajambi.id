<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Invoice {{ $order->invoice_number }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #0F172A; font-size: 12px; line-height: 1.5; margin: 28px; }
        .header { border-bottom: 2px solid #E2E8F0; padding-bottom: 12px; margin-bottom: 20px; }
        .brand { font-size: 18px; font-weight: bold; color: #2563EB; }
        .title { font-size: 16px; font-weight: bold; margin-top: 4px; }
        .meta { width: 100%; margin-bottom: 20px; border-collapse: collapse; }
        .meta td { padding: 4px 0; vertical-align: top; }
        .items { width: 100%; border-collapse: collapse; margin-top: 12px; }
        .items th { background: #F8FAFC; border: 1px solid #E2E8F0; padding: 8px; text-align: left; }
        .items td { border: 1px solid #E2E8F0; padding: 8px; }
        .right { text-align: right; }
        .total { font-weight: bold; font-size: 13px; }
        .promo-box { margin-top: 20px; padding: 10px 12px; background: #F8FAFC; border: 1px solid #CBD5E1; font-size: 11px; color: #334155; }
        .promo-title { font-weight: bold; color: #0F172A; margin-bottom: 3px; }
        .footer { margin-top: 24px; font-size: 11px; color: #64748B; border-top: 1px solid #E2E8F0; padding-top: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <div class="brand">KerjaJambi</div>
        <div class="title">INVOICE PEMASANGAN LOWONGAN</div>
        <div>PT Swarnatech Solutions Indonesia, Kota Jambi</div>
    </div>

    <table class="meta">
        <tr>
            <td style="width: 55%;">
                <strong>Ditagihkan Kepada:</strong><br>
                {{ $order->company->name }}<br>
                {{ $order->company->address }}
            </td>
            <td style="width: 45%;">
                <strong>Nomor Invoice:</strong> {{ $order->invoice_number }}<br>
                <strong>Kode Tracking:</strong> {{ $order->tracking_code }}<br>
                <strong>Tanggal Terbit:</strong> {{ $order->created_at->format('d/m/Y') }}<br>
                <strong>Status Pembayaran:</strong> {{ $order->payment_status->label() }}
            </td>
        </tr>
    </table>

    <table class="items">
        <thead>
            <tr>
                <th>Deskripsi Layanan</th>
                <th>Durasi</th>
                <th class="right">Nominal</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>
                    Paket {{ $order->package->name }}<br>
                    Posisi: {{ $order->job->title }}
                </td>
                <td>{{ $order->package->duration_days }} hari</td>
                <td class="right">Rp{{ number_format($order->total_amount, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td colspan="2" class="right total">Total Tagihan</td>
                <td class="right total">Rp{{ number_format($order->total_amount, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    @if (! empty($promoEnabled) && ! empty($promoOffer))
        <div class="promo-box">
            <div class="promo-title">Layanan Pembuatan Website Perusahaan (WebsiteJambi)</div>
            @if (! empty($promoOffer['voucher_note']))
                <div>{{ $promoOffer['voucher_note'] }}</div>
            @else
                <div>{{ $promoOffer['description'] }}</div>
            @endif
            @if (! empty($promoUrl))
                <div style="margin-top: 4px;">Info layanan: {{ $promoUrl }}</div>
            @endif
        </div>
    @endif

    <div class="footer">
        Catatan: Pembayaran tidak menggantikan proses moderasi. Lowongan hanya tayang setelah diverifikasi oleh tim KerjaJambi.
    </div>
</body>
</html>
