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

    // Uzmanlık kaydını getir
    $specialty = $db->fetch(
        "SELECT * FROM specialties WHERE slug = :slug AND status = 'published'",
        [':slug' => $slug]
    );

    if (!$specialty) {
        render_404();
    }

    // Pagination
    $limit  = 9;
    $page   = max(1, (int)($_GET['page'] ?? 1));
    $offset = ($page - 1) * $limit;

    $total_posts = $db->fetch(
        "SELECT COUNT(*) as total FROM specialty_posts WHERE specialty_id = :sid AND status = 'published'",
        [':sid' => $specialty['id']]
    )['total'];

    $total_pages = max(1, (int)ceil($total_posts / $limit));
    if ($page > $total_pages) $page = $total_pages;

    $posts = $db->fetchAll(
        "SELECT * FROM specialty_posts
         WHERE specialty_id = :sid AND status = 'published'
         ORDER BY created_at DESC
         LIMIT " . (int)$limit . " OFFSET " . (int)$offset,
        [':sid' => $specialty['id']]
    );

} catch (Exception $e) {
    header('Location: /uzmanliklar');
    exit;
}

$spec_name  = htmlspecialchars($specialty['name']);
$spec_slug  = htmlspecialchars($specialty['slug']);
$cover_url  = !empty($specialty['cover_image']) ? '/' . htmlspecialchars($specialty['cover_image']) : '';
$seo_desc   = !empty($specialty['description'])
    ? mb_substr(strip_tags($specialty['description']), 0, 157) . '...'
    : $spec_name . ' hakkında bilgiler ve beslenme danışmanlığı.';
$canonical  = site_url('/uzmanlik/') . $spec_slug;
?>
<!DOCTYPE html>
<html lang="tr">
<head>
<?php
$meta = [
    'title'       => $specialty['name'] . ' | ' . site('full_name'),
    'description' => $seo_desc,
    'path'        => '/uzmanlik/' . $specialty['slug'],
    'image'       => $cover_url ?: null,
];
include __DIR__ . '/includes/head.php';
?>
</head>
<body class="bg-stone-50 font-sans text-stone-800">
<?php include __DIR__ . '/includes/header.php'; ?>

<!-- Hero Section -->
<section class="bg-stone-50 py-16 border-b border-stone-200">
    <div class="container mx-auto px-4">
        <div class="text-center">
            <nav class="flex items-center justify-center space-x-2 text-sm text-stone-500 mb-5" aria-label="Breadcrumb">
                <a href="/" class="hover:text-emerald-600 transition-colors">Ana Sayfa</a>
                <svg class="w-4 h-4 opacity-40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
                <a href="/uzmanliklar" class="hover:text-emerald-600 transition-colors">Hizmetler</a>
                <svg class="w-4 h-4 opacity-40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
                <span class="text-stone-800 font-medium"><?= $spec_name ?></span>
            </nav>
            <h1 class="text-4xl md:text-5xl font-bold text-stone-800 mb-4"><?= $spec_name ?></h1>
            <?php if (!empty($specialty['description'])): ?>
            <p class="text-xl text-stone-600 max-w-2xl mx-auto mb-4">
                <?= htmlspecialchars(mb_substr(strip_tags($specialty['description']), 0, 200)) ?>
            </p>
            <?php endif; ?>
            <span class="inline-flex items-center gap-1.5 text-stone-500 text-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <?= (int)$total_posts ?> yazı
            </span>
        </div>
    </div>
</section>

<!-- Posts Grid -->
<section class="py-16">
    <div class="container mx-auto px-4">
        <?php if (!empty($posts)): ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-12">
            <?php foreach ($posts as $post):
                $ptitle   = htmlspecialchars($post['title']);
                $pslug    = htmlspecialchars($post['slug']);
                $pdate    = date('Y-m-d', strtotime($post['created_at']));
                $pImgUrl  = htmlspecialchars($post['main_image'] ?? '');
                if ($pImgUrl && str_starts_with($pImgUrl, 'images/')) {
                    $thumbUrl = str_replace('images/', 'images/thumbnail/', $pImgUrl);
                    if (file_exists(__DIR__ . '/' . $thumbUrl)) $pImgUrl = $thumbUrl;
                }
                $pSummary = mb_substr(strip_tags($post['content']), 0, 150) . '...';
            ?>
            <article class="post-card bg-white rounded-2xl shadow-lg overflow-hidden hover-lift border border-stone-100 cursor-pointer"
                     onclick="window.location.href='/uzmanlik-yazi/<?= $pslug ?>'">
                <div class="h-48 bg-stone-100 flex items-center justify-center overflow-hidden">
                    <?php if ($pImgUrl): ?>
                    <img src="/<?= $pImgUrl ?>" alt="<?= $ptitle ?>" loading="lazy"
                         class="w-full h-full object-cover transition-transform duration-300 hover:scale-105">
                    <?php else: ?>
                    <div class="w-full h-full bg-gradient-to-br from-stone-100 to-stone-200 flex items-center justify-center">
                        <svg class="w-12 h-12 text-stone-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                  d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <?php endif; ?>
                </div>
                <div class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-stone-500 text-sm font-medium">
                            <?= $pdate ?>
                        </span>
                        <span class="inline-flex items-center rounded-md px-2 py-1 text-xs font-medium ring-1 ring-inset bg-emerald-100 text-emerald-700 ring-emerald-600/20">
                            <?= $spec_name ?>
                        </span>
                    </div>
                    <h3 class="text-xl font-bold mb-3 text-stone-800 leading-tight"><?= $ptitle ?></h3>
                    <p class="text-stone-600 mb-4 line-clamp-3 text-sm"><?= htmlspecialchars($pSummary) ?></p>
                    <a href="/uzmanlik-yazi/<?= $pslug ?>"
                       class="text-emerald-600 font-semibold hover:text-emerald-800 transition-colors inline-flex items-center text-sm">
                        Devamını Oku
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                </div>
            </article>
            <?php endforeach; ?>
        </div>

        <!-- Pagination -->
        <?php if ($total_pages > 1): ?>
        <section class="py-8 border-t border-stone-100 mt-4">
            <div class="flex justify-center">
                <nav class="flex space-x-2">
                    <?php if ($page > 1): ?>
                    <a href="/uzmanlik/<?= $spec_slug ?>?page=<?= $page - 1 ?>"
                       class="px-4 py-2 text-emerald-600 bg-stone-100 rounded-lg hover:bg-stone-200 transition-colors">
                        Önceki
                    </a>
                    <?php else: ?>
                    <button class="px-4 py-2 text-stone-400 bg-stone-100 rounded-lg cursor-not-allowed" disabled>Önceki</button>
                    <?php endif; ?>

                    <?php
                    $start_page = max(1, $page - 1);
                    $end_page   = min($total_pages, $page + 1);
                    if ($page == 1) $end_page = min($total_pages, 3);
                    elseif ($page == $total_pages) $start_page = max(1, $total_pages - 2);
                    for ($i = $start_page; $i <= $end_page; $i++):
                    ?>
                    <?php if ($i === $page): ?>
                    <span class="px-4 py-2 bg-emerald-600 text-white rounded-lg"><?= $i ?></span>
                    <?php else: ?>
                    <a href="/uzmanlik/<?= $spec_slug ?>?page=<?= $i ?>"
                       class="px-4 py-2 text-stone-700 bg-stone-100 rounded-lg hover:bg-stone-200 transition-colors"><?= $i ?></a>
                    <?php endif; ?>
                    <?php endfor; ?>

                    <?php if ($page < $total_pages): ?>
                    <a href="/uzmanlik/<?= $spec_slug ?>?page=<?= $page + 1 ?>"
                       class="px-4 py-2 text-emerald-600 bg-stone-100 rounded-lg hover:bg-stone-200 transition-colors">
                        Sonraki
                    </a>
                    <?php else: ?>
                    <button class="px-4 py-2 text-stone-400 bg-stone-100 rounded-lg cursor-not-allowed" disabled>Sonraki</button>
                    <?php endif; ?>
                </nav>
            </div>
        </section>
        <?php endif; ?>

        <?php else: ?>
        <div class="text-center py-24">
            <svg class="w-16 h-16 text-stone-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M9.172 16.172a4 4 0 015.656 0M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            <h3 class="text-xl font-semibold text-stone-600 mb-2">Bu alanda henüz yazı bulunmuyor.</h3>
            <p class="text-stone-500 mb-4">Yakında güncellenecektir.</p>
            <a href="/uzmanliklar" class="text-emerald-600 font-semibold hover:text-emerald-800 transition-colors inline-flex items-center gap-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                Tüm Hizmetlere Dön
            </a>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
<?php include __DIR__ . '/includes/whatsapp.php'; ?>
<?php include __DIR__ . '/includes/scripts.php'; ?>
</body>
</html>

