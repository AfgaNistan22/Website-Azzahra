@extends('pages.auth.guest')

@section('title', 'Kebijakan Privasi | Azzahra')

@push('styles')
    @include('pages.tentang._legal-style')
@endpush

@section('content')
<main class="legal-page">
    <article class="legal-card">
        <h1>Kebijakan Privasi</h1>
        <p class="legal-updated">Terakhir diperbarui: 23 Desember 2026</p>

        <p>
            Kebijakan Privasi ini menjelaskan bagaimana <strong>Azzahra Salon &amp; Spa Muslimah</strong>
            ("kami") mengumpulkan, menggunakan, dan melindungi data pribadi Anda saat menggunakan
            website <a href="{{ url('/') }}">{{ preg_replace('#^https?://#', '', url('/')) }}</a>.
        </p>

        <h2>1. Data yang Kami Kumpulkan</h2>
        <ul>
            <li><strong>Data akun:</strong> nama, alamat email, nomor telepon/WhatsApp, dan kata sandi (disimpan dalam bentuk terenkripsi).</li>
            <li><strong>Data dari login Google / Facebook:</strong> jika Anda memilih masuk dengan Google atau Facebook, kami hanya menerima nama, alamat email, ID akun, dan foto profil (jika tersedia). Kami <u>tidak</u> menerima kata sandi akun Google/Facebook Anda dan tidak memposting apa pun atas nama Anda.</li>
            <li><strong>Data reservasi:</strong> layanan yang dipilih, tanggal dan jam reservasi, cabang, terapis, catatan, serta bukti pembayaran yang Anda unggah.</li>
            <li><strong>Data teknis:</strong> cookie sesi yang diperlukan agar Anda tetap masuk (login) dan agar website berfungsi dengan aman.</li>
        </ul>

        <h2>2. Penggunaan Data</h2>
        <ul>
            <li>Membuat dan mengelola akun Anda.</li>
            <li>Memproses, mengonfirmasi, dan mengingatkan jadwal reservasi.</li>
            <li>Memverifikasi pembayaran.</li>
            <li>Menghubungi Anda terkait reservasi melalui email atau WhatsApp.</li>
            <li>Meningkatkan kualitas layanan kami.</li>
        </ul>

        <h2>3. Berbagi Data</h2>
        <p>
            Kami <strong>tidak menjual atau menyewakan</strong> data pribadi Anda kepada pihak mana pun.
            Data hanya dapat diakses oleh pengelola salon yang berwenang, dan hanya dibagikan kepada
            pihak lain bila diwajibkan oleh hukum.
        </p>

        <h2>4. Keamanan dan Penyimpanan</h2>
        <p>
            Data disimpan di server kami dengan langkah pengamanan yang wajar, termasuk koneksi
            terenkripsi (HTTPS) dan kata sandi yang di-hash. Data disimpan selama akun Anda aktif
            atau selama diperlukan untuk keperluan administrasi dan pencatatan keuangan salon.
        </p>

        <h2>5. Hak Anda</h2>
        <ul>
            <li>Melihat dan memperbarui data profil Anda melalui menu Profil.</li>
            <li>Meminta penghapusan akun beserta data pribadi Anda. Caranya dijelaskan di halaman
                <a href="{{ route('hapus-data') }}">Penghapusan Data Pengguna</a>.</li>
        </ul>

        <h2>6. Perubahan Kebijakan</h2>
        <p>
            Kebijakan ini dapat diperbarui sewaktu-waktu. Perubahan akan ditampilkan di halaman ini
            beserta tanggal pembaruannya.
        </p>

        <h2>7. Hubungi Kami</h2>
        <div class="legal-box">
            <strong>Azzahra Salon &amp; Spa Muslimah</strong><br>
            Jl. Nyai Ahmad Dahlan No.63, Ngupasan, Gondomanan, Kota Yogyakarta 55122<br>
            Email: <a href="mailto:azzahrasalonspa@gmail.com">azzahrasalonspa@gmail.com</a><br>
            WhatsApp: <a href="https://wa.me/6281246771771" target="_blank" rel="noopener noreferrer">(+62) 812-4677-1771</a>
        </div>
    </article>
</main>
@endsection
