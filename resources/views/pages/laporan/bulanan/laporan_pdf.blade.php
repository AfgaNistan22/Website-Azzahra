<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Bulanan Keuangan</title>
    @include('components.pdf-styles')
    <style>
        .bulan { margin-bottom: 18px; page-break-inside: avoid; }
        .bulan h3 { margin: 0 0 6px; padding: 6px 10px; background: #fdf6ea; border-left: 3.5px solid #7c1013; color: #7c1013; font-size: 11.5px; }
        .ringkas { width: 100%; border-collapse: collapse; margin-bottom: 6px; }
        .ringkas td { border: none; padding: 3px 8px; font-size: 10px; }
        .r { text-align: right; }
        .neg { color: #b91316; }
        .pos { color: #198754; }
    </style>
</head>
<body>

    @include('components.pdf-kop', [
        'pdfJenis' => 'LAPORAN BULANAN',
    ])

    <div class="title">
        <h3>LAPORAN BULANAN KEUANGAN</h3>
        <div class="title-line"></div>
    </div>

    @forelse ($bulan as $b)
        <div class="bulan">

            <h3>{{ $b['periode']->locale('id')->translatedFormat('F Y') }}</h3>

            <table class="ringkas">
                <tr><td>Saldo Awal</td>
                    <td class="r">Rp {{ number_format($b['saldo_awal'], 0, ',', '.') }}</td></tr>
                <tr><td>Total Pemasukan ({{ $b['jumlah_pemasukan'] }} transaksi)</td>
                    <td class="r pos">Rp {{ number_format($b['total_pemasukan'], 0, ',', '.') }}</td></tr>
                <tr><td>Total Pengeluaran ({{ $b['jumlah_pengeluaran'] }} transaksi)</td>
                    <td class="r neg">Rp {{ number_format($b['total_pengeluaran'], 0, ',', '.') }}</td></tr>
                <tr><td><strong>Saldo Akhir</strong></td>
                    <td class="r"><strong>Rp {{ number_format($b['saldo_akhir'], 0, ',', '.') }}</strong></td></tr>
            </table>

            <table class="data" style="margin-top:6px;">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th class="r">Pemasukan</th>
                        <th class="r">Pengeluaran</th>
                        <th class="r">Laba</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($b['hari'] as $h)
                        <tr>
                            <td>{{ $h['tanggal']->format('d/m/Y') }}</td>
                            <td class="r">Rp {{ number_format($h['total_pemasukan'], 0, ',', '.') }}</td>
                            <td class="r">Rp {{ number_format($h['total_pengeluaran'], 0, ',', '.') }}</td>
                            <td class="r {{ $h['laba_bersih'] < 0 ? 'neg' : '' }}">
                                Rp {{ number_format($h['laba_bersih'], 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" style="text-align:center;color:#a09a94;">Tidak ada transaksi diterima.</td></tr>
                    @endforelse

                    <tr class="total-row">
                        <td>Total Bulan</td>
                        <td class="r">Rp {{ number_format($b['total_pemasukan'], 0, ',', '.') }}</td>
                        <td class="r">Rp {{ number_format($b['total_pengeluaran'], 0, ',', '.') }}</td>
                        <td class="r {{ $b['laba_bersih'] < 0 ? 'neg' : '' }}">
                            Rp {{ number_format($b['laba_bersih'], 0, ',', '.') }}
                        </td>
                    </tr>
                </tbody>
            </table>

        </div>
    @empty
        <p>Tidak ada data laporan bulanan.</p>
    @endforelse

</body>
</html>