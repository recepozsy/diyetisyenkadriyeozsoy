<?php
require_once __DIR__ . '/includes/site.php';
require_once __DIR__ . '/includes/Database.php';

if (empty($_GET['slug'])) {
    header('Location: /uzmanliklar');
    exit;
}

$slug = trim($_GET['slug']);

try {
    $db = new Database();

    $post = $db->fetch(
        "SELECT sp.*, s.name as specialty_name, s.slug as specialty_slug
         FROM specialty_posts sp
         JOIN specialties s ON s.id = sp.specialty_id
         WHERE sp.slug = :slug AND sp.status = 'published'",
        [':slug' => $slug]
    );

    if (!$post) {
        render_404();
    }

    // Görüntülenme sayısını artır
    $db->query("UPDATE specialty_posts SET view_count = view_count + 1 WHERE id = :id", [':id' => $post['id']]);

    // İlgili yazılar (aynı uzmanlıktan rastgele 3)
    $relatedPosts = $db->fetchAll(
        "SELECT * FROM specialty_posts
         WHERE specialty_id = :sid AND id != :cid AND status = 'published'
         ORDER BY RAND() LIMIT 3",
        [':sid' => $post['specialty_id'], ':cid' => $post['id']]
    );

} catch (Exception $e) {
    header('Location: /uzmanliklar');
    exit;
}

$title        = htmlspecialchars($post['title']);
$specName     = htmlspecialchars($post['specialty_name']);
$specSlug     = htmlspecialchars($post['specialty_slug']);
$fileUrl      = htmlspecialchars($post['main_image'] ?? '');
$date         = date('d F Y', strtotime($post['created_at']));
$contentHtml  = $post['content'];

$summary_text = trim(preg_replace('/\s+/', ' ', strip_tags($contentHtml)));
$seo_desc     = mb_substr($summary_text, 0, 157) . '...';
$seo_image    = $fileUrl ? site('url') . '/' . ltrim($fileUrl, '/') : site_url(site('og_image'));
$canonical    = site_url('/uzmanlik-yazi/') . htmlspecialchars($post['slug']);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
<?php
$meta = [
    'title'       => $post['title'] . ' | ' . site('full_name'),
    'description' => $seo_desc,
    'path'        => '/uzmanlik-yazi/' . $post['slug'],
    'image'       => $fileUrl ? '/' . ltrim($post['main_image'], '/') : null,
    'type'        => 'article',
];
include __DIR__ . '/includes/head.php';
?>
</head>
<body class="bg-stone-50 font-sans text-stone-800">
<?php include __DIR__ . '/includes/header.php'; ?>

<!-- Makale İçeriği -->
<main class="py-12">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto">

            <!-- Breadcrumb -->
            <nav class="flex items-center flex-wrap gap-2 mb-8 text-sm text-stone-400" aria-label="Breadcrumb">
                <a href="/" class="hover:text-emerald-600 transition-colors">Ana Sayfa</a>
                <svg class="w-4 h-4 opacity-40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                <a href="/uzmanliklar" class="hover:text-emerald-600 transition-colors">Hizmetler</a>
                <svg class="w-4 h-4 opacity-40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                <a href="/uzmanlik/<?= $specSlug ?>" class="hover:text-emerald-600 transition-colors"><?= $specName ?></a>
                <svg class="w-4 h-4 opacity-40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                <span class="text-stone-600 font-medium truncate max-w-xs"><?= $title ?></span>
            </nav>

            <!-- Uzmanlık Etiketi -->
            <div class="mb-4">
                <a href="/uzmanlik/<?= $specSlug ?>"
                   class="inline-flex items-center px-3 py-1 rounded-full bg-emerald-100 text-emerald-700 text-xs font-bold uppercase tracking-wider hover:bg-emerald-200 transition-colors">
                    <?= $specName ?>
                </a>
            </div>

            <!-- Başlık -->
            <h1 class="text-3xl md:text-4xl font-extrabold text-stone-900 leading-tight mb-4 tracking-tight"><?= $title ?></h1>

            <!-- Meta Bilgiler -->
            <div class="flex flex-wrap items-center gap-4 mb-8 text-sm text-stone-400 border-b border-stone-100 pb-6">
                <span class="flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <?= $date ?>
                </span>
                <span class="flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    <?= number_format($post['view_count']) ?> görüntülenme
                </span>
            </div>

            <!-- Kapak Görseli -->
            <?php if ($fileUrl): ?>
            <div class="mb-10 rounded-2xl overflow-hidden shadow-lg">
                <img src="/<?= $fileUrl ?>" alt="<?= $title ?>"
                     class="w-full h-auto max-h-96 object-cover"
                     loading="eager">
            </div>
            <?php endif; ?>

            <!-- Makale İçeriği -->
            <div class="max-w-none">
                <div class="bg-white rounded-3xl border border-stone-200 p-6 sm:p-10 mb-8 article-content">
                    <?= $contentHtml ?>
                </div>
            </div>

            <!-- Alt Navigasyon -->
            <div class="mt-4 pt-6 border-t border-stone-100">
                <a href="/uzmanlik/<?= $specSlug ?>"
                   class="inline-flex items-center text-emerald-600 font-semibold hover:text-emerald-800 transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16l-4-4m0 0l4-4m-4 4h18"/></svg>
                    <?= $specName ?> sayfasına dön
                </a>
            </div>
        </div>
    </div>
</main>

<!-- İlgili Yazılar -->
<?php if (!empty($relatedPosts)): ?>
<section class="py-12 bg-stone-50 border-t border-stone-100">
    <div class="container mx-auto px-4">
        <h2 class="text-2xl font-bold text-stone-800 mb-8">Bu Konuyla İlgili Diğer Yazılar</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <?php foreach ($relatedPosts as $rp):
                $rpImg = htmlspecialchars($rp['main_image'] ?? '');
                if ($rpImg && str_starts_with($rpImg, 'images/')) {
                    $rpThumb = str_replace('images/', 'images/thumbnail/', $rpImg);
                    if (file_exists(__DIR__ . '/' . $rpThumb)) $rpImg = $rpThumb;
                }
                $rpSummary = mb_substr(strip_tags($rp['content']), 0, 100) . '...';
            ?>
            <a href="/uzmanlik-yazi/<?= htmlspecialchars($rp['slug']) ?>"
               class="bg-white rounded-xl shadow overflow-hidden hover-lift group flex flex-col">
                <div class="overflow-hidden" style="height:160px;">
                    <?php if ($rpImg): ?>
                    <img src="/<?= $rpImg ?>" alt="<?= htmlspecialchars($rp['title']) ?>"
                         loading="lazy"
                         class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                    <?php else: ?>
                    <div class="w-full h-full bg-gradient-to-br from-emerald-600 to-emerald-800"></div>
                    <?php endif; ?>
                </div>
                <div class="p-4 flex-1 flex flex-col">
                    <h3 class="font-bold text-stone-800 text-sm leading-snug mb-2 group-hover:text-emerald-600 transition-colors">
                        <?= htmlspecialchars($rp['title']) ?>
                    </h3>
                    <p class="text-stone-500 text-xs leading-relaxed flex-1"><?= htmlspecialchars($rpSummary) ?></p>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php include __DIR__ . '/includes/footer.php'; ?>
<?php include __DIR__ . '/includes/whatsapp.php'; ?>
<?php include __DIR__ . '/includes/scripts.php'; ?>
</body>
</html>

