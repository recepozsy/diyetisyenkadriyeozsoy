# Diyetisyen Kadriye Özsoy — Web Sitesi

Diyetisyen Kadriye Özsoy'un tanıtım, hizmet ve blog web sitesi. Altyapı `kemalkayaokay` projesiyle aynıdır: **PHP + MySQL (PDO) + Tailwind CSS**, özel yönetim paneli (`/yonetim`) ile blog ve hizmet içerikleri yönetilir.

## Özellikler

- **Ana sayfa:** Hero, Hakkımda, Hizmetler, Danışmanlık Süreci, **BKİ (Beden Kitle İndeksi) hesaplayıcı**, son blog yazıları, Sıkça Sorulan Sorular, iletişim
- **Hizmetler** (`/uzmanliklar`): Panelden yönetilir. Veritabanında kayıt yokken varsayılan 6 hizmet gösterilir (`includes/services.php`)
- **Blog** (`/blog-list`): Kategori filtresi, arama, sayfalama, tekil yazı sayfası ve "Diğer Yazılar"
- **İletişim formu:** Resend API ile e-posta; bot tuzağı (honeypot) ve basit hız sınırı
- **SEO:** Ortak meta/OG etiketleri, `Dietitian` ve `FAQPage` yapısal verisi, dinamik `sitemap.xml`
- WhatsApp butonu, site içi arama, mobil uyumlu tasarım, 404 sayfası

## ⚙️ Tek yerden ayarlar — `includes/site.php`

İsim, telefon, WhatsApp, e-posta, Instagram, adres, Google Maps, çalışma saatleri, Google Analytics ve alan adı **tek dosyadan** yönetilir. Bir alanı boş (`''`) bırakırsanız ilgili buton sitede gizlenir.

> **Not:** İletişim formu e-postaları Resend üzerinden `mail_from` adresinden gönderilir; bu adresin alan adı (`diyetisyenkadriyeozsoy.com`) Resend panelinde doğrulanmalıdır. Mesajlar `mail_to` adresine (Gmail) iletilir.

**Fotoğraf:** `images/kadriye-ozsoy.webp` adıyla dikey (4:5) bir fotoğraf yükleyin. Dosya yokken hero ve Hakkımda bölümlerinde dekoratif bir görsel gösterilir.

**Hakkımda metni** (`includes/home/about.php`) taslaktır; mezuniyet, deneyim ve sertifika bilgileriyle kişiselleştirilmelidir. SSS soruları `includes/home/faq.php` içindedir.

## Önceki siteden aktarılan blog yazıları

`database.sql`, eski siteden yedeklenen **11 blog yazısını** içerir. Yazılar HTML'e çevrildi, kategorilere ayrıldı ve eski adresleri (slug) korundu. Örnek: `/insulin-direnci-nedir`.

Eski kapak görselleri olmadığı için yazılar **görselsiz** aktarılmıştır; görseller yönetim panelinden (Blog Düzenle) yeniden eklenebilir.

## Kurulum

1. `includes/config.example.php` → `includes/config.php` olarak kopyalayın; veritabanı bilgilerini ve Resend API anahtarını girin.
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
| `contact-api.php` | İletişim formu endpoint'i (Resend) |
| `sitemap.php` | `/sitemap.xml` |
| `includes/site.php` | Marka & iletişim ayarları, yardımcı fonksiyonlar |
| `includes/head.php` | Ortak `<head>` (SEO, font, CSS, Analytics) |
| `includes/header.php`, `footer.php`, `whatsapp.php`, `scripts.php` | Ortak bileşenler |
| `yonetim/` | Yönetim paneli (blog, kategori, hizmet, kullanıcı) |
| `css/input.css` → `css/tailwind.css` | Tailwind kaynak ve derlenmiş çıktı |
| `database.sql`, `db-schema.md` | Veritabanı kurulumu ve şema dokümanı |
