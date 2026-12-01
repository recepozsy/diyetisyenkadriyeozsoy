<?php
/**
 * Ortak <head> içeriği.
 *
 * Kullanım (include etmeden önce tanımlayın):
 *   $meta = [
 *     'title'       => 'Sayfa Başlığı',          // zorunlu
 *     'description' => 'Sayfa açıklaması',       // opsiyonel
 *     'path'        => '/blog-list',             // canonical yol, opsiyonel
 *     'image'       => '/images/x.webp',         // OG görseli, opsiyonel
 *     'type'        => 'website' | 'article',    // opsiyonel
 *     'robots'      => 'noindex',                // opsiyonel
 *   ];
 */
require_once __DIR__ . '/site.php';

$meta = $meta ?? [];
$metaTitle       = $meta['title'] ?? site('full_name') . ' - ' . site('tagline');
$metaDescription = $meta['description'] ?? site('description');
$metaUrl         = site_url($meta['path'] ?? '/');
$metaType        = $meta['type'] ?? 'website';
$metaImagePath   = $meta['image'] ?? site('og_image');
$metaImage       = preg_match('#^https?://#', $metaImagePath) ? $metaImagePath : site_url($metaImagePath);
$cssFile         = dirname(__DIR__) . '/css/tailwind.css';
?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($metaTitle) ?></title>
    <meta name="description" content="<?= e($metaDescription) ?>">
    <link rel="canonical" href="<?= e($metaUrl) ?>">
<?php if (!empty($meta['robots'])): ?>
    <meta name="robots" content="<?= e($meta['robots']) ?>">
<?php endif; ?>
    <meta name="theme-color" content="#047857">
    <link rel="icon" href="/images/icon-32.png" type="image/png" sizes="32x32">
    <link rel="icon" href="/images/icon-48.png" type="image/png" sizes="48x48">
    <link rel="icon" href="/images/icon-512.png" type="image/png" sizes="512x512">
    <link rel="apple-touch-icon" href="/images/icon-180.png">

    <!-- Open Graph -->
    <meta property="og:type" content="<?= e($metaType) ?>">
    <meta property="og:locale" content="tr_TR">
    <meta property="og:site_name" content="<?= e(site('full_name')) ?>">
    <meta property="og:url" content="<?= e($metaUrl) ?>">
    <meta property="og:title" content="<?= e($metaTitle) ?>">
    <meta property="og:description" content="<?= e($metaDescription) ?>">
    <meta property="og:image" content="<?= e($metaImage) ?>">

    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= e($metaTitle) ?>">
    <meta name="twitter:description" content="<?= e($metaDescription) ?>">
    <meta name="twitter:image" content="<?= e($metaImage) ?>">

<?php if (site('ga_id')): ?>
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=<?= e(site('ga_id')) ?>"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', '<?= e(site('ga_id')) ?>');
    </script>
<?php endif; ?>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Lora:ital,wght@0,400;0,500;0,600;1,400;1,500&display=swap">

    <link rel="stylesheet" href="/css/tailwind.css?v=<?= is_file($cssFile) ? filemtime($cssFile) : '1' ?>">
