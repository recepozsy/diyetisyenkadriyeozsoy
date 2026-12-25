<?php
/**
 * Site genelinde kullanılan marka ve iletişim bilgileri.
 *
 * Telefon, e-posta, adres, sosyal medya vb. tüm bilgiler BURADAN yönetilir.
 * Header, footer, iletişim bölümü, WhatsApp butonu ve SEO etiketleri
 * bu dosyadaki değerleri kullanır. Bir bilgiyi boş bırakırsanız ('')
 * ilgili buton/bağlantı sitede gizlenir.
 */

if (!function_exists('site')) {
    function site(?string $key = null)
    {
        static $site = null;

        if ($site === null) {
            $site = [
                // ── Kimlik ───────────────────────────────────────────────
                'name'        => 'Dyt. Kadriye Özsoy',
                'full_name'   => 'Diyetisyen Kadriye Özsoy',
                'title'       => 'Diyetisyen',
                'tagline'     => 'Kişiye Özel Beslenme ve Diyet Danışmanlığı',
                'description' => 'Aydın Efeler\'de Diyetisyen Kadriye Özsoy ile kişiye özel beslenme programları, sağlıklı kilo yönetimi, diyabet ve insülin direncinde beslenme, fonksiyonel beslenme ve online diyet danışmanlığı.',

                // ── Alan adı (sonunda / olmadan) ─────────────────────────
                'url'         => 'https://diyetisyenkadriyeozsoy.com',

                // ── İletişim ─────────────────────────────────────────────
                'phone'         => '+90 546 804 13 64',   // Görünen format
                'phone_raw'     => '+905468041364',        // tel: bağlantısı için
                'whatsapp'      => '905468041364',         // wa.me için (başında + olmadan)
                'email'         => 'dyt.kadriyeozsoy@gmail.com',
                'instagram'     => 'dyt.kadriyeozsoy', // @ olmadan kullanıcı adı (boşsa gizlenir)
                'facebook'      => 'dyt.kadriyeozsoy', // facebook.com/ sonrası sayfa adı
                'address'       => 'Cumhuriyet Mah. 1955 Sk. No:32/2, Argos Plaza Kat:2 Daire:8, 09110 Efeler/Aydın',
                'city'          => 'Aydın',
                // Google Haritalar: işletme kaydına (Google İşletme Profili) bağlanır.
                'maps_url'      => 'https://share.google/pL9jxA2VTKuS5qsW9',
                'maps_place'    => 'Diyetisyen Kadriye Özsoy | Fonksiyonel Tıp Diyetisyeni | Hamile - Sporcu Diyetisyeni, Efeler, Aydın',

                // ── Randevu (DiyetTakip) ─────────────────────────────────
                'appointment_url'   => 'https://app.diyetakip.com/r/kadriye-ozsoy', // "Randevu Al" butonları (yeni sekmede açılır)
                // DiyetTakip gömülü randevu ekranı: iletişim bölümünde iframe olarak gösterilir.
                // Boş bırakılırsa yerine randevu kartı + "Randevu Al" butonu gösterilir.
                'appointment_embed' => 'https://app.diyetakip.com/embed/kadriye-ozsoy?primary=047857&accent=ec008c&radius=16&font=Inter&bg=transparent',

                'working_hours' => [
                    'Pazartesi - Cuma' => '09:00 - 18:00',
                    'Cumartesi'        => '10:00 - 14:00',
                    'Pazar'            => 'Kapalı',
                ],

                // ── Analitik ─────────────────────────────────────────────
                'ga_id'       => 'G-0DCV5KXFKS', // Google Analytics ölçüm kimliği (ör. G-XXXXXXX)

                // ── Görseller ────────────────────────────────────────────
                'photo'       => '/images/kadriye-ozsoy.webp',
                'photo_sm'    => '/images/kadriye-ozsoy-sm.webp',
                'about_photo' => '/images/kadriye-ozsoy-ofis.webp',
                'about_photo_sm' => '/images/kadriye-ozsoy-ofis-sm.webp',
                'og_image'    => '/images/og-image.jpg',
            ];
            $site['maps_embed'] = 'https://maps.google.com/maps?q=' . rawurlencode($site['maps_place']) . '&z=17&hl=tr&output=embed';
        }

        return $key === null ? $site : ($site[$key] ?? '');
    }

    /** HTML çıktısı için kaçışlı değer döndürür. */
    function e($value): string
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
    }

    /** Sitenin mutlak URL'sini üretir: site_url('/blog-list') */
    function site_url(string $path = '/'): string
    {
        return rtrim(site('url'), '/') . '/' . ltrim($path, '/');
    }

    /** Randevu butonu hedefi (harici sistem yoksa sayfadaki randevu/iletişim bölümü). */
    function appointment_href(): string
    {
        return site('appointment_url') ?: '/#randevu';
    }

    /** Randevu linki harici bir sistemse yeni sekmede açılması için gereken öznitelikler. */
    function appointment_attrs(): string
    {
        return site('appointment_url') ? 'target="_blank" rel="noopener"' : '';
    }

    /** 404 sayfasını gösterip betiği sonlandırır. */
    function render_404(): void
    {
        http_response_code(404);
        include dirname(__DIR__) . '/404.php';
        exit;
    }

    /** Görsel dosyası diskte var mı? (/images/... biçimindeki yollar için) */
    function asset_exists(string $path): bool
    {
        return $path !== '' && is_file(dirname(__DIR__) . '/' . ltrim($path, '/'));
    }
}
