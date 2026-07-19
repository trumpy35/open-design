-- Edi Medya — MySQL şeması (utf8mb4)
-- ONAY NOKTASI: bu şema kilitlenmeden panel/ön yüz alan eklemesi yapılmaz.

CREATE TABLE IF NOT EXISTS unluler (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  ad VARCHAR(190) NOT NULL,
  slug VARCHAR(190) NOT NULL,
  alan VARCHAR(100) NOT NULL DEFAULT '' COMMENT 'oyuncu, müzisyen, ...',
  bio TEXT NULL,
  foto VARCHAR(255) NULL COMMENT 'orijinal dosya yolu (uploads/unluler/orijinal/...)',
  foto_kirpim VARCHAR(255) NULL COMMENT 'grid kırpımı (uploads/unluler/grid/...)',
  foto_detay VARCHAR(255) NULL COMMENT 'detay boyutu (uploads/unluler/detay/...)',
  sira INT NOT NULL DEFAULT 0,
  aktif TINYINT(1) NOT NULL DEFAULT 0,
  izin_tarihi DATE NULL COMMENT 'KVKK: boşsa yayına alınamaz',
  meta_description VARCHAR(320) NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_unluler_slug (slug),
  KEY ix_unluler_yayin (aktif, sira)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

CREATE TABLE IF NOT EXISTS hizmetler (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  baslik VARCHAR(190) NOT NULL,
  aciklama TEXT NULL,
  ikon VARCHAR(100) NULL COMMENT 'ikon adı (ör. kamera, mikrofon)',
  sira INT NOT NULL DEFAULT 0,
  aktif TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (id),
  KEY ix_hizmetler_yayin (aktif, sira)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

CREATE TABLE IF NOT EXISTS sayfalar (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  slug VARCHAR(190) NOT NULL,
  baslik VARCHAR(190) NOT NULL,
  icerik MEDIUMTEXT NULL,
  meta_title VARCHAR(190) NULL,
  meta_description VARCHAR(320) NULL,
  aktif TINYINT(1) NOT NULL DEFAULT 1,
  menude TINYINT(1) NOT NULL DEFAULT 0 COMMENT 'üst menüde göster',
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_sayfalar_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

CREATE TABLE IF NOT EXISTS ayarlar (
  anahtar VARCHAR(100) NOT NULL,
  deger TEXT NULL,
  PRIMARY KEY (anahtar)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

CREATE TABLE IF NOT EXISTS kullanicilar (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  kullanici_adi VARCHAR(100) NOT NULL,
  sifre_hash VARCHAR(255) NOT NULL,
  ad VARCHAR(190) NOT NULL DEFAULT '',
  aktif TINYINT(1) NOT NULL DEFAULT 1,
  son_giris TIMESTAMP NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_kullanicilar_kadi (kullanici_adi)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;
