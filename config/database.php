<?php
declare(strict_types=1);
function config(): array {
    static $c; if ($c !== null) return $c;
    $c = []; $path = dirname(__DIR__).'/.env';
    if (is_file($path)) foreach (file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [] as $line) {
        if (str_starts_with(trim($line), '#') || !str_contains($line, '=')) continue;
        [$k,$v] = explode('=', $line, 2); $c[trim($k)] = trim($v, " \t\"'");
    }
    foreach (['APP_ENV','APP_NAME','PUBLIC_SEO','DB_HOST','DB_PORT','DB_NAME','DB_USER','DB_PASSWORD','ADMIN_EMAIL','ADMIN_PASSWORD_HASH'] as $k) {
        $v = getenv($k); if ($v !== false) $c[$k] = $v;
    } return $c;
}
function db(): mysqli {
    static $db; if ($db) return $db;
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $c=config(); $db=new mysqli($c['DB_HOST']??'127.0.0.1',$c['DB_USER']??'', $c['DB_PASSWORD']??'', $c['DB_NAME']??'', (int)($c['DB_PORT']??3306));
    $db->set_charset('utf8mb4'); return $db;
}
