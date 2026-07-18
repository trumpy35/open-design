<?php
/** SEO/GEO katmanı: meta etiketleri, canonical, OG, Organization + Person JSON-LD. */

require_once __DIR__ . '/functions.php';

/**
 * $seo: ['title','description','canonical','og_image','jsonld' => [..ek şemalar..]]
 * Organization şeması her sayfaya otomatik eklenir (GEO: AI motorları için tutarlı kimlik).
 */
function seoHead(array $seo): string
{
    $siteAdi = ayar('site_adi', 'Edi Medya');
    $siteUrl = rtrim(SITE_URL, '/');
    $title = trim($seo['title'] ?? '') !== '' ? $seo['title'] : $siteAdi;
    $desc = trim($seo['description'] ?? '') !== '' ? $seo['description'] : ayar('site_aciklama');
    $canonical = $seo['canonical'] ?? ($siteUrl . strtok($_SERVER['REQUEST_URI'] ?? '/', '?'));
    $ogImage = $seo['og_image'] ?? '';

    $out  = '<title>' . e($title) . "</title>\n";
    $out .= '<meta name="description" content="' . e($desc) . "\">\n";
    $out .= '<link rel="canonical" href="' . e($canonical) . "\">\n";
    $out .= '<meta property="og:type" content="website">' . "\n";
    $out .= '<meta property="og:site_name" content="' . e($siteAdi) . "\">\n";
    $out .= '<meta property="og:title" content="' . e($title) . "\">\n";
    $out .= '<meta property="og:description" content="' . e($desc) . "\">\n";
    $out .= '<meta property="og:url" content="' . e($canonical) . "\">\n";
    if ($ogImage !== '') {
        $out .= '<meta property="og:image" content="' . e($siteUrl . $ogImage) . "\">\n";
    }

    $semalar = [organizationSemasi()];
    foreach ($seo['jsonld'] ?? [] as $ek) {
        $semalar[] = $ek;
    }
    foreach ($semalar as $sema) {
        $out .= '<script type="application/ld+json">'
            . json_encode($sema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
            . "</script>\n";
    }
    return $out;
}

function organizationSemasi(): array
{
    $siteUrl = rtrim(SITE_URL, '/');
    $sosyal = array_values(array_filter([
        ayar('instagram'), ayar('twitter'), ayar('linkedin'), ayar('youtube'),
    ]));
    $sema = [
        '@context' => 'https://schema.org',
        '@type' => 'Organization',
        'name' => ayar('site_adi', 'Edi Medya'),
        'url' => $siteUrl,
        'description' => ayar('site_aciklama'),
    ];
    if (ayar('logo') !== '') {
        $sema['logo'] = $siteUrl . ayar('logo');
    }
    if (ayar('eposta') !== '') {
        $sema['email'] = ayar('eposta');
    }
    if (ayar('telefon') !== '') {
        $sema['telephone'] = ayar('telefon');
    }
    if ($sosyal) {
        $sema['sameAs'] = $sosyal;
    }
    return $sema;
}

/** Ünlü detay sayfası için Person JSON-LD — en güçlü SEO varlığı. */
function personSemasi(array $unlu): array
{
    $siteUrl = rtrim(SITE_URL, '/');
    $sema = [
        '@context' => 'https://schema.org',
        '@type' => 'Person',
        'name' => $unlu['ad'],
        'url' => $siteUrl . '/unlu/' . $unlu['slug'],
        'jobTitle' => $unlu['alan'],
        'affiliation' => [
            '@type' => 'Organization',
            'name' => ayar('site_adi', 'Edi Medya'),
            'url' => $siteUrl,
        ],
    ];
    if (!empty($unlu['foto_detay'])) {
        $sema['image'] = $siteUrl . fotoUrl($unlu['foto_detay']);
    }
    if (!empty($unlu['bio'])) {
        $sema['description'] = mb_substr(strip_tags($unlu['bio']), 0, 300);
    }
    return $sema;
}
