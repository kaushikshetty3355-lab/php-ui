<?php
require_once 'db.php';
require_login();

$rows = db_all($conn,
    'SELECT p.id, p.property_name, p.location, p.price, p.property_type, u.full_name, p.created_at
     FROM properties p LEFT JOIN users u ON u.id = p.user_id ORDER BY p.id');

$headers = ['ID', 'Property Name', 'Location', 'Price', 'Property Type', 'Listed By', 'Created At'];
$file = 'properties_' . date('Ymd_His');

if (!class_exists('ZipArchive')) {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $file . '.csv"');
    $out = fopen('php://output', 'w');
    fwrite($out, "\xEF\xBB\xBF");
    fputcsv($out, $headers);
    foreach ($rows as $r) {
        fputcsv($out, [$r['id'], $r['property_name'], $r['location'], $r['price'], $r['property_type'], $r['full_name'], $r['created_at']]);
    }
    fclose($out);
    exit;
}

function xml_text($s): string
{
    $s = preg_replace('/[^\x{9}\x{A}\x{D}\x{20}-\x{D7FF}\x{E000}-\x{FFFD}]/u', '', (string)$s);
    return htmlspecialchars($s, ENT_XML1 | ENT_QUOTES, 'UTF-8');
}
function str_cell(string $ref, $val, int $style = 0): string
{
    $s = $style ? ' s="' . $style . '"' : '';
    return '<c r="' . $ref . '" t="inlineStr"' . $s . '><is><t>' . xml_text($val) . '</t></is></c>';
}
function num_cell(string $ref, $val): string
{
    return '<c r="' . $ref . '"><v>' . (0 + $val) . '</v></c>';
}

$cols = ['A', 'B', 'C', 'D', 'E', 'F', 'G'];
$sheet = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
    . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><cols>'
    . '<col min="1" max="1" width="8" customWidth="1"/><col min="2" max="3" width="32" customWidth="1"/>'
    . '<col min="4" max="4" width="16" customWidth="1"/><col min="5" max="6" width="20" customWidth="1"/>'
    . '<col min="7" max="7" width="20" customWidth="1"/></cols><sheetData><row r="1">';
foreach ($headers as $i => $h) { $sheet .= str_cell($cols[$i] . '1', $h, 1); }
$sheet .= '</row>';
$n = 2;
foreach ($rows as $r) {
    $sheet .= '<row r="' . $n . '">'
        . num_cell("A$n", $r['id'])
        . str_cell("B$n", $r['property_name'])
        . str_cell("C$n", $r['location'])
        . num_cell("D$n", $r['price'])
        . str_cell("E$n", $r['property_type'])
        . str_cell("F$n", $r['full_name'] ?? '')
        . str_cell("G$n", $r['created_at'])
        . '</row>';
    $n++;
}
$sheet .= '</sheetData></worksheet>';

$parts = [
    '[Content_Types].xml' => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/><Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/><Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/><Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/></Types>',
    '_rels/.rels' => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/></Relationships>',
    'xl/workbook.xml' => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"><sheets><sheet name="Properties" sheetId="1" r:id="rId1"/></sheets></workbook>',
    'xl/_rels/workbook.xml.rels' => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/><Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/></Relationships>',
    'xl/styles.xml' => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><fonts count="2"><font><sz val="11"/><name val="Calibri"/></font><font><b/><sz val="11"/><name val="Calibri"/></font></fonts><fills count="2"><fill><patternFill patternType="none"/></fill><fill><patternFill patternType="gray125"/></fill></fills><borders count="1"><border><left/><right/><top/><bottom/><diagonal/></border></borders><cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs><cellXfs count="2"><xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/><xf numFmtId="0" fontId="1" fillId="0" borderId="0" xfId="0" applyFont="1"/></cellXfs></styleSheet>',
    'xl/worksheets/sheet1.xml' => $sheet,
];

$tmp = tempnam(sys_get_temp_dir(), 'xlsx');
$zip = new ZipArchive();
if ($zip->open($tmp, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
    die('Could not create the Excel file.');
}
foreach ($parts as $name => $content) { $zip->addFromString($name, $content); }
$zip->close();

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="' . $file . '.xlsx"');
header('Content-Length: ' . filesize($tmp));
header('Cache-Control: no-store');
readfile($tmp);
unlink($tmp);
exit;
