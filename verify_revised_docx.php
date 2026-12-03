<?php
$dst = __DIR__ . '/Skripsi_Revisi_Lengkap_Muhammad_Fahd_Afghani.docx';
$zip = new ZipArchive();
if ($zip->open($dst) !== true) {
    fwrite(STDERR, "Gagal membuka DOCX\n");
    exit(1);
}
$xml = $zip->getFromName('word/document.xml');
$zip->close();

libxml_use_internal_errors(true);
$dom = new DOMDocument();
$ok = $dom->loadXML($xml);
if (!$ok) {
    foreach (libxml_get_errors() as $err) {
        echo "XML Error: " . $err->message . "\n";
    }
    exit(1);
}

$xpath = new DOMXPath($dom);
$xpath->registerNamespace('w', 'http://schemas.openxmlformats.org/wordprocessingml/2006/main');

$fullText = '';
foreach ($xpath->query('//w:p') as $p) {
    $pTxt = '';
    foreach ($xpath->query('.//w:t', $p) as $t) {
        $pTxt .= $t->nodeValue;
    }
    $fullText .= $pTxt . "\n";
}

$mustContain = [
    'Judul Skripsi  : Penerapan Algoritma Interval',
    'Yogyakarta, 02 Desember 2026',
    '09.00 hingga 17.00 WIB',
    'Sistem Operasi',
    'Structured Query Language',
    'menit 540',
    'maksimal 32 iterasi untuk rentang 8 jam',
    'A. A. Prasha',
    'Kemudahan penggunaan antarmuka',
    '93',
    'Simulasi Pengujian Fungsional Algoritma Deteksi Bentrok dan Greedy Nearest-Slot Search',
    'SIM-01',
    'SIM-04',
];

$mustNotContain = [
    '08.00 hingga 17.00 WIB',
    'Ssitem Operasi',
    'A. A. Prsaha',
    '04 Januari 2021',
    '>15> 15',
];

echo "XML valid: YES\n";
echo "Total tables: " . $xpath->query('//w:tbl')->length . "\n";

$errors = 0;
foreach ($mustContain as $m) {
    $found = strpos($fullText, $m) !== false;
    echo ($found ? "[OK]" : "[MISSING]") . " contains: $m\n";
    if (!$found) $errors++;
}
foreach ($mustNotContain as $m) {
    $found = strpos($fullText, $m) !== false;
    echo (!$found ? "[OK]" : "[STILL PRESENT]") . " absent: $m\n";
    if ($found) $errors++;
}

exit($errors > 0 ? 1 : 0);
