<?php

require __DIR__ . '/vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

$options = new Options();
$options->set('isHtml5ParserEnabled', true);
$options->set('isRemoteEnabled', true);
$options->set('defaultFont', 'Helvetica');

$dompdf = new Dompdf($options);

$html = <<<'HTML'
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dokumen Rencana Pengujian - Azzahra Salon & Spa</title>
<style>
    @page {
        margin: 20mm 18mm 20mm 18mm;
    }
    body {
        font-family: 'Helvetica', 'Arial', sans-serif;
        font-size: 10pt;
        line-height: 1.45;
        color: #222222;
    }
    h1 {
        font-size: 15pt;
        color: #7c1013;
        text-align: center;
        margin: 0 0 4px 0;
        text-transform: uppercase;
        font-weight: bold;
    }
    h2 {
        font-size: 11pt;
        color: #555555;
        text-align: center;
        margin: 0 0 15px 0;
        font-weight: normal;
    }
    .header-box {
        border-bottom: 2px solid #7c1013;
        padding-bottom: 10px;
        margin-bottom: 15px;
    }
    .meta-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 18px;
        font-size: 9.5pt;
    }
    .meta-table td {
        padding: 4px 8px;
        border: 1px solid #dcdcdc;
    }
    .meta-table td.label {
        width: 30%;
        background-color: #f8f1f1;
        font-weight: bold;
        color: #7c1013;
    }
    h3.section-title {
        font-size: 11pt;
        color: #ffffff;
        background-color: #7c1013;
        padding: 5px 10px;
        margin: 18px 0 10px 0;
        border-radius: 3px;
        text-transform: uppercase;
    }
    h4.sub-section-title {
        font-size: 10.5pt;
        color: #7c1013;
        margin: 12px 0 6px 0;
        border-bottom: 1px dashed #7c1013;
        padding-bottom: 3px;
    }
    p {
        margin: 0 0 8px 0;
        text-align: justify;
    }
    ul, ol {
        margin: 0 0 10px 20px;
        padding: 0;
    }
    li {
        margin-bottom: 4px;
    }
    table.data-table {
        width: 100%;
        border-collapse: collapse;
        margin: 10px 0 15px 0;
        font-size: 8.5pt;
    }
    table.data-table th {
        background-color: #7c1013;
        color: #ffffff;
        padding: 6px 5px;
        border: 1px solid #5a0b0d;
        text-align: center;
        font-weight: bold;
    }
    table.data-table td {
        padding: 5px 6px;
        border: 1px solid #cccccc;
        vertical-align: top;
    }
    table.data-table tr:nth-child(even) {
        background-color: #faf7f7;
    }
    .badge-pass {
        color: #0d6832;
        font-weight: bold;
    }
    .badge-fail {
        color: #c91818;
        font-weight: bold;
    }
    .badge-wait {
        color: #b36b00;
        font-weight: bold;
    }
    .formula-box {
        background-color: #fcf4f4;
        border-left: 4px solid #7c1013;
        padding: 8px 12px;
        margin: 10px 0;
        font-family: 'Courier New', monospace;
        font-size: 9.5pt;
    }
    .page-break {
        page-break-after: always;
    }
    .sign-table {
        width: 100%;
        margin-top: 30px;
        font-size: 9.5pt;
    }
    .sign-table td {
        width: 50%;
        text-align: center;
        vertical-align: top;
    }
</style>
</head>
<body>

<div class="header-box">
    <h1>DOKUMEN RENCANA PENGUJIAN SISTEM & ALGORITMA</h1>
    <h2>Sistem Informasi Reservasi Pelayanan Azzahra Salon dan Spa Muslimah Berbasis Web<br>Menggunakan Algoritma Interval Scheduling</h2>
</div>

<table class="meta-table">
    <tr>
        <td class="label">Penyusun / Mahasiswa</td>
        <td><strong>Muhammad Fahd Afghani Aridloi</strong> (NIM: 2000018107)</td>
    </tr>
    <tr>
        <td class="label">Program Studi / Fakultas</td>
        <td>Informatika / Fakultas Teknologi Industri, Universitas Ahmad Dahlan</td>
    </tr>
    <tr>
        <td class="label">Dosen Pembimbing</td>
        <td><strong>Supriyanto, S.T., M.T.</strong></td>
    </tr>
    <tr>
        <td class="label">Tujuan Dokumen</td>
        <td>Rencana Pengujian Resmi (Black Box Testing, Verifikasi Algoritma Interval, UAT)</td>
    </tr>
    <tr>
        <td class="label">Status Dokumen</td>
        <td><strong>Final Draft - Siap Direviu & Dilaksanakan</strong></td>
    </tr>
</table>

<h3 class="section-title">1. Pendahuluan & Ruang Lingkup</h3>
<p>
Dokumen ini disusun sebagai pedoman baku pelaksanaan pengujian sistem reservasi pelayanan Azzahra Salon dan Spa Muslimah. Fokus utama pengujian adalah memvalidasi fungsionalitas menyeluruh, memverifikasi keandalan logika algoritma <em>Interval Scheduling</em> dalam memastikan tidak adanya tumpang tindih waktu terapis (<em>zero overlapping</em>), dan mengukur akseptabilitas pengguna akhir melalui metode <em>User Acceptance Testing</em> (UAT).
</p>

<p><strong>Ruang Lingkup Modul yang Diuji:</strong></p>
<ol>
    <li><strong>Modul Autentikasi & Akun:</strong> Registrasi, Login multi-role, Social Auth Google, dan Lupa Password terverifikasi (WhatsApp Gateway & Admin Reset).</li>
    <li><strong>Modul Reservasi & Katalog:</strong> Pemilihan multi-layanan, kalkulasi otomatis durasi waktu, serta pemilihan terapis & tanggal.</li>
    <li><strong>Modul Algoritma Penjadwalan:</strong> Pengecekan ketersediaan jadwal, formula pencegahan bentrok (zero overlapping), dan rekomendasi slot kosong terdekat.</li>
    <li><strong>Modul Transaksi & Pembayaran:</strong> Pembayaran BCA/BRI/DANA/QRIS, unggah bukti transfer, serta verifikasi status admin.</li>
    <li><strong>Modul Manajemen Admin:</strong> Dashboard pemantauan antrean, kelola akun pengguna, dan kelola galeri dengan fitur hapus massal (<em>bulk delete</em>).</li>
</ol>

<h3 class="section-title">2. Rencana Pengujian 1: Black Box Testing</h3>
<p>
Pengujian Black Box dilakukan menggunakan metode <em>Equivalence Partitioning</em> dan <em>Boundary Value Analysis</em> untuk memvalidasi alur bisnis tanpa melihat struktur internal kode.
</p>

<table class="data-table">
    <thead>
        <tr>
            <th style="width: 14%;">ID Uji</th>
            <th style="width: 16%;">Modul</th>
            <th style="width: 32%;">Skenario & Masukan</th>
            <th style="width: 38%;">Hasil yang Diharapkan</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td><strong>TC-AUTH-01</strong></td>
            <td>Autentikasi</td>
            <td>Registrasi akun baru dengan data valid (Nama, Email unik, No. HP, Password).</td>
            <td>Akun berhasil dibuat dengan status <code>approved</code>, session login aktif dan dialihkan ke dashboard.</td>
        </tr>
        <tr>
            <td><strong>TC-AUTH-02</strong></td>
            <td>Autentikasi</td>
            <td>Registrasi menggunakan email yang sudah terdaftar sebelumnya.</td>
            <td>Sistem memblokir pendaftaran ganda dan menampilkan pesan galat "Email sudah terdaftar".</td>
        </tr>
        <tr>
            <td><strong>TC-AUTH-03</strong></td>
            <td>Autentikasi</td>
            <td>Login menggunakan kredensial email/password salah.</td>
            <td>Autentikasi gagal, akses ditolak, muncul notifikasi peringatan kredensial salah.</td>
        </tr>
        <tr>
            <td><strong>TC-AUTH-04</strong></td>
            <td>Autentikasi</td>
            <td>Login sekali klik melalui Google OAuth (Socialite).</td>
            <td>Otentikasi berhasil via Google API, akun tersinkronisasi otomatis tanpa input password manual.</td>
        </tr>
        <tr>
            <td><strong>TC-AUTH-05</strong></td>
            <td>Autentikasi</td>
            <td>Pelanggan lupa password, memilih jalur bantuan WhatsApp Admin.</td>
            <td>Modal dialog menampilkan tautan deep-link WhatsApp ke admin (081246771771) dengan pesan template otomatis.</td>
        </tr>
        <tr>
            <td><strong>TC-AUTH-06</strong></td>
            <td>Autentikasi</td>
            <td>Pelanggan mencoba mengakses URL Admin (<code>/admin</code>).</td>
            <td>Middleware Role mencegat akses dan mengalihkan (redirect 403 / home) demi keamanan sistem.</td>
        </tr>
        <tr>
            <td><strong>TC-RESV-01</strong></td>
            <td>Reservasi</td>
            <td>Pelanggan memilih 2 layanan: Creambath (60m) + Facial (45m).</td>
            <td>Sistem menghitung total durasi menjadi 105 menit dan mengalkulasi harga akumulatif dengan akurat.</td>
        </tr>
        <tr>
            <td><strong>TC-RESV-02</strong></td>
            <td>Reservasi</td>
            <td>Pratinjau jadwal terapis secara real-time via AJAX.</td>
            <td>Sistem merespons status jadwal: Hijau (Tersedia), Kuning (Menunggu/Toleransi), atau Merah (Bentrok).</td>
        </tr>
        <tr>
            <td><strong>TC-PAY-01</strong></td>
            <td>Pembayaran</td>
            <td>Unggah bukti transfer berformat JPG/PNG (ukuran 500 KB).</td>
            <td>File tersimpan di storage, status reservasi berubah menjadi "Menunggu Konfirmasi".</td>
        </tr>
        <tr>
            <td><strong>TC-PAY-02</strong></td>
            <td>Pembayaran</td>
            <td>Unggah file bukti bayar non-gambar (cth: .pdf / .exe) atau &gt; 2 MB.</td>
            <td>Sistem menolak file dan menampilkan pesan validasi format serta batasan ukuran.</td>
        </tr>
        <tr>
            <td><strong>TC-ADM-01</strong></td>
            <td>Admin Panel</td>
            <td>Admin memvalidasi pembayaran dan mengubah status menjadi "Dikonfirmasi".</td>
            <td>Status reservasi terupdate, slot waktu terapis terkunci secara permanen.</td>
        </tr>
        <tr>
            <td><strong>TC-ADM-02</strong></td>
            <td>Admin Panel</td>
            <td>Hapus massal galeri salon dengan multi-checkbox.</td>
            <td>Seluruh foto terpilih terhapus sekaligus dari database dan penyimpanan server.</td>
        </tr>
        <tr>
            <td><strong>TC-ADM-03</strong></td>
            <td>Admin Panel</td>
            <td>Admin mereset password pengguna pelanggan via menu Akun Pengguna.</td>
            <td>Sistem men-generate password baru teracak, menampilkannya pada banner, dan menyediakan tautan kirim WA.</td>
        </tr>
    </tbody>
</table>

<div class="page-break"></div>

<h3 class="section-title">3. Rencana Pengujian 2: Algoritma Interval Scheduling & Zero Overlapping</h3>
<p>
Pengujian ini membuktikan kebenaran matematis logika penjadwalan pada class <code>App\Services\PenjadwalanReservasi</code>. 
Formulasi tumpang tindih waktu antara dua interval reservasi $R_1[S_1, E_1)$ dan $R_2[S_2, E_2)$:
</p>

<div class="formula-box">
    <strong>Formula Overlap Matematis:</strong><br>
    Overlap = max(0, min(E1, E2) - max(S1, S2))<br><br>
    <strong>Keputusan Sistem:</strong><br>
    - Overlap == 0 menit        => STATUS: 'tersedia' (ZERO OVERLAPPING LOLOS)<br>
    - 0 < Overlap <= 15 menit   => STATUS: 'tunggu'   (Toleransi Antrean / Buffer Operasional)<br>
    - Overlap > 15 menit        => STATUS: 'bentrok'  (DITOLAK KERAS & Memicu Rekomendasi Slot)
</div>

<h4 class="sub-section-title">Matriks 10 Skenario Matematis & Kasus Batas (Boundary Test Matrix)</h4>
<p>
Kondisi Basis: Jam operasional salon <strong>09:00 - 17:00 WIB</strong> (540 s.d. 1020 menit).<br>
Reservasi Eksisting pada Database: <strong>10:00 - 11:30 WIB</strong> (Mulai: 600m, Selesai: 690m, Durasi: 90m).
</p>

<table class="data-table">
    <thead>
        <tr>
            <th style="width: 6%;">No</th>
            <th style="width: 22%;">Kasus Uji Algoritma</th>
            <th style="width: 20%;">Reservasi Baru (S2 - E2)</th>
            <th style="width: 24%;">Kalkulasi Overlap Matematis</th>
            <th style="width: 14%;">Status Ekspektasi</th>
            <th style="width: 14%;">Hasil Evaluasi</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td style="text-align: center;">1</td>
            <td><strong>Slot Kosong Terpisah</strong></td>
            <td>13:00 - 14:00 (780 - 840)</td>
            <td>max(0, min(690, 840) - max(600, 780))<br>= max(0, 690 - 780) = <strong>0 menit</strong></td>
            <td class="badge-pass">tersedia</td>
            <td class="badge-pass">Zero Overlap</td>
        </tr>
        <tr>
            <td style="text-align: center;">2</td>
            <td><strong>Sentuhan Batas (Adjacent)</strong></td>
            <td>11:30 - 12:30 (690 - 750)</td>
            <td>max(0, min(690, 750) - max(600, 690))<br>= max(0, 690 - 690) = <strong>0 menit</strong></td>
            <td class="badge-pass">tersedia</td>
            <td class="badge-pass">Batas Presisi</td>
        </tr>
        <tr>
            <td style="text-align: center;">3</td>
            <td><strong>Overlap Minor Toleransi</strong></td>
            <td>11:20 - 12:20 (680 - 740)</td>
            <td>max(0, min(690, 740) - max(600, 680))<br>= max(0, 690 - 680) = <strong>10 menit</strong></td>
            <td class="badge-wait">tunggu (10m)</td>
            <td class="badge-wait">Dalam Toleransi</td>
        </tr>
        <tr>
            <td style="text-align: center;">4</td>
            <td><strong>Overlap Batas Kritis</strong></td>
            <td>11:15 - 12:15 (675 - 735)</td>
            <td>max(0, min(690, 735) - max(600, 675))<br>= max(0, 690 - 675) = <strong>15 menit</strong></td>
            <td class="badge-wait">tunggu (15m)</td>
            <td class="badge-wait">Ambang Batas</td>
        </tr>
        <tr>
            <td style="text-align: center;">5</td>
            <td><strong>Overlap Melewati Toleransi</strong></td>
            <td>11:10 - 12:10 (670 - 730)</td>
            <td>max(0, min(690, 730) - max(600, 670))<br>= max(0, 690 - 670) = <strong>20 menit</strong></td>
            <td class="badge-fail">bentrok</td>
            <td class="badge-fail">Blokir Otomatis</td>
        </tr>
        <tr>
            <td style="text-align: center;">6</td>
            <td><strong>Interval Terkurung (Enclosed)</strong></td>
            <td>10:15 - 11:00 (615 - 660)</td>
            <td>max(0, min(690, 660) - max(600, 615))<br>= max(0, 660 - 615) = <strong>45 menit</strong></td>
            <td class="badge-fail">bentrok</td>
            <td class="badge-fail">Blokir Total</td>
        </tr>
        <tr>
            <td style="text-align: center;">7</td>
            <td><strong>Jadwal Identik Sama</strong></td>
            <td>10:00 - 11:30 (600 - 690)</td>
            <td>max(0, min(690, 690) - max(600, 600))<br>= max(0, 690 - 600) = <strong>90 menit</strong></td>
            <td class="badge-fail">bentrok</td>
            <td class="badge-fail">Blokir Total</td>
        </tr>
        <tr>
            <td style="text-align: center;">8</td>
            <td><strong>Sebelum Jam Buka (&lt; 09:00)</strong></td>
            <td>08:30 - 09:30 (510 - 570)</td>
            <td>Validasi Jam Operasional Salon: Mulai 510 &lt; 540 (09:00 WIB)</td>
            <td class="badge-fail">ditolak</td>
            <td class="badge-fail">Validasi Jam</td>
        </tr>
        <tr>
            <td style="text-align: center;">9</td>
            <td><strong>Melewati Jam Tutup (&gt; 17:00)</strong></td>
            <td>16:30 - 17:30 (990 - 1050)</td>
            <td>Validasi Jam Operasional Salon: Selesai 1050 &gt; 1020 (17:00 WIB)</td>
            <td class="badge-fail">ditolak</td>
            <td class="badge-fail">Validasi Jam</td>
        </tr>
        <tr>
            <td style="text-align: center;">10</td>
            <td><strong>Waktu Masa Lalu Hari Ini</strong></td>
            <td>Jam reservasi &lt; Waktu Saat Ini</td>
            <td>Validasi Waktu Real-Time: Mulai &lt; (Menit Sekarang)</td>
            <td class="badge-fail">ditolak</td>
            <td class="badge-fail">Validasi Waktu</td>
        </tr>
    </tbody>
</table>

<h4 class="sub-section-title">Pengujian Rekomendasi Slot Alternatif (cariSlot)</h4>
<p>
Ketika terjadi status <code>bentrok</code>, algoritma mengeksekusi fungsi pencarian slot alternatif dengan kriteria:
</p>
<ul>
    <li>Mengidentifikasi kandidat slot dalam rentang jam 09:00 s.d. 17:00 dengan interval langkah 15 menit.</li>
    <li>Menghitung selisih jarak absolut terhadap jam yang diminta pengguna: <code>jarak = abs(mulai_kandidat - target_mulai)</code>.</li>
    <li>Mengurutkan slot berdasarkan jarak terdekat dan mengembalikan 3 slot terbaik yang 100% bebas tumpang tindih.</li>
</ul>

<h4 class="sub-section-title">Skenario Simulasi Fungsional Deteksi Bentrok &amp; Greedy Nearest-Slot Search</h4>
<p>
Simulasi otomatis menggunakan PHPUnit dengan jadwal terapis terisi pada satu hari operasional: <strong>R1 (09:30-10:30)</strong>, <strong>R2 (11:00-12:30)</strong>, dan <strong>R3 (14:00-15:00)</strong>.
</p>
<table class="data-table">
    <thead>
        <tr>
            <th style="width: 12%;">ID</th>
            <th style="width: 24%;">Skenario Simulasi</th>
            <th style="width: 30%;">Input Simulasi</th>
            <th style="width: 34%;">Hasil yang Diharapkan</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td><strong>SIM-01</strong></td>
            <td>Deteksi Bentrok Parsial &amp; Toleransi</td>
            <td>Permintaan baru 10:15 - 11:15 (60m)</td>
            <td>Status <code>tunggu</code> (overlap maks 15 menit pada R1/R2).</td>
        </tr>
        <tr>
            <td><strong>SIM-02</strong></td>
            <td>Deteksi Bentrok Keras</td>
            <td>Permintaan baru 11:30 - 12:30 (60m)</td>
            <td>Status <code>bentrok</code> (overlap 60 menit dengan R2).</td>
        </tr>
        <tr>
            <td><strong>SIM-03</strong></td>
            <td>Greedy Nearest-Slot Search</td>
            <td>Durasi 60m, target mulai 11:30 (bentrok R2)</td>
            <td>Mengembalikan 3 slot bebas bentrok terdekat: <strong>12:30-13:30</strong>, <strong>12:45-13:45</strong>, <strong>13:00-14:00</strong>.</td>
        </tr>
        <tr>
            <td><strong>SIM-04</strong></td>
            <td>Abaikan Status Dibatalkan</td>
            <td>Permintaan 15:30 - 16:30 (ada R4 Dibatalkan)</td>
            <td>Status <code>tersedia</code> (overlap = 0 menit).</td>
        </tr>
    </tbody>
</table>

<div class="page-break"></div>

<h3 class="section-title">4. Rencana Pengujian 3: User Acceptance Testing (UAT)</h3>
<p>
Pengujian penerimaan pengguna dilakukan untuk mengukur tingkat kepuasan, kemudahan interaksi, dan kelayakan sistem bagi operasional salon yang sesungguhnya.
</p>

<h4 class="sub-section-title">4.1 Karakteristik Sampel Responden</h4>
<ol>
    <li><strong>Kelompok Pelanggan (15 - 20 Responden):</strong> Wanita muslimah pengguna aktif salon kecantikan (usia 18 - 45 tahun), mencakup mahasiswi dan wanita karir.</li>
    <li><strong>Kelompok Internal Salon (3 - 5 Responden):</strong> Pemilik Azzahra Salon, Admin/Kasir Reservasi, dan Koordinator Terapis.</li>
</ol>

<h4 class="sub-section-title">4.2 Skenario Pengujian Berbasis Tugas (Task Scenarios)</h4>
<table class="data-table">
    <thead>
        <tr>
            <th style="width: 15%;">ID Tugas</th>
            <th style="width: 25%;">Target Pengguna</th>
            <th style="width: 60%;">Instruksi Skenario Uji</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td><strong>Tugas 1</strong></td>
            <td>Pelanggan</td>
            <td>Buka web reservasi, lakukan pendaftaran akun baru, atau lakukan login langsung menggunakan akun Google.</td>
        </tr>
        <tr>
            <td><strong>Tugas 2</strong></td>
            <td>Pelanggan</td>
            <td>Pilih 2 jenis perawatan, tentukan terapis, amati pratinjau ketersediaan slot jam secara langsung, dan kirim reservasi.</td>
        </tr>
        <tr>
            <td><strong>Tugas 3</strong></td>
            <td>Pelanggan</td>
            <td>Lakukan pembayaran via QRIS/Transfer bank dan unggah foto bukti transfer di halaman transaksi.</td>
        </tr>
        <tr>
            <td><strong>Tugas 4</strong></td>
            <td>Admin Salon</td>
            <td>Periksa dashboard admin, telusuri reservasi baru, tinjau bukti transfer, dan konfirmasi reservasi menjadi "Dikonfirmasi".</td>
        </tr>
        <tr>
            <td><strong>Tugas 5</strong></td>
            <td>Admin Salon</td>
            <td>Kelola akun pengguna (coba fitur reset password pelanggan via link WA) dan lakukan hapus massal foto galeri.</td>
        </tr>
    </tbody>
</table>

<h4 class="sub-section-title">4.3 Instrumen Pengukuran System Usability Scale (SUS)</h4>
<p>
Setelah menyelesaikan skenario tugas, responden mengisi 10 instrumen kuesioner baku SUS (Brooke, 1996) dengan skala Likert 1 (Sangat Tidak Setuju) hingga 5 (Sangat Setuju):
</p>

<table class="data-table">
    <thead>
        <tr>
            <th style="width: 8%;">No</th>
            <th style="width: 72%;">Pernyataan Instrumen SUS</th>
            <th style="width: 20%;">Kategori Pertanyaan</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td style="text-align: center;">Q1</td>
            <td>Saya berpikir akan sering menggunakan sistem reservasi Azzahra ini.</td>
            <td style="text-align: center;">Positif (Ganjil)</td>
        </tr>
        <tr>
            <td style="text-align: center;">Q2</td>
            <td>Saya merasa sistem reservasi ini terlalu rumit untuk digunakan.</td>
            <td style="text-align: center;">Negatif (Genap)</td>
        </tr>
        <tr>
            <td style="text-align: center;">Q3</td>
            <td>Saya merasa sistem ini sangat mudah untuk digunakan.</td>
            <td style="text-align: center;">Positif (Ganjil)</td>
        </tr>
        <tr>
            <td style="text-align: center;">Q4</td>
            <td>Saya membutuhkan bantuan dari orang teknis untuk dapat menggunakan sistem ini.</td>
            <td style="text-align: center;">Negatif (Genap)</td>
        </tr>
        <tr>
            <td style="text-align: center;">Q5</td>
            <td>Fitur-fitur di dalam sistem reservasi ini terintegrasi dengan sangat baik.</td>
            <td style="text-align: center;">Positif (Ganjil)</td>
        </tr>
        <tr>
            <td style="text-align: center;">Q6</td>
            <td>Saya merasa ada terlalu banyak hal yang tidak konsisten pada sistem ini.</td>
            <td style="text-align: center;">Negatif (Genap)</td>
        </tr>
        <tr>
            <td style="text-align: center;">Q7</td>
            <td>Saya merasa orang lain akan dapat mempelajari sistem ini dengan sangat cepat.</td>
            <td style="text-align: center;">Positif (Ganjil)</td>
        </tr>
        <tr>
            <td style="text-align: center;">Q8</td>
            <td>Saya merasa sistem ini sangat membingungkan saat pertama kali dioperasikan.</td>
            <td style="text-align: center;">Negatif (Genap)</td>
        </tr>
        <tr>
            <td style="text-align: center;">Q9</td>
            <td>Saya merasa sangat percaya diri saat menggunakan sistem reservasi ini.</td>
            <td style="text-align: center;">Positif (Ganjil)</td>
        </tr>
        <tr>
            <td style="text-align: center;">Q10</td>
            <td>Saya harus membiasakan diri terlebih dahulu sebelum lancar menggunakan sistem ini.</td>
            <td style="text-align: center;">Negatif (Genap)</td>
        </tr>
    </tbody>
</table>

<p>
<strong>Formula Kalkulasi Nilai SUS:</strong><br>
Skor = [ (Skor Q_Ganjil - 1) + (5 - Skor Q_Genap) ] &times; 2.5.<br>
<strong>Target Kelayakan (Acceptance Criteria):</strong> Rata-rata Skor SUS &ge; 70.0 (Kategori <em>Good / Acceptable</em>) dan Zero Overlapping 100%.
</p>

<table class="sign-table">
    <tr>
        <td>
            Mengetahui / Menyetujui:<br>
            Dosen Pembimbing Skripsi,<br><br><br><br>
            <strong><u>Supriyanto, S.T., M.T.</u></strong><br>
            NIP/FPP: ...........................................
        </td>
        <td>
            Yogyakarta, 29 November 2026<br>
            Penyusun / Mahasiswa,<br><br><br><br>
            <strong><u>Muhammad Fahd Afghani Aridloi</u></strong><br>
            NIM: 2000018107
        </td>
    </tr>
</table>

</body>
</html>
HTML;

$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

$outputPath = __DIR__ . '/Dokumen_Rencana_Pengujian_Azzahra.pdf';
file_put_contents($outputPath, $dompdf->output());

echo "PDF berhasil di-generate di: " . $outputPath . " (" . round(filesize($outputPath) / 1024, 2) . " KB)\n";
