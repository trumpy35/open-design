# Edi Medya Yeni Site — PROGRESS

Loop protokolü: PLANLA → UYGULA → DOĞRULA (php -l + render) → İŞARETLE

Canlı site: https://edimedya.com (aktif) — canonical: non-www, https.

## Sprint 1 — DB + panel iskeleti + ünlü CRUD + sıralama
- [x] DB şeması (`db/schema.sql`): unluler, hizmetler, sayfalar, ayarlar, kullanicilar
- [x] Seed verisi (`db/seed.sql`): ayarlar, örnek hizmetler, sabit sayfalar, admin kullanıcı
- [x] Çekirdek include'lar: config, db (PDO), functions (foto işleme, KVKK invariantı), seo
- [x] Panel iskeleti: login (password_hash + CSRF), layout, dashboard
- [x] Ünlü CRUD: liste, ekle/düzenle, pasifleştir
- [x] FOTO YÜKLEME: min çözünürlük reddi, orijinal saklama, grid + detay boyutları
      sunucuda üretim (GD, WebP; WebP yoksa JPEG fallback)
- [x] SIRALAMA: sürükle-bırak (vanilla JS) + AJAX `sira` kaydı (`yonetim/ajax/sirala.php`)
- [x] KVKK güvencesi: `izin_tarihi` boşsa aktif=1 yapılamaz (panel reddi + SQL sorgu invariantı)

## Sprint 2 — Ön yüz
- [x] Anasayfa: hero + ünlü grid (sira ASC, aktif=1, izin_tarihi dolu)
- [x] Ünlü detay sayfası (slug bazlı, Person JSON-LD)
- [x] Lazy-load (`loading="lazy"`, ilk satır eager) + WebP + `srcset`
- [x] Mobil öncelikli grid: mobil 2 kolon, desktop 3-4 kolon

## Sprint 3 — Hizmetler/iletişim/sayfalar + SEO/GEO
- [x] Hizmetler sayfası + panel CRUD
- [x] Sabit sayfa (sayfa.php, slug bazlı) + panel CRUD (meta alanlarıyla)
- [x] İletişim sayfası (ayarlar'dan iletişim + sosyal linkler)
- [x] SEO katmanı: meta description tüm sayfalarda, Organization JSON-LD (tüm sayfalar),
      Person JSON-LD (ünlü detay), canonical, OG etiketleri
- [x] robots.txt (AI botlarına açık), llms.txt, sitemap.php (dinamik XML)
- [x] .htaccess: www→non-www 301, https yönlendirme, temiz URL (unlu/{slug}, sayfa/{slug})

## Sprint 4 — Hız + test + deploy
- [x] LCP hedefi: < 2.5s — hero görseli `fetchpriority="high"` + preload, geri kalan lazy
- [x] `php -l` tüm dosyalar
- [x] Render smoke testi (SQLite ile: anasayfa, detay, panel login, KVKK reddi, sıralama AJAX)
- [ ] Canlıya deploy — **ONAY NOKTASI** (edimedya.com aktif; geçiş planı README'de)

## Revizyon turu — hızlı kurulum + SEO/GEO tam performans
- [x] Varsayılan depolama SQLite'a alındı: `veri/edimedya.sqlite`, ilk istekte
      otomatik şema + seed (`inc/kurulum.php`) — phpMyAdmin/SQL import adımı kalktı
- [x] MySQL isteğe bağlı yol olarak korundu (`db/schema.sql` + `db/seed.sql`)
- [x] SEO/GEO genişletme: WebSite JSON-LD site genelinde, ItemList (anasayfa),
      BreadcrumbList (detay + sabit sayfalar), OfferCatalog/Service (hizmetler),
      og:locale + Twitter Card etiketleri, `og:type=profile` (ünlü detay)
- [x] robots.txt AI bot kapsamı genişletildi (OpenAI/Anthropic/Perplexity/Google/
      Meta/Apple/CCBot/Amazon/ByteDance/DeepSeek/Mistral/Cohere)
- [x] SQLite için updated_at güncellemeleri UPDATE sorgularına eklendi

## Revizyon turu 2 — site tamamen panelden yönetilebilir (backend tamam)
- [x] Logo yükleme panelden (Ayarlar > Logo: PNG/JPEG/WebP yükle veya kaldır)
- [x] Şifre değiştirme panelden (Profil & Şifre — phpMyAdmin gerekmez)
- [x] Hizmet sıralama sürükle-bırak (ünlülerle aynı altyapı; sirala.php tablo
      whitelist'iyle genelleştirildi)
- [x] Menü yönetimi: sayfalara "üst menüde göster" seçeneği (menude kolonu);
      üst menü ve footer artık aktif sayfalardan dinamik kurulur
- [x] Var olan SQLite kurulumları için otomatik göç (menude kolonu ALTER ile eklenir)

## Onay bekleyenler
- DB şeması kilidi (schema.sql incelemesi)
- Tasarım: onaylı mockup elimizde yok — mevcut tasarım nötr/foto odaklı; mockup gelince
  piksel hizalama turu yapılacak (sapma onaya gelir)
- Canlıya deploy
