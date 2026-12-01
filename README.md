# Diyetisyen Kadriye Özsoy — Web Sitesi

Diyetisyen Kadriye Özsoy'un tanıtım, hizmet ve blog web sitesi. Altyapı `kemalkayaokay` projesiyle aynıdır: **PHP + MySQL (PDO) + Tailwind CSS**, özel yönetim paneli (`/yonetim`) ile blog ve hizmet içerikleri yönetilir.

## Özellikler

- **Ana sayfa:** Hero, Hakkımda, Hizmetler, Danışmanlık Süreci, **BKİ (Beden Kitle İndeksi) hesaplayıcı**, son blog yazıları, Sıkça Sorulan Sorular, iletişim
- **Hizmetler** (`/uzmanliklar`): Panelden yönetilir. Veritabanında kayıt yokken varsayılan 6 hizmet gösterilir (`includes/services.php`)
- **Blog** (`/blog-list`): Kategori filtresi, arama, sayfalama, tekil yazı sayfası ve "Diğer Yazılar"
- **Online randevu:** Tüm "Randevu Al" butonları DiyetTakip randevu sayfasına gider; iletişim bölümünde randevu kartı (veya gömülü DiyetTakip ekranı) bulunur
- **SEO:** Ortak meta/OG etiketleri, `Dietitian` ve `FAQPage` yapısal verisi, dinamik `sitemap.xml`
- WhatsApp butonu, site içi arama, mobil uyumlu tasarım, 404 sayfası

## ⚙️ Tek yerden ayarlar — `includes/site.php`

İsim, telefon, WhatsApp, e-posta, Instagram, adres, Google Maps, çalışma saatleri, Google Analytics ve alan adı **tek dosyadan** yönetilir. Bir alanı boş (`''`) bırakırsanız ilgili buton sitede gizlenir.

### Randevu ayarları

`includes/site.php` içinde:

- `appointment_url`: DiyetTakip randevu sayfası (`https://app.diyetakip.com/r/kadriye-ozsoy`). Butonlar yeni sekmede açılır.
- `appointment_embed`: DiyetTakip'te gömülebilir (iframe) randevu ekranı hazır olduğunda adresi buraya yazın. Doluysa iletişim bölümünde kartın yerine bu ekran gösterilir ve yüksekliği `postMessage` (`diyetakip:resize`) ile otomatik ayarlanır. Widget için hazırlanan istem: `docs/diyetakip-embed-prompt.md`.

**Fotoğraf:** `images/kadriye-ozsoy.webp` adıyla dikey (4:5) bir fotoğraf yükleyin. Dosya yokken hero ve Hakkımda bölümlerinde dekoratif bir görsel gösterilir.

**Hakkımda metni** (`includes/home/about.php`) taslaktır; mezuniyet, deneyim ve sertifika bilgileriyle kişiselleştirilmelidir. SSS soruları `includes/home/faq.php` içindedir.

## Önceki siteden aktarılan blog yazıları

`database.sql`, eski siteden yedeklenen **11 blog yazısını** içerir. Yazılar HTML'e çevrildi, kategorilere ayrıldı ve eski adresleri (slug) korundu. Örnek: `/insulin-direnci-nedir`.

Eski kapak görselleri olmadığı için yazılar **görselsiz** aktarılmıştır; görseller yönetim panelinden (Blog Düzenle) yeniden eklenebilir.

## Kurulum

1. `includes/config.example.php` → `includes/config.php` olarak kopyalayın; veritabanı bilgilerini girin.
2. Veritabanını oluşturun: `database.sql` dosyasını phpMyAdmin ile içe aktarın (tablolar + başlangıç blog kategorileri).
3. İlk yönetici hesabı: tarayıcıda `/yonetim/` adresine gidin. Veritabanında hiç kullanıcı yoksa otomatik olarak **kurulum sayfası** (`/yonetim/kurulum.php`) açılır; kullanıcı adı ve şifre belirleyip hesabı oluşturun. Sayfa ilk hesaptan sonra kendini kapatır, diğer kullanıcılar panelin *Kullanıcılar* sayfasından eklenir.
4. PHP bağımlılıkları: `composer install`
5. CSS (yalnızca tasarım değiştiğinde): `npm install && npm run build:css` — derlenmiş `css/tailwind.css` repoda bulunur.

### Yerel geliştirme

```bash
php -S localhost:8000 router.php
```

`router.php`, `.htaccess` kurallarını yerelde taklit eder. Panel: `http://localhost:8000/yonetim/`

> Veritabanı bağlantısı olmadan da site açılır; hizmetlerde varsayılan liste gösterilir, blog bölümleri gizlenir.

## Proje Yapısı

| Yol | Açıklama |
| --- | --- |
| `index.php` | Ana sayfa (bölümler `includes/home/` altında) |
| `uzmanliklar.php`, `uzmanlik.php`, `uzmanlik-yazi.php` | Hizmet listesi, hizmet detayı, hizmet yazısı |
| `blog-list.php`, `blog.php` | Blog listesi ve tekil yazı |
| `sitemap.php` | `/sitemap.xml` |
| `includes/site.php` | Marka & iletişim ayarları, yardımcı fonksiyonlar |
| `includes/head.php` | Ortak `<head>` (SEO, font, CSS, Analytics) |
| `includes/header.php`, `footer.php`, `whatsapp.php`, `scripts.php` | Ortak bileşenler |
| `yonetim/` | Yönetim paneli (blog, kategori, hizmet, kullanıcı) |
| `css/input.css` → `css/tailwind.css` | Tailwind kaynak ve derlenmiş çıktı |
| `database.sql`, `db-schema.md` | Veritabanı kurulumu ve şema dokümanı |
