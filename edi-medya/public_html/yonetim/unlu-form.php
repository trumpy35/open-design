<?php
require_once __DIR__ . '/inc/panel-layout.php';

girisZorunlu();

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$unlu = null;
if ($id > 0) {
    $st = db()->prepare('SELECT * FROM unluler WHERE id = ?');
    $st->execute([$id]);
    $unlu = $st->fetch() ?: null;
    if (!$unlu) {
        flash('hata', 'Kayıt bulunamadı.');
        header('Location: /yonetim/unluler.php');
        exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_dogrula();
    $ad = trim($_POST['ad'] ?? '');
    $alan = trim($_POST['alan'] ?? '');
    $bio = trim($_POST['bio'] ?? '');
    $metaDesc = trim($_POST['meta_description'] ?? '');
    $izin = trim($_POST['izin_tarihi'] ?? '');
    $izin = $izin !== '' ? $izin : null;
    $aktifIstek = isset($_POST['aktif']) ? 1 : 0;

    if ($ad === '') {
        flash('hata', 'Ad zorunludur.');
        header('Location: /yonetim/unlu-form.php' . ($id ? "?id=$id" : ''));
        exit;
    }

    // KVKK güvencesi: izin tarihi boşken aktif kaydedilemez.
    $aktif = $aktifIstek;
    $kvkkUyari = '';
    if ($aktifIstek === 1 && !yayinaAlinabilir($izin)) {
        $aktif = 0;
        $kvkkUyari = ' Uyarı: izin tarihi boş olduğu için yayına ALINMADI (KVKK).';
    }

    $slug = slugla($ad);
    // Slug çakışması: aynı slug başka kayıttaysa sonek ekle
    $st = db()->prepare('SELECT COUNT(*) FROM unluler WHERE slug = ? AND id != ?');
    $st->execute([$slug, $id]);
    if ((int)$st->fetchColumn() > 0) {
        $slug .= '-' . ($id > 0 ? $id : substr(bin2hex(random_bytes(2)), 0, 4));
    }

    // Foto yükleme (opsiyonel; min çözünürlük kontrolü fotoYukle içinde)
    $fotoAlanlar = [];
    if (!empty($_FILES['foto']['name'])) {
        $sonuc = fotoYukle($_FILES['foto'], $slug);
        if (!$sonuc['ok']) {
            flash('hata', 'Fotoğraf reddedildi: ' . $sonuc['hata']);
            header('Location: /yonetim/unlu-form.php' . ($id ? "?id=$id" : ''));
            exit;
        }
        $fotoAlanlar = [
            'foto' => $sonuc['foto'],
            'foto_kirpim' => $sonuc['foto_kirpim'],
            'foto_detay' => $sonuc['foto_detay'],
        ];
    }

    if ($id > 0) {
        $sql = 'UPDATE unluler SET ad=?, slug=?, alan=?, bio=?, meta_description=?, izin_tarihi=?, aktif=?, updated_at=CURRENT_TIMESTAMP';
        $degerler = [$ad, $slug, $alan, $bio, $metaDesc, $izin, $aktif];
        foreach ($fotoAlanlar as $kolon => $deger) {
            $sql .= ", $kolon=?";
            $degerler[] = $deger;
        }
        $sql .= ' WHERE id=?';
        $degerler[] = $id;
        db()->prepare($sql)->execute($degerler);
        flash('mesaj', $ad . ' güncellendi.' . $kvkkUyari);
    } else {
        $sira = (int)db()->query('SELECT COALESCE(MAX(sira), 0) + 1 FROM unluler')->fetchColumn();
        db()->prepare(
            'INSERT INTO unluler (ad, slug, alan, bio, meta_description, izin_tarihi, aktif, sira, foto, foto_kirpim, foto_detay)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
        )->execute([
            $ad, $slug, $alan, $bio, $metaDesc, $izin, $aktif, $sira,
            $fotoAlanlar['foto'] ?? null, $fotoAlanlar['foto_kirpim'] ?? null, $fotoAlanlar['foto_detay'] ?? null,
        ]);
        flash('mesaj', $ad . ' eklendi.' . $kvkkUyari);
    }
    header('Location: /yonetim/unluler.php');
    exit;
}

panelBasi($unlu ? 'Ünlü düzenle: ' . $unlu['ad'] : 'Yeni ünlü');
?>
<form class="p-form" method="post" action="/yonetim/unlu-form.php" enctype="multipart/form-data">
  <input type="hidden" name="csrf" value="<?php echo e(csrf_token()); ?>">
  <input type="hidden" name="id" value="<?php echo (int)$id; ?>">

  <label>Ad Soyad *
    <input type="text" name="ad" required value="<?php echo e($unlu['ad'] ?? ''); ?>">
  </label>
  <label>Alan
    <input type="text" name="alan" placeholder="oyuncu, müzisyen, fenomen..." value="<?php echo e($unlu['alan'] ?? ''); ?>">
  </label>
  <label>Biyografi (HTML kullanılabilir)
    <textarea name="bio" rows="6"><?php echo e($unlu['bio'] ?? ''); ?></textarea>
  </label>
  <label>Meta description (SEO — boşsa otomatik üretilir)
    <textarea name="meta_description" rows="2" maxlength="320"><?php echo e($unlu['meta_description'] ?? ''); ?></textarea>
  </label>

  <fieldset class="p-fieldset">
    <legend>KVKK</legend>
    <label>İzin tarihi
      <input type="date" name="izin_tarihi" value="<?php echo e($unlu['izin_tarihi'] ?? ''); ?>">
    </label>
    <p class="p-not">İzin tarihi boşsa bu kişi yayına <strong>alınamaz</strong>; aktif işaretlense bile pasif kaydedilir.</p>
    <label class="p-onay">
      <input type="checkbox" name="aktif" value="1" <?php echo !empty($unlu['aktif']) ? 'checked' : ''; ?>>
      Yayında (aktif)
    </label>
  </fieldset>

  <fieldset class="p-fieldset">
    <legend>Fotoğraf</legend>
    <?php if (!empty($unlu['foto_kirpim'])): ?>
      <img class="p-onizleme" src="<?php echo e(fotoUrl($unlu['foto_kirpim'])); ?>" alt="Mevcut foto" width="120" height="150">
    <?php endif; ?>
    <label>Yeni foto yükle (JPEG/PNG/WebP)
      <input type="file" name="foto" accept="image/jpeg,image/png,image/webp">
    </label>
    <p class="p-not">
      En az <?php echo MIN_FOTO_GENISLIK; ?>×<?php echo MIN_FOTO_YUKSEKLIK; ?> piksel olmalı; küçük fotoğraflar reddedilir.
      Grid ve detay boyutları sunucuda otomatik üretilir, orijinal saklanır.
    </p>
  </fieldset>

  <div class="p-arac">
    <button type="submit" class="p-btn">Kaydet</button>
    <a href="/yonetim/unluler.php">Vazgeç</a>
  </div>
</form>
<?php panelSonu(); ?>
