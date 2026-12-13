<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Nota Reservasi - {{ $booking->kode_reservasi }}</title>
    @include('components.pdf-styles')
    <style>
        table.info { width: 100%; border-collapse: collapse; margin-bottom: 16px; }
        table.info td { padding: 5px 4px; vertical-align: top; }
        .badge { display: inline-block; padding: 3px 8px; border-radius: 4px; font-size: 9.5px; font-weight: bold; background-color: #f3e4e9; color: #7c1013; }
        .nota-note { margin-top: 22px; border-top: 1px dashed #d6c3c9; padding-top: 12px; font-size: 10px; color: #6b555c; text-align: center; }
    </style>
</head>
<body>

    @include('components.pdf-kop', [
        'pdfJenis' => 'NOTA RESERVASI',
        'pdfKode'  => $booking->kode_reservasi,
    ])

    <div class="title">
        <h3>NOTA RESERVASI LAYANAN</h3>
        <div class="title-line"></div>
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

    <table class="data">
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
                    <td>
                        {{ $item->nama }}
                        @if(!empty($item->pivot->panjang_rambut))
                            <span style="font-size: 8.5px; color: #7c1013;">(Rambut {{ ucfirst($item->pivot->panjang_rambut) }})</span>
                        @endif
                    </td>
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

    <div class="nota-note">
        Nota ini diterbitkan secara resmi oleh sistem Azzahra Salon &amp; Spa Muslimah pada {{ now('Asia/Jakarta')->format('d/m/Y H:i') }} WIB.<br>
        Simpan kode booking <strong>{{ $booking->kode_reservasi }}</strong> untuk keperluan konfirmasi kedatangan.
    </div>

</body>
</html>
