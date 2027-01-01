<?php
/**
 * Database Connection (MySQLi + UTF-8 + Exception Mode)
 * Switch credentials here when deploying to live hosting (e.g., InfinityFree).
 */

declare(strict_types=1);

$db_host = getenv('OAKWOOD_DB_HOST') ?: '127.0.0.1';
$db_user = getenv('OAKWOOD_DB_USER') ?: 'root';
$db_pass = getenv('OAKWOOD_DB_PASS') !== false ? getenv('OAKWOOD_DB_PASS') : '';
$db_name = getenv('OAKWOOD_DB_NAME') ?: 'oakwood_boarding';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli($db_host, $db_user, $db_pass, $db_name);
    $conn->set_charset('utf8mb4');
} catch (mysqli_sql_exception $e) {
    http_response_code(500);
    die('Service temporarily unavailable. Please try again shortly.');
}

/**
 * Helper to escape HTML output safely (Prevents XSS — Lab 15 & 16).
 */
function e(string|int|float|null $value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}

/**
 * Compute base URL relative to the current script directory so links work
 * seamlessly inside root, /admin/, /teacher/, /student/ subfolders.
 */
function base_url(string $path = ''): string
{
    $script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
    $base = preg_replace('#/(admin|teacher|student|api)(/.*)?$#', '', dirname($script));
    $base = rtrim((string) $base, '/');
    return ($base === '' ? '' : $base) . '/' . ltrim($path, '/');
}
