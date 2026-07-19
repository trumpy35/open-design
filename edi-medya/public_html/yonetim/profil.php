<?php
require_once __DIR__ . '/inc/panel-layout.php';

girisZorunlu();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_dogrula();
    $mevcut = $_POST['mevcut_sifre'] ?? '';
    $yeni = $_POST['yeni_sifre'] ?? '';
    $tekrar = $_POST['yeni_sifre_tekrar'] ?? '';

    $st = db()->prepare('SELECT * FROM kullanicilar WHERE id = ?');
    $st->execute([$_SESSION['kullanici_id']]);
    $k = $st->fetch();

    if (!$k || !password_verify($mevcut, $k['sifre_hash'])) {
        flash('hata', 'Mevcut şifre hatalı.');
    } elseif (mb_strlen($yeni) < 8) {
        flash('hata', 'Yeni şifre en az 8 karakter olmalı.');
    } elseif ($yeni !== $tekrar) {
        flash('hata', 'Yeni şifreler birbirini tutmuyor.');
    } else {
        db()->prepare('UPDATE kullanicilar SET sifre_hash = ? WHERE id = ?')
            ->execute([password_hash($yeni, PASSWORD_DEFAULT), $k['id']]);
        flash('mesaj', 'Şifreniz güncellendi.');
    }
    header('Location: /yonetim/profil.php');
    exit;
}

$kullanici = aktifKullanici();

panelBasi('Profil & Şifre');
?>
<p class="p-not">Kullanıcı: <strong><?php echo e($kullanici['kullanici_adi'] ?? ''); ?></strong></p>
<form class="p-form" method="post" action="/yonetim/profil.php">
  <input type="hidden" name="csrf" value="<?php echo e(csrf_token()); ?>">
  <label>Mevcut şifre
    <input type="password" name="mevcut_sifre" required autocomplete="current-password">
  </label>
  <label>Yeni şifre (en az 8 karakter)
    <input type="password" name="yeni_sifre" required minlength="8" autocomplete="new-password">
  </label>
  <label>Yeni şifre (tekrar)
    <input type="password" name="yeni_sifre_tekrar" required minlength="8" autocomplete="new-password">
  </label>
  <div class="p-arac"><button type="submit" class="p-btn">Şifreyi değiştir</button></div>
</form>
<?php panelSonu(); ?>
