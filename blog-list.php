<?php
require_once __DIR__ . '/includes/site.php';
require_once __DIR__ . '/includes/Database.php';

// Varsayılanlar (veritabanı hatasında da sayfa düzgün render edilsin)
$pageTitle = 'Blog | ' . site('full_name');
$pageDescription = 'Beslenme, diyet ve sağlıklı yaşam hakkında güncel bilgiler, pratik öneriler ve tarifler.';
$selectedCategory = null;
$category_filter = null;
$category_slug = null;
$search_query = '';
$categories = [];
$absolute_total_blogs = 0;
$filtered_total_blogs = 0;

try {
    $db = new Database();

    // Pagination settings
    $limit = 9;
    $page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
    if ($page < 1) $page = 1;

    // Handle search query and category filter
    $search_query = isset($_GET['q']) ? trim($_GET['q']) : '';
    $category_filter = isset($_GET['category']) ? (int)$_GET['category'] : null;
    $category_slug = isset($_GET['category_slug']) ? trim($_GET['category_slug']) : null;
    $params = [];
    $searchCondition = "";
    $selectedCategory = null;
    $categoryMetaColumnsAvailable = false;

    try {
        $categoryMetaColumnsAvailable = (bool)$db->fetch("SHOW COLUMNS FROM categories LIKE 'meta_title'");
    } catch (Exception $e) {
        $categoryMetaColumnsAvailable = false;
    }

    // If slug is provided, we need to find its corresponding ID
    if ($category_slug) {
        $catSelect = "SELECT id, category_name, category_slug";
        if ($categoryMetaColumnsAvailable) {
            $catSelect .= ", meta_title, meta_description";
        }
        $catSql = $catSelect . " FROM categories WHERE category_slug = :slug LIMIT 1";
        $catResult = $db->fetch($catSql, [':slug' => $category_slug]);
        if ($catResult) {
            $category_filter = (int)$catResult['id'];
            $selectedCategory = $catResult;
        }
    } elseif ($category_filter) {
        $catSelect = "SELECT id, category_name, category_slug";
        if ($categoryMetaColumnsAvailable) {
            $catSelect .= ", meta_title, meta_description";
        }
        $catSql = $catSelect . " FROM categories WHERE id = :id LIMIT 1";
        $selectedCategory = $db->fetch($catSql, [':id' => $category_filter]);
    }

    if (!empty($search_query)) {
        $searchCondition .= " AND (b.title LIKE :q1 OR b.content LIKE :q2)";
        $params[':q1'] = "%{$search_query}%";
        $params[':q2'] = "%{$search_query}%";
    }

    if ($category_filter) {
        $searchCondition .= " AND b.category_id = :cat";
        $params[':cat'] = $category_filter;
    }

    $queryString = '';
    if (!empty($search_query)) $queryString .= '?q=' . urlencode($search_query);

    // Get absolute total number of published blogs for "Tümü" button
    $absoluteTotalSql = "SELECT COUNT(*) as total FROM blogs WHERE status = 'published'";
    $absolute_total_blogs = $db->fetch($absoluteTotalSql)['total'];

    // Get filtered total number of published blogs
    // Note: To use alias `b` in count, we should either alias the table or use standard `title`/`content`
    // It's safer to alias it to match the searchCondition which uses `b.`
    $countSql = "SELECT COUNT(*) as total FROM blogs b WHERE b.status = 'published'" . $searchCondition;
    $filtered_total_blogs = $db->fetch($countSql, $params)['total'];

    // Calculate total pages
    $total_pages = ceil($filtered_total_blogs / $limit);

    // Calculate offset
    $offset = ($page - 1) * $limit;

    // Fetch categories for filter menu
    $categoriesSql = "SELECT c.id, c.category_name, c.category_slug, COUNT(b.id) as blog_count
                      FROM categories c
                      INNER JOIN blogs b ON c.id = b.category_id
                      WHERE b.status = 'published'
                      GROUP BY c.id, c.category_name, c.category_slug
                      ORDER BY c.category_name ASC";
    $categories = $db->fetchAll($categoriesSql);

    $pageTitle = 'Blog | ' . site('full_name');
    $pageDescription = 'Beslenme, diyet ve sağlıklı yaşam hakkında güncel bilgiler, pratik öneriler ve tarifler.';

    if ($selectedCategory) {
        $pageTitle = !empty($selectedCategory['meta_title']) ? $selectedCategory['meta_title'] : ($selectedCategory['category_name'] . ' Kategorisi');
        $pageDescription = !empty($selectedCategory['meta_description']) ? $selectedCategory['meta_description'] : ($selectedCategory['category_name'] . ' kategorisindeki blog yazıları ve uzman görüşleri.');
    }

    // Format SQL query string securely by casting limit and offset to integers
    $sql = "SELECT b.*, c.category_name
            FROM blogs b
            LEFT JOIN categories c ON b.category_id = c.id
            WHERE b.status = 'published'" . $searchCondition . "
            ORDER BY b.created_at DESC
            LIMIT " . (int)$limit . " OFFSET " . (int)$offset;

    $blogs = $db->fetchAll($sql, $params);
} catch (Exception $e) {
    $blogs = [];
    $total_pages = 0;
    $page = 1;
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
<?php
$meta = [
    'title'       => $pageTitle,
    'description' => $pageDescription,
    'path'        => '/blog-list' . ($selectedCategory && !empty($selectedCategory['category_slug']) ? '/category/' . rawurlencode($selectedCategory['category_slug']) : ''),
];
include __DIR__ . '/includes/head.php';
?>
</head>
<body class="bg-stone-50 font-sans text-stone-800">
<?php include __DIR__ . '/includes/header.php'; ?>

<!-- Blog Hero Section -->
<section class="bg-stone-50 py-16 border-b border-stone-200">
    <div class="container mx-auto px-4">
        <div class="text-center">
            <h1 class="text-4xl md:text-5xl font-bold text-stone-800 mb-4">
                Blog
            </h1>
            <p class="text-xl text-stone-600 max-w-2xl mx-auto">
                Beslenme ve sağlıklı yaşam üzerine güncel bilgiler, pratik öneriler ve tarifler.
            </p>
        </div>
    </div>
</section>



<!-- Blog Posts Section -->
<section class="py-16">
    <div class="container mx-auto px-4">
        <!-- Filter and Search Bar -->
        <div class="mb-12">
            <div class="flex flex-col lg:flex-row gap-6 items-center">
                <!-- Categories Carousel -->
                <div class="relative w-full lg:w-2/3 flex items-center">
                    <button id="scroll-left" class="absolute left-0 z-10 p-2 bg-white/80 backdrop-blur-sm rounded-full shadow-md text-stone-600 hover:text-emerald-600 focus:outline-none hidden md:block border border-stone-100" style="transform: translateX(-50%);">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    </button>

                    <div id="category-container" class="flex-1 overflow-x-auto hide-scrollbar flex gap-3 px-4 py-2 scroll-smooth" style="scrollbar-width: none; -ms-overflow-style: none;">
                        <a href="/blog-list<?= !empty($search_query) ? '?q='.urlencode($search_query) : '' ?>" class="category-btn whitespace-nowrap px-6 py-2.5 rounded-full font-medium text-sm transition-all duration-300 <?= !$category_filter ? 'bg-emerald-600 text-white shadow-md ring-2 ring-stone-400' : 'bg-stone-100 text-stone-700 hover:bg-stone-200' ?>">
                            Tümü <span class="ml-1 opacity-75">(<?=$absolute_total_blogs?>)</span>
                        </a>
                        <?php foreach($categories as $cat):
                            $isActive = $category_filter === (int)$cat['id'];
                            $catSlug = !empty($cat['category_slug']) ? $cat['category_slug'] : $cat['id'];
                            $catUrl = "/blog-list/category/" . $catSlug . (!empty($search_query) ? "?q=".urlencode($search_query) : "");
                            ?>
                            <a href="<?= htmlspecialchars($catUrl) ?>" class="category-btn whitespace-nowrap px-6 py-2.5 rounded-full font-medium text-sm transition-all duration-300 <?= $isActive ? 'bg-emerald-600 text-white shadow-md ring-2 ring-stone-400' : 'bg-stone-100 text-stone-700 hover:bg-stone-200' ?>">
                                <?=htmlspecialchars($cat['category_name'])?> <span class="ml-1 opacity-60">(<?=$cat['blog_count']?>)</span>
                            </a>
                        <?php endforeach; ?>
                    </div>

                    <button id="scroll-right" class="absolute right-0 z-10 p-2 bg-white/80 backdrop-blur-sm rounded-full shadow-md text-stone-600 hover:text-emerald-600 focus:outline-none hidden md:block border border-stone-100" style="transform: translateX(50%);">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </button>
                </div>

                <!-- Search Form -->
                <div class="w-full lg:w-1/3">
                    <form method="GET" action="/blog-list" class="flex gap-2 w-full">
                        <?php if ($category_slug): ?>
                            <input type="hidden" name="category_slug" value="<?= htmlspecialchars($category_slug) ?>">
                        <?php elseif ($category_filter): ?>
                            <input type="hidden" name="category" value="<?= htmlspecialchars($category_filter) ?>">
                        <?php endif; ?>
                        <input type="text" name="q" value="<?= htmlspecialchars($search_query ?? '') ?>" placeholder="Yazılarda ara..." class="flex-1 px-4 py-2.5 border border-stone-200 rounded-full focus:outline-none focus:ring-2 focus:ring-emerald-500 shadow-sm text-stone-700 bg-white">
                        <button type="submit" class="p-2.5 px-4 bg-emerald-600 text-white rounded-full hover:bg-emerald-700 transition-colors shadow-md flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </button>
                    </form>
                </div>
            </div>

            <?php if (!empty($search_query) || $category_filter): ?>
                <div class="mt-6 text-stone-700 text-center text-md bg-emerald-50 inline-block px-4 py-2 rounded-full mx-auto shadow-sm border border-emerald-100">
                    <?php if (!empty($search_query)): ?>
                        <strong><?= htmlspecialchars($search_query) ?></strong> kelimesi geçen
                    <?php endif; ?>
                    <?php if ($category_filter):
                        $catName = '';
                        foreach($categories as $c) {
                            if($c['id'] == $category_filter) {
                                $catName = $c['category_name'];
                                break;
                            }
                        }
                        ?>
                        <strong><?= htmlspecialchars($catName) ?></strong> kategorisinde
                    <?php endif; ?>
                    toplam <?= $filtered_total_blogs ?> yazı bulundu.
                    <a href="/blog-list" class="ml-2 text-emerald-600 hover:underline">Temizle</a>
                </div>
            <?php endif; ?>
        </div>

        <div id="blog-posts" class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php
            foreach ($blogs as $blog){
                $title = htmlspecialchars($blog['title']);
                $slug = htmlspecialchars($blog['slug']);
                $date = date('Y-m-d', strtotime($blog['created_at']));

                // Use thumbnail for the list view
                $fileUrl = htmlspecialchars($blog['main_image']);
                if ($fileUrl && str_starts_with($fileUrl, 'images/')) {
                    $thumbUrl = str_replace('images/', '/images/thumbnail/', $fileUrl);
                    // Sadece thumbnail dosyası gerçekten varsa (eski bloglar için) onu kullan, yoksa orijinalini kullanmaya devam et
                    if (file_exists(__DIR__ . '/' . $thumbUrl)) {
                        $fileUrl = $thumbUrl;
                    }
                }

                // İçerikten özet oluşturma (HTML etiketlerini temizle ve ilk 150 karakteri al)
                $summary = mb_substr(strip_tags($blog['content']), 0, 150) . '...';
                ?>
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
                <article class="blog-post bg-white rounded-2xl shadow-lg overflow-hidden hover-lift border border-stone-100 cursor-pointer" onclick="window.location.href='/<?=$slug?>'">
                    <div class="h-48 bg-stone-100 flex items-center justify-center overflow-hidden">
                        <?php if ($fileUrl): ?>
                            <img src="<?=$fileUrl?>" alt="<?=$title?>" class="w-full h-full object-cover transition-transform duration-300 hover:scale-105">
                        <?php else: ?>
                            <span class="text-stone-400 text-lg font-medium text-center px-4"><?=$title?></span>
                        <?php endif; ?>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-stone-500 text-sm font-medium"><?=$date?></span>
                            <span class="inline-flex items-center rounded-md px-2 py-1 text-xs font-medium ring-1 ring-inset <?=$colorClass?>"><?=htmlspecialchars($blog['category_name'] ?? 'Genel')?></span>
                        </div>
                        <h3 class="text-xl font-bold mb-3 text-stone-800 leading-tight"><?=$title?></h3>
                        <p class="text-stone-600 mb-4 line-clamp-3"><?=$summary?></p>
                        <a href="/<?=$slug?>" class="text-emerald-600 font-semibold hover:text-emerald-800 transition-colors inline-flex items-center">
                            Devamını Oku
                            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </a>
                    </div>
                </article>
            <?php } ?>

            <!-- No Results Message -->
            <?php if (empty($blogs)): ?>
                <div id="no-results" class="col-span-full text-center py-16">
                    <svg class="w-16 h-16 text-stone-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <h3 class="text-xl font-semibold text-stone-600 mb-2">Sonuç bulunamadı</h3>
                    <p class="text-stone-500">Aradığınız kriterlere uygun yazı bulunamadı.</p>
                </div>
            <?php endif; ?>
        </div>
</section>

<!-- Pagination -->
<?php
if (isset($total_pages) && $total_pages > 1):
    $basePaginationUrl = $category_slug ? "/blog-list/category/" . htmlspecialchars($category_slug) : "/blog-list";
    $qJoin = !empty($queryString) ? $queryString . "&" : "?";
?>
    <section class="py-8 bg-white border-t">
        <div class="container mx-auto px-4">
            <div class="flex justify-center">
                <nav class="flex space-x-2">
                    <!-- Previous Button -->
                    <?php if ($page > 1): ?>
                        <a href="<?= $basePaginationUrl ?><?= $qJoin ?>page=<?= $page - 1 ?>" class="px-4 py-2 text-emerald-600 bg-stone-100 rounded-lg hover:bg-stone-200 transition-colors">
                            Önceki
                        </a>
                    <?php else: ?>
                        <button class="px-4 py-2 text-stone-500 bg-stone-100 rounded-lg cursor-not-allowed" disabled>
                            Önceki
                        </button>
                    <?php endif; ?>

                    <!-- Page Numbers -->
                    <?php
                    // Calculate start and end page (max 3 pages)
                    $start_page = max(1, $page - 1);
                    $end_page = min($total_pages, $page + 1);

                    // Adjust if at the boundaries
                    if ($page == 1) {
                        $end_page = min($total_pages, 3);
                    } elseif ($page == $total_pages) {
                        $start_page = max(1, $total_pages - 2);
                    }

                    for ($i = $start_page; $i <= $end_page; $i++):
                        if ($i == $page): ?>
                            <span class="px-4 py-2 bg-emerald-600 text-white rounded-lg"><?= $i ?></span>
                        <?php else: ?>
                            <a href="<?= $basePaginationUrl ?><?= $qJoin ?>page=<?= $i ?>" class="px-4 py-2 text-stone-700 bg-stone-100 rounded-lg hover:bg-stone-200 transition-colors"><?= $i ?></a>
                        <?php endif;
                    endfor;
                    ?>

                    <!-- Next Button -->
                    <?php if ($page < $total_pages): ?>
                        <a href="<?= $basePaginationUrl ?><?= $qJoin ?>page=<?= $page + 1 ?>" class="px-4 py-2 text-emerald-600 bg-stone-100 rounded-lg hover:bg-stone-200 transition-colors">
                            Sonraki
                        </a>
                    <?php else: ?>
                        <button class="px-4 py-2 text-stone-500 bg-stone-100 rounded-lg cursor-not-allowed" disabled>
                            Sonraki
                        </button>
                    <?php endif; ?>
                </nav>
            </div>
        </div>
    </section>
<?php endif; ?>

<?php include __DIR__ . '/includes/footer.php'; ?>
<?php include __DIR__ . '/includes/whatsapp.php'; ?>
<?php include __DIR__ . '/includes/scripts.php'; ?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const container = document.getElementById('category-container');
        const scrollLeftBtn = document.getElementById('scroll-left');
        const scrollRightBtn = document.getElementById('scroll-right');

        if (container && scrollLeftBtn && scrollRightBtn) {
            // Check if scroll is needed
            const checkScroll = () => {
                if (container.scrollWidth <= container.clientWidth) {
                    scrollLeftBtn.style.display = 'none';
                    scrollRightBtn.style.display = 'none';
                } else {
                    scrollLeftBtn.style.display = container.scrollLeft > 0 ? 'block' : 'none';
                    scrollRightBtn.style.display = container.scrollLeft < (container.scrollWidth - container.clientWidth - 5) ? 'block' : 'none';
                }
            };

            // Initial check
            checkScroll();
            window.addEventListener('resize', checkScroll);
            container.addEventListener('scroll', checkScroll);

            // Scroll events
            scrollLeftBtn.addEventListener('click', () => {
                container.scrollBy({ left: -200, behavior: 'smooth' });
            });

            scrollRightBtn.addEventListener('click', () => {
                container.scrollBy({ left: 200, behavior: 'smooth' });
            });

            // Active element into view on load
            const activeLink = container.querySelector('.bg-emerald-600');
            if (activeLink) {
                activeLink.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
            }
        }
    });
</script>
</body>
</html>
