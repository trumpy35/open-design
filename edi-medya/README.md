# Edi Medya — Yeni Site

PHP 8, framework'süz; cPanel shared hosting hedefli. Varsayılan depolama **SQLite**
(sıfır kurulum — DB ilk istekte otomatik oluşur); MySQL isteğe bağlı. Yönetim
paneli: `/yonetim`. Canlı site: https://edimedya.com (mevcut site aktif — geçiş
planı aşağıda).

## Dizinler

- `public_html/` — site kökü (cPanel'de `public_html`'e kopyalanır)
  - `inc/` — config, DB (PDO), otomatik kurulum, yardımcılar, SEO katmanı
  - `yonetim/` — yönetim paneli
  - `uploads/unluler/{orijinal,grid,detay}` — foto işleme çıktıları (runtime'da oluşur)
- `veri/` — SQLite dosyası burada oluşur (web kökünün DIŞINDA tutulur)
- `db/schema.sql` + `db/seed.sql` — yalnızca MySQL'e geçilirse gerekir

## Kurulum (cPanel) — hızlı yol (SQLite, SQL adımı YOK)

1. `public_html/` içeriğini sitenin köküne, `veri/` klasörünü bir üst dizine
   (home dizininize, `public_html`'in yanına) yükleyin.
2. `inc/config.sample.php` → `inc/config.php` kopyalayın. Varsayılanlar yeterli;
   sadece gerekirse `SITE_URL`'i düzenleyin.
3. `uploads/` ve `veri/` klasörlerinin yazılabilir olduğundan emin olun (0755).
4. Siteyi açın — veritabanı, şema ve başlangıç içeriği ilk istekte otomatik kurulur.
5. `/yonetim` → kullanıcı `admin`, şifre `degistir-beni`. **İlk girişte şifreyi
   Profil & Şifre ekranından değiştirin.**

MySQL'e geçmek isterseniz: `config.php`'de MySQL DSN satırlarını açın ve
`db/schema.sql` + `db/seed.sql` dosyalarını phpMyAdmin'den import edin.

## Kritik davranışlar

- **KVKK**: `izin_tarihi` boş olan ünlü yayına alınamaz. Panel aktif işaretlese bile
  pasif kaydeder ve uyarır; ön yüz sorguları da aynı şartı içerir (`yayinKosulu()`).
- **Foto yükleme**: en az `MIN_FOTO_GENISLIK × MIN_FOTO_YUKSEKLIK` (varsayılan 1200×1200)
  altındaki fotoğraflar reddedilir. Orijinal saklanır; grid (640×800, 4:5 kırpım) ve
  detay (1400px) boyutları sunucuda WebP olarak üretilir (WebP yoksa JPEG).
- **Sıralama**: `/yonetim/unluler.php` üzerinde sürükle-bırak; `ajax/sirala.php`
  transaction ile `sira` kolonunu günceller.
- **SEO/GEO**: tüm sayfalarda meta description + canonical + OG; Organization JSON-LD
  her sayfada, Person JSON-LD ünlü detayında. `robots.txt` AI botlarına açık; `llms.txt`
  ve dinamik `sitemap.xml` mevcut. `.htaccess` www→non-www ve https 301 yapar.

## Canlıya geçiş planı (ONAY NOKTASI)

1. Alt alan adında (ör. `yeni.edimedya.com`) kurup içerik girişi ve onay.
2. DNS/kök değişimini tek seferde yapın; eski site yedeklenir.
3. Eski URL yapısından farklı adresler varsa 301 haritası `.htaccess`'e eklenir.

## Geliştirme notu

Testte MySQL yoksa `EDI_CONFIG` ortam değişkeni ile SQLite DSN'li alternatif config
verilebilir (bkz. `inc/db.php`); üretimde daima `inc/config.php` kullanılır.
