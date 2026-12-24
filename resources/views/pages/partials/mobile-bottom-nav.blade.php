{{-- Mobile App Bottom Navigation (Hanya tampil di layar < 768px) --}}
@php
    use Illuminate\Support\Facades\Route;

    $isHome     = request()->routeIs('home');
    $isLayanan  = request()->routeIs('perawatan-layanan.*', 'layanan.*');
    $isBooking  = request()->routeIs('booking.create');
    $isLacak    = request()->routeIs('booking.lacak*', 'booking.saya*', 'booking.daftar*', 'booking.detail', 'booking.pembayaran*');
@endphp

<nav class="az-bottom-nav d-md-none" aria-label="Navigasi utama mobile">
    <a href="{{ route('home') }}" class="az-bnav-item {{ $isHome ? 'is-active' : '' }}">
        <i class="fas fa-home" aria-hidden="true"></i>
        <span>Beranda</span>
    </a>

    <a href="{{ route('perawatan-layanan.index') }}" class="az-bnav-item {{ $isLayanan ? 'is-active' : '' }}">
        <i class="fas fa-spa" aria-hidden="true"></i>
        <span>Layanan</span>
    </a>

    <a href="{{ route('booking.create') }}" class="az-bnav-item az-bnav-center {{ $isBooking ? 'is-active' : '' }}">
        <span class="az-bnav-fab">
            <i class="fas fa-calendar-plus" aria-hidden="true"></i>
        </span>
        <span>Booking</span>
    </a>

    @auth
        <a href="{{ Route::has('booking.saya') ? route('booking.saya') : route('booking.lacak') }}" class="az-bnav-item {{ $isLacak ? 'is-active' : '' }}">
            <i class="fas fa-calendar-check" aria-hidden="true"></i>
            <span>Booking Saya</span>
        </a>
    @else
        <a href="{{ route('booking.lacak') }}" class="az-bnav-item {{ $isLacak ? 'is-active' : '' }}">
            <i class="fas fa-search" aria-hidden="true"></i>
            <span>Lacak</span>
        </a>
    @endauth

    <button type="button" class="az-bnav-item" id="bottomNavMenuBtn" aria-label="Buka menu lengkap">
        <i class="fas fa-bars" aria-hidden="true"></i>
        <span>Menu</span>
    </button>
</nav>
