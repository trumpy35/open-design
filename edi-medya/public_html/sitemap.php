<?php
require_once __DIR__ . '/inc/functions.php';

header('Content-Type: application/xml; charset=utf-8');
$siteUrl = rtrim(SITE_URL, '/');

$urller = [
    ['loc' => $siteUrl . '/', 'oncelik' => '1.0'],
    ['loc' => $siteUrl . '/hizmetler', 'oncelik' => '0.8'],
    ['loc' => $siteUrl . '/iletisim', 'oncelik' => '0.6'],
];
foreach (db()->query('SELECT slug, updated_at FROM sayfalar WHERE aktif = 1') as $s) {
    $urller[] = ['loc' => $siteUrl . '/sayfa/' . $s['slug'], 'oncelik' => '0.5', 'tarih' => $s['updated_at']];
}
foreach (yayindakiUnluler() as $u) {
    $urller[] = ['loc' => $siteUrl . '/unlu/' . $u['slug'], 'oncelik' => '0.9', 'tarih' => $u['updated_at']];
}

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($urller as $u) {
    echo "  <url>\n    <loc>" . htmlspecialchars($u['loc'], ENT_XML1) . "</loc>\n";
    if (!empty($u['tarih'])) {
        echo '    <lastmod>' . date('Y-m-d', strtotime($u['tarih'])) . "</lastmod>\n";
    }
    echo '    <priority>' . $u['oncelik'] . "</priority>\n  </url>\n";
}
echo "</urlset>\n";
