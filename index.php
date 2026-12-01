<?php
require_once __DIR__ . '/includes/site.php';
$meta = [
    'title'       => site('full_name') . ' | ' . site('tagline') . (site('city') ? ' - ' . site('city') : ''),
    'description' => site('description'),
    'path'        => '/',
];
?>
<!DOCTYPE html>
<html lang="tr">
<head>
<?php include __DIR__ . '/includes/head.php'; ?>
    <script type="application/ld+json">
    <?= json_encode(array_filter([
        '@context'  => 'https://schema.org',
        '@type'     => 'Dietitian',
        'name'      => site('full_name'),
        'url'       => site_url('/'),
        'image'     => site_url(site('og_image')),
        'logo'      => site_url('/images/logo.png'),
        'telephone' => site('phone_raw') ?: null,
        'email'     => site('email') ?: null,
        'address'   => site('address') ? ['@type' => 'PostalAddress', 'streetAddress' => site('address'), 'addressLocality' => site('city'), 'addressCountry' => 'TR'] : null,
        'sameAs'    => site('instagram') ? ['https://www.instagram.com/' . site('instagram') . '/'] : null,
    ]), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>
    </script>
</head>
<body class="bg-stone-50 font-sans text-stone-800">
<?php include __DIR__ . '/includes/header.php'; ?>

<main id="main">
<?php
include __DIR__ . '/includes/home/hero.php';
include __DIR__ . '/includes/home/about.php';
include __DIR__ . '/includes/home/uzmanliklar.php';
include __DIR__ . '/includes/home/process.php';
include __DIR__ . '/includes/home/bmi.php';
include __DIR__ . '/includes/home/blog.php';
include __DIR__ . '/includes/home/faq.php';
include __DIR__ . '/includes/home/contact.php';
?>
</main>

<?php
include __DIR__ . '/includes/footer.php';
include __DIR__ . '/includes/whatsapp.php';
include __DIR__ . '/includes/scripts.php';
include __DIR__ . '/includes/home/scripts.php';
?>
</body>
</html>
