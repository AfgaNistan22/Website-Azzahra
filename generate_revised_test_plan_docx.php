<?php

function xmlEscape(string $text): string
{
    return htmlspecialchars($text, ENT_XML1 | ENT_QUOTES, 'UTF-8');
}

function p(string $text, bool $bold = false, int $sizeHalfPt = 22, string $align = 'both', int $spaceAfter = 120): string
{
    $b = $bold ? '<w:b/>' : '';
    return '<w:p><w:pPr><w:jc w:val="' . $align . '"/><w:spacing w:after="' . $spaceAfter . '"/></w:pPr>'
        . '<w:r><w:rPr><w:rFonts w:ascii="Times New Roman" w:hAnsi="Times New Roman"/>' . $b . '<w:sz w:val="' . $sizeHalfPt . '"/></w:rPr>'
        . '<w:t xml:space="preserve">' . xmlEscape($text) . '</w:t></w:r></w:p>';
}

function h2(string $text): string
{
    return p($text, true, 26, 'left', 120);
}

function h3(string $text): string
{
    return p($text, true, 23, 'left', 80);
}

function li(string $text, string $prefix = '• '): string
{
    return p($prefix . $text, false, 22, 'both', 60);
}

function table(array $headers, array $rows): string
{
    $tbl = '<w:tbl><w:tblPr>'
        . '<w:tblW w:w="5000" w:type="pct"/>'
        . '<w:tblBorders>'
        . '<w:top w:val="single" w:sz="6" w:space="0" w:color="444444"/>'
        . '<w:left w:val="single" w:sz="6" w:space="0" w:color="444444"/>'
        . '<w:bottom w:val="single" w:sz="6" w:space="0" w:color="444444"/>'
        . '<w:right w:val="single" w:sz="6" w:space="0" w:color="444444"/>'
        . '<w:insideH w:val="single" w:sz="4" w:space="0" w:color="666666"/>'
        . '<w:insideV w:val="single" w:sz="4" w:space="0" w:color="666666"/>'
        . '</w:tblBorders>'
        . '</w:tblPr>';

    // Header row
    $tbl .= '<w:tr>';
    foreach ($headers as $h) {
        $tbl .= '<w:tc><w:tcPr><w:shd w:val="clear" w:color="auto" w:fill="F0E6EA"/></w:tcPr>'
            . p($h, true, 20, 'center', 40)
            . '</w:tc>';
    }
    $tbl .= '</w:tr>';

    // Data rows
    foreach ($rows as $row) {
        $tbl .= '<w:tr>';
        foreach ($row as $i => $cell) {
            $align = ($i === 0 || $i === count($row) - 1) ? 'center' : 'left';
            $tbl .= '<w:tc>' . p($cell, false, 20, $align, 40) . '</w:tc>';
        }
        $tbl .= '</w:tr>';
    }

    $tbl .= '</w:tbl><w:p><w:spacing w:after="120"/></w:p>';
    return $tbl;
}

$body = '';

$body .= h2('Metode Pengujian');
$body .= h3('Black Box Testing');
$body .= p('Black Box Testing digunakan untuk memeriksa fungsi sistem berdasarkan input dan output tanpa menilai struktur internal kode program. Setiap skenario dijalankan, hasil aktual dicatat, kemudian dibandingkan dengan hasil yang diharapkan.');

$body .= h3('Pengujian Algoritma Interval');
$body .= p('Pengujian algoritma interval dilakukan dengan memberikan beberapa kombinasi waktu mulai, waktu selesai, durasi perawatan, tanggal, dan pegawai. Sistem diuji untuk menentukan apakah reservasi baru dapat diterima atau harus ditolak karena bertabrakan atau tidak memenuhi jeda toleransi 15 menit.');

$body .= h3('User Acceptance Testing (UAT)');
$body .= p('UAT direncanakan dengan melibatkan pengguna sasaran, misalnya admin atau pegawai Azzahra Salon dan Spa Muslimah. Pengguna mencoba tugas-tugas utama pada sistem dan memberikan penilaian mengenai kemudahan penggunaan serta kesesuaian alur reservasi dengan kebutuhan. UAT dilakukan setelah fungsi utama siap diuji. Hasilnya dicatat sebagai umpan balik pengguna.');

$body .= h2('Rencana Kasus Pengujian Black Box');
$body .= table(
    ['ID', 'Skenario', 'Hasil yang Diharapkan', 'Status'],
    [
        ['BB-01', 'Login menggunakan kredensial yang benar', 'Pengguna berhasil masuk sesuai hak akses.', 'Belum diuji'],
        ['BB-02', 'Login menggunakan kredensial yang salah', 'Sistem menolak login dan menampilkan pesan kesalahan.', 'Belum diuji'],
        ['BB-03', 'Membuat reservasi dengan data lengkap dan jadwal tersedia', 'Reservasi tersimpan dengan data yang sesuai.', 'Belum diuji'],
        ['BB-04', 'Membuat reservasi tanpa memilih layanan', 'Sistem menolak dan menampilkan validasi yang sesuai.', 'Belum diuji'],
        ['BB-05', 'Memilih layanan dengan durasi tertentu', 'Waktu selesai dihitung berdasarkan durasi layanan yang dipilih.', 'Belum diuji'],
        ['BB-06', 'Memilih jadwal di luar jam operasional', 'Sistem menolak jadwal yang tidak memenuhi jam operasional.', 'Belum diuji'],
        ['BB-07', 'Mengubah reservasi yang masih boleh diubah', 'Perubahan tersimpan setelah validasi jadwal dijalankan kembali.', 'Belum diuji'],
        ['BB-08', 'Melihat riwayat reservasi', 'Sistem menampilkan data riwayat sesuai data/filter yang dipilih.', 'Belum diuji'],
    ]
);

$body .= h2('Rencana Kasus Pengujian Algoritma Interval dan Zero Overlapping');
$body .= p('Skenario berikut menggunakan reservasi lama pada tanggal yang sama dan pegawai/capster A dengan interval 09.00–10.00. Diasumsikan toleransi 15 menit merupakan jeda minimum antara reservasi. Oleh karena itu, reservasi baru yang dimulai sebelum pukul 10.15 atau yang berakhir setelah pukul 08.45 tidak memenuhi jeda 15 menit terhadap reservasi lama.');

$body .= table(
    ['ID', 'Reservasi Lama', 'Reservasi Baru', 'Hasil yang Diharapkan', 'Status'],
    [
        ['AI-01', 'Capster A; 09.00–10.00', 'Capster A; 10.15–11.15', 'Diterima; jeda tepat 15 menit.', 'Belum diuji'],
        ['AI-02', 'Capster A; 09.00–10.00', 'Capster A; 10.14–11.14', 'Ditolak; jeda hanya 14 menit.', 'Belum diuji'],
        ['AI-03', 'Capster A; 09.00–10.00', 'Capster A; 09.30–10.30', 'Ditolak; interval bertumpang tindih.', 'Belum diuji'],
        ['AI-04', 'Capster A; 09.00–10.00', 'Capster A; 09.00–10.00', 'Ditolak; interval sama/bertumpang tindih.', 'Belum diuji'],
        ['AI-05', 'Capster A; 09.00–10.00', 'Capster A; 08.00–08.45', 'Diterima; jeda tepat 15 menit sebelum reservasi lama.', 'Belum diuji'],
        ['AI-06', 'Capster A; 09.00–10.00', 'Capster A; 08.00–08.46', 'Ditolak; jeda hanya 14 menit sebelum reservasi lama.', 'Belum diuji'],
        ['AI-07', 'Capster A; 09.00–10.00', 'Capster A; 10.30–11.30', 'Diterima; jeda lebih dari 15 menit.', 'Belum diuji'],
        ['AI-08', 'Capster A; 09.00–10.00', 'Capster B; 09.30–10.30', 'Diterima berdasarkan validasi per pegawai, jika tidak ada batasan sumber daya lain.', 'Belum diuji'],
        ['AI-09', 'Capster A; 09.00–10.00', 'Capster A; 11.00–12.30 (durasi 90 menit)', 'Diterima; durasi dihitung dan jeda memenuhi batas.', 'Belum diuji'],
        ['AI-10', 'Capster A; 09.00–10.00', 'Capster A; 10.15–11.45 (durasi 90 menit)', 'Diterima; waktu selesai mengikuti durasi 90 menit.', 'Belum diuji'],
    ]
);

$body .= p('Catatan interpretasi: skenario AI-05 dan AI-06 menguji jeda sebelum reservasi lama. Apabila kode aplikasi hanya menerapkan toleransi setelah reservasi lama, kedua skenario tersebut harus diubah agar sama persis dengan aturan pada implementasi.');

$body .= h2('Skenario Simulasi Pengujian Fungsional Algoritma Deteksi Bentrok & Greedy Nearest-Slot Search');
$body .= p('Simulasi fungsional dilakukan untuk menguji secara langsung fungsi deteksi bentrok (cekKetersediaan) dan algoritma greedy nearest-slot search (cariSlot) pada jadwal terapis terisi dalam satu hari operasional (09.00–17.00 WIB): R1 (09.30–10.30), R2 (11.00–12.30), R3 (14.00–15.00), dan R4 (15.30–16.30, Dibatalkan).');

$body .= table(
    ['ID', 'Skenario Simulasi', 'Input Simulasi', 'Hasil Aktual Sistem', 'Status'],
    [
        ['SIM-01', 'Deteksi Bentrok Parsial & Toleransi', 'Permintaan baru 10.15–11.15 (60 menit)', 'Status tunggu, wait=15m (sesuai batas toleransi).', 'LULUS'],
        ['SIM-02', 'Deteksi Bentrok Keras', 'Permintaan baru 11.30–12.30 (60 menit)', 'Status bentrok, overlap=60m terhadap R2.', 'LULUS'],
        ['SIM-03', 'Greedy Nearest-Slot Search', 'Durasi 60 menit, target mulai 11.30 (bentrok R2)', 'Rekomendasi 3 slot bebas bentrok terdekat: 12.30–13.30, 12.45–13.45, 13.00–14.00.', 'LULUS'],
        ['SIM-04', 'Abaikan Reservasi Dibatalkan', 'Permintaan 15.30–16.30 (ada R4 Dibatalkan)', 'Status tersedia, overlap=0m.', 'LULUS'],
    ]
);

$body .= h2('Rencana User Acceptance Testing (UAT)');
$body .= p('UAT dilakukan dengan meminta pengguna sasaran mencoba sistem. Pengguna dapat memberi penilaian, misalnya menggunakan pilihan Sangat Setuju, Setuju, Netral, Tidak Setuju, dan Sangat Tidak Setuju, serta menuliskan komentar atau kendala.');

$body .= table(
    ['ID', 'Pernyataan UAT'],
    [
        ['UAT-01', 'Saya dapat login dan memahami halaman utama aplikasi.'],
        ['UAT-02', 'Saya dapat menemukan data pelanggan dan layanan perawatan yang dibutuhkan.'],
        ['UAT-03', 'Saya dapat memilih pegawai/capster, tanggal, dan waktu reservasi.'],
        ['UAT-04', 'Informasi ketika jadwal tidak tersedia atau bentrok mudah dipahami.'],
        ['UAT-05', 'Informasi detail dan status reservasi mudah dipahami.'],
        ['UAT-06', 'Secara keseluruhan, alur reservasi mudah digunakan untuk kebutuhan operasional.'],
    ]
);

$body .= h2('Kriteria Keberhasilan');
$body .= li('Fungsi yang diuji memberikan hasil aktual sesuai hasil yang diharapkan.');
$body .= li('Sistem menghitung waktu selesai berdasarkan total durasi layanan yang dipilih.');
$body .= li('Sistem menolak reservasi pada pegawai yang sama apabila interval bertumpang tindih atau jedanya kurang dari 15 menit.');
$body .= li('Sistem dapat menerima reservasi pada pegawai yang sama apabila jeda memenuhi batas minimum 15 menit dan tidak melanggar aturan lainnya.');
$body .= li('Sistem tidak menandai reservasi pada pegawai berbeda sebagai bentrok hanya karena waktunya bersamaan, sesuai ruang lingkup validasi per pegawai.');
$body .= li('Hasil UAT dan masukan pengguna terdokumentasi untuk menjadi bahan evaluasi.');

$body .= h2('Tahapan Pelaksanaan Pengujian');
$body .= li('Memastikan aplikasi dapat dijalankan dan menyiapkan akun serta data uji.', '1. ');
$body .= li('Memastikan aturan jam operasional, durasi perawatan, status reservasi yang memblokir jadwal, serta penerapan toleransi 15 menit.', '2. ');
$body .= li('Menjalankan Black Box Testing pada fitur yang termasuk ruang lingkup.', '3. ');
$body .= li('Menjalankan seluruh skenario algoritma interval pada tanggal dan pegawai yang ditentukan.', '4. ');
$body .= li('Melibatkan admin atau pegawai sebagai responden UAT setelah fungsi utama siap.', '5. ');
$body .= li('Mencatat input, hasil yang diharapkan, hasil aktual, status lulus/gagal, dan bukti tangkapan layar.', '6. ');
$body .= li('Memperbaiki temuan dan menguji ulang kasus yang belum berhasil.', '7. ');

$documentXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
    . '<w:document xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main">'
    . '<w:body>' . $body . '<w:sectPr><w:pgSz w:w="11906" w:h="16838"/><w:pgMar w:top="1440" w:right="1440" w:bottom="1440" w:left="1440"/></w:sectPr></w:body>'
    . '</w:document>';

$contentTypesXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
    . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
    . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
    . '<Default Extension="xml" ContentType="application/xml"/>'
    . '<Override PartName="/word/document.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.document.main+xml"/>'
    . '</Types>';

$relsXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
    . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
    . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="word/document.xml"/>'
    . '</Relationships>';

$outputPath = __DIR__ . '/Dokumen_Rencana_Pengujian_Revisi.docx';
$zip = new ZipArchive();
if ($zip->open($outputPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
    fwrite(STDERR, "Gagal membuat file DOCX\n");
    exit(1);
}

$zip->addFromString('[Content_Types].xml', $contentTypesXml);
$zip->addFromString('_rels/.rels', $relsXml);
$zip->addFromString('word/document.xml', $documentXml);
$zip->close();

echo "DOCX berhasil dibuat di: " . $outputPath . " (" . round(filesize($outputPath) / 1024, 2) . " KB)\n";
