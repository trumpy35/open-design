<?php
/**
 * PDO bağlantısı — tek giriş noktası.
 * Varsayılan depolama SQLite'tır: dosya yoksa ilk istekte şema + başlangıç
 * verisi otomatik kurulur (bkz. kurulum.php) — ayrı SQL import adımı yoktur.
 * MySQL kullanmak isteyen config.php'de DSN'i değiştirir ve db/schema.sql +
 * db/seed.sql dosyalarını elle import eder.
 */

$configDosya = getenv('EDI_CONFIG') ?: __DIR__ . '/config.php';
if (!is_file($configDosya)) {
    http_response_code(500);
    exit('Yapılandırma eksik: inc/config.php bulunamadı. inc/config.sample.php dosyasını kopyalayıp doldurun.');
}
require_once $configDosya;

function db(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $sqliteYol = str_starts_with(DB_DSN, 'sqlite:') ? substr(DB_DSN, strlen('sqlite:')) : null;
        if ($sqliteYol !== null) {
            $dizin = dirname($sqliteYol);
            if (!is_dir($dizin) && !mkdir($dizin, 0755, true) && !is_dir($dizin)) {
                http_response_code(500);
                exit('Veri dizini oluşturulamadı: ' . $dizin);
            }
        }
        $pdo = new PDO(DB_DSN, defined('DB_USER') ? DB_USER : null, defined('DB_PASS') ? DB_PASS : null, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
        if ($sqliteYol !== null) {
            $pdo->exec('PRAGMA journal_mode = WAL');
            $pdo->exec('PRAGMA busy_timeout = 5000');
            require_once __DIR__ . '/kurulum.php';
            veritabaniKur($pdo);
        }
    }
    return $pdo;
}
