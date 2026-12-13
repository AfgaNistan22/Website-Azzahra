<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Gaji</title>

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
    $total = $total ?? $data->sum('total_gaji');
    $totalDibayar = $data->where('status', 'Dibayar')->sum('total_gaji');
    $totalBelum = $total - $totalDibayar;
    $jumlahDibayar = $data->where('status', 'Dibayar')->count();
@endphp

@include('components.pdf-kop', ['pdfJenis' => 'LAPORAN RESMI', 'pdfKode' => $no_laporan ?? null])

{{-- TITLE --}}
<div class="title">
    <h3>LAPORAN DATA GAJI</h3>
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
    <div class="card-title">Ringkasan Gaji</div>

    <table class="summary-grid">
        <tr>
            <td>
                <div class="kpi-box">
                    <div class="kpi-title">Total Data</div>
                    <div class="kpi-value">{{ number_format($totalData) }}</div>
                </div>
            </td>
            <td>
                <div class="kpi-box">
                    <div class="kpi-title">Total Gaji</div>
                    <div class="kpi-value sm">Rp {{ number_format($total, 0, ',', '.') }}</div>
                </div>
            </td>
        </tr>
        <tr>
            <td>
                <div class="kpi-box">
                    <div class="kpi-title">Gaji Sudah Dibayar</div>
                    <div class="kpi-value sm">Rp {{ number_format($totalDibayar, 0, ',', '.') }}</div>
                </div>
            </td>
            <td>
                <div class="kpi-box">
                    <div class="kpi-title">Gaji Belum Dibayar</div>
                    <div class="kpi-value sm">Rp {{ number_format($totalBelum, 0, ',', '.') }}</div>
                </div>
            </td>
        </tr>
    </table>
</div>

{{-- DATA GAJI --}}
<div class="card">
    <div class="card-title">Data Gaji Pegawai</div>

    <table class="data kecil">
        <thead>
            <tr>
                <th width="4%">No</th>
                <th>Pegawai</th>
                <th>Periode</th>
                <th>Gaji Pokok</th>
                <th>Tunjangan</th>
                <th>Potongan</th>
                <th>Total Gaji</th>
                <th>Status</th>
                <th>Tgl Bayar</th>
            </tr>
        </thead>

        <tbody>
            @forelse($data as $item)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td>{{ $item->pegawai->nama ?? '-' }}</td>
                    <td class="text-center">{{ $item->nama_periode }}</td>
                    <td class="text-right">Rp {{ number_format($item->gaji_pokok, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($item->tunjangan, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($item->potongan, 0, ',', '.') }}</td>
                    <td class="text-right"><strong>Rp {{ number_format($item->total_gaji, 0, ',', '.') }}</strong></td>
                    <td class="text-center">
                        @if($item->status === 'Dibayar')
                            <span class="status-hijau">Dibayar</span>
                        @else
                            <span class="status-kuning">Belum Dibayar</span>
                        @endif
                    </td>
                    <td class="text-center">
                        {{ $item->tanggal_bayar ? $item->tanggal_bayar->format('d-m-Y') : '-' }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center">Tidak ada data gaji.</td>
                </tr>
            @endforelse

            @if($data->count())
                <tr class="total-row">
                    <td colspan="6" class="text-right">TOTAL</td>
                    <td class="text-right">Rp {{ number_format($total, 0, ',', '.') }}</td>
                    <td colspan="2"></td>
                </tr>
            @endif
        </tbody>
    </table>
</div>

{{-- KESIMPULAN --}}
<div class="card">
    <div class="card-title">Kesimpulan Laporan</div>

    Berdasarkan data yang tersedia, tercatat <b>{{ number_format($totalData) }}</b>
    data gaji dengan total sebesar <b>Rp {{ number_format($total, 0, ',', '.') }}</b>.

    <br><br>

    Sebanyak <b>{{ number_format($jumlahDibayar) }}</b> data berstatus <b>Dibayar</b>
    senilai <b>Rp {{ number_format($totalDibayar, 0, ',', '.') }}</b>, sedangkan sisanya
    senilai <b>Rp {{ number_format($totalBelum, 0, ',', '.') }}</b> belum dibayar.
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