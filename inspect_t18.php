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

$tables = $xpath->query('//w:tbl');
$t18 = $tables->item(18);
echo "=== T18 Row 1 XML ===\n";
$rows18 = $xpath->query('./w:tr', $t18);
echo $dom->saveXML($rows18->item(1)) . "\n";
echo "=== T18 Row 6 XML ===\n";
echo $dom->saveXML($rows18->item(6)) . "\n";
