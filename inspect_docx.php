<?php
$src = 'C:/Users/Asus/.gemini/antigravity/brain/ceb7de9e-2cec-43cf-9067-8686a8bb744d/.user_uploaded/media_1796196162729_7e5eda89.docx';
$zip = new ZipArchive();
if ($zip->open($src) !== true) {
    exit("Cannot open zip\n");
}
$xml = $zip->getFromName('word/document.xml');
$zip->close();

$dom = new DOMDocument();
$dom->loadXML($xml);
$xpath = new DOMXPath($dom);
$xpath->registerNamespace('w', 'http://schemas.openxmlformats.org/wordprocessingml/2006/main');

$needles = [
    '08.00 hingga 17.00',
    'Ssitem Operasi',
    'RDBMS',
    'Tabel 3.2',
    'Tabel 3.3.2',
    'Tabel 3.4.1',
    'Tabel 3.4.2',
    'menit 56',
    '560',
    '>15',
    'hitungTotalDurasi',
    'hitungOverlap',
    'cariAlternatif',
    'Tabel 4.4',
    'Persentase=',
    'Prsaha',
    '04 Januari 2021',
    'Judul Tesis',
    'Pengujian Validitas Jadwal (Zero Overlapping)',
    'Pengujian User Acceptance Test (UAT)',
];

$paras = $xpath->query('//w:p');
foreach ($paras as $idx => $p) {
    $text = '';
    foreach ($xpath->query('.//w:t', $p) as $t) {
        $text .= $t->nodeValue;
    }
    foreach ($needles as $n) {
        if (stripos($text, $n) !== false) {
            echo "[P#$idx] ($n): " . mb_substr($text, 0, 200) . "\n";
        }
    }
}

$tables = $xpath->query('//w:tbl');
echo "\nTotal tables: " . $tables->length . "\n";
foreach ($tables as $tIdx => $tbl) {
    $rows = $xpath->query('./w:tr', $tbl);
    $firstRowText = '';
    if ($rows->length > 0) {
        foreach ($xpath->query('.//w:t', $rows->item(0)) as $t) {
            $firstRowText .= $t->nodeValue . ' | ';
        }
    }
    echo "[T#$tIdx] rows={$rows->length} | header=" . mb_substr($firstRowText, 0, 140) . "\n";
}
