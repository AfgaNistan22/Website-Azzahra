<?php

require __DIR__ . '/vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

$options = new Options();
$options->set('isHtml5ParserEnabled', true);
$options->set('isRemoteEnabled', true);
$options->set('defaultFont', 'Times-Roman');

$dompdf = new Dompdf($options);

$html = <<<'HTML'
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Rencana Pengujian (Revisi)</title>
<style>
    @page {
        margin: 22mm 20mm 22mm 20mm;
    }
    body {
        font-family: 'Times-Roman', 'Times New Roman', serif;
        font-size: 11pt;
        line-height: 1.45;
        color: #111111;
    }
    h2 {
        font-size: 13pt;
        font-weight: bold;
        margin: 14px 0 6px 0;
        color: #000000;
    }
    h3 {
        font-size: 11.5pt;
        font-weight: bold;
        margin: 10px 0 4px 0;
        color: #000000;
    }
    p {
        margin: 0 0 8px 0;
        text-align: justify;
    }
    ul, ol {
        margin: 0 0 10px 22px;
        padding: 0;
    }
    li {
        margin-bottom: 4px;
        text-align: justify;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        margin: 8px 0 12px 0;
        font-size: 9.5pt;
    }
    th {
        background-color: #f0e6ea;
        color: #000000;
        font-weight: bold;
        padding: 6px 6px;
        border: 1px solid #444444;
        text-align: center;
    }
    td {
        padding: 5px 6px;
        border: 1px solid #444444;
        vertical-align: top;
    }
    .center {
        text-align: center;
    }
    .note {
        font-size: 10pt;
        margin: 6px 0 12px 0;
        text-align: justify;
    }
    .pass {
        color: #0d6832;
        font-weight: bold;
    }
    .page-break {
        page-break-after: always;
    }
</style>
</head>
<body>

<h2>Metode Pengujian</h2>

<h3>Black Box Testing</h3>
<p>
Black Box Testing digunakan untuk memeriksa fungsi sistem berdasarkan input dan output tanpa menilai struktur internal kode program. Setiap skenario dijalankan, hasil aktual dicatat, kemudian dibandingkan dengan hasil yang diharapkan.
</p>

<h3>Pengujian Algoritma Interval</h3>
<p>
Pengujian algoritma interval dilakukan dengan memberikan beberapa kombinasi waktu mulai, waktu selesai, durasi perawatan, tanggal, dan pegawai. Sistem diuji untuk menentukan apakah reservasi baru dapat diterima atau harus ditolak karena bertabrakan atau tidak memenuhi jeda toleransi 15 menit.
</p>

<h3>User Acceptance Testing (UAT)</h3>
<p>
UAT direncanakan dengan melibatkan pengguna sasaran, misalnya admin atau pegawai Azzahra Salon dan Spa Muslimah. Pengguna mencoba tugas-tugas utama pada sistem dan memberikan penilaian mengenai kemudahan penggunaan serta kesesuaian alur reservasi dengan kebutuhan. UAT dilakukan setelah fungsi utama siap diuji. Hasilnya dicatat sebagai umpan balik pengguna.
</p>

<h2>Rencana Kasus Pengujian Black Box</h2>
<table>
    <thead>
        <tr>
            <th style="width: 12%;">ID</th>
            <th style="width: 34%;">Skenario</th>
            <th style="width: 38%;">Hasil yang Diharapkan</th>
            <th style="width: 16%;">Status</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td class="center">BB-01</td>
            <td>Login menggunakan kredensial yang benar</td>
            <td>Pengguna berhasil masuk sesuai hak akses.</td>
            <td class="center">Belum diuji</td>
        </tr>
        <tr>
            <td class="center">BB-02</td>
            <td>Login menggunakan kredensial yang salah</td>
            <td>Sistem menolak login dan menampilkan pesan kesalahan.</td>
            <td class="center">Belum diuji</td>
        </tr>
        <tr>
            <td class="center">BB-03</td>
            <td>Membuat reservasi dengan data lengkap dan jadwal tersedia</td>
            <td>Reservasi tersimpan dengan data yang sesuai.</td>
            <td class="center">Belum diuji</td>
        </tr>
        <tr>
            <td class="center">BB-04</td>
            <td>Membuat reservasi tanpa memilih layanan</td>
            <td>Sistem menolak dan menampilkan validasi yang sesuai.</td>
            <td class="center">Belum diuji</td>
        </tr>
        <tr>
            <td class="center">BB-05</td>
            <td>Memilih layanan dengan durasi tertentu</td>
            <td>Waktu selesai dihitung berdasarkan durasi layanan yang dipilih.</td>
            <td class="center">Belum diuji</td>
        </tr>
        <tr>
            <td class="center">BB-06</td>
            <td>Memilih jadwal di luar jam operasional</td>
            <td>Sistem menolak jadwal yang tidak memenuhi jam operasional.</td>
            <td class="center">Belum diuji</td>
        </tr>
        <tr>
            <td class="center">BB-07</td>
            <td>Mengubah reservasi yang masih boleh diubah</td>
            <td>Perubahan tersimpan setelah validasi jadwal dijalankan kembali.</td>
            <td class="center">Belum diuji</td>
        </tr>
        <tr>
            <td class="center">BB-08</td>
            <td>Melihat riwayat reservasi</td>
            <td>Sistem menampilkan data riwayat sesuai data/filter yang dipilih.</td>
            <td class="center">Belum diuji</td>
        </tr>
    </tbody>
</table>

<div class="page-break"></div>

<h2>Rencana Kasus Pengujian Algoritma Interval dan Zero Overlapping</h2>
<p>
Skenario berikut menggunakan reservasi lama pada tanggal yang sama dan pegawai/capster A dengan interval 09.00–10.00. Diasumsikan toleransi 15 menit merupakan jeda minimum antara reservasi. Oleh karena itu, reservasi baru yang dimulai sebelum pukul 10.15 atau yang berakhir setelah pukul 08.45 tidak memenuhi jeda 15 menit terhadap reservasi lama.
</p>

<table>
    <thead>
        <tr>
            <th style="width: 10%;">ID</th>
            <th style="width: 22%;">Reservasi Lama</th>
            <th style="width: 26%;">Reservasi Baru</th>
            <th style="width: 28%;">Hasil yang Diharapkan</th>
            <th style="width: 14%;">Status</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td class="center">AI-01</td>
            <td>Capster A; 09.00–10.00</td>
            <td>Capster A; 10.15–11.15</td>
            <td>Diterima; jeda tepat 15 menit.</td>
            <td class="center">Belum diuji</td>
        </tr>
        <tr>
            <td class="center">AI-02</td>
            <td>Capster A; 09.00–10.00</td>
            <td>Capster A; 10.14–11.14</td>
            <td>Ditolak; jeda hanya 14 menit.</td>
            <td class="center">Belum diuji</td>
        </tr>
        <tr>
            <td class="center">AI-03</td>
            <td>Capster A; 09.00–10.00</td>
            <td>Capster A; 09.30–10.30</td>
            <td>Ditolak; interval bertumpang tindih.</td>
            <td class="center">Belum diuji</td>
        </tr>
        <tr>
            <td class="center">AI-04</td>
            <td>Capster A; 09.00–10.00</td>
            <td>Capster A; 09.00–10.00</td>
            <td>Ditolak; interval sama/bertumpang tindih.</td>
            <td class="center">Belum diuji</td>
        </tr>
        <tr>
            <td class="center">AI-05</td>
            <td>Capster A; 09.00–10.00</td>
            <td>Capster A; 08.00–08.45</td>
            <td>Diterima; jeda tepat 15 menit sebelum reservasi lama.</td>
            <td class="center">Belum diuji</td>
        </tr>
        <tr>
            <td class="center">AI-06</td>
            <td>Capster A; 09.00–10.00</td>
            <td>Capster A; 08.00–08.46</td>
            <td>Ditolak; jeda hanya 14 menit sebelum reservasi lama.</td>
            <td class="center">Belum diuji</td>
        </tr>
        <tr>
            <td class="center">AI-07</td>
            <td>Capster A; 09.00–10.00</td>
            <td>Capster A; 10.30–11.30</td>
            <td>Diterima; jeda lebih dari 15 menit.</td>
            <td class="center">Belum diuji</td>
        </tr>
        <tr>
            <td class="center">AI-08</td>
            <td>Capster A; 09.00–10.00</td>
            <td>Capster B; 09.30–10.30</td>
            <td>Diterima berdasarkan validasi per pegawai, jika tidak ada batasan sumber daya lain.</td>
            <td class="center">Belum diuji</td>
        </tr>
        <tr>
            <td class="center">AI-09</td>
            <td>Capster A; 09.00–10.00</td>
            <td>Capster A; 11.00–12.30 (durasi 90 menit)</td>
            <td>Diterima; durasi dihitung dan jeda memenuhi batas.</td>
            <td class="center">Belum diuji</td>
        </tr>
        <tr>
            <td class="center">AI-10</td>
            <td>Capster A; 09.00–10.00</td>
            <td>Capster A; 10.15–11.45 (durasi 90 menit)</td>
            <td>Diterima; waktu selesai mengikuti durasi 90 menit.</td>
            <td class="center">Belum diuji</td>
        </tr>
    </tbody>
</table>

<p class="note">
<strong>Catatan interpretasi:</strong> skenario AI-05 dan AI-06 menguji jeda sebelum reservasi lama. Apabila kode aplikasi hanya menerapkan toleransi setelah reservasi lama, kedua skenario tersebut harus diubah agar sama persis dengan aturan pada implementasi.
</p>

<h2>Skenario Simulasi Pengujian Fungsional Algoritma Deteksi Bentrok &amp; Greedy Nearest-Slot Search</h2>
<p>
Simulasi fungsional dilakukan untuk menguji secara langsung fungsi deteksi bentrok (<code>cekKetersediaan</code>) dan algoritma <em>greedy nearest-slot search</em> (<code>cariSlot</code>) pada jadwal terapis terisi dalam satu hari operasional (09.00–17.00 WIB): <strong>R1 (09.30–10.30)</strong>, <strong>R2 (11.00–12.30)</strong>, <strong>R3 (14.00–15.00)</strong>, dan <strong>R4 (15.30–16.30, Dibatalkan)</strong>.
</p>

<table>
    <thead>
        <tr>
            <th style="width: 10%;">ID</th>
            <th style="width: 26%;">Skenario Simulasi</th>
            <th style="width: 24%;">Input Simulasi</th>
            <th style="width: 28%;">Hasil Aktual Sistem</th>
            <th style="width: 12%;">Status</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td class="center">SIM-01</td>
            <td>Deteksi Bentrok Parsial &amp; Toleransi</td>
            <td>Permintaan baru 10.15–11.15 (60 menit)</td>
            <td>Status <code>tunggu</code>, <code>wait=15m</code> (sesuai batas toleransi).</td>
            <td class="center pass">LULUS</td>
        </tr>
        <tr>
            <td class="center">SIM-02</td>
            <td>Deteksi Bentrok Keras</td>
            <td>Permintaan baru 11.30–12.30 (60 menit)</td>
            <td>Status <code>bentrok</code>, <code>overlap=60m</code> terhadap R2.</td>
            <td class="center pass">LULUS</td>
        </tr>
        <tr>
            <td class="center">SIM-03</td>
            <td>Greedy Nearest-Slot Search</td>
            <td>Durasi 60 menit, target mulai 11.30 (bentrok R2)</td>
            <td>Rekomendasi 3 slot bebas bentrok terdekat: <strong>12.30–13.30</strong>, <strong>12.45–13.45</strong>, <strong>13.00–14.00</strong>.</td>
            <td class="center pass">LULUS</td>
        </tr>
        <tr>
            <td class="center">SIM-04</td>
            <td>Abaikan Reservasi Dibatalkan</td>
            <td>Permintaan 15.30–16.30 (ada R4 Dibatalkan)</td>
            <td>Status <code>tersedia</code>, <code>overlap=0m</code>.</td>
            <td class="center pass">LULUS</td>
        </tr>
    </tbody>
</table>

<div class="page-break"></div>

<h2>Rencana User Acceptance Testing (UAT)</h2>
<p>
UAT dilakukan dengan meminta pengguna sasaran mencoba sistem. Pengguna dapat memberi penilaian, misalnya menggunakan pilihan Sangat Setuju, Setuju, Netral, Tidak Setuju, dan Sangat Tidak Setuju, serta menuliskan komentar atau kendala.
</p>

<table>
    <thead>
        <tr>
            <th style="width: 18%;">ID</th>
            <th style="width: 82%;">Pernyataan UAT</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td class="center">UAT-01</td>
            <td>Saya dapat login dan memahami halaman utama aplikasi.</td>
        </tr>
        <tr>
            <td class="center">UAT-02</td>
            <td>Saya dapat menemukan data pelanggan dan layanan perawatan yang dibutuhkan.</td>
        </tr>
        <tr>
            <td class="center">UAT-03</td>
            <td>Saya dapat memilih pegawai/capster, tanggal, dan waktu reservasi.</td>
        </tr>
        <tr>
            <td class="center">UAT-04</td>
            <td>Informasi ketika jadwal tidak tersedia atau bentrok mudah dipahami.</td>
        </tr>
        <tr>
            <td class="center">UAT-05</td>
            <td>Informasi detail dan status reservasi mudah dipahami.</td>
        </tr>
        <tr>
            <td class="center">UAT-06</td>
            <td>Secara keseluruhan, alur reservasi mudah digunakan untuk kebutuhan operasional.</td>
        </tr>
    </tbody>
</table>

<h2>Kriteria Keberhasilan</h2>
<ul>
    <li>Fungsi yang diuji memberikan hasil aktual sesuai hasil yang diharapkan.</li>
    <li>Sistem menghitung waktu selesai berdasarkan total durasi layanan yang dipilih.</li>
    <li>Sistem menolak reservasi pada pegawai yang sama apabila interval bertumpang tindih atau jedanya kurang dari 15 menit.</li>
    <li>Sistem dapat menerima reservasi pada pegawai yang sama apabila jeda memenuhi batas minimum 15 menit dan tidak melanggar aturan lainnya.</li>
    <li>Sistem tidak menandai reservasi pada pegawai berbeda sebagai bentrok hanya karena waktunya bersamaan, sesuai ruang lingkup validasi per pegawai.</li>
    <li>Hasil UAT dan masukan pengguna terdokumentasi untuk menjadi bahan evaluasi.</li>
</ul>

<h2>Tahapan Pelaksanaan Pengujian</h2>
<ol>
    <li>Memastikan aplikasi dapat dijalankan dan menyiapkan akun serta data uji.</li>
    <li>Memastikan aturan jam operasional, durasi perawatan, status reservasi yang memblokir jadwal, serta penerapan toleransi 15 menit.</li>
    <li>Menjalankan Black Box Testing pada fitur yang termasuk ruang lingkup.</li>
    <li>Menjalankan seluruh skenario algoritma interval pada tanggal dan pegawai yang ditentukan.</li>
    <li>Melibatkan admin atau pegawai sebagai responden UAT setelah fungsi utama siap.</li>
    <li>Mencatat input, hasil yang diharapkan, hasil aktual, status lulus/gagal, dan bukti tangkapan layar.</li>
    <li>Memperbaiki temuan dan menguji ulang kasus yang belum berhasil.</li>
</ol>

</body>
</html>
HTML;

$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

$outputPath = __DIR__ . '/Dokumen_Rencana_Pengujian_Revisi.pdf';
file_put_contents($outputPath, $dompdf->output());

echo "PDF revisi berhasil dibuat di: " . $outputPath . " (" . round(filesize($outputPath) / 1024, 2) . " KB)\n";
