<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Pembayaran</title>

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

    $alamat_salon = $alamat_salon ?? 'Jl. Nyai Ahmad Dahlan No. 63, Yogyakarta 55122';

    $totalData = $data->count();
    $jumlahLunas = $data->where('status', 'Lunas')->count();
    $jumlahMenunggu = $data->where('status', 'Menunggu')->count();
    $jumlahBatal = $data->where('status', 'Dibatalkan')->count();
    $totalLunas = $data->where('status', 'Lunas')->sum('jumlah');
    $totalSemua = $data->sum('jumlah');
@endphp

@include('components.pdf-kop', ['pdfJenis' => 'LAPORAN RESMI', 'pdfKode' => $no_laporan ?? null])

{{-- TITLE --}}
<div class="title">
    <h3>LAPORAN PEMBAYARAN</h3>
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
    <div class="card-title">Ringkasan Pembayaran</div>

    <table class="summary-grid">
        <tr>
            <td>
                <div class="kpi-box">
                    <div class="kpi-title">Jumlah Data</div>
                    <div class="kpi-value">{{ number_format($totalData) }}</div>
                </div>
            </td>
            <td>
                <div class="kpi-box">
                    <div class="kpi-title">Status Lunas</div>
                    <div class="kpi-value">{{ number_format($jumlahLunas) }}</div>
                </div>
            </td>
        </tr>
        <tr>
            <td>
                <div class="kpi-box">
                    <div class="kpi-title">Status Menunggu</div>
                    <div class="kpi-value">{{ number_format($jumlahMenunggu) }}</div>
                </div>
            </td>
            <td>
                <div class="kpi-box">
                    <div class="kpi-title">Status Dibatalkan</div>
                    <div class="kpi-value">{{ number_format($jumlahBatal) }}</div>
                </div>
            </td>
        </tr>
    </table>
</div>

{{-- DATA PEMBAYARAN --}}
<div class="card">
    <div class="card-title">Data Pembayaran</div>

    <table class="data kecil">
        <thead>
            <tr>
                <th width="4%">No</th>
                <th width="11%">Kode Reservasi</th>
                <th width="13%">Pelanggan</th>
                <th width="20%">Perawatan</th>
                <th width="12%">Pegawai</th>
                <th width="9%">Tgl Bayar</th>
                <th width="9%">Metode</th>
                <th width="11%">Jumlah</th>
                <th width="9%">Status</th>
            </tr>
        </thead>

        <tbody>
            @forelse($data as $item)
                @php
                    $reservasi = $item->reservasi;

                    // Prioritas relasi perawatans (multi perawatan); jika kosong pakai perawatan lama.
                    $perawatans = $reservasi?->perawatans;

                    if (!$perawatans || $perawatans->isEmpty()) {
                        $perawatans = collect();

                        if ($reservasi?->perawatan) {
                            $perawatans->push($reservasi->perawatan);
                        }
                    }
                @endphp

                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td class="text-center">{{ $reservasi?->kode_reservasi ?? '-' }}</td>
                    <td>{{ $reservasi?->pelanggan?->nama ?? '-' }}</td>
                    <td>
                        @forelse($perawatans as $perawatan)
                            @php $jumlah = $perawatan->pivot->jumlah ?? 1; @endphp
                            <div class="treatment-item">
                                {{ $perawatan->nama }}
                                @if($jumlah > 1)
                                    <span class="qty">({{ $jumlah }}x)</span>
                                @endif
                            </div>
                        @empty
                            -
                        @endforelse
                    </td>
                    <td>{{ $reservasi?->pegawai?->nama ?? '-' }}</td>
                    <td class="text-center">
                        {{ $item->tanggal_bayar ? \Carbon\Carbon::parse($item->tanggal_bayar)->format('d/m/Y') : '-' }}
                    </td>
                    <td class="text-center">{{ $item->metode_pembayaran ?: '-' }}</td>
                    <td class="text-right">Rp {{ number_format($item->jumlah ?? 0, 0, ',', '.') }}</td>
                    <td class="text-center">
                        @if($item->status === 'Lunas')
                            <span class="status-hijau">Lunas</span>
                        @elseif($item->status === 'Menunggu')
                            <span class="status-kuning">Menunggu</span>
                        @elseif($item->status === 'Dibatalkan')
                            <span class="status-merah">Dibatalkan</span>
                        @else
                            {{ $item->status ?? '-' }}
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center">Tidak ada data pembayaran.</td>
                </tr>
            @endforelse

            @if($data->count())
                <tr class="total-row">
                    <td colspan="7" class="text-right">TOTAL PEMBAYARAN LUNAS</td>
                    <td class="text-right">Rp {{ number_format($totalLunas, 0, ',', '.') }}</td>
                    <td></td>
                </tr>
                <tr class="total-row">
                    <td colspan="7" class="text-right">TOTAL SELURUH PEMBAYARAN</td>
                    <td class="text-right">Rp {{ number_format($totalSemua, 0, ',', '.') }}</td>
                    <td></td>
                </tr>
            @endif
        </tbody>
    </table>
</div>

{{-- KESIMPULAN --}}
<div class="card">
    <div class="card-title">Kesimpulan Laporan</div>

    Berdasarkan data yang tersedia, tercatat <b>{{ number_format($totalData) }}</b>
    pembayaran, terdiri dari <b>{{ number_format($jumlahLunas) }}</b> lunas,
    <b>{{ number_format($jumlahMenunggu) }}</b> menunggu, dan
    <b>{{ number_format($jumlahBatal) }}</b> dibatalkan.

    <br><br>

    Total pembayaran yang telah lunas sebesar
    <b>Rp {{ number_format($totalLunas, 0, ',', '.') }}</b>, sedangkan total seluruh
    pembayaran sebesar <b>Rp {{ number_format($totalSemua, 0, ',', '.') }}</b>.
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