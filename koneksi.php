<?php
// config/koneksi.php
$host = getenv('DB_HOST') ?: 'localhost';
$port = getenv('DB_PORT') ?: '3306';
$db   = getenv('DB_NAME') ?: 'db_anemia';
$user = getenv('DB_USER') ?: 'root';   // bawaan Laragon
$pass = getenv('DB_PASS') !== false ? getenv('DB_PASS') : ''; // bawaan Laragon

if (!defined('BASE_URL')) {
    $docRoot = str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT'] ?? '') ?: '');
    $appRoot = str_replace('\\', '/', realpath(__DIR__ . '/..') ?: '');
    if ($docRoot !== '' && stripos($appRoot, $docRoot) === 0) {
        $rel = substr($appRoot, strlen($docRoot));
        define('BASE_URL', rtrim($rel, '/'));
    } else {
        $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
        foreach (['/pasien', '/pemeriksaan', '/diagnosis', '/laporan', '/pengaturan'] as $sub) {
            if (substr($scriptDir, -strlen($sub)) === $sub) {
                $scriptDir = substr($scriptDir, 0, -strlen($sub));
                break;
            }
        }
        define('BASE_URL', rtrim($scriptDir === '/' ? '' : $scriptDir, '/'));
    }
}

function base_url(string $path = ''): string
{
    $clean = ltrim($path, '/');
    return (BASE_URL !== '' ? BASE_URL : '') . ($clean !== '' ? '/' . $clean : '/');
}

try {
    $dsn = "mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4";
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    exit('Koneksi database gagal. Pastikan MySQL pada Laragon berjalan dan database db_anemia sudah dibuat.');
}
