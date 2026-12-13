<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Pengeluaran</title>

    @include('components.pdf-styles')
</head>

<body>

@php
    $logoPath = public_path('template/img/logoicon.png');

    $logo = file_exists($logoPath)
        ? base64_encode(file_get_contents($logoPath))
        : null;

    $no_laporan = $no_laporan ?? ('LAP-' . date('Ymd-His'));

    $tglLaporan = \Carbon\Carbon::parse($tanggal ?? $tanggalLaporan ?? now())
        ->translatedFormat('d F Y');

    $totalData = $data->count();
    $totalDiterima = $totalDiterima ?? 0;
@endphp

@include('components.pdf-kop', ['pdfJenis' => 'LAPORAN RESMI', 'pdfKode' => $no_laporan ?? null])

{{-- TITLE --}}
<div class="title">
    <h3>LAPORAN PENGELUARAN</h3>
    <div class="title-line"></div>
</div>

{{-- META --}}
<div class="meta">
    No Laporan :
    <b>{{ $no_laporan }}</b>

    <br>

    Tanggal :
    {{ $tglLaporan }}

    @if(isset($periode))
        <br>
        Periode :
        <b>{{ $periode }}</b>
    @endif
</div>

{{-- RINGKASAN --}}
<div class="card">
    <div class="card-title">Ringkasan Pengeluaran</div>

    <table class="summary-grid">
        <tr>
            <td>
                <div class="kpi-box">
                    <div class="kpi-title">Total Transaksi</div>
                    <div class="kpi-value">{{ number_format($totalData) }}</div>
                </div>
            </td>
            <td>
                <div class="kpi-box">
                    <div class="kpi-title">Total Pengeluaran Diterima</div>
                    <div class="kpi-value" style="font-size: 14px;">
                        Rp {{ number_format($totalDiterima, 0, ',', '.') }}
                    </div>
                </div>
            </td>
        </tr>
    </table>
</div>

{{-- DATA --}}
<div class="card">
    <div class="card-title">Data Pengeluaran</div>

    <table class="data kecil">
        <thead>
            <tr>
                <th width="4%">No</th>
                <th>Kode</th>
                <th>Tanggal</th>
                <th>Sumber</th>
                <th>Kategori</th>
                <th>Nominal</th>
                <th>Metode</th>
                <th>Status</th>
                <th>Keterangan</th>
            </tr>
        </thead>

        <tbody>
            @forelse($data as $item)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td>{{ $item->kode_pengeluaran }}</td>
                    <td class="text-center">{{ $item->tanggal?->format('d/m/Y') ?? '-' }}</td>
                    <td>{{ $item->sumber_jenis }}<br>{{ $item->sumber ?: '-' }}</td>
                    <td>{{ $item->kategori }}</td>
                    <td class="text-right">Rp {{ number_format($item->nominal, 0, ',', '.') }}</td>
                    <td>{{ $item->metode_pembayaran ?: '-' }}</td>
                    <td class="text-center">{{ $item->status }}</td>
                    <td>{{ $item->keterangan ?: '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center">Tidak ada data pengeluaran.</td>
                </tr>
            @endforelse

            @if($data->count())
                <tr class="total-row">
                    <td colspan="5" class="text-right">TOTAL DITERIMA</td>
                    <td class="text-right">Rp {{ number_format($totalDiterima, 0, ',', '.') }}</td>
                    <td colspan="3"></td>
                </tr>
            @endif
        </tbody>
    </table>
</div>

{{-- KESIMPULAN --}}
<div class="card">
    <div class="card-title">Kesimpulan Laporan</div>

    Berdasarkan data yang tersedia, tercatat <b>{{ number_format($totalData) }}</b>
    transaksi pengeluaran dengan total sebesar
    <b>Rp {{ number_format($totalDiterima, 0, ',', '.') }}</b>.

    <br><br>

    Data pengeluaran tersebut dapat digunakan sebagai dasar pengelolaan
    keuangan pada sistem Azzahra Salon dan Spa Muslimah.
</div>

{{-- TANDA TANGAN --}}
<div class="footer">
    <div class="ttd">
        Yogyakarta,
        {{ $tglLaporan }}

        <div class="signature-line"></div>

        <strong>Pengelola Azzahra Salon</strong>
    </div>
</div>

{{-- NOMOR HALAMAN --}}
<script type="text/php">
    if (isset($pdf)) {
        $pdf->page_text(520, 820, "Halaman {PAGE_NUM} / {PAGE_COUNT}", null, 10);
    }
</script>

</body>

</html>