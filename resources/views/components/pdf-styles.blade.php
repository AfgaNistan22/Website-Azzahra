<style>
    @page {
        margin: 138px 28px 56px 28px;
    }

    body {
        font-family: DejaVu Sans, Helvetica, Arial, sans-serif;
        font-size: 10.5px;
        color: #2c1e22;
        margin: 0;
        padding: 0;
        line-height: 1.45;
    }

    /* ================= WATERMARK ================= */
    .watermark {
        position: fixed;
        top: 26%;
        left: 22%;
        width: 56%;
        opacity: 0.045;
        z-index: -1;
    }

    /* ================= HEADER (KOP SURAT) ================= */
    .header {
        position: fixed;
        top: -118px;
        left: 0;
        right: 0;
        border-bottom: 2.5px solid #7c1013;
        padding-bottom: 8px;
    }

    .header-gold-line {
        position: fixed;
        top: -14px;
        left: 0;
        right: 0;
        height: 1.5px;
        background: #d9ac4f;
    }

    .header-table {
        width: 100%;
        border-collapse: collapse;
    }

    .header-table td {
        vertical-align: middle;
        border: none;
        padding: 0;
    }

    .salon-name {
        font-size: 15.5px;
        font-weight: bold;
        color: #7c1013;
        letter-spacing: 0.4px;
        margin: 0 0 2px;
    }

    .salon-tagline {
        font-size: 9.5px;
        font-weight: bold;
        color: #b58a32;
        letter-spacing: 0.8px;
        text-transform: uppercase;
        margin: 0 0 3px;
    }

    .salon-info {
        font-size: 9px;
        color: #6b555c;
        line-height: 1.35;
    }

    .doc-badge {
        display: inline-block;
        padding: 4px 10px;
        background: #fdf6ea;
        border: 1px solid #d9ac4f;
        border-radius: 4px;
        color: #7c1013;
        font-size: 9px;
        font-weight: bold;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    /* ================= FIXED PAGE FOOTER ================= */
    .pdf-page-footer {
        position: fixed;
        bottom: -36px;
        left: 0;
        right: 0;
        border-top: 1px solid #eadce0;
        padding-top: 6px;
        font-size: 8.5px;
        color: #8a757b;
    }

    .pdf-page-footer table {
        width: 100%;
        border-collapse: collapse;
    }

    .pdf-page-footer td {
        border: none;
        padding: 0;
    }

    /* ================= TITLE ================= */
    .title {
        text-align: center;
        margin: 4px 0 14px;
    }

    .title h3 {
        margin: 0;
        font-size: 14px;
        font-weight: bold;
        color: #7c1013;
        letter-spacing: 0.6px;
        text-transform: uppercase;
    }

    .title-line {
        width: 64px;
        height: 2.5px;
        background: #d9ac4f;
        margin: 5px auto 0;
    }

    /* ================= META ================= */
    .meta {
        background: #fdf8f9;
        border: 1px solid #f0dde3;
        border-left: 3.5px solid #7c1013;
        border-radius: 4px;
        padding: 8px 12px;
        margin-bottom: 14px;
        font-size: 10px;
        line-height: 1.6;
    }

    /* ================= CARD ================= */
    .card {
        border: 1px solid #ebd7dd;
        border-left: 4px solid #7c1013;
        border-radius: 4px;
        padding: 10px 12px;
        margin-top: 14px;
        margin-bottom: 16px;
        background: #ffffff;
    }

    .card-title {
        font-weight: bold;
        color: #7c1013;
        font-size: 11px;
        margin-bottom: 8px;
        text-transform: uppercase;
        letter-spacing: 0.4px;
    }

    /* ================= TABLE DATA ================= */
    table.data {
        width: 100%;
        border-collapse: collapse;
        margin-top: 8px;
        margin-bottom: 16px;
    }

    table.data th {
        background: #7c1013;
        color: #ffffff;
        padding: 7px 6px;
        font-size: 9.5px;
        text-align: left;
        border: 1px solid #7c1013;
        letter-spacing: 0.2px;
    }

    table.data td {
        border: 1px solid #eee0e4;
        padding: 6px;
        vertical-align: top;
        font-size: 9.5px;
    }

    table.data tr:nth-child(even) td {
        background: #fdf9fa;
    }

    table.kecil th,
    table.kecil td {
        font-size: 8.5px;
        padding: 5px 4px;
    }

    tr.total-row td {
        background: #fdf6ea !important;
        font-weight: bold;
        color: #7c1013;
        border-top: 1.5px solid #7c1013;
    }

    /* ================= SUMMARY / KPI ================= */
    .summary-grid {
        width: 100%;
        border-collapse: collapse;
    }

    .summary-grid td {
        width: 50%;
        padding: 5px;
        vertical-align: top;
    }

    .kpi-box {
        border: 1px solid #ebd7dd;
        border-left: 3.5px solid #d9ac4f;
        background: #fffcf7;
        padding: 8px 10px;
        border-radius: 3px;
    }

    .kpi-title {
        color: #8a6a2f;
        font-size: 9px;
        font-weight: bold;
        text-transform: uppercase;
        margin-bottom: 4px;
    }

    .kpi-value {
        font-size: 14px;
        font-weight: bold;
        color: #7c1013;
    }

    .kpi-value.sm {
        font-size: 12px;
    }

    /* ================= TEXT / STATUS ================= */
    .text-center { text-align: center; }
    .text-right { text-align: right; }
    .status-hijau { font-weight: bold; color: #198754; }
    .status-kuning { font-weight: bold; color: #b7791f; }
    .status-merah { font-weight: bold; color: #b91316; }
    .qty { font-size: 8.5px; color: #6b555c; }
    .treatment-item { margin-bottom: 3px; }

    /* ================= BUKU KAS (LAPORAN HARIAN) ================= */
    table.lh {
        width: 100%;
        border-collapse: collapse;
        table-layout: fixed;
    }

    .blok {
        page-break-inside: avoid;
        margin-top: -1px;
    }

    table.lh td {
        border: 1px solid #7c1013;
        padding: 4px 6px;
        vertical-align: middle;
        font-size: 9.5px;
    }

    table.lh tr.kolom td {
        background: #7c1013;
        color: #ffffff;
        font-weight: bold;
        text-align: center;
        font-size: 10px;
    }

    table.lh td.tgl {
        text-align: center;
        background: #fdf8f9;
    }

    table.lh td.label-seksi {
        font-weight: bold;
        color: #7c1013;
        background: #fdf6ea;
    }

    table.lh tr.baris-total td {
        background: #fdf6ea;
        font-weight: bold;
        color: #7c1013;
    }

    /* ================= SIGNATURE FOOTER ================= */
    .footer {
        margin-top: 28px;
        page-break-inside: avoid;
    }

    .ttd {
        float: right;
        width: 210px;
        text-align: center;
        font-size: 10px;
    }

    .signature-line {
        margin-top: 52px;
        border-top: 1px solid #2c1e22;
        padding-top: 4px;
        font-weight: bold;
        color: #7c1013;
    }
</style>
