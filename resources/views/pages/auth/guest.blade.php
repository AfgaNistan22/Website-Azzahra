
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
</body>

</html>
