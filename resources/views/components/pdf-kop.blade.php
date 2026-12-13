@php
    $pdfLogoPath = public_path('template/img/logoicon.png');
    $pdfLogo = file_exists($pdfLogoPath)
        ? base64_encode(file_get_contents($pdfLogoPath))
        : null;
    $pdfJenis = $pdfJenis ?? 'DOKUMEN RESMI';
    $pdfKode  = $pdfKode ?? null;
@endphp

@if($pdfLogo)
    <img src="data:image/png;base64,{{ $pdfLogo }}" class="watermark" alt="Watermark Azzahra">
@endif

<div class="header">
    <table class="header-table">
        <tr>
            <td style="width: 62px;">
                @if($pdfLogo)
                    <img src="data:image/png;base64,{{ $pdfLogo }}" width="54" alt="Logo Azzahra">
                @endif
            </td>
            <td style="padding-left: 8px;">
                <div class="salon-name">AZZAHRA SALON &amp; SPA MUSLIMAH</div>
                <div class="salon-tagline">Always Syar'i in Beauty</div>
                <div class="salon-info">
                    Jl. Nyai Ahmad Dahlan No.63, Ngupasan, Kec. Gondomanan, Kota Yogyakarta, DI Yogyakarta 55122<br>
                    WA Admin: 0812-4677-1771 &middot; Email: azzahrasalonspa@gmail.com
                    @if(!empty($alamat_salon))
                        <br>{{ $alamat_salon }}
                    @endif
                    @if(!empty($telepon_salon))
                        &middot; Telp: {{ $telepon_salon }}
                    @endif
                </div>
            </td>
            <td style="width: 155px; text-align: right;">
                <span class="doc-badge">{{ $pdfJenis }}</span>
                @if($pdfKode)
                    <div style="font-size: 9px; font-weight: bold; color: #7c1013; margin-top: 4px;">
                        {{ $pdfKode }}
                    </div>
                @endif
                <div style="font-size: 8.5px; color: #7a6a62; margin-top: 2px;">
                    Dicetak: {{ now()->translatedFormat('d M Y, H:i') }} WIB
                </div>
            </td>
        </tr>
    </table>
</div>

<div class="pdf-page-footer">
    <table>
        <tr>
            <td>Azzahra Salon &amp; Spa Muslimah &mdash; Dokumen dicetak otomatis oleh sistem</td>
            <td style="text-align: right;">WA Admin: 0812-4677-1771</td>
        </tr>
    </table>
</div>
