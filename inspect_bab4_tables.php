<?php
$src = 'C:/Users/Asus/.gemini/antigravity/brain/ceb7de9e-2cec-43cf-9067-8686a8bb744d/.user_uploaded/media_1796196162729_7e5eda89.docx';
$zip = new ZipArchive();
$zip->open($src);
$xml = $zip->getFromName('word/document.xml');
$zip->close();

$dom = new DOMDocument();
$dom->loadXML($xml);
$xpath = new DOMXPath($dom);
$xpath->registerNamespace('w', 'http://schemas.openxmlformats.org/wordprocessingml/2006/main');

$paras = $xpath->query('//w:p');
for ($i = 980; $i <= 1165; $i++) {
    $t = '';
    foreach ($xpath->query('.//w:t', $paras->item($i)) as $n) $t .= $n->nodeValue;
    if (stripos($t, 'Tabel') !== false || stripos($t, 'Pengujian') !== false) {
        echo "[$i]: $t\n";
    }
}
$tables = $xpath->query('//w:tbl');
$t17 = $tables->item(17);
echo "\n--- T17 Row 0 ---\n" . $dom->saveXML($xpath->query('./w:tr', $t17)->item(0)) . "\n";
