<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Data Pegawai</title>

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

    $totalPegawai = $pegawai->count();
    $jumlahAktif = $pegawai->where('status', 'Aktif')->count();
    $jumlahTidakAktif = $pegawai->where('status', '!=', 'Aktif')->count();

    $persenAktif = $totalPegawai > 0 ? round(($jumlahAktif / $totalPegawai) * 100, 2) : 0;
    $persenTidakAktif = $totalPegawai > 0 ? round(($jumlahTidakAktif / $totalPegawai) * 100, 2) : 0;
@endphp

@include('components.pdf-kop', ['pdfJenis' => 'LAPORAN RESMI', 'pdfKode' => $no_laporan ?? null])

{{-- TITLE --}}
<div class="title">
    <h3>LAPORAN DATA PEGAWAI</h3>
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
    <div class="card-title">Ringkasan Pegawai</div>

    <table class="summary-grid">
        <tr>
            <td>
                <div class="kpi-box">
                    <div class="kpi-title">Total Pegawai</div>
                    <div class="kpi-value">{{ number_format($totalPegawai) }}</div>
                </div>
            </td>
            <td>
                <div class="kpi-box">
                    <div class="kpi-title">Pegawai Aktif</div>
                    <div class="kpi-value">{{ number_format($jumlahAktif) }}</div>
                </div>
            </td>
        </tr>
        <tr>
            <td>
                <div class="kpi-box">
                    <div class="kpi-title">Pegawai Tidak Aktif</div>
                    <div class="kpi-value">{{ number_format($jumlahTidakAktif) }}</div>
                </div>
            </td>
            <td>
                <div class="kpi-box">
                    <div class="kpi-title">Persentase Pegawai Aktif</div>
                    <div class="kpi-value">{{ $persenAktif }}%</div>
                </div>
            </td>
        </tr>
    </table>
</div>
{{-- DISTRIBUSI --}}
<div class="card">
    <div class="card-title">Distribusi Status Pegawai</div>

    <table class="data">
        <thead>
            <tr><th>Status Pegawai</th><th>Jumlah</th><th>Persentase</th></tr>
        </thead>
        <tbody>
            <tr>
                <td>Pegawai Aktif</td>
                <td class="text-center">{{ number_format($jumlahAktif) }}</td>
                <td class="text-center">{{ $persenAktif }}%</td>
            </tr>
            <tr>
                <td>Pegawai Tidak Aktif</td>
                <td class="text-center">{{ number_format($jumlahTidakAktif) }}</td>
                <td class="text-center">{{ $persenTidakAktif }}%</td>
            </tr>
        </tbody>
    </table>
</div>

{{-- DATA PEGAWAI --}}
<div class="card">
    <div class="card-title">Data Pegawai</div>

    <table class="data">
        <thead>
            <tr>
                <th width="6%">No</th>
                <th width="22%">Nama Pegawai</th>
                <th width="17%">No. Telepon</th>
                <th width="23%">Email</th>
                <th width="15%">Status</th>
                <th width="17%">Alamat</th>
            </tr>
        </thead>

        <tbody>
            @forelse($pegawai as $i => $item)
                <tr>
                    <td class="text-center">{{ $i + 1 }}</td>
                    <td>{{ $item->nama }}</td>
                    <td>{{ $item->no_telepon ?? '-' }}</td>
                    <td>{{ $item->email ?? '-' }}</td>
                    <td class="text-center">
                        @if($item->status === 'Aktif')
                            <span class="status-hijau">Aktif</span>
                        @else
                            <span class="status-merah">Tidak Aktif</span>
                        @endif
                    </td>
                    <td>{{ $item->alamat ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Tidak ada data pegawai.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- KESIMPULAN --}}
<div class="card">
    <div class="card-title">Kesimpulan Laporan</div>

    Berdasarkan data yang tersedia, Azzahra Salon dan Spa Muslimah
    memiliki <b>{{ number_format($totalPegawai) }}</b> pegawai.

    <br><br>

    Pegawai yang berstatus <b>Aktif</b> sebanyak <b>{{ number_format($jumlahAktif) }}</b>
    orang atau sebesar <b>{{ $persenAktif }}%</b> dari total pegawai.

    <br><br>

    Sedangkan pegawai yang berstatus <b>Tidak Aktif</b> sebanyak
    <b>{{ number_format($jumlahTidakAktif) }}</b> orang atau sebesar
    <b>{{ $persenTidakAktif }}%</b> dari total pegawai.

    <br><br>

    Data pegawai tersebut dapat digunakan sebagai salah satu dasar dalam
    pengelolaan sumber daya manusia dan operasional pelayanan pada sistem
    Azzahra Salon dan Spa Muslimah.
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