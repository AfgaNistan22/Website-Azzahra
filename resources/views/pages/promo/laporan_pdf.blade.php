<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <title>Laporan Data Promo</title>

    @include('components.pdf-styles')

</head>


<body>


@php

    /*
    |--------------------------------------------------------------------------
    | LOGO
    |--------------------------------------------------------------------------
    */

    $logoPath = public_path('template/img/logoicon.png');

    $logo = file_exists($logoPath)
        ? base64_encode(file_get_contents($logoPath))
        : null;


    /*
    |--------------------------------------------------------------------------
    | DATA PROMO
    |--------------------------------------------------------------------------
    */

    $totalPromo = $promo->count();

    $jumlahAktif = $promo
        ->where('status', 'Aktif')
        ->count();

    $jumlahTidakAktif = $promo
        ->where('status', '!=', 'Aktif')
        ->count();


    /*
    |--------------------------------------------------------------------------
    | PERSENTASE
    |--------------------------------------------------------------------------
    */

    $persenAktif = $totalPromo > 0
        ? round(($jumlahAktif / $totalPromo) * 100, 2)
        : 0;

    $persenTidakAktif = $totalPromo > 0
        ? round(($jumlahTidakAktif / $totalPromo) * 100, 2)
        : 0;

@endphp



{{-- ========================================================= --}}
@include('components.pdf-kop', ['pdfJenis' => 'LAPORAN RESMI', 'pdfKode' => $no_laporan ?? null])



{{-- ========================================================= --}}
{{-- TITLE --}}
{{-- ========================================================= --}}

<div class="title">

    <h3>

        LAPORAN DATA PROMO

    </h3>
    <div class="title-line"></div>

</div>



{{-- ========================================================= --}}
{{-- META --}}
{{-- ========================================================= --}}

<div class="meta">

    No Laporan :

    <b>

        {{ $no_laporan }}

    </b>


    <br>


    Tanggal :

    {{ \Carbon\Carbon::parse($tanggalLaporan)->translatedFormat('d F Y') }}


    @if(isset($periode))

        <br>

        Periode :

        <b>

            {{ $periode }}

        </b>

    @endif

</div>



{{-- ========================================================= --}}
{{-- RINGKASAN PROMO --}}
{{-- ========================================================= --}}

<div class="card">

    <div class="card-title">

        Ringkasan Promo

    </div>


    <table class="summary-grid">

        <tr>


            {{-- TOTAL --}}

            <td>

                <div class="kpi-box">

                    <div class="kpi-title">

                        Total Promo

                    </div>


                    <div class="kpi-value">

                        {{ number_format($totalPromo) }}

                    </div>

                </div>

            </td>



            {{-- AKTIF --}}

            <td>

                <div class="kpi-box">

                    <div class="kpi-title">

                        Promo Aktif

                    </div>


                    <div class="kpi-value">

                        {{ number_format($jumlahAktif) }}

                    </div>

                </div>

            </td>



            {{-- TIDAK AKTIF --}}

            <td>

                <div class="kpi-box">

                    <div class="kpi-title">

                        Promo Tidak Aktif

                    </div>


                    <div class="kpi-value">

                        {{ number_format($jumlahTidakAktif) }}

                    </div>

                </div>

            </td>


        </tr>

    </table>

</div>



{{-- ========================================================= --}}
{{-- DISTRIBUSI STATUS PROMO --}}
{{-- ========================================================= --}}

<div class="card">

    <div class="card-title">

        Distribusi Status Promo

    </div>


    <table class="data">

        <thead>

            <tr>

                <th>

                    Status Promo

                </th>


                <th>

                    Jumlah

                </th>


                <th>

                    Persentase

                </th>

            </tr>

        </thead>


        <tbody>


            {{-- AKTIF --}}

            <tr>

                <td>

                    Promo Aktif

                </td>


                <td class="text-center">

                    {{ number_format($jumlahAktif) }}

                </td>


                <td class="text-center">

                    {{ $persenAktif }}%

                </td>

            </tr>



            {{-- TIDAK AKTIF --}}

            <tr>

                <td>

                    Promo Tidak Aktif

                </td>


                <td class="text-center">

                    {{ number_format($jumlahTidakAktif) }}

                </td>


                <td class="text-center">

                    {{ $persenTidakAktif }}%

                </td>

            </tr>


        </tbody>

    </table>

</div>



{{-- ========================================================= --}}
{{-- DATA PROMO --}}
{{-- ========================================================= --}}

<div class="card">

    <div class="card-title">

        Data Promo

    </div>


    <table class="data">

        <thead>

            <tr>


                <th width="5%">

                    No

                </th>


                <th width="20%">

                    Nama Promo

                </th>


                <th width="12%">

                    Jenis

                </th>


                <th width="13%">

                    Nilai

                </th>


                <th width="15%">

                    Tanggal Mulai

                </th>


                <th width="15%">

                    Tanggal Selesai

                </th>


                <th width="10%">

                    Status

                </th>


            </tr>

        </thead>


        <tbody>


            @forelse($promo as $i => $item)

                <tr>


                    {{-- NOMOR --}}

                    <td class="text-center">

                        {{ $i + 1 }}

                    </td>



                    {{-- NAMA PROMO --}}

                    <td>

                        {{ $item->nama }}

                        @if($item->khusus_member)
                            <span class="badge-member">Member</span>
                        @endif

                    </td>



                    {{-- JENIS --}}

                    <td class="text-center">

                        {{ $item->jenis }}

                    </td>



                    {{-- NILAI --}}

                    <td class="text-right">


                        @if($item->jenis === 'Persentase')

                            {{ number_format(
                                $item->nilai,
                                0,
                                ',',
                                '.'
                            ) }}%


                        @else

                            Rp {{ number_format(
                                $item->nilai,
                                0,
                                ',',
                                '.'
                            ) }}

                        @endif


                    </td>



                    {{-- TANGGAL MULAI --}}

                    <td class="text-center">

                        {{ $item->tanggal_mulai
                            ? \Carbon\Carbon::parse(
                                $item->tanggal_mulai
                            )->translatedFormat('d F Y')
                            : '-'
                        }}

                    </td>



                    {{-- TANGGAL SELESAI --}}

                    <td class="text-center">

                        {{ $item->tanggal_selesai
                            ? \Carbon\Carbon::parse(
                                $item->tanggal_selesai
                            )->translatedFormat('d F Y')
                            : '-'
                        }}

                    </td>



                    {{-- STATUS --}}

                    <td class="text-center">


                        @if($item->status === 'Aktif')

                            <span class="status-aktif">

                                Aktif

                            </span>


                        @else

                            <span class="status-nonaktif">

                                Tidak Aktif

                            </span>

                        @endif


                    </td>


                </tr>


            @empty


                <tr>

                    <td
                        colspan="7"
                        class="text-center"
                    >

                        Tidak ada data promo.

                    </td>

                </tr>


            @endforelse


        </tbody>

    </table>

</div>



{{-- ========================================================= --}}
{{-- KESIMPULAN --}}
{{-- ========================================================= --}}

<div class="card">

    <div class="card-title">

        Kesimpulan Laporan

    </div>


    Berdasarkan data yang tersedia, Azzahra Salon dan Spa Muslimah
    memiliki


    <b>

        {{ number_format($totalPromo) }}

    </b>


    promo yang tercatat dalam sistem.


    <br><br>


    Promo yang berstatus <b>Aktif</b> sebanyak


    <b>

        {{ number_format($jumlahAktif) }}

    </b>


    promo atau sebesar


    <b>

        {{ $persenAktif }}%

    </b>


    dari total promo.


    <br><br>


    Sedangkan promo yang berstatus <b>Tidak Aktif</b> sebanyak


    <b>

        {{ number_format($jumlahTidakAktif) }}

    </b>


    promo atau sebesar


    <b>

        {{ $persenTidakAktif }}%

    </b>


    dari total promo.


    <br><br>


    Data promo tersebut dapat digunakan sebagai salah satu
    dasar dalam pengelolaan program promosi, pemberian potongan
    harga, serta mendukung strategi pemasaran dan peningkatan
    pelayanan kepada pelanggan Azzahra Salon dan Spa Muslimah.


    @if(isset($periode))

        <br><br>


        Laporan ini dibuat untuk periode


        <b>

            {{ $periode }}

        </b>


        berdasarkan data promo yang tercatat dalam sistem.

    @endif

</div>



{{-- ========================================================= --}}
{{-- TANDA TANGAN --}}
{{-- ========================================================= --}}

<div class="footer">

    <div class="ttd">


        Yogyakarta,


        {{ \Carbon\Carbon::parse($tanggalLaporan)->translatedFormat('d F Y') }}


        <div class="signature-line"></div>


        <strong>

            Pengelola Azzahra Salon

        </strong>


    </div>

</div>



{{-- ========================================================= --}}
{{-- NOMOR HALAMAN --}}
{{-- ========================================================= --}}

<script type="text/php">

    if (isset($pdf)) {

        $pdf->page_text(
            520,
            820,
            "Halaman {PAGE_NUM} / {PAGE_COUNT}",
            null,
            10
        );

    }

</script>


</body>

</html>