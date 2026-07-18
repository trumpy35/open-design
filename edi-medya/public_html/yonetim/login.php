<?php
require_once __DIR__ . '/inc/auth.php';

if (girisYapildi()) {
    header('Location: /yonetim/');
    exit;
}

$hata = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_dogrula();
    $kadi = trim($_POST['kullanici_adi'] ?? '');
    $sifre = $_POST['sifre'] ?? '';
    $st = db()->prepare('SELECT * FROM kullanicilar WHERE kullanici_adi = ? AND aktif = 1');
    $st->execute([$kadi]);
    $k = $st->fetch();
    if ($k && password_verify($sifre, $k['sifre_hash'])) {
        session_regenerate_id(true);
        $_SESSION['kullanici_id'] = $k['id'];
        db()->prepare('UPDATE kullanicilar SET son_giris = CURRENT_TIMESTAMP WHERE id = ?')->execute([$k['id']]);
        header('Location: /yonetim/');
        exit;
    }
    $hata = 'Kullanıcı adı veya şifre hatalı.';
}
?><!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>Giriş | Edi Medya Yönetim</title>
<link rel="stylesheet" href="/yonetim/assets/panel.css">
</head>
<body class="p-login-govde">
<form class="p-login" method="post" action="/yonetim/login.php">
  <div class="p-logo">Edi Medya<span>yönetim</span></div>
  <?php if ($hata): ?><div class="p-uyari p-uyari-hata"><?php echo e($hata); ?></div><?php endif; ?>
  <input type="hidden" name="csrf" value="<?php echo e(csrf_token()); ?>">
  <label>Kullanıcı adı
    <input type="text" name="kullanici_adi" required autofocus autocomplete="username">
  </label>
  <label>Şifre
    <input type="password" name="sifre" required autocomplete="current-password">
  </label>
  <button type="submit" class="p-btn">Giriş yap</button>
</form>
</body>
</html>
