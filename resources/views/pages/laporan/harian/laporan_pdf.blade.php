<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Harian</title>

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

    $rp = function ($n) {
        return ($n < 0 ? '-' : '') . 'Rp ' . number_format(abs($n), 0, ',', '.');
    };

    $kol = collect($hari);
    $pertama = $kol->first();
    $terakhir = $kol->last();

    $saldoAwal = $pertama['saldo_awal'] ?? 0;
    $saldoAkhir = $terakhir['saldo_akhir'] ?? 0;
    $totalPendapatan = $kol->sum(fn ($h) => collect($h['pendapatan'])->sum('debet'));
    $totalPengeluaran = $kol->sum(fn ($h) => collect($h['pengeluaran'])->sum('kredit'));
@endphp

@include('components.pdf-kop', ['pdfJenis' => 'LAPORAN RESMI', 'pdfKode' => $no_laporan ?? null])

{{-- TITLE --}}
<div class="title">
    <h3>LAPORAN KEUANGAN HARIAN</h3>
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
    <div class="card-title">Ringkasan Keuangan</div>

    <table class="summary-grid">
        <tr>
            <td>
                <div class="kpi-box">
                    <div class="kpi-title">Saldo Awal</div>
                    <div class="kpi-value sm">{{ $rp($saldoAwal) }}</div>
                </div>
            </td>
            <td>
                <div class="kpi-box">
                    <div class="kpi-title">Total Pendapatan</div>
                    <div class="kpi-value sm">{{ $rp($totalPendapatan) }}</div>
                </div>
            </td>
        </tr>
        <tr>
            <td>
                <div class="kpi-box">
                    <div class="kpi-title">Total Pengeluaran</div>
                    <div class="kpi-value sm">{{ $rp($totalPengeluaran) }}</div>
                </div>
            </td>
            <td>
                <div class="kpi-box">
                    <div class="kpi-title">Saldo Akhir</div>
                    <div class="kpi-value sm">{{ $rp($saldoAkhir) }}</div>
                </div>
            </td>
        </tr>
    </table>
</div>

{{-- LAPORAN HARIAN --}}
<div class="card">
    <div class="card-title">Rincian Laporan Harian</div>

    <table class="lh">
        <colgroup>
            <col style="width: 17%">
            <col style="width: 29%">
            <col style="width: 17%">
            <col style="width: 17%">
            <col style="width: 20%">
        </colgroup>

        <tr class="kolom">
            <td>Tanggal</td>
            <td>Keterangan</td>
            <td>Debet</td>
            <td>Kredit</td>
            <td>Total Saldo</td>
        </tr>
    </table>

    @forelse ($hari as $h)

        @php
            $jumlahBaris = 2; // Saldo Awal / Saldo Saat ini, Total Saldo

            if (count($h['pendapatan']) > 0) {
                $jumlahBaris += 1 + count($h['pendapatan']);
            }

            if (count($h['pengeluaran']) > 0) {
                $jumlahBaris += 1 + count($h['pengeluaran']);
            }
        @endphp

        <div class="blok">
            <table class="lh">
                <colgroup>
                    <col style="width: 17%">
                    <col style="width: 29%">
                    <col style="width: 17%">
                    <col style="width: 17%">
                    <col style="width: 20%">
                </colgroup>

                {{-- Saldo Awal (hari pertama) / Saldo Saat ini (hari berikutnya) --}}
                <tr>
                    <td class="tgl" rowspan="{{ $jumlahBaris }}">
                        {{ $h['tanggal']->copy()->locale('id')->translatedFormat('d F Y') }}
                    </td>
                    <td>{{ $loop->first ? 'Saldo Awal' : 'Saldo Saat ini' }}</td>
                    <td></td>
                    <td></td>
                    <td class="text-right">{{ $rp($h['saldo_awal']) }}</td>
                </tr>

                {{-- Pendapatan --}}
                @if (count($h['pendapatan']) > 0)
                    <tr>
                        <td class="label-seksi">Pendapatan :</td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>

                    @foreach ($h['pendapatan'] as $r)
                        <tr>
                            <td>{{ $r['label'] }}</td>
                            <td class="text-right">{{ $rp($r['debet']) }}</td>
                            <td></td>
                            <td class="text-right">{{ $rp($r['saldo']) }}</td>
                        </tr>
                    @endforeach
                @endif

                {{-- Pengeluaran --}}
                @if (count($h['pengeluaran']) > 0)
                    <tr>
                        <td class="label-seksi">Pengeluaran :</td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>

                    @foreach ($h['pengeluaran'] as $r)
                        <tr>
                            <td>{{ $r['label'] }}</td>
                            <td></td>
                            <td class="text-right">{{ $rp($r['kredit']) }}</td>
                            <td class="text-right">{{ $rp($r['saldo']) }}</td>
                        </tr>
                    @endforeach
                @endif

                {{-- Saldo akhir hari --}}
                <tr class="baris-total">
                    <td>Total Saldo</td>
                    <td></td>
                    <td></td>
                    <td class="text-right">{{ $rp($h['saldo_akhir']) }}</td>
                </tr>
            </table>
        </div>

    @empty

        <div class="blok">
            <table class="lh">
                <tr>
                    <td class="tgl" style="padding: 14px;">Tidak ada data laporan.</td>
                </tr>
            </table>
        </div>

    @endforelse
</div>

{{-- KESIMPULAN --}}
<div class="card">
    <div class="card-title">Kesimpulan Laporan</div>

    Berdasarkan data yang tersedia, saldo awal tercatat sebesar
    <b>{{ $rp($saldoAwal) }}</b> dengan total pendapatan
    <b>{{ $rp($totalPendapatan) }}</b> dan total pengeluaran
    <b>{{ $rp($totalPengeluaran) }}</b>.

    <br><br>

    Saldo akhir pada periode laporan sebesar <b>{{ $rp($saldoAkhir) }}</b>.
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