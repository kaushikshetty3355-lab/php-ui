<?php
require_once 'db.php';
require_login();

$rows = db_all($conn,
    'SELECT p.id, p.property_name, p.location, p.price, p.property_type, u.full_name
     FROM properties p LEFT JOIN users u ON u.id = p.user_id ORDER BY p.id');

function pdf_text($s, int $max = 0): string
{
    $s = trim(preg_replace('/\s+/', ' ', (string)$s));
    if ($max > 0) {
        $s = function_exists('mb_strimwidth') ? mb_strimwidth($s, 0, $max, '...', 'UTF-8')
                                              : (strlen($s) > $max ? substr($s, 0, $max - 3) . '...' : $s);
    }
    $c = function_exists('iconv') ? @iconv('UTF-8', 'windows-1252//TRANSLIT//IGNORE', $s) : false;
    if ($c === false) { $c = preg_replace('/[^\x20-\x7E]/', '?', $s); }
    return str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $c);
}
function pdf_put(string $font, int $size, int $x, int $y, string $text): string
{
    return "BT /$font $size Tf $x $y Td ($text) Tj ET\n";
}

$perPage = 42;
$chunks  = $rows ? array_chunk($rows, $perPage) : [[]];
$total   = count($chunks);
$pages   = [];

foreach ($chunks as $i => $chunk) {
    $c = '';
    $c .= pdf_put('F2', 16, 40, 800, 'Real Estate Property Portal - Property List');
    $c .= pdf_put('F1', 9, 40, 784, 'Generated: ' . date('d M Y, H:i') . '   |   Total properties: ' . count($rows));
    $y = 758;
    $c .= pdf_put('F2', 9, 40, $y, 'ID') . pdf_put('F2', 9, 75, $y, 'Property Name')
        . pdf_put('F2', 9, 250, $y, 'Location') . pdf_put('F2', 9, 385, $y, 'Type')
        . pdf_put('F2', 9, 465, $y, 'Price (Rs.)');
    $c .= "0.8 w 40 " . ($y - 5) . " m 555 " . ($y - 5) . " l S\n";
    $y -= 20;
    foreach ($chunk as $r) {
        $c .= pdf_put('F1', 9, 40, $y, pdf_text($r['id']))
            . pdf_put('F1', 9, 75, $y, pdf_text($r['property_name'], 36))
            . pdf_put('F1', 9, 250, $y, pdf_text($r['location'], 28))
            . pdf_put('F1', 9, 385, $y, pdf_text($r['property_type'], 16))
            . pdf_put('F1', 9, 465, $y, pdf_text(number_format((float)$r['price'], 2)));
        $y -= 16;
    }
    if (!$rows) { $c .= pdf_put('F1', 10, 40, $y, 'No properties found.'); }
    $c .= pdf_put('F1', 8, 270, 25, 'Page ' . ($i + 1) . ' of ' . $total);
    $pages[] = $c;
}

$objs = [];
$objs[1] = '<< /Type /Catalog /Pages 2 0 R >>';
$kids = [];
for ($i = 0; $i < $total; $i++) { $kids[] = (5 + 2 * $i) . ' 0 R'; }
$objs[2] = '<< /Type /Pages /Kids [' . implode(' ', $kids) . '] /Count ' . $total . ' >>';
$objs[3] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>';
$objs[4] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold /Encoding /WinAnsiEncoding >>';
foreach ($pages as $i => $content) {
    $pid = 5 + 2 * $i;
    $cid = $pid + 1;
    $objs[$pid] = "<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Resources << /Font << /F1 3 0 R /F2 4 0 R >> >> /Contents $cid 0 R >>";
    $objs[$cid] = '<< /Length ' . strlen($content) . " >>\nstream\n" . $content . 'endstream';
}

$pdf = "%PDF-1.4\n";
$offsets = [];
ksort($objs);
foreach ($objs as $num => $body) {
    $offsets[$num] = strlen($pdf);
    $pdf .= "$num 0 obj\n$body\nendobj\n";
}
$xref = strlen($pdf);
$max  = max(array_keys($objs));
$pdf .= "xref\n0 " . ($max + 1) . "\n0000000000 65535 f \n";
for ($n = 1; $n <= $max; $n++) {
    $pdf .= sprintf("%010d 00000 n \n", $offsets[$n]);
}
$pdf .= "trailer\n<< /Size " . ($max + 1) . " /Root 1 0 R >>\nstartxref\n$xref\n%%EOF";

header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="properties_' . date('Ymd_His') . '.pdf"');
header('Content-Length: ' . strlen($pdf));
header('Cache-Control: no-store');
echo $pdf;
exit;
