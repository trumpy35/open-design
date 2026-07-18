<?php
require_once __DIR__ . '/inc/layout.php';

sayfaBasi([
    'title' => 'İletişim | ' . ayar('site_adi', 'Edi Medya'),
    'description' => ayar('site_adi', 'Edi Medya') . ' iletişim bilgileri: telefon, e-posta, adres ve sosyal medya hesapları. İş birliği teklifleriniz için bize ulaşın.',
    'canonical' => rtrim(SITE_URL, '/') . '/iletisim',
]);

$sosyal = [
    'Instagram' => ayar('instagram'),
    'X' => ayar('twitter'),
    'LinkedIn' => ayar('linkedin'),
    'YouTube' => ayar('youtube'),
];
?>

<section class="bolum kapsayici icerik-dar">
  <h1>İletişim</h1>
  <div class="iletisim-liste">
    <?php if (ayar('eposta') !== ''): ?>
      <p><strong>E-posta:</strong> <a href="mailto:<?php echo e(ayar('eposta')); ?>"><?php echo e(ayar('eposta')); ?></a></p>
    <?php endif; ?>
    <?php if (ayar('telefon') !== ''): ?>
      <p><strong>Telefon:</strong> <a href="tel:<?php echo e(preg_replace('/\s+/', '', ayar('telefon'))); ?>"><?php echo e(ayar('telefon')); ?></a></p>
    <?php endif; ?>
    <?php if (ayar('adres') !== ''): ?>
      <p><strong>Adres:</strong> <?php echo e(ayar('adres')); ?></p>
    <?php endif; ?>
  </div>
  <div class="alt-sosyal">
    <?php foreach ($sosyal as $ad => $url): if ($url !== ''): ?>
      <a href="<?php echo e($url); ?>" rel="noopener" target="_blank"><?php echo e($ad); ?></a>
    <?php endif; endforeach; ?>
  </div>
</section>

<?php sayfaSonu(); ?>
