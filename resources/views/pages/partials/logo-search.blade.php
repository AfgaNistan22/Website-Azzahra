
<div class="logo-section">
    <div class="container logo-content">

        <div class="logo-brand-row">
            {{-- LOGO DAN NAMA SALON --}}
            <a href="{{ route('home') }}" class="brand">
                <img
                    src="{{ asset('template/img/logoicon.png') }}"
                    alt="Logo Azzahra Salon & Spa Muslimah"
                    onerror="this.onerror=null; this.src='{{ asset('template/img/service-default.png') }}';"
                >

                <div class="brand-text">
                    <span class="brand-name">Azzahra Salon &amp; Spa</span>
                    <p>Always Syar'i in Beauty 🌸</p>
                </div>
            </a>

            {{-- HAMBURGER MENU MOBILE DI POJOK KANAN ATAS --}}
            <button type="button"
                    id="publicMobileNavToggle"
                    class="public-hamburger d-md-none"
                    aria-label="Buka menu navigasi"
                    aria-expanded="false"
                    aria-controls="publicMainNav">
                <span class="hamburger-lines" aria-hidden="true">
                    <span></span>
                    <span></span>
                    <span></span>
                </span>
            </button>
        </div>

        {{-- PENCARIAN LAYANAN --}}
        <form action="{{ route('home') }}" method="GET" class="search-box">
            <input
                type="search"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari perawatan..."
                title="Cari layanan berdasarkan nama perawatan atau kategori"
                aria-label="Cari layanan perawatan"
            >

            <button type="submit" aria-label="Cari layanan">
                <i class="fas fa-search"></i>
            </button>
        </form>

    </div>
</div>

@push('styles')
<style>
    .logo-section {
        padding: 20px 0;
        background: #fff;
        border-bottom: 1px solid #f3e4e9;
    }

    .logo-content {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 30px;
    }

    .logo-brand-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        min-width: 0;
    }

    .public-hamburger {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 42px;
        height: 42px;
        flex-shrink: 0;
        border: 1px solid #ead5dc;
        border-radius: 12px;
        background: #fff8fa;
        color: #7c1013;
        cursor: pointer;
        transition: background-color .22s ease, border-color .22s ease, transform .2s ease;
    }

    .public-hamburger:hover,
    .public-hamburger.is-active {
        background: #7c1013;
        border-color: #7c1013;
    }

    .hamburger-lines {
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        width: 18px;
        height: 13px;
    }

    .hamburger-lines span {
        display: block;
        width: 100%;
        height: 2px;
        border-radius: 2px;
        background: #7c1013;
        transition: transform .26s cubic-bezier(0.22, 1, 0.36, 1), opacity .2s ease, background-color .2s ease;
        transform-origin: center;
    }

    .public-hamburger:hover .hamburger-lines span,
    .public-hamburger.is-active .hamburger-lines span {
        background: #ffffff;
    }

    .public-hamburger.is-active .hamburger-lines span:nth-child(1) {
        transform: translateY(5.5px) rotate(45deg);
    }
    .public-hamburger.is-active .hamburger-lines span:nth-child(2) {
        opacity: 0;
    }
    .public-hamburger.is-active .hamburger-lines span:nth-child(3) {
        transform: translateY(-5.5px) rotate(-45deg);
    }

    .brand {
        display: flex;
        align-items: center;
        gap: 14px;
        min-width: 0;
        color: #501322;
        text-decoration: none;
    }

    .brand img {
        width: 65px;
        height: 65px;
        flex-shrink: 0;
        object-fit: contain;
        border-radius: 12px;
    }

    .brand-text .brand-name {
        display: block;
        margin: 0;
        color: #501322;
        font-size: 23px;
        font-weight: 800;
        line-height: 1.4;
    }

    .brand-text p {
        margin: 3px 0 0;
        color: #9a6877;
        font-size: 12px;
        letter-spacing: .5px;
    }

    .search-box {
        display: flex;
        width: 380px;
        max-width: 100%;
        overflow: hidden;
        border: 1px solid #ead5dc;
        border-radius: 30px;
        background: #fff8fa;
        transition: border-color .2s, box-shadow .2s;
    }

    .search-box:focus-within {
        border-color: #d4145a;
        box-shadow: 0 0 0 3px rgba(212, 20, 90, .08);
    }

    .search-box input {
        width: 100%;
        min-width: 0;
        padding: 13px 18px;
        border: none;
        outline: none;
        background: transparent;
        color: #501322;
        font-size: 13px;
    }

    .search-box input::placeholder {
        color: #a78b94;
    }

    .search-box button {
        width: 50px;
        flex-shrink: 0;
        border: none;
        background: #d4145a;
        color: #fff;
        cursor: pointer;
        transition: background .2s;
    }

    .search-box button:hover {
        background: #8b102e;
    }

    @media (max-width: 767px) {
        .logo-section {
            padding: 16px 0;
        }

        .logo-content {
            flex-direction: column;
            align-items: stretch;
            gap: 16px;
        }

        .brand img {
            width: 52px;
            height: 52px;
        }

        .brand-text h1 {
            font-size: 19px;
        }

        .brand-text p {
            font-size: 11px;
        }

        .search-box {
            width: 100%;
        }
    }
</style>
@endpush
