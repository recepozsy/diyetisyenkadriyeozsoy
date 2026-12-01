# CLAUDE.md — Geliştirme Rehberi

Diyetisyen Kadriye Özsoy tanıtım sitesi. PHP 8.1+ / MySQL (PDO) / Tailwind CSS 3 (derlenmiş). Framework yok; sayfalar düz PHP dosyalarıdır.

## Kurallar
- Marka ve iletişim bilgilerini **asla** sayfalara sabit yazma; `site('anahtar')` kullan (`includes/site.php`). HTML çıktısında `e()` ile kaçışla.
- Yeni sayfalar `<head>` içinde `$meta` dizisini tanımlayıp `includes/head.php`'yi include eder; ardından header / footer / whatsapp / scripts.
- Tailwind sınıfı ekledikten/değiştirdikten sonra `npm run build:css` çalıştır ve `css/tailwind.css`'i commit et. CDN kullanma.
- Ortak bileşen sınıfları (`btn-primary`, `btn-secondary`, `eyebrow`, `hover-lift`, `article-content`) `css/input.css` içindedir.
- Renk paleti (logodan): ana renk `emerald` (700/800/900), marka vurgusu `berry` (logodaki pembe #EC008C; metinde `berry-700`+ kullan, kontrast için), ikincil sıcak vurgu `amber`, nötr `stone`. Pembeyi yalnızca küçük vurgularda kullan (çizgi, nokta, etiket, ikon); büyük alanlarda ve butonlarda yeşil kalsın. Mavi/mor kullanma.
- Kopya metinler Türkçe, sıcak ama profesyonel; sağlık iddiası veya garanti ("X kilo garantili" vb.) yazma.
- Veritabanı erişimi try/catch içinde olmalı; DB yokken sayfa hata vermeden render edilmeli.
- Erişilebilirlik: WCAG AA kontrast, ≥44px dokunma alanları, `prefers-reduced-motion` desteği, anlamlı `alt` metinleri.

## Çalıştırma
`php -S localhost:8000 router.php`
