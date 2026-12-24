{{-- Navbar Azzahra Salon & Spa Muslimah --}}
@php
    use Illuminate\Support\Facades\Route;

    // Cadangan URL bila nama route belum ada
    $urlPerawatan     = Route::has('perawatan-layanan.index') ? route('perawatan-layanan.index') : url('/perawatan-layanan');
    $urlPromo         = Route::has('promo.publik')            ? route('promo.publik')            : url('/promo-terbaru');
    $urlTestimoni     = Route::has('testimoni.index')         ? route('testimoni.index')         : url('/testimoni');
    $urlSejarah       = Route::has('sejarah')        ? route('sejarah')        : url('/sejarah');
    $urlKontak        = Route::has('kontak')         ? route('kontak')         : url('/kontak-kami');
    $urlLokasi        = Route::has('lokasi.index')   ? route('lokasi.index')   : url('/lokasi');
    $urlGaleri        = Route::has('galeri.index')   ? route('galeri.index')   : url('/galeri');

    $urlBuatBooking   = Route::has('booking.create') ? route('booking.create') : url('/booking/buat');
    $urlLacakBooking  = Route::has('booking.lacak')  ? route('booking.lacak')  : url('/booking/lacak');
    $urlBookingSaya   = Route::has('booking.saya')   ? route('booking.saya')   : url('/booking-saya');
    $urlDaftarBooking = Route::has('booking.daftar') ? route('booking.daftar') : url('/daftar-booking');

    // Penanda menu aktif
    $layananAktif   = request()->routeIs('perawatan-layanan.*', 'layanan.*', 'promo.publik', 'testimoni.*');
    $tentangAktif   = request()->routeIs('sejarah', 'kontak', 'kontak.*', 'lokasi.*', 'galeri.*');
    $bookingAktif   = request()->routeIs('booking.*');
@endphp

{{--
    CSS dropdown sengaja ditaruh langsung di sini (bukan lewat @push) supaya pasti terpakai,
    apa pun posisi @stack('styles') di layout. Dipasang sebelum <nav> agar tidak berkedip.
--}}
<style>
    /* ===== Dropdown (dipakai Layanan, Tentang kami, Booking) ===== */
    .navigation ul li.nav-dropdown { position: relative; list-style: none; }

    /* Tombol pemicu: tampil seperti menu lain, ditambah panah (tanpa garis bawah) */
    .navigation ul li.nav-dropdown > a.nav-dropdown-toggle {
        position: relative;
        display: inline-flex !important;
        align-items: center;
        gap: 8px;
        cursor: pointer;
        border-bottom: 0 !important;
        text-decoration: none !important;
        box-shadow: none !important;
    }

    .navigation .nav-dropdown-caret { font-size: 10px; opacity: .85; transition: transform .3s ease; }
    .navigation .nav-dropdown.is-open .nav-dropdown-caret { transform: rotate(180deg); }

    /* Panel */
    .navigation .nav-dropdown-menu {
        position: absolute;
        top: calc(100% + 14px);
        left: -14px;
        z-index: 1000;
        display: block;
        width: 300px;
        padding: 8px;
        border: 1px solid #EADFE1;
        border-radius: 12px;
        background: #FFFFFF;
        box-shadow: 0 18px 40px -12px rgba(42, 7, 17, .35), 0 2px 6px rgba(42, 7, 17, .08);
        opacity: 0;
        visibility: hidden;
        transform: translateY(8px);
        transition: opacity .22s ease, transform .22s ease, visibility .22s;
        text-align: left;
    }
    /* jembatan hover agar panel tidak menutup saat kursor melintas */
    .navigation .nav-dropdown-menu::before { content: ""; position: absolute; left: 0; right: 0; top: -16px; height: 16px; }
    /* segitiga kecil penunjuk */
    .navigation .nav-dropdown-menu::after {
        content: ""; position: absolute; top: -6px; left: 30px; width: 12px; height: 12px;
        background: #fff; border-top: 1px solid #EADFE1; border-left: 1px solid #EADFE1;
        transform: rotate(45deg);
    }

    .navigation .nav-dropdown.is-open .nav-dropdown-menu,
    .navigation .nav-dropdown:focus-within .nav-dropdown-menu { opacity: 1; visibility: visible; transform: none; }
    @media (hover: hover) and (pointer: fine) {
        .navigation .nav-dropdown:hover .nav-dropdown-menu { opacity: 1; visibility: visible; transform: none; }
        .navigation .nav-dropdown:hover .nav-dropdown-caret { transform: rotate(180deg); }
    }

    /* Item. !important diperlukan karena aturan global .navigation ul li a memaksa teks putih */
    .navigation .nav-dropdown-menu a.nav-dropdown-item {
        position: relative;
        display: flex !important;
        align-items: center;
        gap: 14px;
        margin: 0;
        padding: 11px 12px !important;
        border-radius: 8px;
        background: transparent !important;
        color: #2A0711 !important;
        text-decoration: none !important;
        transition: background .2s ease;
    }
    .navigation .nav-dropdown-menu a.nav-dropdown-item:hover,
    .navigation .nav-dropdown-menu a.nav-dropdown-item:focus-visible { background: #FAF4F4 !important; color: #2A0711 !important; outline: none; }
    .navigation .nav-dropdown-menu a.nav-dropdown-item.active { background: #F6EBEC !important; color: #2A0711 !important; }
    .navigation .nav-dropdown-menu a.nav-dropdown-item.active::before {
        content: ""; position: absolute; left: 0; top: 10px; bottom: 10px; width: 3px; border-radius: 3px; background: #64172D;
    }

    .navigation .nav-dropdown-icon {
        display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0;
        width: 38px; height: 38px; border-radius: 9px;
        background: #F6EBEC; color: #64172D !important; font-size: 15px;
        transition: background .2s ease, color .2s ease;
    }
    .navigation .nav-dropdown-icon i { color: inherit !important; }
    .navigation a.nav-dropdown-item:hover .nav-dropdown-icon,
    .navigation a.nav-dropdown-item.active .nav-dropdown-icon { background: #64172D; color: #FFFFFF !important; }

    .navigation .nav-dropdown-text { display: flex; flex-direction: column; min-width: 0; line-height: 1.35; }
    .navigation .nav-dropdown-text strong { font-size: 14px; font-weight: 600; color: #2A0711 !important; }
    .navigation .nav-dropdown-text small { margin-top: 1px; font-size: 12px; font-weight: 400; color: #7A6A6F !important; }

    .navigation .nav-dropdown-sep { height: 1px; margin: 6px 12px; background: #EFE5E6; }

    /* ===== Layar kecil: panel mengembang di dalam alur menu ===== */
    @media (max-width: 768px) {
        .navigation ul li.nav-dropdown { width: 100%; }
        .navigation ul li.nav-dropdown > a.nav-dropdown-toggle { width: 100%; justify-content: space-between; }

        .navigation .nav-dropdown-menu,
        .navigation .nav-dropdown:focus-within .nav-dropdown-menu {
            position: static;
            width: 100%;
            max-height: 0;
            margin-top: 0;
            padding: 0 8px;
            overflow: hidden;
            border-width: 0;
            border-radius: 10px;
            opacity: 1;
            visibility: visible;
            transform: none;
            box-shadow: none;
            transition: max-height .4s ease, padding .25s ease, margin .25s ease;
        }
        .navigation .nav-dropdown.is-open .nav-dropdown-menu {
            max-height: 520px; margin-top: 10px; padding: 8px; border-width: 1px;
        }
        .navigation .nav-dropdown-menu::before,
        .navigation .nav-dropdown-menu::after { display: none; }
    }

    @media (max-width: 767.98px) {
        .public-nav-backdrop {
            position: fixed;
            inset: 0;
            z-index: 1058;
            background: rgba(34, 8, 14, 0.54);
            backdrop-filter: blur(4px);
            -webkit-backdrop-filter: blur(4px);
            opacity: 0;
            pointer-events: none;
            transition: opacity .26s ease;
        }
        .public-nav-backdrop.is-visible {
            opacity: 1;
            pointer-events: auto;
        }
        .navigation {
            position: fixed !important;
            top: 0 !important;
            right: 0 !important;
            bottom: 0 !important;
            left: auto !important;
            z-index: 1060 !important;
            width: 85vw !important;
            max-width: 340px !important;
            height: 100vh !important;
            max-height: 100vh !important;
            overflow-y: auto !important;
            overflow-x: hidden !important;
            opacity: 1 !important;
            padding: 0 0 90px !important;
            background: linear-gradient(180deg, #64172D 0%, #480e1f 100%) !important;
            box-shadow: -12px 0 38px rgba(28, 4, 11, 0.42);
            transform: translateX(105%);
            transition: transform .32s cubic-bezier(0.22, 1, 0.36, 1) !important;
        }
        .navigation.is-mobile-open {
            transform: translateX(0);
        }
        .navigation .container {
            padding: 0 14px !important;
        }
        .navigation ul {
            flex-direction: column !important;
            align-items: stretch !important;
            gap: 4px;
            padding-top: 8px;
        }
        .navigation ul li a {
            padding: 12px 14px !important;
            border-radius: 10px;
            font-size: 14.5px !important;
        }
        .mobile-drawer-head {
            display: flex;
            flex-direction: column;
            gap: 12px;
            padding: 16px 16px 14px;
            margin-bottom: 6px;
            background: rgba(255, 255, 255, 0.06);
            border-bottom: 1px solid rgba(217, 172, 79, 0.25);
        }
        .mobile-drawer-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            color: #fff;
        }
        .mobile-drawer-close {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            border: 1px solid rgba(255,255,255,0.22);
            background: rgba(255,255,255,0.1);
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }
        .mobile-drawer-auth {
            display: flex;
            gap: 8px;
        }
        .mobile-drawer-auth a {
            flex: 1;
            text-align: center;
            padding: 9px 12px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
        }
        .mobile-drawer-auth .btn-masuk {
            background: rgba(255,255,255,0.12);
            color: #fff;
            border: 1px solid rgba(255,255,255,0.25);
        }
        .mobile-drawer-auth .btn-daftar {
            background: #d4ad5a;
            color: #3a0d12;
        }
        .mobile-drawer-user {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #fff;
        }
        .mobile-drawer-user img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #d4ad5a;
        }
        .mobile-drawer-user-links {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 6px;
        }
        .mobile-drawer-user-links a,
        .mobile-drawer-user-links button {
            padding: 7px 10px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
            text-align: center;
            background: rgba(255,255,255,0.1);
            color: #fff;
            border: none;
            text-decoration: none;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .public-nav-backdrop,
        .navigation,
        .navigation .nav-dropdown-menu,
        .navigation .nav-dropdown-caret { transition: none !important; }
    }
</style>

<div class="public-nav-backdrop d-md-none" id="publicNavBackdrop" aria-hidden="true"></div>

<nav class="navigation" id="publicMainNav">
    <div class="mobile-drawer-head d-md-none">
        <div class="mobile-drawer-top">
            <span style="font-weight: 700; font-size: 14px; letter-spacing: .3px;">
                <i class="fas fa-spa mr-1" style="color:#d4ad5a;"></i> Menu Azzahra
            </span>
            <button type="button" id="publicDrawerClose" class="mobile-drawer-close" aria-label="Tutup menu">
                <i class="fas fa-times"></i>
            </button>
        </div>

        @guest
            <div class="mobile-drawer-auth">
                <a href="{{ route('login') }}" class="btn-masuk">Masuk</a>
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="btn-daftar">Daftar</a>
                @endif
            </div>
        @else
            @php
                $drawerUser = auth()->user();
                $drawerPhoto = !empty($drawerUser->photo)
                    ? (\Illuminate\Support\Str::startsWith($drawerUser->photo, ['http://', 'https://']) ? $drawerUser->photo : \Illuminate\Support\Facades\Storage::url($drawerUser->photo))
                    : asset('template/img/undraw_profile.svg');
            @endphp
            <div class="mobile-drawer-user">
                <img src="{{ $drawerPhoto }}" alt="{{ $drawerUser->name }}">
                <div style="min-width:0;">
                    <div style="font-weight:700; font-size:13.5px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">{{ $drawerUser->name }}</div>
                    <div style="font-size:11px; color:#ecc982;">{{ $drawerUser->isAdmin() ? 'Admin' : 'Pelanggan' }}</div>
                </div>
            </div>
            <div class="mobile-drawer-user-links">
                <a href="{{ url('/profile') }}"><i class="fas fa-user mr-1"></i> Profil</a>
                @if ($drawerUser->isAdmin())
                    <a href="{{ route('dashboard') }}"><i class="fas fa-tachometer-alt mr-1"></i> Dashboard</a>
                @else
                    <a href="{{ url('/change') }}"><i class="fas fa-key mr-1"></i> Kata Sandi</a>
                @endif
            </div>
        @endguest

        <a href="https://wa.me/6281246771771"
           target="_blank"
           rel="noopener noreferrer"
           style="display:flex; align-items:center; justify-content:center; gap:8px; padding:8px 12px; border-radius:10px; background:rgba(37,211,102,0.18); border:1px solid rgba(37,211,102,0.4); color:#ffffff; font-size:12.5px; font-weight:700; text-decoration:none;">
            <i class="fab fa-whatsapp" style="color:#4ADE80; font-size:15px;"></i>
            <span>Chat WhatsApp Admin</span>
        </a>
    </div>
    <div class="container">
        <ul>

            {{-- Beranda --}}
            <li>
                <a href="{{ route('home') }}"
                   class="{{ request()->routeIs('home') ? 'active' : '' }}">
                    Beranda
                </a>
            </li>

            {{-- Layanan (dropdown) --}}
            <li class="nav-dropdown {{ $layananAktif ? 'is-current' : '' }}">

                <a href="#"
                   class="nav-dropdown-toggle {{ $layananAktif ? 'active' : '' }}"
                   role="button"
                   aria-haspopup="true"
                   aria-expanded="false"
                   aria-controls="menuLayanan">
                    Layanan
                    <i class="fas fa-chevron-down nav-dropdown-caret" aria-hidden="true"></i>
                </a>

                <div class="nav-dropdown-menu" id="menuLayanan" role="menu">

                    <a href="{{ $urlPerawatan }}" role="menuitem"
                       class="nav-dropdown-item {{ request()->routeIs('perawatan-layanan.*', 'layanan.*') ? 'active' : '' }}">
                        <span class="nav-dropdown-icon"><i class="fas fa-spa"></i></span>
                        <span class="nav-dropdown-text">
                            <strong>Perawatan</strong>
                            <small>Daftar perawatan dan layanan kami</small>
                        </span>
                    </a>

                    <a href="{{ $urlPromo }}" role="menuitem"
                       class="nav-dropdown-item {{ request()->routeIs('promo.publik') ? 'active' : '' }}">
                        <span class="nav-dropdown-icon"><i class="fas fa-tags"></i></span>
                        <span class="nav-dropdown-text">
                            <strong>Promo</strong>
                            <small>Penawaran dan diskon terbaru</small>
                        </span>
                    </a>

                    <a href="{{ $urlTestimoni }}" role="menuitem"
                       class="nav-dropdown-item {{ request()->routeIs('testimoni.*') ? 'active' : '' }}">
                        <span class="nav-dropdown-icon"><i class="fas fa-comment-dots"></i></span>
                        <span class="nav-dropdown-text">
                            <strong>Testimoni</strong>
                            <small>Cerita dan ulasan pelanggan kami</small>
                        </span>
                    </a>

                </div>

            </li>

            {{-- Jadwal Terapis --}}
            <li>
                <a href="{{ route('jadwal-terapis.index') }}"
                   class="{{ request()->routeIs('jadwal-terapis.*') ? 'active' : '' }}">
                    Jadwal Terapis
                </a>
            </li>

            {{-- Tentang kami (dropdown) --}}
            <li class="nav-dropdown {{ $tentangAktif ? 'is-current' : '' }}">

                <a href="#"
                   class="nav-dropdown-toggle {{ $tentangAktif ? 'active' : '' }}"
                   role="button"
                   aria-haspopup="true"
                   aria-expanded="false"
                   aria-controls="menuTentang">
                    Tentang Kami
                    <i class="fas fa-chevron-down nav-dropdown-caret" aria-hidden="true"></i>
                </a>

                <div class="nav-dropdown-menu" id="menuTentang" role="menu">

                    <a href="{{ $urlSejarah }}" role="menuitem"
                       class="nav-dropdown-item {{ request()->routeIs('sejarah') ? 'active' : '' }}">
                        <span class="nav-dropdown-icon"><i class="fas fa-landmark"></i></span>
                        <span class="nav-dropdown-text">
                            <strong>Sejarah</strong>
                            <small>Perjalanan Azzahra Salon & Spa</small>
                        </span>
                    </a>

                    <a href="{{ $urlKontak }}" role="menuitem"
                       class="nav-dropdown-item {{ request()->routeIs('kontak', 'kontak.*') ? 'active' : '' }}">
                        <span class="nav-dropdown-icon"><i class="fas fa-phone-alt"></i></span>
                        <span class="nav-dropdown-text">
                            <strong>Kontak Kami</strong>
                            <small>Hubungi kami lewat telepon atau WhatsApp</small>
                        </span>
                    </a>

                    <a href="{{ $urlLokasi }}" role="menuitem"
                       class="nav-dropdown-item {{ request()->routeIs('lokasi.*') ? 'active' : '' }}">
                        <span class="nav-dropdown-icon"><i class="fas fa-map-marker-alt"></i></span>
                        <span class="nav-dropdown-text">
                            <strong>Lokasi</strong>
                            <small>Alamat dan petunjuk arah</small>
                        </span>
                    </a>

                    <a href="{{ $urlGaleri }}" role="menuitem"
                       class="nav-dropdown-item {{ request()->routeIs('galeri.*') ? 'active' : '' }}">
                        <span class="nav-dropdown-icon"><i class="fas fa-images"></i></span>
                        <span class="nav-dropdown-text">
                            <strong>Galeri</strong>
                            <small>Foto suasana dan hasil perawatan</small>
                        </span>
                    </a>

                </div>

            </li>

            {{-- Booking (dropdown) --}}
            <li class="nav-dropdown {{ $bookingAktif ? 'is-current' : '' }}">

                <a href="#"
                   class="nav-dropdown-toggle {{ $bookingAktif ? 'active' : '' }}"
                   role="button"
                   aria-haspopup="true"
                   aria-expanded="false"
                   aria-controls="menuBooking">
                    Booking
                    <i class="fas fa-chevron-down nav-dropdown-caret" aria-hidden="true"></i>
                </a>

                <div class="nav-dropdown-menu" id="menuBooking" role="menu">

                    {{-- Terbuka untuk tamu maupun pelanggan login --}}
                    <a href="{{ $urlBuatBooking }}" role="menuitem"
                       class="nav-dropdown-item {{ request()->routeIs('booking.create') ? 'active' : '' }}">
                        <span class="nav-dropdown-icon"><i class="fas fa-calendar-plus"></i></span>
                        <span class="nav-dropdown-text">
                            <strong>Buat Booking</strong>
                            <small>Pesan perawatan baru</small>
                        </span>
                    </a>

                    <div class="nav-dropdown-sep" role="separator"></div>

                    @auth
                        {{-- Hanya untuk yang sudah login (route-nya memakai middleware auth) --}}
                        <a href="{{ $urlBookingSaya }}" role="menuitem"
                           class="nav-dropdown-item {{ request()->routeIs('booking.saya*', 'booking.detail', 'booking.pembayaran*') ? 'active' : '' }}">
                            <span class="nav-dropdown-icon"><i class="fas fa-calendar-check"></i></span>
                            <span class="nav-dropdown-text">
                                <strong>Booking Saya</strong>
                                <small>Booking terdekat Anda</small>
                            </span>
                        </a>

                        <a href="{{ $urlDaftarBooking }}" role="menuitem"
                           class="nav-dropdown-item {{ request()->routeIs('booking.daftar*') ? 'active' : '' }}">
                            <span class="nav-dropdown-icon"><i class="fas fa-list-ul"></i></span>
                            <span class="nav-dropdown-text">
                                <strong>Daftar Booking</strong>
                                <small>Seluruh riwayat booking</small>
                            </span>
                        </a>
                    @endauth

                    <a href="{{ $urlLacakBooking }}" role="menuitem"
                       class="nav-dropdown-item {{ request()->routeIs('booking.lacak*') ? 'active' : '' }}">
                        <span class="nav-dropdown-icon"><i class="fas fa-search"></i></span>
                        <span class="nav-dropdown-text">
                            <strong>Lacak Booking</strong>
                            <small>Pakai kode booking dan WhatsApp</small>
                        </span>
                    </a>

                </div>

            </li>

        </ul>
    </div>
</nav>

@push('styles')
    <link rel="stylesheet" href="{{ asset('template/css/navbar2.css') }}">
@endpush

<script>
    document.addEventListener('DOMContentLoaded', function () {

        /* ---------- Mobile App Drawer (Pojok Kanan Atas + Bottom Nav Menu) ---------- */
        var mobileNavToggle = document.getElementById('publicMobileNavToggle');
        var bottomNavMenuBtn = document.getElementById('bottomNavMenuBtn');
        var publicDrawerClose = document.getElementById('publicDrawerClose');
        var publicNavBackdrop = document.getElementById('publicNavBackdrop');
        var mainNav = document.getElementById('publicMainNav');

        function setPublicDrawer(open) {
            if (!mainNav) return;
            mainNav.classList.toggle('is-mobile-open', open);
            if (publicNavBackdrop) publicNavBackdrop.classList.toggle('is-visible', open);
            if (mobileNavToggle) {
                mobileNavToggle.classList.toggle('is-active', open);
                mobileNavToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            }
            document.body.style.overflow = open ? 'hidden' : '';
        }

        if (mobileNavToggle && mainNav) {
            mobileNavToggle.addEventListener('click', function () {
                setPublicDrawer(!mainNav.classList.contains('is-mobile-open'));
            });
        }
        if (bottomNavMenuBtn && mainNav) {
            bottomNavMenuBtn.addEventListener('click', function () {
                setPublicDrawer(!mainNav.classList.contains('is-mobile-open'));
            });
        }
        if (publicDrawerClose) {
            publicDrawerClose.addEventListener('click', function () { setPublicDrawer(false); });
        }
        if (publicNavBackdrop) {
            publicNavBackdrop.addEventListener('click', function () { setPublicDrawer(false); });
        }

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && mainNav && mainNav.classList.contains('is-mobile-open')) {
                setPublicDrawer(false);
            }
        });

        window.addEventListener('resize', function () {
            if (window.innerWidth >= 768 && mainNav && mainNav.classList.contains('is-mobile-open')) {
                setPublicDrawer(false);
            }
        });

        /* ---------- Dropdown (Layanan, Tentang kami, Booking) ---------- */
        var dropdowns = document.querySelectorAll('.navigation .nav-dropdown');

        function tutupSemua(kecuali) {
            dropdowns.forEach(function (dd) {
                if (dd === kecuali) return;
                dd.classList.remove('is-open');
                var t = dd.querySelector('.nav-dropdown-toggle');
                if (t) t.setAttribute('aria-expanded', 'false');
            });
        }

        dropdowns.forEach(function (dd) {
            var toggle = dd.querySelector('.nav-dropdown-toggle');
            if (!toggle) return;

            toggle.addEventListener('click', function (event) {
                event.preventDefault();
                tutupSemua(dd);
                var buka = dd.classList.toggle('is-open');
                toggle.setAttribute('aria-expanded', buka ? 'true' : 'false');
            });
        });

        // Klik di luar menu menutupnya
        document.addEventListener('click', function (event) {
            if (!event.target.closest('.navigation .nav-dropdown')) tutupSemua(null);
        });

        // Escape menutup dan mengembalikan fokus ke tombol
        document.addEventListener('keydown', function (event) {
            if (event.key !== 'Escape') return;
            dropdowns.forEach(function (dd) {
                if (dd.classList.contains('is-open')) {
                    var t = dd.querySelector('.nav-dropdown-toggle');
                    dd.classList.remove('is-open');
                    if (t) { t.setAttribute('aria-expanded', 'false'); t.focus(); }
                }
            });
        });


        /* ---------- Kategori (dipertahankan dari versi lama) ---------- */
        document.querySelectorAll('.navigation .navbar-category').forEach(function (item) {
            var toggle = item.querySelector('.navbar-category-toggle');
            if (!toggle) return;

            toggle.addEventListener('click', function (event) {
                if (window.innerWidth > 768) return;

                event.preventDefault();
                item.classList.toggle('is-open');
                toggle.setAttribute('aria-expanded', item.classList.contains('is-open') ? 'true' : 'false');
            });
        });
    });
</script>