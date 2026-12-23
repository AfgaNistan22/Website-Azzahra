@extends('pages.auth.guest')

@section('title', 'Penghapusan Data Pengguna | Azzahra')

@push('styles')
    @include('pages.tentang._legal-style')
@endpush

@section('content')
<main class="legal-page">
    <article class="legal-card">
        <h1>Penghapusan Data Pengguna</h1>
        <p class="legal-updated">Terakhir diperbarui: 23 Desember 2026</p>

        <p>
            Anda berhak meminta penghapusan akun dan data pribadi Anda dari website
            <strong>Azzahra Salon &amp; Spa Muslimah</strong>, termasuk data yang kami terima
            saat Anda masuk menggunakan <strong>Facebook</strong> atau <strong>Google</strong>.
        </p>

        <h2>Cara Mengajukan Penghapusan Data</h2>
        <ol>
            <li>
                Kirim permintaan melalui email ke
                <a href="mailto:azzahrasalonspa@gmail.com?subject=Permintaan%20Penghapusan%20Data">azzahrasalonspa@gmail.com</a>
                atau WhatsApp ke
                <a href="https://wa.me/6281246771771?text={{ rawurlencode('Halo Azzahra, saya ingin meminta penghapusan akun dan data saya.') }}" target="_blank" rel="noopener noreferrer">(+62) 812-4677-1771</a>
                dengan subjek/pesan <em>"Permintaan Penghapusan Data"</em>.
            </li>
            <li>Sertakan <strong>nama</strong> dan <strong>alamat email</strong> yang terdaftar di akun Anda.</li>
            <li>Kami akan memverifikasi bahwa permintaan berasal dari pemilik akun.</li>
            <li>Akun dan data pribadi Anda akan dihapus paling lambat <strong>14 hari kerja</strong> setelah verifikasi, dan kami akan mengirimkan konfirmasi.</li>
        </ol>

        <h2>Data yang Dihapus</h2>
        <ul>
            <li>Data akun: nama, email, nomor telepon, foto profil, dan kata sandi.</li>
            <li>Tautan akun Facebook/Google (ID akun) yang terhubung.</li>
        </ul>

        <div class="legal-box">
            Catatan: data transaksi (riwayat reservasi dan pembayaran) dapat tetap disimpan dalam bentuk
            yang tidak lagi terhubung dengan identitas Anda, sepanjang diperlukan untuk pencatatan
            keuangan salon.
        </div>

        <h2>Mencabut Akses Facebook</h2>
        <p>
            Anda juga dapat mencabut akses aplikasi kami kapan saja melalui Facebook:
            <strong>Pengaturan &amp; Privasi &rarr; Pengaturan &rarr; Aplikasi dan Situs Web</strong>,
            lalu pilih <em>AzzahraSalondanSpaMuslimah</em> dan klik <strong>Hapus</strong>.
        </p>

        <p>
            Informasi lebih lanjut tentang data yang kami kumpulkan tersedia di halaman
            <a href="{{ route('kebijakan-privasi') }}">Kebijakan Privasi</a>.
        </p>
    </article>
</main>
@endsection
