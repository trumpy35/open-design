# Edi Medya — Yeni Site

PHP 8 + MySQL, framework'süz; cPanel shared hosting hedefli. Yönetim paneli: `/yonetim`.
Canlı site: https://edimedya.com (mevcut site aktif — geçiş planı aşağıda).

## Dizinler

- `public_html/` — site kökü (cPanel'de `public_html`'e kopyalanır)
  - `inc/` — config, DB (PDO), yardımcılar, SEO katmanı
  - `yonetim/` — yönetim paneli
  - `uploads/unluler/{orijinal,grid,detay}` — foto işleme çıktıları (runtime'da oluşur)
- `db/schema.sql` — MySQL şeması, `db/seed.sql` — başlangıç verisi

## Kurulum (cPanel)

1. cPanel'de MySQL veritabanı + kullanıcı oluşturun; `db/schema.sql` ve `db/seed.sql`
   dosyalarını phpMyAdmin'den içe aktarın.
2. `public_html/` içeriğini sitenin köküne yükleyin.
3. `inc/config.sample.php` → `inc/config.php` kopyalayın, DB bilgilerini girin.
4. `uploads/` klasörünün yazılabilir olduğundan emin olun (0755, PHP kullanıcısı sahipli).
5. `/yonetim` → kullanıcı `admin`, şifre `degistir-beni`. **İlk girişte şifreyi değiştirin**
   (şimdilik: phpMyAdmin'de `kullanicilar.sifre_hash` alanına yeni
   `password_hash('yeni-sifre', PASSWORD_DEFAULT)` çıktısını yazın).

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
