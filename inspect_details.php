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
$ranges = [[172, 220], [324, 336], [900, 960], [1112, 1170]];
foreach ($ranges as [$start, $end]) {
    echo "=== PARAGRAPHS $start..$end ===\n";
    for ($i = $start; $i <= $end && $i < $paras->length; $i++) {
        $text = '';
        foreach ($xpath->query('.//w:t', $paras->item($i)) as $t) {
            $text .= $t->nodeValue;
        }
        echo "[$i]: $text\n";
    }
}

$tables = $xpath->query('//w:tbl');
echo "\n=== TABLE T#18 ===\n";
$t18 = $tables->item(18);
foreach ($xpath->query('./w:tr', $t18) as $rIdx => $tr) {
    $cells = [];
    foreach ($xpath->query('./w:tc', $tr) as $tc) {
        $ct = '';
        foreach ($xpath->query('.//w:t', $tc) as $t) $ct .= $t->nodeValue;
        $cells[] = $ct;
    }
    echo "Row $rIdx: " . implode(' | ', $cells) . "\n";
}
