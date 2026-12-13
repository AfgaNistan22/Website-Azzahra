<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Nota Reservasi - {{ $booking->kode_reservasi }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #2c1e22;
            margin: 0;
            padding: 20px;
        }
        .header {
            border-bottom: 2px solid #8A1B2E;
            padding-bottom: 12px;
            margin-bottom: 18px;
        }
        .brand {
            font-size: 20px;
            font-weight: bold;
            color: #8A1B2E;
            margin: 0;
        }
        .subtitle {
            font-size: 11px;
            color: #6b555c;
            margin: 3px 0 0;
        }
        .nota-title {
            font-size: 16px;
            font-weight: bold;
            text-align: right;
            color: #2c1e22;
        }
        table.info {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 18px;
        }
        table.info td {
            padding: 5px 4px;
            vertical-align: top;
        }
        table.items {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 18px;
        }
        table.items th {
            background-color: #8A1B2E;
            color: #ffffff;
            padding: 8px;
            text-align: left;
            font-size: 11px;
        }
        table.items td {
            border-bottom: 1px solid #eadce0;
            padding: 8px;
        }
        .text-right {
            text-align: right;
        }
        .total-row td {
            font-weight: bold;
            font-size: 13px;
            background-color: #fcf7f8;
            border-top: 2px solid #8A1B2E;
        }
        .badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 10px;
            font-weight: bold;
            background-color: #f3e4e9;
            color: #8A1B2E;
        }
        .footer {
            margin-top: 28px;
            border-top: 1px dashed #d6c3c9;
            padding-top: 12px;
            font-size: 10.5px;
            color: #6b555c;
            text-align: center;
        }
    </style>
</head>
<body>

    <div class="header">
        <table style="width:100%;">
            <tr>
                <td>
                    <p class="brand">AZZAHRA SALON &amp; SPA MUSLIMAH</p>
                    <p class="subtitle">Muslimah Beauty &amp; Relaxation | WA Admin: 082136438154</p>
                </td>
                <td class="nota-title">
                    NOTA RESERVASI<br>
                    <span style="font-size: 12px; color: #8A1B2E;">{{ $booking->kode_reservasi }}</span>
                </td>
            </tr>
        </table>
    </div>

    <table class="info">
        <tr>
            <td style="width: 18%;"><strong>Pelanggan</strong></td>
            <td style="width: 32%;">: {{ $booking->pelanggan->nama ?? '-' }}</td>
            <td style="width: 18%;"><strong>Tanggal</strong></td>
            <td style="width: 32%;">: {{ \Carbon\Carbon::parse($booking->tanggal)->translatedFormat('d F Y') }}</td>
        </tr>
        <tr>
            <td><strong>No. WhatsApp</strong></td>
            <td>: {{ $booking->pelanggan->no_telepon ?? ($booking->pelanggan->user->phone ?? '-') }}</td>
            <td><strong>Jam</strong></td>
            <td>: {{ substr((string) $booking->jam_mulai, 0, 5) }} - {{ substr((string) $booking->jam_selesai, 0, 5) }} WIB</td>
        </tr>
        <tr>
            <td><strong>Terapis</strong></td>
            <td>: {{ $booking->pegawai->nama ?? '-' }}</td>
            <td><strong>Status</strong></td>
            <td>: <span class="badge">{{ $booking->status }}</span></td>
        </tr>
    </table>

    <table class="items">
        <thead>
            <tr>
                <th style="width: 8%;">No</th>
                <th style="width: 44%;">Layanan Perawatan</th>
                <th style="width: 14%;">Durasi</th>
                <th style="width: 10%;">Qty</th>
                <th style="width: 24%;" class="text-right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($booking->perawatans as $i => $item)
                @php
                    $harga = (int) ($item->pivot->harga ?? $item->harga);
                    $qty   = (int) ($item->pivot->jumlah ?? 1);
                    $dur   = (int) ($item->pivot->durasi ?? $item->durasi);
                @endphp
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $item->nama }}</td>
                    <td>{{ $dur }} mnt</td>
                    <td>{{ $qty }}x</td>
                    <td class="text-right">Rp {{ number_format($harga * $qty, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align:center;">Tidak ada rincian layanan.</td>
                </tr>
            @endforelse

            @if(($booking->pembayaran->jumlah_diskon ?? 0) > 0)
                <tr>
                    <td colspan="4" class="text-right">Diskon Promo</td>
                    <td class="text-right" style="color: #198754;">- Rp {{ number_format($booking->pembayaran->jumlah_diskon, 0, ',', '.') }}</td>
                </tr>
            @endif

            <tr class="total-row">
                <td colspan="4" class="text-right">TOTAL BIAYA</td>
                <td class="text-right">Rp {{ number_format($booking->pembayaran->jumlah ?? 0, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <div class="footer">
        Nota ini diterbitkan secara resmi oleh sistem Azzahra Salon &amp; Spa Muslimah pada {{ now('Asia/Jakarta')->format('d/m/Y H:i') }} WIB.<br>
        Simpan kode booking <strong>{{ $booking->kode_reservasi }}</strong> untuk keperluan konfirmasi kedatangan.
    </div>

</body>
</html>
