```html
<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <title>Laporan Data Perawatan</title>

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
    | DATA PERAWATAN
    |--------------------------------------------------------------------------
    */

    $totalPerawatan = $perawatan->count();


    /*
    |--------------------------------------------------------------------------
    | RATA-RATA DURASI
    |--------------------------------------------------------------------------
    */

    $rataDurasi = $totalPerawatan > 0
        ? $perawatan->avg('durasi')
        : 0;


    /*
    |--------------------------------------------------------------------------
    | RATA-RATA HARGA
    |--------------------------------------------------------------------------
    */

    $rataHarga = $totalPerawatan > 0
        ? $perawatan->avg('harga')
        : 0;

@endphp



{{-- ========================================================= --}}
@include('components.pdf-kop', ['pdfJenis' => 'LAPORAN RESMI', 'pdfKode' => $no_laporan ?? null])



{{-- ========================================================= --}}
{{-- TITLE --}}
{{-- ========================================================= --}}

<div class="title">

    <h3>

        LAPORAN DATA PERAWATAN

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

    {{ \Carbon\Carbon::parse($tanggal)->translatedFormat('d F Y') }}

</div>



{{-- ========================================================= --}}
{{-- RINGKASAN PERAWATAN --}}
{{-- ========================================================= --}}

<div class="card">

    <div class="card-title">

        Ringkasan Perawatan

    </div>


    <table class="summary-grid">

        <tr>


            {{-- TOTAL PERAWATAN --}}

            <td>

                <div class="kpi-box">

                    <div class="kpi-title">

                        Total Perawatan

                    </div>


                    <div class="kpi-value">

                        {{ number_format($totalPerawatan) }}

                    </div>

                </div>

            </td>



            {{-- RATA-RATA DURASI --}}

            <td>

                <div class="kpi-box">

                    <div class="kpi-title">

                        Rata-rata Durasi

                    </div>


                    <div class="kpi-value">

                        {{ number_format($rataDurasi, 0, ',', '.') }}

                        menit

                    </div>

                </div>

            </td>



            {{-- RATA-RATA HARGA --}}

            <td>

                <div class="kpi-box">

                    <div class="kpi-title">

                        Rata-rata Harga

                    </div>


                    <div class="kpi-value">

                        Rp {{ number_format($rataHarga, 0, ',', '.') }}

                    </div>

                </div>

            </td>


        </tr>

    </table>

</div>



{{-- ========================================================= --}}
{{-- INFORMASI PERAWATAN --}}
{{-- ========================================================= --}}

<div class="card">

    <div class="card-title">

        Informasi Perawatan

    </div>


    <table class="data">

        <thead>

            <tr>

                <th>

                    Keterangan

                </th>


                <th>

                    Nilai

                </th>


                <th>

                    Satuan

                </th>

            </tr>

        </thead>


        <tbody>


            <tr>

                <td>

                    Total Perawatan

                </td>


                <td class="text-center">

                    {{ number_format($totalPerawatan) }}

                </td>


                <td class="text-center">

                    Layanan

                </td>

            </tr>



            <tr>

                <td>

                    Rata-rata Durasi Perawatan

                </td>


                <td class="text-center">

                    {{ number_format($rataDurasi, 0, ',', '.') }}

                </td>


                <td class="text-center">

                    Menit

                </td>

            </tr>



            <tr>

                <td>

                    Rata-rata Harga Perawatan

                </td>


                <td class="text-center">

                    Rp {{ number_format($rataHarga, 0, ',', '.') }}

                </td>


                <td class="text-center">

                    Rupiah

                </td>

            </tr>


        </tbody>

    </table>

</div>



{{-- ========================================================= --}}
{{-- DATA PERAWATAN --}}
{{-- ========================================================= --}}

<div class="card">

    <div class="card-title">

        Data Perawatan

    </div>


    <table class="data">

        <thead>

            <tr>


                <th width="6%">

                    No

                </th>


                <th width="25%">

                    Nama Perawatan

                </th>


                <th width="12%">

                    Durasi

                </th>


                <th width="18%">

                    Harga

                </th>


                <th width="39%">

                    Deskripsi

                </th>


            </tr>

        </thead>


        <tbody>


            @forelse($perawatan as $i => $item)

                <tr>


                    {{-- NOMOR --}}

                    <td class="text-center">

                        {{ $i + 1 }}

                    </td>



                    {{-- NAMA --}}

                    <td>

                        {{ $item->nama }}

                    </td>



                    {{-- DURASI --}}

                    <td class="text-center">

                        {{ $item->durasi }}

                        menit

                    </td>



                    {{-- HARGA --}}

                    <td class="text-right">

                        Rp

                        {{ number_format(
                            $item->harga,
                            0,
                            ',',
                            '.'
                        ) }}

                    </td>



                    {{-- DESKRIPSI --}}

                    <td>

                        {{ $item->deskripsi ?: '-' }}

                    </td>


                </tr>


            @empty


                <tr>

                    <td
                        colspan="5"
                        class="text-center"
                    >

                        Tidak ada data perawatan.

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

        {{ number_format($totalPerawatan) }}

    </b>


    jenis layanan perawatan yang tercatat dalam sistem.


    <br><br>


    Rata-rata durasi layanan perawatan adalah


    <b>

        {{ number_format($rataDurasi, 0, ',', '.') }}

        menit

    </b>


    dengan rata-rata harga sebesar


    <b>

        Rp {{ number_format($rataHarga, 0, ',', '.') }}

    </b>


    per layanan.


    <br><br>


    Data perawatan tersebut dapat digunakan sebagai salah satu
    dasar dalam pengelolaan layanan salon, penentuan harga,
    pengaturan durasi pelayanan, serta mendukung proses
    reservasi pada sistem Azzahra Salon dan Spa Muslimah.

</div>



{{-- ========================================================= --}}
{{-- TANDA TANGAN --}}
{{-- ========================================================= --}}

<div class="footer">

    <div class="ttd">


        Yogyakarta,


        {{ \Carbon\Carbon::parse($tanggal)->translatedFormat('d F Y') }}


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