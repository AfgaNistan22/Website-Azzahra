<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Data Cabang</title>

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

    $totalCabang = $cabang->count();
@endphp

@include('components.pdf-kop', ['pdfJenis' => 'LAPORAN RESMI', 'pdfKode' => $no_laporan ?? null])

{{-- TITLE --}}
<div class="title">
    <h3>LAPORAN DATA CABANG</h3>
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
    <div class="card-title">Ringkasan Cabang</div>

    <table class="summary-grid">
        <tr>
            <td>
                <div class="kpi-box">
                    <div class="kpi-title">Total Cabang</div>
                    <div class="kpi-value">{{ number_format($totalCabang) }}</div>
                </div>
            </td>
            <td>
                <div class="kpi-box">
                    <div class="kpi-title">Periode Laporan</div>
                    <div class="kpi-value sm">{{ $periode ?? '-' }}</div>
                </div>
            </td>
        </tr>
    </table>
</div>

{{-- INFORMASI --}}
<div class="card">
    <div class="card-title">Informasi Data Cabang</div>

    <table class="data">
        <thead>
            <tr><th>Keterangan</th><th>Jumlah</th><th>Persentase</th></tr>
        </thead>
        <tbody>
            <tr>
                <td>Seluruh Cabang</td>
                <td class="text-center">{{ number_format($totalCabang) }}</td>
                <td class="text-center">100%</td>
            </tr>
        </tbody>
    </table>
</div>

{{-- DATA CABANG --}}
<div class="card">
    <div class="card-title">Data Cabang</div>

    <table class="data">
        <thead>
            <tr>
                <th width="6%">No</th>
                <th width="14%">Kode Cabang</th>
                <th width="20%">Nama Cabang</th>
                <th width="28%">Alamat Cabang</th>
                <th width="16%">No. Telepon</th>
                <th width="16%">Email</th>
            </tr>
        </thead>

        <tbody>
            @forelse($cabang as $i => $item)
                <tr>
                    <td class="text-center">{{ $i + 1 }}</td>
                    <td class="text-center">{{ str_pad($item->kode_cabang, 3, '0', STR_PAD_LEFT) }}</td>
                    <td>{{ $item->nama_cabang }}</td>
                    <td>{{ $item->alamat_cabang }}</td>
                    <td>{{ $item->no_telepon ?? '-' }}</td>
                    <td>{{ $item->email ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Tidak ada data cabang.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- KESIMPULAN --}}
<div class="card">
    <div class="card-title">Kesimpulan Laporan</div>

    Berdasarkan data yang tersedia, Azzahra Salon dan Spa Muslimah
    memiliki <b>{{ number_format($totalCabang) }}</b> cabang yang tercatat dalam sistem.

    <br><br>

    Seluruh data cabang yang tersedia meliputi kode cabang, nama cabang,
    alamat, nomor telepon, dan email.

    <br><br>

    Data cabang tersebut dapat digunakan sebagai salah satu dasar dalam
    pengelolaan informasi cabang dan mendukung proses administrasi serta
    operasional pada sistem Azzahra Salon dan Spa Muslimah.

    @if(isset($periode))
        <br><br>
        Laporan ini dibuat untuk periode <b>{{ $periode }}</b>
        berdasarkan data yang tercatat pada sistem.
    @endif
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