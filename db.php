<?php
require_once __DIR__ . '/helpers.php';

$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'real_estate_portal';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
    $conn->set_charset('utf8mb4');
} catch (mysqli_sql_exception $ex) {
    die('Database connection failed. Check the settings in db.php and import database.sql.');
}

function db_all(mysqli $c, string $sql, string $types = '', array $params = []): array
{
    $st = $c->prepare($sql);
    if ($types !== '') {
        $st->bind_param($types, ...$params);
    }
    $st->execute();
    $res  = $st->get_result();
    $rows = $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
    $st->close();
    return $rows;
}

function db_one(mysqli $c, string $sql, string $types = '', array $params = []): ?array
{
    $rows = db_all($c, $sql, $types, $params);
    return $rows[0] ?? null;
}

function db_exec(mysqli $c, string $sql, string $types = '', array $params = []): int
{
    $st = $c->prepare($sql);
    if ($types !== '') {
        $st->bind_param($types, ...$params);
    }
    $st->execute();
    $n = $st->affected_rows;
    $st->close();
    return $n;
}
