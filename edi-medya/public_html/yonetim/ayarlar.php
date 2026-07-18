<?php
require_once __DIR__ . '/inc/panel-layout.php';

girisZorunlu();

$alanlar = [
    'site_adi' => 'Site adı',
    'slogan' => 'Slogan',
    'site_aciklama' => 'Site açıklaması (SEO)',
    'logo' => 'Logo yolu (ör. /assets/logo.svg)',
    'renk_vurgu' => 'Vurgu rengi (hex)',
    'telefon' => 'Telefon',
    'eposta' => 'E-posta',
    'adres' => 'Adres',
    'instagram' => 'Instagram URL',
    'twitter' => 'X / Twitter URL',
    'linkedin' => 'LinkedIn URL',
    'youtube' => 'YouTube URL',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_dogrula();
    $st = db()->prepare('REPLACE INTO ayarlar (anahtar, deger) VALUES (?, ?)');
    foreach (array_keys($alanlar) as $anahtar) {
        if (array_key_exists($anahtar, $_POST)) {
            $st->execute([$anahtar, trim($_POST[$anahtar])]);
        }
    }
    flash('mesaj', 'Ayarlar kaydedildi.');
    header('Location: /yonetim/ayarlar.php');
    exit;
}

panelBasi('Ayarlar');
?>
<form class="p-form" method="post" action="/yonetim/ayarlar.php">
  <input type="hidden" name="csrf" value="<?php echo e(csrf_token()); ?>">
  <?php foreach ($alanlar as $anahtar => $etiket): ?>
    <label><?php echo e($etiket); ?>
      <?php if ($anahtar === 'site_aciklama' || $anahtar === 'adres'): ?>
        <textarea name="<?php echo e($anahtar); ?>" rows="3"><?php echo e(ayar($anahtar)); ?></textarea>
      <?php else: ?>
        <input type="text" name="<?php echo e($anahtar); ?>" value="<?php echo e(ayar($anahtar)); ?>">
      <?php endif; ?>
    </label>
  <?php endforeach; ?>
  <div class="p-arac"><button type="submit" class="p-btn">Kaydet</button></div>
</form>
<?php panelSonu(); ?>
