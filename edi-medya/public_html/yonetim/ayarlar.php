<?php
require_once __DIR__ . '/inc/panel-layout.php';

girisZorunlu();

$alanlar = [
    'site_adi' => 'Site adı',
    'slogan' => 'Slogan',
    'site_aciklama' => 'Site açıklaması (SEO)',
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
    if (!empty($_POST['logo_sil'])) {
        $st->execute(['logo', '']);
    } elseif (!empty($_FILES['logo_dosya']['name'])) {
        $sonuc = logoYukle($_FILES['logo_dosya']);
        if ($sonuc['ok']) {
            $st->execute(['logo', $sonuc['yol']]);
        } else {
            flash('hata', 'Logo: ' . $sonuc['hata']);
            header('Location: /yonetim/ayarlar.php');
            exit;
        }
    }
    flash('mesaj', 'Ayarlar kaydedildi.');
    header('Location: /yonetim/ayarlar.php');
    exit;
}

panelBasi('Ayarlar');
?>
<form class="p-form" method="post" action="/yonetim/ayarlar.php" enctype="multipart/form-data">
  <input type="hidden" name="csrf" value="<?php echo e(csrf_token()); ?>">
  <fieldset class="p-fieldset">
    <legend>Logo</legend>
    <?php if (ayar('logo') !== ''): ?>
      <img class="p-onizleme" src="<?php echo e(ayar('logo')); ?>" alt="Mevcut logo" style="max-height:60px;width:auto">
      <label class="p-onay"><input type="checkbox" name="logo_sil" value="1"> Logoyu kaldır (yazıya dön)</label>
    <?php endif; ?>
    <label>Yeni logo yükle (PNG/JPEG/WebP, en fazla 2 MB)
      <input type="file" name="logo_dosya" accept="image/png,image/jpeg,image/webp">
    </label>
  </fieldset>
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
