<?php
/**
 * SQLite otomatik kurulum: tablolar yoksa şemayı ve başlangıç verisini oluşturur.
 * db() ilk bağlantıda çağırır — ayrı bir SQL import adımı gerekmez.
 * MySQL kullanılacaksa (opsiyonel) db/schema.sql + db/seed.sql elle import edilir.
 */

function veritabaniKur(PDO $pdo): void
{
    $var = $pdo->query("SELECT name FROM sqlite_master WHERE type='table' AND name='unluler'")->fetch();
    if ($var) {
        veritabaniGoc($pdo);
        return;
    }

    $pdo->exec("CREATE TABLE unluler (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        ad TEXT NOT NULL,
        slug TEXT NOT NULL UNIQUE,
        alan TEXT NOT NULL DEFAULT '',
        bio TEXT,
        foto TEXT,
        foto_kirpim TEXT,
        foto_detay TEXT,
        sira INTEGER NOT NULL DEFAULT 0,
        aktif INTEGER NOT NULL DEFAULT 0,
        izin_tarihi TEXT,
        meta_description TEXT,
        created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
        updated_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
    )");
    $pdo->exec("CREATE INDEX ix_unluler_yayin ON unluler (aktif, sira)");

    $pdo->exec("CREATE TABLE hizmetler (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        baslik TEXT NOT NULL,
        aciklama TEXT,
        ikon TEXT,
        sira INTEGER NOT NULL DEFAULT 0,
        aktif INTEGER NOT NULL DEFAULT 1
    )");

    $pdo->exec("CREATE TABLE sayfalar (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        slug TEXT NOT NULL UNIQUE,
        baslik TEXT NOT NULL,
        icerik TEXT,
        meta_title TEXT,
        meta_description TEXT,
        aktif INTEGER NOT NULL DEFAULT 1,
        menude INTEGER NOT NULL DEFAULT 0,
        updated_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
    )");

    $pdo->exec("CREATE TABLE ayarlar (anahtar TEXT PRIMARY KEY, deger TEXT)");

    $pdo->exec("CREATE TABLE kullanicilar (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        kullanici_adi TEXT NOT NULL UNIQUE,
        sifre_hash TEXT NOT NULL,
        ad TEXT NOT NULL DEFAULT '',
        aktif INTEGER NOT NULL DEFAULT 1,
        son_giris TEXT
    )");

    // Başlangıç verisi
    $pdo->prepare('INSERT INTO kullanicilar (kullanici_adi, sifre_hash, ad) VALUES (?,?,?)')
        ->execute(['admin', password_hash('degistir-beni', PASSWORD_DEFAULT), 'Yönetici']);

    $ayar = $pdo->prepare('INSERT INTO ayarlar (anahtar, deger) VALUES (?,?)');
    foreach ([
        ['site_adi', 'Edi Medya'],
        ['site_url', 'https://edimedya.com'],
        ['slogan', 'Ünlü iletişimi ve medya ajansı'],
        ['site_aciklama', 'Edi Medya; oyuncu, müzisyen ve fenomenlerle marka iş birlikleri, reklam ve medya projeleri yöneten iletişim ajansıdır.'],
        ['logo', ''], ['renk_birincil', '#111111'], ['renk_vurgu', '#c8a24a'],
        ['telefon', ''], ['eposta', 'info@edimedya.com'], ['adres', ''],
        ['instagram', ''], ['twitter', ''], ['linkedin', ''], ['youtube', ''],
    ] as [$a, $d]) {
        $ayar->execute([$a, $d]);
    }

    $hizmet = $pdo->prepare('INSERT INTO hizmetler (baslik, aciklama, ikon, sira, aktif) VALUES (?,?,?,?,1)');
    $hizmet->execute(['Ünlü İş Birlikleri', 'Markanız için doğru ünlü eşleşmesi, sözleşme ve süreç yönetimi.', 'yildiz', 1]);
    $hizmet->execute(['Reklam Filmi Cast', 'Reklam filmleri için oyuncu ve ünlü cast yönetimi.', 'kamera', 2]);
    $hizmet->execute(['Sosyal Medya Kampanyaları', 'Fenomen ve ünlülerle sosyal medya kampanya kurgusu ve yürütmesi.', 'megafon', 3]);
    $hizmet->execute(['Etkinlik & Lansman', 'Etkinlik, davet ve lansmanlarda ünlü katılımı organizasyonu.', 'sahne', 4]);

    $sayfa = $pdo->prepare('INSERT INTO sayfalar (slug, baslik, icerik, meta_title, meta_description, aktif, menude) VALUES (?,?,?,?,?,1,?)');
    $sayfa->execute(['hakkimizda', 'Hakkımızda',
        '<p>Edi Medya, markalar ile ünlüler arasında köprü kuran bir iletişim ajansıdır.</p>',
        'Hakkımızda | Edi Medya',
        'Edi Medya kimdir? Ünlü iletişimi ve medya ajansı olarak markalara sunduğumuz hizmetler ve yaklaşımımız.', 1]);
    $sayfa->execute(['kvkk', 'KVKK Aydınlatma Metni',
        '<p>Kişisel verilerin korunması kapsamındaki aydınlatma metni bu sayfada yayınlanır.</p>',
        'KVKK Aydınlatma Metni | Edi Medya',
        'Edi Medya KVKK aydınlatma metni: kişisel verilerin işlenmesi, saklanması ve haklarınız.', 0]);
}

/** Var olan SQLite kurulumlarına geriye dönük kolon ekler (idempotent). */
function veritabaniGoc(PDO $pdo): void
{
    $kolonlar = array_column($pdo->query('PRAGMA table_info(sayfalar)')->fetchAll(), 'name');
    if (!in_array('menude', $kolonlar, true)) {
        $pdo->exec('ALTER TABLE sayfalar ADD COLUMN menude INTEGER NOT NULL DEFAULT 0');
        $pdo->exec("UPDATE sayfalar SET menude = 1 WHERE slug = 'hakkimizda'");
    }
}
