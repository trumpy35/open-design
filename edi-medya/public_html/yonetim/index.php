<?php
require_once __DIR__ . '/inc/panel-layout.php';

girisZorunlu();

$toplam = (int)db()->query('SELECT COUNT(*) FROM unluler')->fetchColumn();
$yayinda = (int)db()->query('SELECT COUNT(*) FROM unluler WHERE ' . yayinKosulu())->fetchColumn();
$izinsiz = (int)db()->query("SELECT COUNT(*) FROM unluler WHERE izin_tarihi IS NULL OR izin_tarihi = ''")->fetchColumn();
$hizmet = (int)db()->query('SELECT COUNT(*) FROM hizmetler WHERE aktif = 1')->fetchColumn();

panelBasi('Panel');
?>
<div class="p-kartlar">
  <a class="p-kart" href="/yonetim/unluler.php"><strong><?php echo $yayinda; ?></strong> yayında ünlü <em>(toplam <?php echo $toplam; ?>)</em></a>
  <a class="p-kart<?php echo $izinsiz > 0 ? ' p-kart-dikkat' : ''; ?>" href="/yonetim/unluler.php"><strong><?php echo $izinsiz; ?></strong> izin tarihi eksik <em>KVKK: yayına alınamaz</em></a>
  <a class="p-kart" href="/yonetim/hizmetler.php"><strong><?php echo $hizmet; ?></strong> aktif hizmet</a>
</div>
<p class="p-not">Anasayfa foto sırası <a href="/yonetim/unluler.php">Ünlüler &amp; Sıralama</a> ekranından sürükle-bırak ile düzenlenir.</p>
<?php panelSonu(); ?>
