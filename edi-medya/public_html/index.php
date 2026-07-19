<?php
require_once __DIR__ . '/inc/layout.php';

$unluler = yayindakiUnluler();
$hero = $unluler[0] ?? null;

sayfaBasi([
    'title' => ayar('site_adi', 'Edi Medya') . ' — ' . ayar('slogan'),
    'description' => ayar('site_aciklama'),
    'canonical' => rtrim(SITE_URL, '/') . '/',
    'og_image' => $hero ? fotoUrl($hero['foto_detay']) : '',
    'jsonld' => $unluler ? [unluListesiSemasi($unluler)] : [],
], true);
?>

<section class="hero">
  <?php if ($hero && $hero['foto_detay']): ?>
    <img class="hero-foto" src="<?php echo e(fotoUrl($hero['foto_detay'])); ?>"
         alt="<?php echo e($hero['ad']); ?>" fetchpriority="high" decoding="async">
  <?php endif; ?>
  <div class="hero-ic kapsayici">
    <h1><?php echo e(ayar('slogan', 'Ünlü iletişimi ve medya ajansı')); ?></h1>
    <p><?php echo e(ayar('site_aciklama')); ?></p>
    <a class="btn" href="#isimler">İsimlerimiz</a>
  </div>
</section>

<section id="isimler" class="bolum kapsayici">
  <h2>İsimler</h2>
  <?php if (!$unluler): ?>
    <p class="bos-not">Yakında burada olacaklar.</p>
  <?php else: ?>
    <div class="grid">
      <?php foreach ($unluler as $i => $u): ?>
        <a class="kart" href="/unlu/<?php echo e($u['slug']); ?>">
          <?php if ($u['foto_kirpim']): ?>
            <img src="<?php echo e(fotoUrl($u['foto_kirpim'])); ?>"
                 alt="<?php echo e($u['ad']); ?>"
                 width="<?php echo GRID_GENISLIK; ?>" height="<?php echo GRID_YUKSEKLIK; ?>"
                 <?php echo $i < 4 ? 'loading="eager"' : 'loading="lazy"'; ?> decoding="async">
          <?php else: ?>
            <span class="kart-bos" aria-hidden="true"></span>
          <?php endif; ?>
          <span class="kart-yazi">
            <strong><?php echo e($u['ad']); ?></strong>
            <em><?php echo e($u['alan']); ?></em>
          </span>
        </a>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</section>

<?php
$hizmetler = db()->query('SELECT * FROM hizmetler WHERE aktif = 1 ORDER BY sira ASC, id ASC')->fetchAll();
if ($hizmetler): ?>
<section class="bolum bolum-koyu">
  <div class="kapsayici">
    <h2>Hizmetler</h2>
    <div class="hizmet-grid">
      <?php foreach ($hizmetler as $h): ?>
        <article class="hizmet">
          <h3><?php echo e($h['baslik']); ?></h3>
          <p><?php echo e($h['aciklama']); ?></p>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php sayfaSonu(); ?>
