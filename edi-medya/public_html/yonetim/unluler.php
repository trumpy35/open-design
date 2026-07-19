<?php
require_once __DIR__ . '/inc/panel-layout.php';

girisZorunlu();

// Aktif/pasif değiştirme (KVKK invariantından geçerek)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['islem'] ?? '') === 'durum') {
    csrf_dogrula();
    $id = (int)($_POST['id'] ?? 0);
    $st = db()->prepare('SELECT * FROM unluler WHERE id = ?');
    $st->execute([$id]);
    $u = $st->fetch();
    if ($u) {
        $yeni = $u['aktif'] ? 0 : 1;
        if ($yeni === 1 && !yayinaAlinabilir($u['izin_tarihi'])) {
            flash('hata', $u['ad'] . ' yayına alınamaz: izin tarihi boş (KVKK). Önce düzenleyip izin tarihini girin.');
        } else {
            db()->prepare('UPDATE unluler SET aktif = ? WHERE id = ?')->execute([$yeni, $id]);
            flash('mesaj', $u['ad'] . ($yeni ? ' yayına alındı.' : ' pasifleştirildi.'));
        }
    }
    header('Location: /yonetim/unluler.php');
    exit;
}

$unluler = db()->query('SELECT * FROM unluler ORDER BY sira ASC, id ASC')->fetchAll();

panelBasi('Ünlüler & Sıralama');
?>
<p class="p-arac">
  <a class="p-btn" href="/yonetim/unlu-form.php">+ Yeni ünlü</a>
  <span class="p-not">Kartları sürükleyip bırakın; anasayfa sırası anında kaydedilir.</span>
  <span id="sira-durum" class="p-sira-durum" role="status" aria-live="polite"></span>
</p>

<ul id="unlu-liste" class="p-unlu-liste p-siralanabilir" data-tablo="unluler" data-durum="sira-durum" data-csrf="<?php echo e(csrf_token()); ?>">
  <?php foreach ($unluler as $u):
      $yayinda = $u['aktif'] && yayinaAlinabilir($u['izin_tarihi']); ?>
  <li class="p-unlu<?php echo $yayinda ? '' : ' p-unlu-pasif'; ?>" draggable="true" data-id="<?php echo $u['id']; ?>">
    <span class="p-tut" aria-hidden="true">⠿</span>
    <?php if ($u['foto_kirpim']): ?>
      <img src="<?php echo e(fotoUrl($u['foto_kirpim'])); ?>" alt="" width="44" height="55" loading="lazy">
    <?php else: ?>
      <span class="p-foto-yok" title="Foto yok"></span>
    <?php endif; ?>
    <span class="p-unlu-ad">
      <strong><?php echo e($u['ad']); ?></strong>
      <em><?php echo e($u['alan']); ?></em>
    </span>
    <span class="p-rozetler">
      <?php if (!yayinaAlinabilir($u['izin_tarihi'])): ?>
        <span class="p-rozet p-rozet-kvkk" title="İzin tarihi boş — KVKK gereği yayına alınamaz">izin yok</span>
      <?php endif; ?>
      <span class="p-rozet <?php echo $yayinda ? 'p-rozet-ok' : ''; ?>"><?php echo $yayinda ? 'yayında' : 'pasif'; ?></span>
    </span>
    <span class="p-islemler">
      <a href="/yonetim/unlu-form.php?id=<?php echo $u['id']; ?>">Düzenle</a>
      <form method="post" action="/yonetim/unluler.php">
        <input type="hidden" name="csrf" value="<?php echo e(csrf_token()); ?>">
        <input type="hidden" name="islem" value="durum">
        <input type="hidden" name="id" value="<?php echo $u['id']; ?>">
        <button type="submit" class="p-link-btn"><?php echo $u['aktif'] ? 'Pasifleştir' : 'Yayına al'; ?></button>
      </form>
    </span>
  </li>
  <?php endforeach; ?>
</ul>
<?php if (!$unluler): ?><p class="p-not">Henüz ünlü eklenmedi.</p><?php endif; ?>
<?php panelSonu(); ?>
