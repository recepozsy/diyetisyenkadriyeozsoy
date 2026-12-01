<?php
require_once __DIR__ . '/includes/site.php';
if (!headers_sent()) http_response_code(404);
$meta = ['title' => 'Sayfa bulunamadı | ' . site('full_name'), 'robots' => 'noindex'];
?>
<!DOCTYPE html>
<html lang="tr">
<head>
<?php include __DIR__ . '/includes/head.php'; ?>
</head>
<body class="bg-stone-50 font-sans text-stone-800">
<?php include __DIR__ . '/includes/header.php'; ?>
<main id="main" class="py-24 lg:py-32">
    <div class="container mx-auto px-4 text-center max-w-xl">
        <p class="text-7xl" aria-hidden="true">🥕</p>
        <h1 class="mt-6 text-3xl md:text-4xl font-extrabold text-stone-900">Aradığınız sayfa bulunamadı</h1>
        <p class="mt-4 text-lg text-stone-600">Sayfa taşınmış ya da kaldırılmış olabilir. Ana sayfaya dönebilir veya blog yazılarına göz atabilirsiniz.</p>
        <div class="mt-8 flex flex-col sm:flex-row gap-3 justify-center">
            <a href="/" class="btn-primary">Ana Sayfaya Dön</a>
            <a href="/blog-list" class="btn-secondary">Blog Yazıları</a>
        </div>
    </div>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
<?php include __DIR__ . '/includes/scripts.php'; ?>
</body>
</html>
