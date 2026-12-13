<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Master</title>
    @include('components.pdf-styles')
    <style>
        .bagian { margin-bottom: 18px; }
        .bagian h3 { margin: 0 0 6px; padding: 6px 10px; background: #fdf6ea; border-left: 3.5px solid #7c1013; color: #7c1013; font-size: 11.5px; }
        .r { text-align: right; white-space: nowrap; }
        .note { margin-top: 6px; color: #a9781f; font-size: 9px; }
        .pagebreak { page-break-after: always; }
    </style>
</head>
<body>

    @include('components.pdf-kop', [
        'pdfJenis' => 'LAPORAN MASTER',
    ])

    <div class="title">
        <h3>LAPORAN MASTER DATA</h3>
        <div class="title-line"></div>
    </div>

    @forelse ($bagian as $b)

        @php
            $l = $b['laporan'];
            $periode = ($l->tanggal_mulai || $l->tanggal_selesai)
                ? ($l->tanggal_mulai?->format('d/m/Y') ?? '...') . ' - ' . ($l->tanggal_selesai?->format('d/m/Y') ?? 'sekarang')
                : 'Semua data';
        @endphp

        <div class="bagian {{ !$loop->last ? 'pagebreak' : '' }}">

            <h3>{{ $b['kat']['label'] ?? \Illuminate\Support\Str::headline($l->kategori) }} &middot; {{ $l->kode_laporan }}</h3>

            <div class="meta">
                Periode: {{ $periode }} &middot; Status: {{ $l->status }}
                @if ($b['kat'])
                    &middot; {{ number_format($b['totalData'], 0, ',', '.') }} data
                @endif
                @if ($l->catatan)
                    <br>Catatan: {{ $l->catatan }}
                @endif
            </div>

            @if (!$b['kat'])

                <div class="note">Kategori tidak lagi tersedia, data tidak dapat ditampilkan.</div>

            @else

                <table class="data kecil">
                    <thead>
                        <tr>
                            <th style="width:28px;">No</th>
                            @foreach ($b['kolom'] as $label)
                                <th>{{ $label }}</th>
                            @endforeach
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($b['baris'] as $row)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                @foreach ($row as $sel)
                                    <td class="{{ ($sel['k'] ?? '') === 'money' ? 'r' : '' }}">{{ $sel['t'] }}</td>
                                @endforeach
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ count($b['kolom']) + 1 }}" style="text-align:center;color:#a09a94;">Tidak ada data.</td>
                            </tr>
                        @endforelse

                        @if (!empty($b['totalKolom']))
                            <tr class="total-row">
                                <td>Total</td>
                                @foreach (array_keys($b['kolom']) as $key)
                                    <td class="r">{{ $b['totalKolom'][$key] ?? '' }}</td>
                                @endforeach
                            </tr>
                        @endif
                    </tbody>
                </table>

                @if ($b['terpotong'])
                    <div class="note">
                        PDF hanya memuat {{ number_format($maksBaris, 0, ',', '.') }} baris pertama dari
                        {{ number_format($b['totalData'], 0, ',', '.') }} data. Baris total tetap dihitung dari seluruh data.
                    </div>
                @endif

            @endif

        </div>

    @empty
        <p>Tidak ada laporan master.</p>
    @endforelse

    @if ($laporanTerpotong)
        <div class="note">
            Hanya {{ $maksLaporan }} laporan pertama yang dimuat dari {{ $jumlahTerfilter }} laporan terfilter.
            Persempit dengan filter untuk melihat sisanya.
        </div>
    @endif

</body>
</html>