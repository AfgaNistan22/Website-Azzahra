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
foreach ([180, 190, 652, 676, 712, 736, 1198] as $idx) {
    $t = '';
    foreach ($xpath->query('.//w:t', $paras->item($idx)) as $n) $t .= $n->nodeValue;
    echo "[$idx]: $t\n";
}
echo "\n--- XML P#1198 ---\n" . $dom->saveXML($paras->item(1198)) . "\n";
echo "\n--- XML T17 tblPr ---\n";
$tables = $xpath->query('//w:tbl');
$t17 = $tables->item(17);
echo $dom->saveXML($xpath->query('./w:tblPr', $t17)->item(0)) . "\n";
