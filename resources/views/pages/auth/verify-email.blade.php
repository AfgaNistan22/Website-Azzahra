@extends('pages.auth.guest')

@section('title', 'Verifikasi Email - Azzahra Salon & Spa Muslimah')

@push('styles')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:ital,wght@0,500;0,600;1,500;1,600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('template/css/auth-modern.css') }}?v={{ file_exists(public_path('template/css/auth-modern.css')) ? filemtime(public_path('template/css/auth-modern.css')) : time() }}">
@endpush

@section('content')

<main class="au-page">
    <div class="au-shell">

        @include('pages.partials.auth-art', [
            'judul'   => 'Satu langkah',
            'judulEm' => 'lagi.',
            'lead'    => 'Pastikan alamat email Anda aktif agar notifikasi reservasi dan keamanan akun tetap terjaga.',
        ])

        <section class="au-panel">
            <div class="au-card">

                <div class="au-icon"><i class="fas fa-envelope-open-text" aria-hidden="true"></i></div>

                <h1 class="au-title">Verifikasi Email Anda</h1>
                <p class="au-sub">
                    Kami telah mengirimkan tautan verifikasi ke <strong>{{ auth()->user()->email }}</strong>.
                    Silakan klik tautan tersebut untuk mengaktifkan akun Anda.
                </p>

                @if (session('success'))
                    <div class="au-alert is-success" role="status"><i class="fas fa-check-circle" aria-hidden="true"></i><span>{{ session('success') }}</span></div>
                @endif

                @if (session('error'))
                    <div class="au-alert is-error" role="alert"><i class="fas fa-exclamation-circle" aria-hidden="true"></i><span>{{ session('error') }}</span></div>
                @endif

                <form method="POST" action="{{ route('verification.send') }}">
                    @csrf
                    <button type="submit" class="au-submit" style="--i:1">
                        <span class="au-submit-label"><i class="fas fa-paper-plane" aria-hidden="true"></i> Kirim Ulang Tautan Verifikasi</span>
                    </button>
                </form>

                <form method="POST" action="{{ route('logout') }}" style="margin-top: 14px; text-align: center;">
                    @csrf
                    <button type="submit" style="background:none; border:none; color:#7A6A6F; font-size:0.9rem; cursor:pointer; text-decoration:underline;">
                        Keluar / Gunakan akun lain
                    </button>
                </form>

            </div>
        </section>

    </div>
</main>

@endsection
