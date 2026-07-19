-- Edi Medya — başlangıç verisi
-- Admin şifresi kurulumda değiştirilmelidir (README'ye bak).
-- Aşağıdaki hash 'degistir-beni' şifresine aittir (password_hash / bcrypt).

INSERT INTO kullanicilar (kullanici_adi, sifre_hash, ad) VALUES
  ('admin', '$2y$12$NR0ZB3XAahAFQm4MHV/45ul0x9JDqHosQI8OJdqCMPUHGXPr/c8Wm', 'Yönetici');

INSERT INTO ayarlar (anahtar, deger) VALUES
  ('site_adi', 'Edi Medya'),
  ('site_url', 'https://edimedya.com'),
  ('slogan', 'Ünlü iletişimi ve medya ajansı'),
  ('site_aciklama', 'Edi Medya; oyuncu, müzisyen ve fenomenlerle marka iş birlikleri, reklam ve medya projeleri yöneten iletişim ajansıdır.'),
  ('logo', ''),
  ('renk_birincil', '#111111'),
  ('renk_vurgu', '#c8a24a'),
  ('telefon', ''),
  ('eposta', 'info@edimedya.com'),
  ('adres', ''),
  ('instagram', ''),
  ('twitter', ''),
  ('linkedin', ''),
  ('youtube', '');

INSERT INTO hizmetler (baslik, aciklama, ikon, sira, aktif) VALUES
  ('Ünlü İş Birlikleri', 'Markanız için doğru ünlü eşleşmesi, sözleşme ve süreç yönetimi.', 'yildiz', 1, 1),
  ('Reklam Filmi Cast', 'Reklam filmleri için oyuncu ve ünlü cast yönetimi.', 'kamera', 2, 1),
  ('Sosyal Medya Kampanyaları', 'Fenomen ve ünlülerle sosyal medya kampanya kurgusu ve yürütmesi.', 'megafon', 3, 1),
  ('Etkinlik & Lansman', 'Etkinlik, davet ve lansmanlarda ünlü katılımı organizasyonu.', 'sahne', 4, 1);

INSERT INTO sayfalar (slug, baslik, icerik, meta_title, meta_description, aktif, menude) VALUES
  ('hakkimizda', 'Hakkımızda', '<p>Edi Medya, markalar ile ünlüler arasında köprü kuran bir iletişim ajansıdır.</p>', 'Hakkımızda | Edi Medya', 'Edi Medya kimdir? Ünlü iletişimi ve medya ajansı olarak markalara sunduğumuz hizmetler ve yaklaşımımız.', 1, 1),
  ('kvkk', 'KVKK Aydınlatma Metni', '<p>Kişisel verilerin korunması kapsamındaki aydınlatma metni bu sayfada yayınlanır.</p>', 'KVKK Aydınlatma Metni | Edi Medya', 'Edi Medya KVKK aydınlatma metni: kişisel verilerin işlenmesi, saklanması ve haklarınız.', 1, 0);
