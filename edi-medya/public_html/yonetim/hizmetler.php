<?php
require_once __DIR__ . '/inc/panel-layout.php';

girisZorunlu();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_dogrula();
    $islem = $_POST['islem'] ?? '';
    $id = (int)($_POST['id'] ?? 0);

    if ($islem === 'kaydet') {
        $baslik = trim($_POST['baslik'] ?? '');
        $aciklama = trim($_POST['aciklama'] ?? '');
        $ikon = trim($_POST['ikon'] ?? '');
        $aktif = isset($_POST['aktif']) ? 1 : 0;
        if ($baslik === '') {
            flash('hata', 'Başlık zorunludur.');
        } elseif ($id > 0) {
            db()->prepare('UPDATE hizmetler SET baslik=?, aciklama=?, ikon=?, aktif=? WHERE id=?')
                ->execute([$baslik, $aciklama, $ikon, $aktif, $id]);
            flash('mesaj', 'Hizmet güncellendi.');
        } else {
            $sira = (int)db()->query('SELECT COALESCE(MAX(sira),0)+1 FROM hizmetler')->fetchColumn();
            db()->prepare('INSERT INTO hizmetler (baslik, aciklama, ikon, sira, aktif) VALUES (?,?,?,?,?)')
                ->execute([$baslik, $aciklama, $ikon, $sira, $aktif]);
            flash('mesaj', 'Hizmet eklendi.');
        }
    } elseif ($islem === 'durum' && $id > 0) {
        db()->prepare('UPDATE hizmetler SET aktif = 1 - aktif WHERE id = ?')->execute([$id]);
        flash('mesaj', 'Hizmet durumu değişti.');
    }
    header('Location: /yonetim/hizmetler.php');
    exit;
}

$duzenle = null;
if (!empty($_GET['id'])) {
    $st = db()->prepare('SELECT * FROM hizmetler WHERE id = ?');
    $st->execute([(int)$_GET['id']]);
    $duzenle = $st->fetch() ?: null;
}
$hizmetler = db()->query('SELECT * FROM hizmetler ORDER BY sira ASC, id ASC')->fetchAll();

panelBasi('Hizmetler');
?>
<div class="p-iki-kolon">
<section>
  <p class="p-not">Sürükleyip bırakarak sıralayın; sıra anında kaydedilir.
    <span id="hizmet-sira-durum" class="p-sira-durum" role="status" aria-live="polite"></span></p>
  <ul class="p-liste p-siralanabilir" data-tablo="hizmetler" data-durum="hizmet-sira-durum" data-csrf="<?php echo e(csrf_token()); ?>">
    <?php foreach ($hizmetler as $h): ?>
    <li draggable="true" data-id="<?php echo $h['id']; ?>">
      <span><span class="p-tut" aria-hidden="true">⠿</span> <strong><?php echo e($h['baslik']); ?></strong>
        <span class="p-rozet <?php echo $h['aktif'] ? 'p-rozet-ok' : ''; ?>"><?php echo $h['aktif'] ? 'aktif' : 'pasif'; ?></span></span>
      <span class="p-islemler">
        <a href="/yonetim/hizmetler.php?id=<?php echo $h['id']; ?>">Düzenle</a>
        <form method="post" action="/yonetim/hizmetler.php">
          <input type="hidden" name="csrf" value="<?php echo e(csrf_token()); ?>">
          <input type="hidden" name="islem" value="durum">
          <input type="hidden" name="id" value="<?php echo $h['id']; ?>">
          <button type="submit" class="p-link-btn"><?php echo $h['aktif'] ? 'Pasifleştir' : 'Aktifleştir'; ?></button>
        </form>
      </span>
    </li>
    <?php endforeach; ?>
  </ul>
</section>
<section>
  <h2><?php echo $duzenle ? 'Hizmeti düzenle' : 'Yeni hizmet'; ?></h2>
  <form class="p-form" method="post" action="/yonetim/hizmetler.php">
    <input type="hidden" name="csrf" value="<?php echo e(csrf_token()); ?>">
    <input type="hidden" name="islem" value="kaydet">
    <input type="hidden" name="id" value="<?php echo (int)($duzenle['id'] ?? 0); ?>">
    <label>Başlık *
      <input type="text" name="baslik" required value="<?php echo e($duzenle['baslik'] ?? ''); ?>">
    </label>
    <label>Açıklama
      <textarea name="aciklama" rows="4"><?php echo e($duzenle['aciklama'] ?? ''); ?></textarea>
    </label>
    <label>İkon adı
      <input type="text" name="ikon" placeholder="kamera, mikrofon..." value="<?php echo e($duzenle['ikon'] ?? ''); ?>">
    </label>
    <label class="p-onay">
      <input type="checkbox" name="aktif" value="1" <?php echo ($duzenle['aktif'] ?? 1) ? 'checked' : ''; ?>> Aktif
    </label>
    <div class="p-arac">
      <button type="submit" class="p-btn">Kaydet</button>
      <?php if ($duzenle): ?><a href="/yonetim/hizmetler.php">Yeni kayda geç</a><?php endif; ?>
    </div>
  </form>
</section>
</div>
<?php panelSonu(); ?>
