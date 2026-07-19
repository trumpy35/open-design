<?php
require_once __DIR__ . '/inc/layout.php';

$slug = $_GET['slug'] ?? '';
$sayfa = null;
if ($slug !== '') {
    $st = db()->prepare('SELECT * FROM sayfalar WHERE slug = ? AND aktif = 1 LIMIT 1');
    $st->execute([$slug]);
    $sayfa = $st->fetch() ?: null;
}
if (!$sayfa) {
    http_response_code(404);
    sayfaBasi(['title' => 'Bulunamadı | ' . ayar('site_adi')]);
    echo '<section class="bolum kapsayici"><h1>Sayfa bulunamadı</h1><p><a href="/">Anasayfaya dön</a></p></section>';
    sayfaSonu();
    exit;
}

sayfaBasi([
    'title' => trim((string)$sayfa['meta_title']) !== '' ? $sayfa['meta_title'] : $sayfa['baslik'] . ' | ' . ayar('site_adi'),
    'description' => $sayfa['meta_description'] ?? '',
    'canonical' => rtrim(SITE_URL, '/') . '/sayfa/' . $sayfa['slug'],
    'jsonld' => [breadcrumbSemasi([
        ['name' => 'Anasayfa', 'url' => rtrim(SITE_URL, '/') . '/'],
        ['name' => $sayfa['baslik']],
    ])],
]);
?>

<section class="bolum kapsayici icerik-dar">
  <h1><?php echo e($sayfa['baslik']); ?></h1>
  <div class="icerik"><?php echo $sayfa['icerik']; /* panelden gelen güvenilir HTML */ ?></div>
</section>

<?php sayfaSonu(); ?>
