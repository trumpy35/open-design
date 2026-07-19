<?php
require_once __DIR__ . '/inc/layout.php';

$hizmetler = db()->query('SELECT * FROM hizmetler WHERE aktif = 1 ORDER BY sira ASC, id ASC')->fetchAll();

sayfaBasi([
    'title' => 'Hizmetler | ' . ayar('site_adi', 'Edi Medya'),
    'description' => 'Ünlü iş birlikleri, reklam filmi cast yönetimi, sosyal medya kampanyaları ve etkinlik organizasyonu: ' . ayar('site_adi', 'Edi Medya') . ' hizmetleri.',
    'canonical' => rtrim(SITE_URL, '/') . '/hizmetler',
    'jsonld' => $hizmetler ? [hizmetKatalogSemasi($hizmetler)] : [],
]);
?>

<section class="bolum kapsayici">
  <h1>Hizmetler</h1>
  <div class="hizmet-grid">
    <?php foreach ($hizmetler as $h): ?>
      <article class="hizmet">
        <h2><?php echo e($h['baslik']); ?></h2>
        <p><?php echo e($h['aciklama']); ?></p>
      </article>
    <?php endforeach; ?>
    <?php if (!$hizmetler): ?><p class="bos-not">Hizmet içerikleri hazırlanıyor.</p><?php endif; ?>
  </div>
  <p><a class="btn" href="/iletisim">Projeniz için iletişime geçin</a></p>
</section>

<?php sayfaSonu(); ?>
