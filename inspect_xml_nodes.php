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
foreach ([328, 329, 410, 683, 925, 1001, 1114, 1115, 1116, 1161, 1169] as $idx) {
    echo "=== XML P#$idx ===\n";
    echo $dom->saveXML($paras->item($idx)) . "\n\n";
}
