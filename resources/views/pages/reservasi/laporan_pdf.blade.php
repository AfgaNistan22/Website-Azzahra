<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <title>Laporan Data Reservasi</title>

    @include('components.pdf-styles')

</head>

<body>

    {{-- =====================================================
         WATERMARK
    ====================================================== --}}

    @php
        $logoPath = public_path('template/img/logoicon.png');

        if (file_exists($logoPath)) {
            $logoData = base64_encode(file_get_contents($logoPath));
            $logoSrc = 'data:image/png;base64,' . $logoData;
        } else {
            $logoSrc = '';
        }
    @endphp

    @if($logoSrc)
        <img src="{{ $logoSrc }}" class="watermark">
    @endif


    {{-- =====================================================
         HEADER
    ====================================================== --}}

    <div class="header">

        <table class="header-table">

            <tr>

                {{-- LOGO KIRI --}}
                <td width="70">

                    @if($logoSrc)

                        <img
                            src="{{ $logoSrc }}"
                            class="logo"
                        >

                    @endif

                </td>


                {{-- INFORMASI SALON --}}
                <td>

                    <div class="salon-name">
                        AZZAHRA SALON DAN SPA MUSLIMAH
                    </div>

                    <div class="salon-info">
                        Sistem Reservasi Berbasis Website
                    </div>

                    @if(!empty($alamat_salon))

                        <div class="salon-info">
                            {{ $alamat_salon }}
                        </div>

                    @endif

                    @if(!empty($telepon_salon))

                        <div class="salon-info">
                            Telp. {{ $telepon_salon }}
                        </div>

                    @endif

                </td>


                {{-- INFO KANAN --}}
                <td width="100" class="header-right">

                    LAPORAN RESERVASI

                </td>

            </tr>

        </table>

    </div>


    {{-- =====================================================
         JUDUL
    ====================================================== --}}

    <div class="title">

        <h3>
            LAPORAN DATA RESERVASI
        </h3>

        <p>
            Rekapitulasi data reservasi pelanggan
        </p>

    </div>


    {{-- =====================================================
         INFORMASI LAPORAN
    ====================================================== --}}

    <div class="card">

        <div class="card-title">
            INFORMASI LAPORAN
        </div>

        <table class="info-table">

            <tr>

                <td class="info-label">
                    Nomor Laporan
                </td>

                <td>
                    : {{ $no_laporan }}
                </td>

            </tr>

            <tr>

                <td class="info-label">
                    Tanggal Laporan
                </td>

                <td>
                    : {{ $tanggalLaporan }}
                </td>

            </tr>

            <tr>

                <td class="info-label">
                    Periode
                </td>

                <td>
                    : {{ $periode }}
                </td>

            </tr>

        </table>

    </div>


    {{-- =====================================================
         KPI / RINGKASAN
    ====================================================== --}}

    <table class="summary-grid">

        <tr>

            {{-- TOTAL --}}
            <td>

                <div class="kpi-box">

                    <div class="kpi-title">
                        TOTAL RESERVASI
                    </div>

                    <div class="kpi-value">
                        {{ $total }}
                    </div>

                </div>

            </td>


            {{-- MENUNGGU --}}
            <td>

                <div class="kpi-box">

                    <div class="kpi-title">
                        MENUNGGU
                    </div>

                    <div class="kpi-value">
                        {{ $menunggu }}
                    </div>

                </div>

            </td>


            {{-- DIKONFIRMASI --}}
            <td>

                <div class="kpi-box">

                    <div class="kpi-title">
                        DIKONFIRMASI
                    </div>

                    <div class="kpi-value">
                        {{ $dikonfirmasi }}
                    </div>

                </div>

            </td>


            {{-- SELESAI --}}
            <td>

                <div class="kpi-box">

                    <div class="kpi-title">
                        SELESAI
                    </div>

                    <div class="kpi-value">
                        {{ $selesai }}
                    </div>

                </div>

            </td>


            {{-- DIBATALKAN --}}
            <td>

                <div class="kpi-box">

                    <div class="kpi-title">
                        DIBATALKAN
                    </div>

                    <div class="kpi-value">
                        {{ $dibatalkan }}
                    </div>

                </div>

            </td>

        </tr>

    </table>


    {{-- =====================================================
         DISTRIBUSI STATUS
    ====================================================== --}}

    <div class="card">

        <div class="card-title">
            DISTRIBUSI STATUS RESERVASI
        </div>

        <table class="status-table">

            <thead>

                <tr>

                    <th width="35%">
                        Status
                    </th>

                    <th width="25%">
                        Jumlah
                    </th>

                    <th width="40%">
                        Persentase
                    </th>

                </tr>

            </thead>

            <tbody>

                <tr>

                    <td>
                        Menunggu
                    </td>

                    <td class="text-center">
                        {{ $menunggu }}
                    </td>

                    <td class="text-center">

                        {{ $total > 0
                            ? number_format(($menunggu / $total) * 100, 1)
                            : 0
                        }}%

                    </td>

                </tr>


                <tr>

                    <td>
                        Dikonfirmasi
                    </td>

                    <td class="text-center">
                        {{ $dikonfirmasi }}
                    </td>

                    <td class="text-center">

                        {{ $total > 0
                            ? number_format(($dikonfirmasi / $total) * 100, 1)
                            : 0
                        }}%

                    </td>

                </tr>


                <tr>

                    <td>
                        Selesai
                    </td>

                    <td class="text-center">
                        {{ $selesai }}
                    </td>

                    <td class="text-center">

                        {{ $total > 0
                            ? number_format(($selesai / $total) * 100, 1)
                            : 0
                        }}%

                    </td>

                </tr>


                <tr>

                    <td>
                        Dibatalkan
                    </td>

                    <td class="text-center">
                        {{ $dibatalkan }}
                    </td>

                    <td class="text-center">

                        {{ $total > 0
                            ? number_format(($dibatalkan / $total) * 100, 1)
                            : 0
                        }}%

                    </td>

                </tr>

            </tbody>

        </table>

    </div>


    {{-- =====================================================
         DATA RESERVASI
    ====================================================== --}}

    <div class="card">

        <div class="card-title">
            DATA RESERVASI
        </div>

        <table class="data">

            <thead>

                <tr>

                    <th width="4%">
                        No
                    </th>

                    <th width="13%">
                        Pelanggan
                    </th>

                    <th width="13%">
                        Perawatan
                    </th>

                    <th width="12%">
                        Pegawai
                    </th>

                    <th width="10%">
                        Tanggal
                    </th>

                    <th width="12%">
                        Waktu
                    </th>

                    <th width="10%">
                        Status
                    </th>

                    <th width="16%">
                        Catatan
                    </th>

                </tr>

            </thead>


            <tbody>

                @forelse($reservasi as $item)

                    <tr>

                        {{-- NO --}}
                        <td class="text-center">
                            {{ $loop->iteration }}
                        </td>


                        {{-- PELANGGAN --}}
                        <td>
                            {{ $item->pelanggan->nama ?? '-' }}
                        </td>


                        {{-- PERAWATAN (REVISI: tampil semua perawatan) --}}
                        <td>

                            @php

                                $daftarPerawatan = $item->perawatans;

                                if (
                                    (!$daftarPerawatan || $daftarPerawatan->count() === 0)
                                    && $item->perawatan
                                ) {

                                    $daftarPerawatan = collect([$item->perawatan]);

                                }

                            @endphp

                            @if($daftarPerawatan && $daftarPerawatan->count() > 0)

                                @foreach($daftarPerawatan as $perawatan)

                                    {{ $perawatan->nama }}

                                    @if(isset($perawatan->pivot) && ($perawatan->pivot->jumlah ?? 1) > 1)
                                        (x{{ $perawatan->pivot->jumlah }})
                                    @endif

                                    @if(!$loop->last)
                                        <br>
                                    @endif

                                @endforeach

                            @else

                                -

                            @endif

                        </td>


                        {{-- PEGAWAI --}}
                        <td>
                            {{ $item->pegawai->nama ?? '-' }}
                        </td>


                        {{-- TANGGAL (REVISI: aman walau tanggal belum di-cast) --}}
                        <td class="text-center">

                            @if($item->tanggal)

                                {{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}

                            @else

                                -

                            @endif

                        </td>


                        {{-- WAKTU --}}
                        <td class="text-center">

                            @if($item->jam_mulai && $item->jam_selesai)

                                {{ \Carbon\Carbon::parse($item->jam_mulai)->format('H:i') }}

                                -

                                {{ \Carbon\Carbon::parse($item->jam_selesai)->format('H:i') }}

                            @else

                                -

                            @endif

                        </td>


                        {{-- STATUS --}}
                        <td class="text-center">

                            @if(strtolower($item->status) == 'menunggu')

                                <span class="badge badge-menunggu">
                                    Menunggu
                                </span>

                            @elseif(strtolower($item->status) == 'dikonfirmasi')

                                <span class="badge badge-dikonfirmasi">
                                    Dikonfirmasi
                                </span>

                            @elseif(strtolower($item->status) == 'selesai')

                                <span class="badge badge-selesai">
                                    Selesai
                                </span>

                            @elseif(strtolower($item->status) == 'dibatalkan')

                                <span class="badge badge-dibatalkan">
                                    Dibatalkan
                                </span>

                            @else

                                {{ $item->status ?? '-' }}

                            @endif

                        </td>


                        {{-- CATATAN --}}
                        <td>
                            {{ $item->catatan ?? '-' }}
                        </td>

                    </tr>

                @empty

                    <tr>

                        <td
                            colspan="8"
                            class="text-center"
                        >

                            Tidak ada data reservasi.

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>


    {{-- =====================================================
         KESIMPULAN
    ====================================================== --}}

    <div class="conclusion">

        <div class="conclusion-title">
            KESIMPULAN
        </div>

        <div class="conclusion-text">

            Berdasarkan laporan reservasi pada periode
            <strong>{{ $periode }}</strong>,
            terdapat sebanyak
            <strong>{{ $total }}</strong>
            reservasi.

            Dari keseluruhan reservasi tersebut,
            sebanyak
            <strong>{{ $menunggu }}</strong>
            reservasi masih menunggu,
            <strong>{{ $dikonfirmasi }}</strong>
            reservasi telah dikonfirmasi,
            <strong>{{ $selesai }}</strong>
            reservasi telah selesai,
            dan
            <strong>{{ $dibatalkan }}</strong>
            reservasi dibatalkan.

            Data ini dapat digunakan sebagai bahan evaluasi
            dan pemantauan pelayanan reservasi
            pada AZZAHRA SALON DAN SPA MUSLIMAH.

        </div>

    </div>


    {{-- =====================================================
         TANDA TANGAN
    ====================================================== --}}

    <div class="footer">

        <div class="ttd">

            Yogyakarta,
            {{ $tanggalLaporan }}

            <br>

            Mengetahui,

            <div class="signature-line">

                <strong>
                    Pimpinan
                </strong>

            </div>

        </div>

        <div class="clear"></div>

    </div>


    {{-- =====================================================
         NOMOR HALAMAN
         REVISI: koordinat disesuaikan untuk kertas A4 landscape
         (lebar 842 x tinggi 595). Sebelumnya 520, 820 sehingga
         berada di luar halaman.
    ====================================================== --}}

    <script type="text/php">

        if (isset($pdf)) {

            $pdf->page_text(
                700,
                565,
                "Halaman {PAGE_NUM} / {PAGE_COUNT}",
                null,
                10
            );

        }

    </script>


</body>

</html>