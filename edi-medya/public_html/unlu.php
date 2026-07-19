<?php
require_once __DIR__ . '/inc/layout.php';

$slug = $_GET['slug'] ?? '';
$unlu = $slug !== '' ? yayindakiUnlu($slug) : null;
if (!$unlu) {
    http_response_code(404);
    sayfaBasi(['title' => 'Bulunamadı | ' . ayar('site_adi')]);
    echo '<section class="bolum kapsayici"><h1>Sayfa bulunamadı</h1><p><a href="/">Anasayfaya dön</a></p></section>';
    sayfaSonu();
    exit;
}

$desc = trim((string)$unlu['meta_description']) !== ''
    ? $unlu['meta_description']
    : sprintf('%s (%s) — %s bünyesinde. İş birliği ve iletişim için ajansımıza ulaşın.',
        $unlu['ad'], $unlu['alan'], ayar('site_adi', 'Edi Medya'));

sayfaBasi([
    'title' => $unlu['ad'] . ' | ' . ayar('site_adi', 'Edi Medya'),
    'description' => $desc,
    'canonical' => rtrim(SITE_URL, '/') . '/unlu/' . $unlu['slug'],
    'og_image' => fotoUrl($unlu['foto_detay']),
    'og_type' => 'profile',
    'jsonld' => [
        personSemasi($unlu),
        breadcrumbSemasi([
            ['name' => 'Anasayfa', 'url' => rtrim(SITE_URL, '/') . '/'],
            ['name' => 'İsimler', 'url' => rtrim(SITE_URL, '/') . '/#isimler'],
            ['name' => $unlu['ad']],
        ]),
    ],
]);
?>

<article class="detay kapsayici">
  <div class="detay-foto">
    <?php if ($unlu['foto_detay']): ?>
      <img src="<?php echo e(fotoUrl($unlu['foto_detay'])); ?>"
           alt="<?php echo e($unlu['ad']); ?>" fetchpriority="high" decoding="async">
    <?php endif; ?>
  </div>
  <div class="detay-ic">
    <p class="detay-alan"><?php echo e($unlu['alan']); ?></p>
    <h1><?php echo e($unlu['ad']); ?></h1>
    <?php if ($unlu['bio']): ?>
      <div class="detay-bio"><?php echo $unlu['bio']; /* panelden gelen güvenilir HTML */ ?></div>
    <?php endif; ?>
    <a class="btn" href="/iletisim">İş birliği için iletişime geçin</a>
  </div>
</article>

<?php
$digerleri = array_values(array_filter(yayindakiUnluler(), fn($u) => $u['id'] !== $unlu['id']));
$digerleri = array_slice($digerleri, 0, 4);
if ($digerleri): ?>
<section class="bolum kapsayici">
  <h2>Diğer isimler</h2>
  <div class="grid">
    <?php foreach ($digerleri as $u): ?>
      <a class="kart" href="/unlu/<?php echo e($u['slug']); ?>">
        <?php if ($u['foto_kirpim']): ?>
          <img src="<?php echo e(fotoUrl($u['foto_kirpim'])); ?>" alt="<?php echo e($u['ad']); ?>"
               width="<?php echo GRID_GENISLIK; ?>" height="<?php echo GRID_YUKSEKLIK; ?>"
               loading="lazy" decoding="async">
        <?php else: ?>
          <span class="kart-bos" aria-hidden="true"></span>
        <?php endif; ?>
        <span class="kart-yazi"><strong><?php echo e($u['ad']); ?></strong><em><?php echo e($u['alan']); ?></em></span>
      </a>
    <?php endforeach; ?>
  </div>
</section>
<?php endif; ?>

<?php sayfaSonu(); ?>
