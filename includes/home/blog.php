<?php
require_once __DIR__ . '/../Database.php';

try {
    $db = $db ?? new Database();
    $latestBlogs = $db->fetchAll(
        "SELECT b.*, c.category_name FROM blogs b
         LEFT JOIN categories c ON b.category_id = c.id
         WHERE b.status = 'published'
         ORDER BY b.created_at DESC LIMIT 3"
    );
} catch (Exception $e) {
    $latestBlogs = [];
}
?>
<?php if (!empty($latestBlogs)): ?>
<section id="blog" class="py-16 lg:py-24 bg-stone-50">
    <div class="container mx-auto px-4 sm:px-8 lg:px-12 xl:px-16">
        <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-6 mb-12">
            <div class="max-w-2xl">
                <span class="eyebrow">Blog</span>
                <h2 class="mt-3 text-3xl lg:text-4xl font-extrabold tracking-tight text-stone-900">Son yazılar</h2>
                <p class="mt-4 text-lg text-stone-600">Beslenme ve sağlıklı yaşam üzerine güncel bilgiler, pratik öneriler ve tarifler.</p>
            </div>
            <a href="/blog-list" class="btn-secondary self-start md:self-auto">Tüm Yazılar</a>
        </div>

        <div class="grid md:grid-cols-3 gap-6">
            <?php foreach ($latestBlogs as $blog):
                $imgUrl = $blog['main_image'] ?? '';
                if ($imgUrl && str_starts_with($imgUrl, 'images/')) {
                    $thumb = str_replace('images/', 'images/thumbnail/', $imgUrl);
                    if (is_file(__DIR__ . '/../../' . $thumb)) $imgUrl = $thumb;
                }
                $summary = mb_strimwidth(trim(strip_tags($blog['content'])), 0, 150, '…');
            ?>
            <article class="group bg-white rounded-3xl overflow-hidden border border-stone-200/80 hover-lift flex flex-col">
                <a href="/<?= e($blog['slug']) ?>" class="flex flex-col h-full">
                    <div class="aspect-[16/9] bg-emerald-50 overflow-hidden">
                        <?php if ($imgUrl): ?>
                        <img src="/<?= e(ltrim($imgUrl, '/')) ?>" alt="<?= e($blog['title']) ?>" loading="lazy" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                        <?php else: ?>
                        <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-emerald-50 via-white to-berry-50"><img src="/images/apple-mark.png" alt="" width="160" height="160" class="w-16 h-16 opacity-60" loading="lazy"></div>
                        <?php endif; ?>
                    </div>
                    <div class="p-6 flex flex-col flex-1">
                        <?php if (!empty($blog['category_name'])): ?>
                        <span class="text-xs font-semibold uppercase tracking-wider text-berry-700"><?= e($blog['category_name']) ?></span>
                        <?php endif; ?>
                        <h3 class="mt-2 text-xl font-bold text-stone-900 leading-snug"><?= e($blog['title']) ?></h3>
                        <p class="mt-3 text-stone-600 text-[15px] leading-relaxed line-clamp-3"><?= e($summary) ?></p>
                        <span class="mt-auto pt-5 text-sm font-semibold text-emerald-700 group-hover:text-emerald-900">Devamını Oku →</span>
                    </div>
                </a>
            </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>
