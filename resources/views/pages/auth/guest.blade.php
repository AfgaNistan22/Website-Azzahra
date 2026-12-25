
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Azzahra Salon & Spa Muslimah')</title>

    <meta name="description"
          content="Salon dan spa bagi muslimah yang mengutamakan kehalalan produk dan kenyamanan dalam pelayanan yang merupakan privacy bagi wanita muslimah. Always Syar'i in Beauty.">

    <link rel="icon"
          type="image/png"
          href="{{ asset('template/img/logoicon.png') }}">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"
          rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
          rel="stylesheet">

    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css"
          rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('template/css/guest.css') }}">

    <style>
        html, body {
            overflow-x: hidden;
            max-width: 100%;
            scroll-behavior: smooth;
        }

        /* Polyfill utilitas spasi Bootstrap 4 agar ikon tetap rapi di Bootstrap 5 */
        .mr-1 { margin-right: 0.25rem !important; }
        .mr-2 { margin-right: 0.5rem !important; }
        .mr-3 { margin-right: 1rem !important; }
        .ml-1 { margin-left: 0.25rem !important; }
        .ml-2 { margin-left: 0.5rem !important; }

        /* Animasi transisi halus pada elemen interaktif publik */
        .azzahra-whatsapp,
        .azzahra-top-btn,
        .footer-social {
            transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.28s ease, background-color 0.25s ease;
        }

        /* Elevasi estetika & animasi elegan khas Salon & Spa Muslimah */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #fdf6f8;
        }
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(180deg, #8b102e, #d4ad5a);
            border-radius: 999px;
        }

        @keyframes azzahraPulseWa {
            0%, 100% { box-shadow: 0 8px 24px rgba(37, 211, 102, 0.35); }
            50% { box-shadow: 0 10px 30px rgba(37, 211, 102, 0.58), 0 0 0 8px rgba(37, 211, 102, 0.12); }
        }

        .azzahra-whatsapp {
            animation: azzahraPulseWa 3.2s ease-in-out infinite;
        }

        .sr-card,
        .pr-card,
        .bkl-card,
        .wy-card {
            transition: transform 0.36s cubic-bezier(0.22, 1, 0.36, 1),
                        box-shadow 0.36s cubic-bezier(0.22, 1, 0.36, 1),
                        border-color 0.3s ease !important;
        }

        .sr-card:hover,
        .pr-card:hover,
        .wy-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 18px 38px rgba(80, 19, 34, 0.11) !important;
            border-color: rgba(212, 173, 90, 0.55) !important;
        }

        .bkl-btn,
        .hx-btn,
        .pm-btn {
            transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1),
                        box-shadow 0.28s ease,
                        background-color 0.25s ease !important;
        }

        .bkl-btn:hover,
        .hx-btn:hover,
        .pm-btn:hover {
            transform: translateY(-2px);
        }

        @media (prefers-reduced-motion: reduce) {
            html, body { scroll-behavior: auto; }
            .azzahra-whatsapp, .azzahra-top-btn, .footer-social,
            .sr-card, .pr-card, .bkl-card, .wy-card,
            .bkl-btn, .hx-btn, .pm-btn {
                animation: none !important;
                transition: none !important;
                transform: none !important;
            }
        }

        /* ================= MOBILE APP BOTTOM NAVIGATION & CONTENT ================= */
        @media (max-width: 767.98px) {
            body {
                padding-bottom: calc(74px + env(safe-area-inset-bottom, 0px));
                font-size: 14px;
            }
            .container,
            .bkl-wrap {
                padding-left: 14px !important;
                padding-right: 14px !important;
                max-width: 100% !important;
            }

            /* Hero & Sub-page Hero ala Aplikasi Mobile */
            .hx {
                padding: 20px 0 32px !important;
            }
            .hx-badge {
                font-size: 10.5px !important;
                padding: 5px 11px !important;
            }
            .hx-title {
                font-size: clamp(24px, 6.8vw, 30px) !important;
                line-height: 1.18 !important;
                margin: 10px 0 !important;
            }
            .hx-lead {
                font-size: 13px !important;
                line-height: 1.55 !important;
                margin-bottom: 16px !important;
            }
            .hx-cta {
                display: grid !important;
                grid-template-columns: 1fr 1fr;
                gap: 8px !important;
            }
            .hx-btn {
                padding: 10px 12px !important;
                font-size: 12.5px !important;
                justify-content: center !important;
                border-radius: 12px !important;
            }
            .hx-stats {
                gap: 8px !important;
                margin-top: 18px !important;
                padding-top: 14px !important;
            }
            .hx-stat strong {
                font-size: 18px !important;
            }
            .hx-stat small {
                font-size: 10.5px !important;
            }
            .hx-visual {
                margin-top: 16px !important;
            }
            .hx-photo {
                max-height: 220px !important;
                border-radius: 16px !important;
            }
            .hx-chip {
                display: none !important;
            }

            /* Sub-page Hero (Booking, Lacak, Pembayaran, Promo, Galeri, Testimoni, dll) */
            .bkl-hero {
                padding: 22px 0 26px !important;
            }
            .bkl-hero-art {
                display: none !important;
            }
            .bkl-hero-copy h1 {
                font-size: 24px !important;
                margin: 8px 0 !important;
            }
            .bkl-hero-copy p {
                font-size: 13px !important;
                line-height: 1.5 !important;
            }
            .bkl-content {
                padding-top: 18px !important;
                padding-bottom: 24px !important;
            }

            /* Section & Heading */
            .hz-section {
                padding: 28px 0 !important;
            }
            .hz-head {
                margin-bottom: 20px !important;
            }
            .hz-title {
                font-size: 22px !important;
                margin: 10px 0 8px !important;
            }
            .hz-desc {
                font-size: 13px !important;
                line-height: 1.55 !important;
            }

            /* Grid 2 Kolom Mobile App untuk Fitur Home, Layanan, & Promo */
            .wy .row {
                margin-left: -5px !important;
                margin-right: -5px !important;
            }
            .wy .row > [class*="col-"] {
                flex: 0 0 50% !important;
                max-width: 50% !important;
                padding-left: 5px !important;
                padding-right: 5px !important;
                margin-bottom: 10px !important;
            }
            .wy-card {
                padding: 14px 12px !important;
                border-radius: 14px !important;
            }
            .wy-icon {
                width: 38px !important;
                height: 38px !important;
                font-size: 15px !important;
                margin-bottom: 10px !important;
            }
            .wy-card h3 {
                font-size: 13px !important;
                margin-bottom: 4px !important;
            }
            .wy-card p {
                font-size: 11.5px !important;
                line-height: 1.45 !important;
            }
            .wy-num {
                font-size: 11px !important;
                top: 10px !important;
                right: 12px !important;
            }

            .sr-grid,
            .pr-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
                gap: 10px !important;
            }
            .sr-card,
            .pr-card {
                border-radius: 14px !important;
            }
            .sr-card-img,
            .pr-img {
                height: 115px !important;
            }
            .sr-card-body,
            .pr-body {
                padding: 10px !important;
            }
            .sr-card-body h3,
            .pr-body h3 {
                font-size: 13px !important;
                line-height: 1.3 !important;
                margin-bottom: 4px !important;
            }
            .sr-card-desc {
                font-size: 11px !important;
                line-height: 1.4 !important;
                display: -webkit-box;
                -webkit-line-clamp: 2;
                -webkit-box-orient: vertical;
                overflow: hidden;
                margin-bottom: 8px !important;
            }
            .sr-card-meta {
                flex-direction: column !important;
                align-items: flex-start !important;
                gap: 2px !important;
                margin-bottom: 8px !important;
            }
            .sr-card-time {
                font-size: 10.5px !important;
            }
            .sr-card-price {
                font-size: 13.5px !important;
            }
            .sr-card-btn {
                padding: 7px 10px !important;
                font-size: 11.5px !important;
                border-radius: 10px !important;
                width: 100%;
                justify-content: center;
            }

            /* Promo Card Home */
            .pm-image {
                height: 185px !important;
            }
            .pm-content {
                padding: 18px 16px !important;
            }
            .pm-content h2 {
                font-size: 21px !important;
            }

            /* Card & Form Booking / Pembayaran / Lacak */
            .card-elite,
            .bkl-card,
            .pay-card,
            .lk-card {
                border-radius: 14px !important;
                margin-bottom: 14px !important;
            }
            .card-elite .card-body,
            .bkl-card,
            .pay-card,
            .lk-card {
                padding: 14px !important;
            }
            .card-elite .card-header-elite {
                padding: 12px 14px !important;
            }
            .form-control,
            .form-select,
            .form-control-elite {
                min-height: 42px;
                font-size: 13.5px !important;
                border-radius: 10px !important;
            }

            /* Floating WhatsApp & Back-to-top */
            .azzahra-whatsapp {
                bottom: calc(76px + env(safe-area-inset-bottom, 0px)) !important;
                right: 12px !important;
                width: 44px !important;
                height: 44px !important;
                border-radius: 13px !important;
                font-size: 20px !important;
            }
            .azzahra-top-btn {
                bottom: calc(128px + env(safe-area-inset-bottom, 0px)) !important;
                right: 14px !important;
                width: 38px !important;
                height: 38px !important;
            }
        }

        .az-bottom-nav {
            position: fixed;
            left: 0;
            right: 0;
            bottom: 0;
            z-index: 1045;
            display: flex;
            align-items: center;
            justify-content: space-around;
            height: calc(64px + env(safe-area-inset-bottom, 0px));
            padding: 6px 8px calc(6px + env(safe-area-inset-bottom, 0px));
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border-top: 1px solid #f0dde3;
            box-shadow: 0 -6px 24px rgba(80, 19, 34, 0.08);
        }

        .az-bnav-item {
            flex: 1 1 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 3px;
            min-height: 46px;
            padding: 4px 2px;
            border: none;
            background: transparent;
            color: #7a6068;
            font-size: 10.5px;
            font-weight: 600;
            text-decoration: none;
            transition: color .2s ease, transform .2s ease;
        }

        .az-bnav-item i {
            font-size: 16px;
        }

        .az-bnav-item.is-active {
            color: #7c1013;
            font-weight: 700;
        }

        .az-bnav-center {
            position: relative;
            margin-top: -18px;
            color: #7c1013;
        }

        .az-bnav-fab {
            width: 44px;
            height: 44px;
            border-radius: 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #8b102e 0%, #64172D 100%);
            color: #ffffff;
            box-shadow: 0 8px 18px rgba(100, 23, 45, 0.35), 0 0 0 3px #ffffff;
            border: 1px solid rgba(212, 173, 90, 0.55);
            transition: transform .22s ease;
        }

        .az-bnav-center.is-active .az-bnav-fab,
        .az-bnav-center:active .az-bnav-fab {
            transform: scale(0.95);
        }

        /* Mengurangi ruang kosong berlebih di sisi kiri & kanan pada layar lebar */
        @media (min-width: 1200px) {
            .container {
                max-width: 92% !important;
            }
        }

        /* Memastikan konten tidak terpotong di layar mobile */
        @media (max-width: 767.98px) {
            .container {
                padding-left: 16px !important;
                padding-right: 16px !important;
                max-width: 100% !important;
            }
            img, table, .card, .bkl-empty, .bks-card {
                max-width: 100% !important;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    @include('pages.partials.top-header')

    @include('pages.partials.logo-search')
    @include('pages.partials.navbar')

    @yield('content')

    @include('pages.partials.footer')

    @include('pages.partials.mobile-bottom-nav')
    @include('pages.partials.translate-widget')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>

    <script>
        AOS.init({
            duration: 800,
            once: true
        });
    </script>

    <script src="{{ asset('template/js/script.js') }}"></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @include('components.pesan')

    @stack('scripts')
    <link rel="stylesheet" href="{{ asset('template/css/mobile-app.css') }}?v={{ file_exists(public_path('template/css/mobile-app.css')) ? filemtime(public_path('template/css/mobile-app.css')) : time() }}">
</body>

</html>
