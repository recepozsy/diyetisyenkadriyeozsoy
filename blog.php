<?php
require_once __DIR__ . '/includes/site.php';
require_once __DIR__ . '/includes/Database.php';

if (!isset($_GET['slug']) || empty($_GET['slug'])) {
    render_404();
}

$slug = $_GET['slug'];

try {
    $db = new Database();
    $sql = "SELECT b.*, c.category_name, c.category_slug
            FROM blogs b
            LEFT JOIN categories c ON b.category_id = c.id
            WHERE b.slug = :slug AND b.status = 'published'";
    $blog = $db->fetch($sql, [':slug' => $slug]);

    if (!$blog) {
        render_404();
    }

    $title = htmlspecialchars($blog['title']);
    $date = date('Y-m-d', strtotime($blog['created_at']));
    $fileUrl = htmlspecialchars($blog['main_image']);
    $categoryName = htmlspecialchars($blog['category_name'] ?? 'Genel');
    // Veritabanındaki içerik CKEditor'den geldiği için HTML olarak doğrudan basılacak.
    $contentHtml = $blog['content'];

    // SEO description: Admin tarafından girilmişse onu kullan, yoksa içerikten otomatik oluştur
    if (!empty($blog['meta_description'])) {
        $seo_description = $blog['meta_description'];
    } else {
        $summary_text = trim(preg_replace('/\s+/', ' ', strip_tags($contentHtml)));
        $seo_description = mb_substr($summary_text, 0, 157) . '...';
    }

    // SEO Image
    $seo_image = $fileUrl ? site('url') . '/' . ltrim($fileUrl, '/') : site_url(site('og_image'));
    $seo_url = site('url') . '/' . $slug;

    // Rastgele 3 diğer blog yazısını getir
    $randomBlogsSql = "SELECT b.*, c.category_name, c.category_slug
                       FROM blogs b
                       LEFT JOIN categories c ON b.category_id = c.id
                       WHERE b.id != :current_id AND b.status = 'published'
                       ORDER BY RAND() LIMIT 3";
    $randomBlogs = $db->fetchAll($randomBlogsSql, [':current_id' => $blog['id']]);

} catch (Exception $e) {
    render_404();
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
<?php
$meta = [
    'title'       => $blog['title'] . ' | ' . site('full_name'),
    'description' => $seo_description,
    'path'        => '/' . $slug,
    'image'       => $fileUrl ? '/' . ltrim($blog['main_image'], '/') : null,
    'type'        => 'article',
];
include __DIR__ . '/includes/head.php';
?>
</head>
<body class="bg-stone-50 font-sans text-stone-800">
<?php include __DIR__ . '/includes/header.php'; ?>

<?php
// Dinamik badge renkleri (isimden bağımsız, sırayla atanacak)
$badgeColors = [
        'bg-emerald-100 text-emerald-700 ring-emerald-600/20',
        'bg-green-100 text-green-700 ring-green-600/20',
        'bg-purple-100 text-purple-700 ring-purple-600/20',
        'bg-amber-100 text-amber-700 ring-amber-600/20',
        'bg-rose-100 text-rose-700 ring-rose-600/20',
        'bg-indigo-100 text-indigo-700 ring-indigo-600/20',
        'bg-emerald-100 text-emerald-700 ring-emerald-600/20',
        'bg-sky-100 text-sky-700 ring-sky-600/20',
        'bg-fuchsia-100 text-fuchsia-700 ring-fuchsia-600/20'
];
$catId = $blog['category_id'] ?? 0;
$colorClass = $badgeColors[$catId % count($badgeColors)];
?>

<!-- Blog Content -->
<section class="py-12 md:py-16">
    <div class="container mx-auto px-4">
        <div class="max-w-6xl mx-auto">

            <!-- Blog Header -->
            <div class="mb-6">
                <div class="flex flex-wrap items-center gap-3 mb-4">
                    <span class="text-stone-500 text-sm font-medium"><?=$date?></span>
                    <?php
                        $catSlug = !empty($blog['category_slug']) ? $blog['category_slug'] : $blog['category_id'];
                    ?>
                    <a href="/blog-list/category/<?= htmlspecialchars($catSlug) ?>" class="inline-flex items-center rounded-md px-3 py-1 text-sm font-medium ring-1 ring-inset <?=$colorClass?> hover:underline"><?=$categoryName?></a>
                </div>
                <h1 class="text-3xl md:text-4xl lg:text-5xl font-bold text-stone-800 leading-tight">
                    <?=$title?>
                </h1>
            </div>

            <!-- Blog Hero Image — içerikle hizalı, çerçeveli -->
            <?php if ($fileUrl): ?>
                <div class="rounded-2xl overflow-hidden shadow-lg border border-stone-200 mb-8"
                     style="background:#f1f5f9;">
                    <!-- 56.25% = tam 16:9 oran -->
                    <div class="relative w-full" style="padding-bottom: 56.25%;">
                        <img
                            src="<?=$fileUrl?>"
                            alt="<?=$title?>"
                            class="absolute inset-0 w-full h-full object-cover object-center"
                            style="transition: transform 0.6s ease;"
                            onmouseover="this.style.transform='scale(1.02)'"
                            onmouseout="this.style.transform='scale(1)'"
                        >
                    </div>
                </div>
            <?php endif; ?>

            <!-- Blog Content -->
            <div class="max-w-none">
                <div class="bg-white rounded-3xl border border-stone-200 p-6 sm:p-10 mb-8 article-content">
                    <?=$contentHtml?>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Diğer Yazılar Section -->
<?php if (!empty($randomBlogs)): ?>
    <section class="py-16 bg-stone-50 border-t">
        <div class="container mx-auto px-4">
            <div class="max-w-6xl mx-auto">
                <h2 class="text-3xl font-bold text-stone-800 mb-8 pb-4">Diğer Yazılar</h2>
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <?php
                    foreach ($randomBlogs as $rblog){
                        $rTitle = htmlspecialchars($rblog['title']);
                        $rSlug = htmlspecialchars($rblog['slug']);
                        $rDate = date('Y-m-d', strtotime($rblog['created_at']));
                        $rFileUrl = htmlspecialchars($rblog['main_image']);
                        if ($rFileUrl && str_starts_with($rFileUrl, 'images/')) {
                            $thumbUrl = str_replace('images/', '/images/thumbnail/', $rFileUrl);
                            // Yalnızca thumbnail mevcutsa küçük resmi kullan, eski resimler için orijinalini koru
                            if (file_exists(__DIR__ . '/' . $thumbUrl)) {
                                $rFileUrl = $thumbUrl;
                            }
                        }
                        $rSummary = mb_substr(strip_tags($rblog['content']), 0, 150) . '...';
                        ?>
                        <?php
                        $rCatId = $rblog['category_id'] ?? 0;
                        $rColorClass = $badgeColors[$rCatId % count($badgeColors)];
                        ?>
                        <article class="blog-post bg-white rounded-2xl shadow-lg overflow-hidden hover-lift border border-stone-100 cursor-pointer" onclick="window.location.href='/<?=$rSlug?>'">
                            <div class="h-48 bg-stone-100 flex items-center justify-center overflow-hidden">
                                <?php if ($rFileUrl): ?>
                                    <img src="<?=$rFileUrl?>" alt="<?=$rTitle?>" class="w-full h-full object-cover transition-transform duration-300 hover:scale-105">
                                <?php else: ?>
                                    <span class="text-stone-400 text-lg font-medium text-center px-4"><?=$rTitle?></span>
                                <?php endif; ?>
                            </div>
                            <div class="p-6">
                                <div class="flex items-center justify-between mb-4">
                                    <span class="text-stone-500 text-sm font-medium"><?=$rDate?></span>
                                    <?php
                                        $rCatSlug = !empty($rblog['category_slug']) ? $rblog['category_slug'] : $rblog['category_id'];
                                    ?>
                                    <a href="/blog-list/category/<?= htmlspecialchars($rCatSlug) ?>" onclick="event.stopPropagation();" class="inline-flex items-center rounded-md px-2 py-1 text-xs font-medium ring-1 ring-inset <?=$rColorClass?> hover:underline"><?=htmlspecialchars($rblog['category_name'] ?? 'Genel')?></a>
                                </div>
                                <h3 class="text-xl font-bold mb-3 text-stone-800 leading-tight"><?=$rTitle?></h3>
                                <p class="text-stone-600 mb-4 line-clamp-3"><?=$rSummary?></p>
                                <a href="/<?=$rSlug?>" class="text-emerald-600 font-semibold hover:text-emerald-800 transition-colors inline-flex items-center">
                                    Devamını Oku
                                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                </a>
                            </div>
                        </article>
                    <?php } ?>
                </div>
            </div>
        </div>
    </section>
<?php endif; ?>

<?php include __DIR__ . '/includes/footer.php'; ?>
<?php include __DIR__ . '/includes/whatsapp.php'; ?>
<?php include __DIR__ . '/includes/scripts.php'; ?>
</body>
</html>
