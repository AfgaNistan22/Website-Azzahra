<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Data Pelanggan</title>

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

    $jumlahMember = $pelanggan->where('member', 'Ya')->count();
    $jumlahBukanMember = $pelanggan->where('member', 'Tidak')->count();
    $totalPelanggan = $pelanggan->count();

    $persenMember = $totalPelanggan > 0 ? round(($jumlahMember / $totalPelanggan) * 100, 2) : 0;
    $persenBukanMember = $totalPelanggan > 0 ? round(($jumlahBukanMember / $totalPelanggan) * 100, 2) : 0;
@endphp

@include('components.pdf-kop', ['pdfJenis' => 'LAPORAN RESMI', 'pdfKode' => $no_laporan ?? null])

{{-- TITLE --}}
<div class="title">
    <h3>LAPORAN DATA PELANGGAN</h3>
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
    <div class="card-title">Ringkasan Pelanggan</div>

    <table class="summary-grid">
        <tr>
            <td>
                <div class="kpi-box">
                    <div class="kpi-title">Total Pelanggan</div>
                    <div class="kpi-value">{{ number_format($totalPelanggan) }}</div>
                </div>
            </td>
            <td>
                <div class="kpi-box">
                    <div class="kpi-title">Pelanggan Member</div>
                    <div class="kpi-value">{{ number_format($jumlahMember) }}</div>
                </div>
            </td>
        </tr>
        <tr>
            <td>
                <div class="kpi-box">
                    <div class="kpi-title">Pelanggan Bukan Member</div>
                    <div class="kpi-value">{{ number_format($jumlahBukanMember) }}</div>
                </div>
            </td>
            <td>
                <div class="kpi-box">
                    <div class="kpi-title">Persentase Member</div>
                    <div class="kpi-value">{{ $persenMember }}%</div>
                </div>
            </td>
        </tr>
    </table>
</div>
{{-- DISTRIBUSI --}}
<div class="card">
    <div class="card-title">Distribusi Status Member</div>

    <table class="data">
        <thead>
            <tr><th>Status Pelanggan</th><th>Jumlah</th><th>Persentase</th></tr>
        </thead>
        <tbody>
            <tr>
                <td>Member</td>
                <td class="text-center">{{ number_format($jumlahMember) }}</td>
                <td class="text-center">{{ $persenMember }}%</td>
            </tr>
            <tr>
                <td>Bukan Member</td>
                <td class="text-center">{{ number_format($jumlahBukanMember) }}</td>
                <td class="text-center">{{ $persenBukanMember }}%</td>
            </tr>
        </tbody>
    </table>
</div>

{{-- DISTRIBUSI UMUR --}}
@if(isset($umurGroup))
<div class="card">
    <div class="card-title">Distribusi Umur Pelanggan</div>

    <table class="data">
        <thead>
            <tr><th>Kelompok Umur</th><th>Jumlah Pelanggan</th></tr>
        </thead>
        <tbody>
            @foreach($umurGroup as $k => $v)
                <tr>
                    <td>{{ $k }}</td>
                    <td class="text-center">{{ $v }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endif

{{-- DATA PELANGGAN --}}
<div class="card">
    <div class="card-title">Data Pelanggan</div>

    <table class="data kecil">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th>Nama</th>
                <th>Status Member</th>
                <th>Tanggal Lahir</th>
                <th>Umur</th>
                <th>No. Telepon</th>
                <th>Email</th>
                <th>Alamat</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($pelanggan as $i => $p)
                <tr>
                    <td class="text-center">{{ $i + 1 }}</td>
                    <td>{{ $p->nama }}</td>
                    <td class="text-center">{{ $p->member === 'Ya' ? 'Member' : 'Bukan Member' }}</td>
                    <td class="text-center">
                        {{ $p->tgl_lahir ? \Carbon\Carbon::parse($p->tgl_lahir)->translatedFormat('d F Y') : '-' }}
                    </td>
                    <td class="text-center">
                        {{ $p->tgl_lahir ? \Carbon\Carbon::parse($p->tgl_lahir)->age : '-' }}
                    </td>
                    <td>{{ $p->no_telepon ?? '-' }}</td>
                    <td>{{ $p->email ?? '-' }}</td>
                    <td>{{ $p->alamat ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center">Tidak ada data pelanggan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- KESIMPULAN --}}
<div class="card">
    <div class="card-title">Kesimpulan Laporan</div>

    Berdasarkan data yang tersedia, Azzahra Salon dan Spa Muslimah
    memiliki <b>{{ number_format($totalPelanggan) }}</b> pelanggan.

    <br><br>

    Pelanggan yang berstatus <b>Member</b> sebanyak <b>{{ number_format($jumlahMember) }}</b>
    orang atau sebesar <b>{{ $persenMember }}%</b> dari total pelanggan.

    <br><br>

    Sedangkan pelanggan yang berstatus <b>Bukan Member</b> sebanyak
    <b>{{ number_format($jumlahBukanMember) }}</b> orang atau sebesar
    <b>{{ $persenBukanMember }}%</b> dari total pelanggan.

    <br><br>

    Data pelanggan tersebut dapat digunakan sebagai salah satu dasar
    pengelolaan data pelanggan dan proses reservasi layanan pada sistem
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