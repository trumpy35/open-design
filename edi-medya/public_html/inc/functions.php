<?php
/** Ortak yardımcılar: ayarlar, slug, CSRF, foto işleme, KVKK yayın invariantı. */

require_once __DIR__ . '/db.php';

function e(?string $s): string
{
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}

function ayarlar(): array
{
    static $cache = null;
    if ($cache === null) {
        $cache = [];
        foreach (db()->query('SELECT anahtar, deger FROM ayarlar') as $row) {
            $cache[$row['anahtar']] = $row['deger'];
        }
    }
    return $cache;
}

function ayar(string $anahtar, string $varsayilan = ''): string
{
    return ayarlar()[$anahtar] ?? $varsayilan;
}

function slugla(string $metin): string
{
    $tr = ['ç' => 'c', 'Ç' => 'c', 'ğ' => 'g', 'Ğ' => 'g', 'ı' => 'i', 'İ' => 'i',
           'ö' => 'o', 'Ö' => 'o', 'ş' => 's', 'Ş' => 's', 'ü' => 'u', 'Ü' => 'u'];
    $metin = strtr($metin, $tr);
    $metin = strtolower(trim($metin));
    $metin = preg_replace('/[^a-z0-9]+/', '-', $metin);
    return trim($metin, '-');
}

function csrf_token(): string
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_dogrula(): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    $g = $_POST['csrf'] ?? ($_SERVER['HTTP_X_CSRF'] ?? '');
    if (empty($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], (string)$g)) {
        http_response_code(403);
        exit('Geçersiz istek (CSRF).');
    }
}

/* ---------------------------------------------------------------------------
 * KVKK yayın invariantı
 * -------------------------------------------------------------------------*/

/**
 * Bir ünlünün yayına alınabilmesinin TEK koşul kümesi: izin_tarihi dolu olmalı.
 * Panelde aktif=1 kaydetmeden önce bu fonksiyondan geçilir; ön yüz sorguları da
 * yayinKosulu() ile aynı şartı SQL'e gömer. İki taraf birbirinden sapamaz.
 */
function yayinaAlinabilir(?string $izinTarihi): bool
{
    return $izinTarihi !== null && trim($izinTarihi) !== '';
}

/** Ön yüz sorgularının WHERE parçası — aktif VE izin tarihi dolu. */
function yayinKosulu(string $tabloAlias = ''): string
{
    $p = $tabloAlias !== '' ? $tabloAlias . '.' : '';
    return "{$p}aktif = 1 AND {$p}izin_tarihi IS NOT NULL AND {$p}izin_tarihi != ''";
}

function yayindakiUnluler(): array
{
    $sql = 'SELECT * FROM unluler WHERE ' . yayinKosulu() . ' ORDER BY sira ASC, id ASC';
    return db()->query($sql)->fetchAll();
}

function yayindakiUnlu(string $slug): ?array
{
    $st = db()->prepare('SELECT * FROM unluler WHERE slug = ? AND ' . yayinKosulu() . ' LIMIT 1');
    $st->execute([$slug]);
    $row = $st->fetch();
    return $row ?: null;
}

/** Üst menüde gösterilecek sayfalar (panelden 'menude' işaretiyle yönetilir). */
function menuSayfalari(): array
{
    return db()->query('SELECT slug, baslik FROM sayfalar WHERE aktif = 1 AND menude = 1 ORDER BY baslik ASC')->fetchAll();
}

/** Footer'da listelenecek tüm aktif sayfalar. */
function aktifSayfalar(): array
{
    return db()->query('SELECT slug, baslik FROM sayfalar WHERE aktif = 1 ORDER BY baslik ASC')->fetchAll();
}

/* ---------------------------------------------------------------------------
 * Foto işleme (GD)
 * -------------------------------------------------------------------------*/

/**
 * Yüklenen ünlü fotoğrafını işler:
 *  - min çözünürlük kontrolü (reddeder, uyarı metni döner)
 *  - orijinali saklar (uploads/unluler/orijinal)
 *  - grid kırpımı (4:5, GRID_GENISLIK x GRID_YUKSEKLIK) ve detay boyutu üretir
 *  - WebP destekleniyorsa WebP, değilse JPEG yazar
 *
 * Dönüş: ['ok'=>true,'foto'=>..,'foto_kirpim'=>..,'foto_detay'=>..]
 *        veya ['ok'=>false,'hata'=>'...']
 */
function fotoYukle(array $dosya, string $slug): array
{
    if (($dosya['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        return ['ok' => false, 'hata' => 'Dosya yüklenemedi (hata kodu: ' . ($dosya['error'] ?? '-') . ').'];
    }
    if ($dosya['size'] > MAX_FOTO_BOYUT) {
        return ['ok' => false, 'hata' => 'Dosya çok büyük (en fazla ' . round(MAX_FOTO_BOYUT / 1048576) . ' MB).'];
    }

    $bilgi = @getimagesize($dosya['tmp_name']);
    if ($bilgi === false) {
        return ['ok' => false, 'hata' => 'Dosya geçerli bir görsel değil.'];
    }
    [$gen, $yuk] = $bilgi;
    $mime = $bilgi['mime'];
    if (!in_array($mime, ['image/jpeg', 'image/png', 'image/webp'], true)) {
        return ['ok' => false, 'hata' => 'Sadece JPEG, PNG veya WebP yüklenebilir.'];
    }
    if ($gen < MIN_FOTO_GENISLIK || $yuk < MIN_FOTO_YUKSEKLIK) {
        return ['ok' => false, 'hata' => sprintf(
            'Fotoğraf çok küçük: %dx%d. En az %dx%d piksel olmalı.',
            $gen, $yuk, MIN_FOTO_GENISLIK, MIN_FOTO_YUKSEKLIK
        )];
    }

    $kaynak = match ($mime) {
        'image/jpeg' => imagecreatefromjpeg($dosya['tmp_name']),
        'image/png'  => imagecreatefrompng($dosya['tmp_name']),
        'image/webp' => imagecreatefromwebp($dosya['tmp_name']),
    };
    if (!$kaynak) {
        return ['ok' => false, 'hata' => 'Görsel okunamadı.'];
    }

    foreach (['orijinal', 'grid', 'detay'] as $d) {
        $yol = UPLOADS_DIR . '/unluler/' . $d;
        if (!is_dir($yol) && !mkdir($yol, 0755, true) && !is_dir($yol)) {
            imagedestroy($kaynak);
            return ['ok' => false, 'hata' => 'Yükleme klasörü oluşturulamadı: ' . $d];
        }
    }

    $webp = function_exists('imagewebp');
    $uzanti = $webp ? 'webp' : 'jpg';
    $ad = $slug . '-' . substr(bin2hex(random_bytes(4)), 0, 8);

    // Orijinal: dokunmadan sakla
    $orjUzanti = match ($mime) { 'image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp' };
    $orjYol = "unluler/orijinal/{$ad}.{$orjUzanti}";
    if (!hareketEttir($dosya['tmp_name'], UPLOADS_DIR . '/' . $orjYol)) {
        imagedestroy($kaynak);
        return ['ok' => false, 'hata' => 'Orijinal dosya kaydedilemedi.'];
    }

    // Grid: 4:5 merkez kırpım + küçültme
    $hedefOran = GRID_GENISLIK / GRID_YUKSEKLIK;
    $oran = $gen / $yuk;
    if ($oran > $hedefOran) { // fazla geniş: yanlardan kırp
        $kesYuk = $yuk;
        $kesGen = (int)round($yuk * $hedefOran);
    } else {                  // fazla uzun: alt/üstten kırp
        $kesGen = $gen;
        $kesYuk = (int)round($gen / $hedefOran);
    }
    $kesX = (int)max(0, ($gen - $kesGen) / 2);
    $kesY = (int)max(0, ($yuk - $kesYuk) / 4); // yüz genelde üstte: merkezden yukarı ağırlık

    $grid = imagecreatetruecolor(GRID_GENISLIK, GRID_YUKSEKLIK);
    imagecopyresampled($grid, $kaynak, 0, 0, $kesX, $kesY, GRID_GENISLIK, GRID_YUKSEKLIK, $kesGen, $kesYuk);
    $gridYol = "unluler/grid/{$ad}.{$uzanti}";
    gorselYaz($grid, UPLOADS_DIR . '/' . $gridYol, $webp);
    imagedestroy($grid);

    // Detay: orantılı küçültme (en fazla DETAY_GENISLIK genişlik)
    $dGen = min(DETAY_GENISLIK, $gen);
    $dYuk = (int)round($yuk * ($dGen / $gen));
    $detay = imagecreatetruecolor($dGen, $dYuk);
    imagecopyresampled($detay, $kaynak, 0, 0, 0, 0, $dGen, $dYuk, $gen, $yuk);
    $detayYol = "unluler/detay/{$ad}.{$uzanti}";
    gorselYaz($detay, UPLOADS_DIR . '/' . $detayYol, $webp);
    imagedestroy($detay);
    imagedestroy($kaynak);

    return ['ok' => true, 'foto' => $orjYol, 'foto_kirpim' => $gridYol, 'foto_detay' => $detayYol];
}

/** move_uploaded_file, CLI/test bağlamında rename'e düşer. */
function hareketEttir(string $tmp, string $hedef): bool
{
    if (is_uploaded_file($tmp)) {
        return move_uploaded_file($tmp, $hedef);
    }
    return rename($tmp, $hedef) || copy($tmp, $hedef);
}

function gorselYaz($im, string $yol, bool $webp): void
{
    if ($webp) {
        imagewebp($im, $yol, 84);
    } else {
        imagejpeg($im, $yol, 84);
    }
}

/**
 * Site logosunu yükler (panel > Ayarlar). Foto hattından ayrıdır: min çözünürlük
 * şartı yok, işleme yapılmaz; PNG/JPEG/WebP kabul edilir, 2 MB sınırı vardır.
 * Dönüş: ['ok'=>true,'yol'=>'/uploads/site/logo-xxxx.png'] veya ['ok'=>false,'hata'=>..].
 */
function logoYukle(array $dosya): array
{
    if (($dosya['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        return ['ok' => false, 'hata' => 'Logo yüklenemedi.'];
    }
    if ($dosya['size'] > 2 * 1024 * 1024) {
        return ['ok' => false, 'hata' => 'Logo çok büyük (en fazla 2 MB).'];
    }
    $bilgi = @getimagesize($dosya['tmp_name']);
    if ($bilgi === false || !in_array($bilgi['mime'], ['image/png', 'image/jpeg', 'image/webp'], true)) {
        return ['ok' => false, 'hata' => 'Logo PNG, JPEG veya WebP olmalı.'];
    }
    $uzanti = match ($bilgi['mime']) { 'image/png' => 'png', 'image/jpeg' => 'jpg', 'image/webp' => 'webp' };
    $dizin = UPLOADS_DIR . '/site';
    if (!is_dir($dizin) && !mkdir($dizin, 0755, true) && !is_dir($dizin)) {
        return ['ok' => false, 'hata' => 'Yükleme klasörü oluşturulamadı.'];
    }
    $ad = 'logo-' . substr(bin2hex(random_bytes(4)), 0, 8) . '.' . $uzanti;
    if (!hareketEttir($dosya['tmp_name'], $dizin . '/' . $ad)) {
        return ['ok' => false, 'hata' => 'Logo kaydedilemedi.'];
    }
    return ['ok' => true, 'yol' => UPLOADS_URL . '/site/' . $ad];
}

function fotoUrl(?string $gorece): string
{
    if (!$gorece) {
        return '';
    }
    return UPLOADS_URL . '/' . ltrim($gorece, '/');
}
