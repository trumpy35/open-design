<?php
/** Panel ortak layout. Kullanım: panelBasi('Başlık'); ... panelSonu(); */

require_once __DIR__ . '/auth.php';

function panelBasi(string $baslik): void
{
    girisZorunlu();
    ?><!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo e($baslik); ?> | Edi Medya Yönetim</title>
<link rel="stylesheet" href="/yonetim/assets/panel.css">
</head>
<body>
<div class="p-kabuk">
<aside class="p-yan">
  <div class="p-logo">Edi Medya<span>yönetim</span></div>
  <nav>
    <a href="/yonetim/">Panel</a>
    <a href="/yonetim/unluler.php">Ünlüler &amp; Sıralama</a>
    <a href="/yonetim/hizmetler.php">Hizmetler</a>
    <a href="/yonetim/sayfalar.php">Sayfalar</a>
    <a href="/yonetim/ayarlar.php">Ayarlar</a>
    <a href="/yonetim/profil.php">Profil &amp; Şifre</a>
  </nav>
  <div class="p-yan-alt">
    <a href="/" target="_blank" rel="noopener">Siteyi gör ↗</a>
    <a href="/yonetim/logout.php">Çıkış</a>
  </div>
</aside>
<main class="p-ic">
<h1><?php echo e($baslik); ?></h1>
<?php
    foreach (['hata' => 'p-uyari p-uyari-hata', 'mesaj' => 'p-uyari p-uyari-ok'] as $anahtar => $sinif) {
        if (!empty($_SESSION['flash_' . $anahtar])) {
            echo '<div class="' . $sinif . '">' . e($_SESSION['flash_' . $anahtar]) . '</div>';
            unset($_SESSION['flash_' . $anahtar]);
        }
    }
}

function panelSonu(): void
{
    ?>
</main>
</div>
<script src="/yonetim/assets/panel.js" defer></script>
</body>
</html>
<?php
}

function flash(string $tur, string $mesaj): void
{
    $_SESSION['flash_' . $tur] = $mesaj;
}
