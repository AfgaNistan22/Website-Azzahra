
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
                    <span class="brand-name notranslate">Azzahra Salon &amp; Spa</span>
                    <p>Always Syar'i in Beauty 🌸</p>
                </div>
            </a>

            <div class="logo-actions d-md-none">
                {{-- SEARCH TOGGLE MOBILE --}}
                <button type="button"
                        id="publicMobileSearchToggle"
                        class="public-search-toggle"
                        aria-label="Cari perawatan"
                        aria-expanded="false"
                        aria-controls="publicSearchForm">
                    <i class="fas fa-search" aria-hidden="true"></i>
                </button>

                {{-- HAMBURGER MENU MOBILE DI POJOK KANAN ATAS --}}
                <button type="button"
                        id="publicMobileNavToggle"
                        class="public-hamburger"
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
        </div>

        {{-- PENCARIAN LAYANAN --}}
        <form action="{{ route('home') }}" method="GET" class="search-box" id="publicSearchForm">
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

<style>
    .logo-section {
        padding: 16px 0;
        background: #fff;
        border-bottom: 1px solid #f3e4e9;
    }

    .logo-content {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
    }

    .logo-brand-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        min-width: 0;
    }

    .logo-actions {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-shrink: 0;
    }

    .public-search-toggle {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        flex-shrink: 0;
        border: 1px solid #ead5dc;
        border-radius: 12px;
        background: #fff8fa;
        color: #7c1013;
        cursor: pointer;
        transition: background-color .2s ease, color .2s ease, border-color .2s ease;
    }

    .public-search-toggle.is-active,
    .public-search-toggle:hover {
        background: #7c1013;
        border-color: #7c1013;
        color: #ffffff;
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

    @media (max-width: 767.98px) {
        .logo-section {
            position: sticky;
            top: 0;
            z-index: 1030;
            padding: 10px 0;
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            box-shadow: 0 4px 18px rgba(80, 19, 34, 0.06);
        }

        .logo-content {
            flex-direction: column;
            align-items: stretch;
            gap: 0;
        }

        .logo-brand-row {
            width: 100%;
        }

        .brand {
            gap: 10px;
            flex: 1 1 auto;
            min-width: 0;
        }

        .brand img {
            width: 38px;
            height: 38px;
            max-width: 38px;
        }

        .brand-text .brand-name {
            font-size: 15px;
            line-height: 1.25;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .brand-text p {
            font-size: 10.5px;
            margin-top: 1px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .search-box {
            display: none !important;
            width: 100%;
            margin-top: 10px;
        }

        .search-box.is-open {
            display: flex !important;
        }
    }
</style>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var searchToggle = document.getElementById('publicMobileSearchToggle');
    var searchForm = document.getElementById('publicSearchForm');
    if (searchToggle && searchForm) {
        searchToggle.addEventListener('click', function () {
            var open = searchForm.classList.toggle('is-open');
            searchToggle.classList.toggle('is-active', open);
            searchToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            if (open) {
                var input = searchForm.querySelector('input');
                if (input) setTimeout(function () { input.focus(); }, 100);
            }
        });
    }
});
</script>
