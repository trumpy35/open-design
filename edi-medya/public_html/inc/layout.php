<?php
/** Ön yüz ortak header/footer. Kullanım: sayfaBasi($seo); ... sayfaSonu(); */

require_once __DIR__ . '/seo.php';

function sayfaBasi(array $seo = [], bool $heroVar = false): void
{
    $siteAdi = ayar('site_adi', 'Edi Medya');
    $vurgu = ayar('renk_vurgu', '#c8a24a');
    ?><!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php echo seoHead($seo); ?>
<link rel="preload" href="/assets/css/site.css" as="style">
<link rel="stylesheet" href="/assets/css/site.css">
<style>:root{--vurgu:<?php echo e($vurgu); ?>;}</style>
</head>
<body>
<header class="ust<?php echo $heroVar ? ' ust-seffaf' : ''; ?>">
  <div class="kapsayici ust-ic">
    <a class="logo" href="/">
      <?php if (ayar('logo') !== ''): ?>
        <img src="<?php echo e(ayar('logo')); ?>" alt="<?php echo e($siteAdi); ?>" height="36">
      <?php else: ?>
        <span class="logo-yazi"><?php echo e($siteAdi); ?></span>
      <?php endif; ?>
    </a>
    <nav class="menu" aria-label="Ana menü">
      <a href="/#isimler">İsimler</a>
      <a href="/hizmetler">Hizmetler</a>
      <?php foreach (menuSayfalari() as $ms): ?>
        <a href="/sayfa/<?php echo e($ms['slug']); ?>"><?php echo e($ms['baslik']); ?></a>
      <?php endforeach; ?>
      <a href="/iletisim" class="menu-cta">İletişim</a>
    </nav>
  </div>
</header>
<main>
<?php
}

function sayfaSonu(): void
{
    $siteAdi = ayar('site_adi', 'Edi Medya');
    $sosyal = [
        'Instagram' => ayar('instagram'),
        'X' => ayar('twitter'),
        'LinkedIn' => ayar('linkedin'),
        'YouTube' => ayar('youtube'),
    ];
    ?>
</main>
<footer class="alt">
  <div class="kapsayici alt-ic">
    <div>
      <span class="logo-yazi"><?php echo e($siteAdi); ?></span>
      <p class="alt-not"><?php echo e(ayar('slogan')); ?></p>
    </div>
    <div class="alt-linkler">
      <a href="/hizmetler">Hizmetler</a>
      <a href="/iletisim">İletişim</a>
      <?php foreach (aktifSayfalar() as $as): ?>
        <a href="/sayfa/<?php echo e($as['slug']); ?>"><?php echo e($as['baslik']); ?></a>
      <?php endforeach; ?>
    </div>
    <div class="alt-sosyal">
      <?php foreach ($sosyal as $ad => $url): if ($url !== ''): ?>
        <a href="<?php echo e($url); ?>" rel="noopener" target="_blank"><?php echo e($ad); ?></a>
      <?php endif; endforeach; ?>
    </div>
  </div>
  <div class="kapsayici telif">© <?php echo date('Y'); ?> <?php echo e($siteAdi); ?>. Tüm hakları saklıdır.</div>
</footer>
<script src="/assets/js/site.js" defer></script>
</body>
</html>
<?php
}
