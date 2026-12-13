<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Kategori Perawatan</title>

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

    $totalKategori = $data->count();

    $jumlahPerawatan = $data->sum(function ($i) {
        return $i->perawatans_count ?? ($i->perawatans ? $i->perawatans->count() : 0);
    });

    $jumlahAktif = $data->filter(fn ($i) => ($i->status ?? 'Aktif') === 'Aktif')->count();
    $jumlahTidakAktif = $totalKategori - $jumlahAktif;
@endphp

@include('components.pdf-kop', ['pdfJenis' => 'LAPORAN RESMI', 'pdfKode' => $no_laporan ?? null])

{{-- TITLE --}}
<div class="title">
    <h3>LAPORAN DATA KATEGORI PERAWATAN</h3>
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
    <div class="card-title">Ringkasan Kategori Perawatan</div>

    <table class="summary-grid">
        <tr>
            <td>
                <div class="kpi-box">
                    <div class="kpi-title">Total Kategori</div>
                    <div class="kpi-value">{{ number_format($totalKategori) }}</div>
                </div>
            </td>
            <td>
                <div class="kpi-box">
                    <div class="kpi-title">Total Perawatan</div>
                    <div class="kpi-value">{{ number_format($jumlahPerawatan) }}</div>
                </div>
            </td>
        </tr>
        <tr>
            <td>
                <div class="kpi-box">
                    <div class="kpi-title">Kategori Aktif</div>
                    <div class="kpi-value">{{ number_format($jumlahAktif) }}</div>
                </div>
            </td>
            <td>
                <div class="kpi-box">
                    <div class="kpi-title">Kategori Tidak Aktif</div>
                    <div class="kpi-value">{{ number_format($jumlahTidakAktif) }}</div>
                </div>
            </td>
        </tr>
    </table>
</div>

{{-- DATA --}}
<div class="card">
    <div class="card-title">Data Kategori Perawatan</div>

    <table class="data">
        <thead>
            <tr>
                <th width="6%">No</th>
                <th width="24%">Nama Kategori</th>
                <th>Deskripsi</th>
                <th width="15%">Jumlah Perawatan</th>
                <th width="14%">Status</th>
            </tr>
        </thead>

        <tbody>
            @forelse($data as $item)
                @php $status = $item->status ?? 'Aktif'; @endphp
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td><strong>{{ $item->nama }}</strong></td>
                    <td>{{ $item->deskripsi ?? '-' }}</td>
                    <td class="text-center">
                        {{ $item->perawatans_count ?? ($item->perawatans ? $item->perawatans->count() : 0) }}
                    </td>
                    <td class="text-center">
                        <span class="{{ $status === 'Aktif' ? 'status-hijau' : 'status-merah' }}">
                            {{ $status }}
                        </span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">Tidak ada data kategori perawatan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- KESIMPULAN --}}
<div class="card">
    <div class="card-title">Kesimpulan Laporan</div>

    Berdasarkan data yang tersedia, Azzahra Salon dan Spa Muslimah
    memiliki <b>{{ number_format($totalKategori) }}</b> kategori perawatan
    dengan total <b>{{ number_format($jumlahPerawatan) }}</b> perawatan.

    <br><br>

    Kategori yang berstatus <b>Aktif</b> sebanyak
    <b>{{ number_format($jumlahAktif) }}</b>, sedangkan yang
    <b>Tidak Aktif</b> sebanyak <b>{{ number_format($jumlahTidakAktif) }}</b>.

    <br><br>

    Data kategori tersebut dapat digunakan sebagai dasar pengelolaan
    layanan perawatan pada sistem Azzahra Salon dan Spa Muslimah.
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