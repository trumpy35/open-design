<?php
/**
 * SEO/GEO katmanı — tam kapsam:
 * meta description + canonical + OG + Twitter Card her sayfada;
 * Organization + WebSite JSON-LD site genelinde; sayfa türüne göre
 * Person / ItemList / BreadcrumbList / Service şemaları eklenir.
 */

require_once __DIR__ . '/functions.php';

/**
 * $seo: ['title','description','canonical','og_image','og_type','jsonld' => [..ek şemalar..]]
 */
function seoHead(array $seo): string
{
    $siteAdi = ayar('site_adi', 'Edi Medya');
    $siteUrl = rtrim(SITE_URL, '/');
    $title = trim($seo['title'] ?? '') !== '' ? $seo['title'] : $siteAdi;
    $desc = trim($seo['description'] ?? '') !== '' ? $seo['description'] : ayar('site_aciklama');
    $canonical = $seo['canonical'] ?? ($siteUrl . strtok($_SERVER['REQUEST_URI'] ?? '/', '?'));
    $ogImage = $seo['og_image'] ?? '';
    $ogType = $seo['og_type'] ?? 'website';

    $out  = '<title>' . e($title) . "</title>\n";
    $out .= '<meta name="description" content="' . e($desc) . "\">\n";
    $out .= '<link rel="canonical" href="' . e($canonical) . "\">\n";
    $out .= '<meta name="theme-color" content="#0e0e10">' . "\n";
    $out .= '<meta property="og:type" content="' . e($ogType) . "\">\n";
    $out .= '<meta property="og:locale" content="tr_TR">' . "\n";
    $out .= '<meta property="og:site_name" content="' . e($siteAdi) . "\">\n";
    $out .= '<meta property="og:title" content="' . e($title) . "\">\n";
    $out .= '<meta property="og:description" content="' . e($desc) . "\">\n";
    $out .= '<meta property="og:url" content="' . e($canonical) . "\">\n";
    $out .= '<meta name="twitter:card" content="' . ($ogImage !== '' ? 'summary_large_image' : 'summary') . "\">\n";
    $out .= '<meta name="twitter:title" content="' . e($title) . "\">\n";
    $out .= '<meta name="twitter:description" content="' . e($desc) . "\">\n";
    if ($ogImage !== '') {
        $out .= '<meta property="og:image" content="' . e($siteUrl . $ogImage) . "\">\n";
        $out .= '<meta name="twitter:image" content="' . e($siteUrl . $ogImage) . "\">\n";
    }

    $semalar = [organizationSemasi(), webSiteSemasi()];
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
        '@id' => $siteUrl . '/#organization',
        'name' => ayar('site_adi', 'Edi Medya'),
        'url' => $siteUrl,
        'description' => ayar('site_aciklama'),
        'knowsAbout' => ['ünlü iletişimi', 'influencer pazarlama', 'reklam filmi cast', 'marka iş birlikleri'],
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
    if (ayar('adres') !== '') {
        $sema['address'] = ayar('adres');
    }
    if ($sosyal) {
        $sema['sameAs'] = $sosyal;
    }
    return $sema;
}

function webSiteSemasi(): array
{
    $siteUrl = rtrim(SITE_URL, '/');
    return [
        '@context' => 'https://schema.org',
        '@type' => 'WebSite',
        '@id' => $siteUrl . '/#website',
        'name' => ayar('site_adi', 'Edi Medya'),
        'url' => $siteUrl,
        'inLanguage' => 'tr',
        'publisher' => ['@id' => $siteUrl . '/#organization'],
    ];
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
        'affiliation' => ['@id' => $siteUrl . '/#organization'],
    ];
    if (!empty($unlu['foto_detay'])) {
        $sema['image'] = $siteUrl . fotoUrl($unlu['foto_detay']);
    }
    if (!empty($unlu['bio'])) {
        $sema['description'] = mb_substr(strip_tags($unlu['bio']), 0, 300);
    }
    return $sema;
}

/** Anasayfa için yayındaki ünlülerin ItemList şeması. */
function unluListesiSemasi(array $unluler): array
{
    $siteUrl = rtrim(SITE_URL, '/');
    $ogeler = [];
    foreach (array_values($unluler) as $i => $u) {
        $ogeler[] = [
            '@type' => 'ListItem',
            'position' => $i + 1,
            'name' => $u['ad'],
            'url' => $siteUrl . '/unlu/' . $u['slug'],
        ];
    }
    return [
        '@context' => 'https://schema.org',
        '@type' => 'ItemList',
        'name' => ayar('site_adi', 'Edi Medya') . ' — İsimler',
        'numberOfItems' => count($ogeler),
        'itemListElement' => $ogeler,
    ];
}

/** BreadcrumbList — [['name' => ..., 'url' => ...], ...] sırayla. */
function breadcrumbSemasi(array $adimlar): array
{
    $ogeler = [];
    foreach (array_values($adimlar) as $i => $adim) {
        $oge = ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $adim['name']];
        if (!empty($adim['url'])) {
            $oge['item'] = $adim['url'];
        }
        $ogeler[] = $oge;
    }
    return [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => $ogeler,
    ];
}

/** Hizmetler sayfası için Service şemaları (OfferCatalog olarak). */
function hizmetKatalogSemasi(array $hizmetler): array
{
    $siteUrl = rtrim(SITE_URL, '/');
    $ogeler = [];
    foreach ($hizmetler as $h) {
        $ogeler[] = [
            '@type' => 'Offer',
            'itemOffered' => [
                '@type' => 'Service',
                'name' => $h['baslik'],
                'description' => $h['aciklama'],
                'provider' => ['@id' => $siteUrl . '/#organization'],
            ],
        ];
    }
    return [
        '@context' => 'https://schema.org',
        '@type' => 'OfferCatalog',
        'name' => ayar('site_adi', 'Edi Medya') . ' Hizmetleri',
        'url' => $siteUrl . '/hizmetler',
        'itemListElement' => $ogeler,
    ];
}
