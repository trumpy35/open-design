<?php
/**
 * Edi Medya — yapılandırma örneği.
 * Kopyala: config.sample.php -> config.php. Varsayılan ayarlarla ek kurulum
 * GEREKMEZ: SQLite veritabanı ilk istekte otomatik oluşturulur.
 * config.php git'e girmez.
 */

// Varsayılan: SQLite — web kökünün DIŞINDA (public_html'in kardeşi olan veri/).
define('DB_DSN', 'sqlite:' . dirname(__DIR__, 2) . '/veri/edimedya.sqlite');
define('DB_USER', null);
define('DB_PASS', null);

// MySQL kullanmak istersen üstteki üç satırı silip bunları aç ve
// db/schema.sql + db/seed.sql dosyalarını phpMyAdmin'den import et:
// define('DB_DSN', 'mysql:host=localhost;dbname=edimedya_db;charset=utf8mb4');
// define('DB_USER', 'edimedya_user');
// define('DB_PASS', 'sifre');

define('SITE_URL', 'https://edimedya.com'); // sondaki / olmadan

// Foto yükleme kuralları
define('MIN_FOTO_GENISLIK', 1200);
define('MIN_FOTO_YUKSEKLIK', 1200);
define('MAX_FOTO_BOYUT', 15 * 1024 * 1024); // 15 MB

// Üretilen boyutlar
define('GRID_GENISLIK', 640);   // anasayfa grid (4:5 kırpım)
define('GRID_YUKSEKLIK', 800);
define('DETAY_GENISLIK', 1400); // detay sayfası (orantılı küçültme)

define('UPLOADS_DIR', __DIR__ . '/../uploads');
define('UPLOADS_URL', '/uploads');
