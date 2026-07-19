<?php
require_once __DIR__ . '/inc/panel-layout.php';

girisZorunlu();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_dogrula();
    $id = (int)($_POST['id'] ?? 0);
    $baslik = trim($_POST['baslik'] ?? '');
    $icerik = $_POST['icerik'] ?? '';
    $metaTitle = trim($_POST['meta_title'] ?? '');
    $metaDesc = trim($_POST['meta_description'] ?? '');
    $aktif = isset($_POST['aktif']) ? 1 : 0;
    $menude = isset($_POST['menude']) ? 1 : 0;

    if ($baslik === '') {
        flash('hata', 'Başlık zorunludur.');
    } else {
        $slug = trim($_POST['slug'] ?? '') !== '' ? slugla($_POST['slug']) : slugla($baslik);
        $st = db()->prepare('SELECT COUNT(*) FROM sayfalar WHERE slug = ? AND id != ?');
        $st->execute([$slug, $id]);
        if ((int)$st->fetchColumn() > 0) {
            flash('hata', "'$slug' adresi başka bir sayfada kullanılıyor.");
        } elseif ($id > 0) {
            db()->prepare('UPDATE sayfalar SET slug=?, baslik=?, icerik=?, meta_title=?, meta_description=?, aktif=?, menude=?, updated_at=CURRENT_TIMESTAMP WHERE id=?')
                ->execute([$slug, $baslik, $icerik, $metaTitle, $metaDesc, $aktif, $menude, $id]);
            flash('mesaj', 'Sayfa güncellendi.');
        } else {
            db()->prepare('INSERT INTO sayfalar (slug, baslik, icerik, meta_title, meta_description, aktif, menude) VALUES (?,?,?,?,?,?,?)')
                ->execute([$slug, $baslik, $icerik, $metaTitle, $metaDesc, $aktif, $menude]);
            flash('mesaj', 'Sayfa eklendi.');
        }
    }
    header('Location: /yonetim/sayfalar.php');
    exit;
}

$duzenle = null;
if (!empty($_GET['id'])) {
    $st = db()->prepare('SELECT * FROM sayfalar WHERE id = ?');
    $st->execute([(int)$_GET['id']]);
    $duzenle = $st->fetch() ?: null;
}
$sayfalar = db()->query('SELECT * FROM sayfalar ORDER BY baslik ASC')->fetchAll();

panelBasi('Sayfalar');
?>
<div class="p-iki-kolon">
<section>
  <ul class="p-liste">
    <?php foreach ($sayfalar as $s): ?>
    <li>
      <span><strong><?php echo e($s['baslik']); ?></strong> <em>/sayfa/<?php echo e($s['slug']); ?></em>
        <span class="p-rozet <?php echo $s['aktif'] ? 'p-rozet-ok' : ''; ?>"><?php echo $s['aktif'] ? 'aktif' : 'pasif'; ?></span></span>
      <span class="p-islemler"><a href="/yonetim/sayfalar.php?id=<?php echo $s['id']; ?>">Düzenle</a></span>
    </li>
    <?php endforeach; ?>
  </ul>
</section>
<section>
  <h2><?php echo $duzenle ? 'Sayfayı düzenle' : 'Yeni sayfa'; ?></h2>
  <form class="p-form" method="post" action="/yonetim/sayfalar.php">
    <input type="hidden" name="csrf" value="<?php echo e(csrf_token()); ?>">
    <input type="hidden" name="id" value="<?php echo (int)($duzenle['id'] ?? 0); ?>">
    <label>Başlık *
      <input type="text" name="baslik" required value="<?php echo e($duzenle['baslik'] ?? ''); ?>">
    </label>
    <label>Adres (slug — boşsa başlıktan üretilir)
      <input type="text" name="slug" value="<?php echo e($duzenle['slug'] ?? ''); ?>">
    </label>
    <label>İçerik (HTML)
      <textarea name="icerik" rows="10"><?php echo e($duzenle['icerik'] ?? ''); ?></textarea>
    </label>
    <label>Meta title (SEO)
      <input type="text" name="meta_title" maxlength="190" value="<?php echo e($duzenle['meta_title'] ?? ''); ?>">
    </label>
    <label>Meta description (SEO)
      <textarea name="meta_description" rows="2" maxlength="320"><?php echo e($duzenle['meta_description'] ?? ''); ?></textarea>
    </label>
    <label class="p-onay">
      <input type="checkbox" name="aktif" value="1" <?php echo ($duzenle['aktif'] ?? 1) ? 'checked' : ''; ?>> Aktif
    </label>
    <label class="p-onay">
      <input type="checkbox" name="menude" value="1" <?php echo !empty($duzenle['menude']) ? 'checked' : ''; ?>> Üst menüde göster
    </label>
    <div class="p-arac">
      <button type="submit" class="p-btn">Kaydet</button>
      <?php if ($duzenle): ?><a href="/yonetim/sayfalar.php">Yeni kayda geç</a><?php endif; ?>
    </div>
  </form>
</section>
</div>
<?php panelSonu(); ?>
