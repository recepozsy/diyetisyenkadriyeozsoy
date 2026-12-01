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
                'description' => 'Diyetisyen Kadriye Özsoy ile kişiye özel beslenme programları, sağlıklı kilo yönetimi, hastalıklarda beslenme ve online diyet danışmanlığı.',

                // ── Alan adı (sonunda / olmadan) ─────────────────────────
                'url'         => 'https://diyetisyenkadriyeozsoy.com',

                // ── İletişim ─────────────────────────────────────────────
                'phone'         => '+90 500 000 00 00',   // Görünen format
                'phone_raw'     => '+905000000000',        // tel: bağlantısı için
                'whatsapp'      => '905000000000',         // wa.me için (başında + olmadan)
                'email'         => 'info@diyetisyenkadriyeozsoy.com',
                'instagram'     => 'diyetisyenkadriyeozsoy', // @ olmadan kullanıcı adı
                'address'       => 'Adres bilgisi eklenecek',
                'city'          => 'İzmir',
                'maps_url'      => '',  // Google Maps paylaşım linki (ör. https://maps.app.goo.gl/...)
                'maps_embed'    => '',  // Google Maps > Paylaş > Harita yerleştir > iframe src değeri
                'appointment_url' => '', // Harici randevu sistemi varsa linki; boşsa iletişim formuna yönlendirir

                'working_hours' => [
                    'Pazartesi - Cuma' => '09:00 - 18:00',
                    'Cumartesi'        => '10:00 - 14:00',
                    'Pazar'            => 'Kapalı',
                ],

                // ── Analitik ─────────────────────────────────────────────
                'ga_id'       => '',   // Google Analytics ölçüm kimliği (ör. G-XXXXXXX)

                // ── Görseller ────────────────────────────────────────────
                'photo'       => '/images/kadriye-ozsoy.webp', // Hero / Hakkımda fotoğrafı
                'og_image'    => '/images/og-image.jpg',

                // ── İletişim formu (Resend) ──────────────────────────────
                'mail_from'   => 'iletisim@diyetisyenkadriyeozsoy.com', // Resend'de doğrulanmış alan adından
                'mail_to'     => 'info@diyetisyenkadriyeozsoy.com',
            ];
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

    /** Randevu butonu hedefi (harici sistem yoksa iletişim bölümü). */
    function appointment_href(): string
    {
        return site('appointment_url') ?: '/#contact';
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
