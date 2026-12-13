<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Pajak</title>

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

    $bulanNama = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
    ];

    $totalData = $data->count();
    $totalPajak = $data->sum('jumlah_pajak');
    $totalDibayar = $data->where('status', 'Dibayar')->sum('jumlah_pajak');
    $totalBelum = $totalPajak - $totalDibayar;
    $jumlahDibayar = $data->where('status', 'Dibayar')->count();
@endphp

@include('components.pdf-kop', ['pdfJenis' => 'LAPORAN RESMI', 'pdfKode' => $no_laporan ?? null])

{{-- TITLE --}}
<div class="title">
    <h3>LAPORAN DATA PAJAK</h3>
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
    <div class="card-title">Ringkasan Pajak</div>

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
                    <div class="kpi-title">Total Pajak</div>
                    <div class="kpi-value" style="font-size: 14px;">
                        Rp {{ number_format($totalPajak, 0, ',', '.') }}
                    </div>
                </div>
            </td>
        </tr>
        <tr>
            <td>
                <div class="kpi-box">
                    <div class="kpi-title">Pajak Sudah Dibayar</div>
                    <div class="kpi-value" style="font-size: 14px;">
                        Rp {{ number_format($totalDibayar, 0, ',', '.') }}
                    </div>
                </div>
            </td>
            <td>
                <div class="kpi-box">
                    <div class="kpi-title">Pajak Belum Dibayar</div>
                    <div class="kpi-value" style="font-size: 14px;">
                        Rp {{ number_format($totalBelum, 0, ',', '.') }}
                    </div>
                </div>
            </td>
        </tr>
    </table>
</div>

{{-- DATA --}}
<div class="card">
    <div class="card-title">Data Pajak Pegawai</div>

    <table class="data kecil">
        <thead>
            <tr>
                <th width="4%">No</th>
                <th>Pegawai</th>
                <th>Periode</th>
                <th>Penghasilan Bruto</th>
                <th>PTKP</th>
                <th>PKP</th>
                <th>Tarif</th>
                <th>Jumlah Pajak</th>
                <th>Status</th>
                <th>Tgl Bayar</th>
            </tr>
        </thead>

        <tbody>
            @forelse($data as $item)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td>{{ $item->pegawai->nama ?? '-' }}</td>
                    <td class="text-center">{{ $bulanNama[$item->bulan] ?? '-' }} {{ $item->tahun }}</td>
                    <td class="text-right">Rp {{ number_format($item->penghasilan_bruto, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($item->ptkp, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($item->pkp, 0, ',', '.') }}</td>
                    <td class="text-center">{{ number_format((float) $item->tarif_pajak, 2, ',', '.') }}%</td>
                    <td class="text-right"><strong>Rp {{ number_format($item->jumlah_pajak, 0, ',', '.') }}</strong></td>
                    <td class="text-center">
                        <span class="{{ $item->status === 'Dibayar' ? 'status-hijau' : 'status-kuning' }}">
                            {{ $item->status }}
                        </span>
                    </td>
                    <td class="text-center">
                        {{ $item->tanggal_bayar ? $item->tanggal_bayar->format('d/m/Y') : '-' }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" class="text-center">Tidak ada data pajak.</td>
                </tr>
            @endforelse

            @if($data->count())
                <tr class="total-row">
                    <td colspan="7" class="text-right">TOTAL</td>
                    <td class="text-right">Rp {{ number_format($totalPajak, 0, ',', '.') }}</td>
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
    data pajak dengan total sebesar
    <b>Rp {{ number_format($totalPajak, 0, ',', '.') }}</b>.

    <br><br>

    Sebanyak <b>{{ number_format($jumlahDibayar) }}</b> data berstatus
    <b>Dibayar</b> senilai <b>Rp {{ number_format($totalDibayar, 0, ',', '.') }}</b>,
    sedangkan sisanya senilai <b>Rp {{ number_format($totalBelum, 0, ',', '.') }}</b>
    belum dibayar.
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