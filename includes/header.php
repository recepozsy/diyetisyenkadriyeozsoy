<?php
require_once __DIR__ . '/site.php';
require_once __DIR__ . '/Database.php';

try {
    $db = $db ?? new Database();
    $header_categories = $db->fetchAll("SELECT id, category_name, category_slug FROM categories ORDER BY category_index ASC, category_name ASC LIMIT 6");
} catch (Exception $e) {
    $header_categories = [];
}

$navItems = [
    '/#home'       => 'Ana Sayfa',
    '/#about'      => 'Hakkımda',
    '/uzmanliklar' => 'Hizmetler',
    '/blog-list'   => 'Blog',
    '/#bki'        => 'BKİ Hesapla',
    '/#contact'    => 'İletişim',
];
?>
<a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:top-2 focus:left-2 focus:z-[100] focus:px-4 focus:py-2 focus:bg-white focus:rounded-lg focus:shadow">İçeriğe geç</a>

<header class="bg-white/95 backdrop-blur-md border-b border-stone-200/70 sticky top-0 z-50">
    <!-- Üst bar -->
    <div class="hidden lg:block bg-emerald-900 text-emerald-50 text-sm">
        <div class="container mx-auto px-4 sm:px-8 lg:px-12 xl:px-16 py-2 flex justify-between items-center">
            <div class="flex items-center gap-6">
                <?php if (site('phone')): ?>
                <a href="tel:<?= e(site('phone_raw')) ?>" class="flex items-center gap-2 hover:text-white transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                    <?= e(site('phone')) ?>
                </a>
                <?php endif; ?>
                <?php if (site('email')): ?>
                <a href="mailto:<?= e(site('email')) ?>" class="flex items-center gap-2 hover:text-white transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    <?= e(site('email')) ?>
                </a>
                <?php endif; ?>
                <?php if (site('city')): ?>
                <span class="flex items-center gap-2 text-emerald-100/80">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <?= e(site('city')) ?> · Yüz yüze &amp; Online
                </span>
                <?php endif; ?>
            </div>
            <?php if (site('instagram')): ?>
            <a href="https://www.instagram.com/<?= e(site('instagram')) ?>/" target="_blank" rel="noopener" class="flex items-center gap-2 hover:text-white transition" aria-label="Instagram">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/></svg>
                @<?= e(site('instagram')) ?>
            </a>
            <?php endif; ?>
        </div>
    </div>

    <!-- Ana bar -->
    <div class="container mx-auto px-4 sm:px-8 lg:px-12 xl:px-16 py-3">
        <div class="flex justify-between items-center gap-4">
            <!-- Logo -->
            <a href="/" class="flex items-center gap-3 min-w-0" aria-label="<?= e(site('full_name')) ?> - Ana Sayfa">
                <span class="flex items-center justify-center w-11 h-11 rounded-2xl bg-emerald-700 text-white shadow-md shadow-emerald-700/20" aria-hidden="true">
                    <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/></svg>
                </span>
                <span class="leading-tight">
                    <span class="block text-base sm:text-lg font-extrabold tracking-tight text-stone-900 truncate"><?= e(site('name')) ?></span>
                    <span class="hidden sm:block text-xs font-medium text-emerald-700"><?= e(site('tagline')) ?></span>
                </span>
            </a>

            <!-- Masaüstü menü -->
            <nav class="hidden lg:flex items-center gap-1 font-medium text-[15px]" aria-label="Ana menü">
                <?php foreach ($navItems as $href => $label): ?>
                <a href="<?= $href ?>" class="px-3 py-2 rounded-lg text-stone-700 hover:text-emerald-800 hover:bg-emerald-50 transition-colors"><?= $label ?></a>
                <?php endforeach; ?>
            </nav>

            <!-- Sağ aksiyonlar -->
            <div class="flex items-center gap-2 shrink-0">
                <button type="button" id="header-search-btn" class="w-11 h-11 flex items-center justify-center rounded-full text-stone-600 hover:bg-emerald-50 hover:text-emerald-800 transition" aria-label="Sitede ara">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </button>
                <a href="<?= e(appointment_href()) ?>" <?= site('appointment_url') ? 'target="_blank" rel="noopener"' : '' ?> class="hidden sm:inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-emerald-700 text-white text-sm font-semibold shadow-sm hover:bg-emerald-800 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    Randevu Al
                </a>
                <button id="mobile-menu-btn" type="button" class="lg:hidden w-11 h-11 flex items-center justify-center rounded-full text-stone-700 hover:bg-emerald-50" aria-label="Menüyü aç" aria-expanded="false" aria-controls="mobile-menu">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
            </div>
        </div>

        <!-- Kategori şeridi (blog kategorileri varsa) -->
        <?php if (!empty($header_categories)): ?>
        <div class="hidden lg:flex items-center justify-center gap-6 pt-3 mt-3 border-t border-stone-100">
            <?php foreach ($header_categories as $cat):
                $catSlug = !empty($cat['category_slug']) ? $cat['category_slug'] : $cat['id']; ?>
            <a href="/blog-list/category/<?= e($catSlug) ?>" class="text-xs font-bold text-stone-500 hover:text-emerald-700 tracking-wider uppercase whitespace-nowrap transition-colors"><?= e($cat['category_name']) ?></a>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <!-- Mobil menü -->
        <div id="mobile-menu" class="hidden lg:hidden mt-3 pb-4 border-t border-stone-100">
            <nav class="py-2 space-y-1" aria-label="Mobil menü">
                <?php foreach ($navItems as $href => $label): ?>
                <a href="<?= $href ?>" class="block px-2 py-2.5 rounded-lg text-stone-700 hover:bg-emerald-50 hover:text-emerald-800 font-medium"><?= $label ?></a>
                <?php endforeach; ?>
            </nav>

            <?php if (!empty($header_categories)): ?>
            <div class="py-2 border-t border-stone-100">
                <p class="text-xs font-bold text-stone-400 my-2 px-2 uppercase tracking-wider">Blog Kategorileri</p>
                <?php foreach ($header_categories as $cat):
                    $catSlug = !empty($cat['category_slug']) ? $cat['category_slug'] : $cat['id']; ?>
                <a href="/blog-list/category/<?= e($catSlug) ?>" class="block px-2 py-1.5 text-sm text-stone-600 hover:text-emerald-700"><?= e($cat['category_name']) ?></a>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <div class="pt-3 border-t border-stone-100 space-y-2 text-sm text-stone-600">
                <?php if (site('phone')): ?>
                <a href="tel:<?= e(site('phone_raw')) ?>" class="flex items-center gap-2 px-2 py-1.5 hover:text-emerald-700"><span aria-hidden="true">📞</span> <?= e(site('phone')) ?></a>
                <?php endif; ?>
                <?php if (site('email')): ?>
                <a href="mailto:<?= e(site('email')) ?>" class="flex items-center gap-2 px-2 py-1.5 hover:text-emerald-700 break-all"><span aria-hidden="true">✉️</span> <?= e(site('email')) ?></a>
                <?php endif; ?>
            </div>

            <a href="<?= e(appointment_href()) ?>" class="block mt-3 py-3 text-center bg-emerald-700 text-white rounded-xl shadow hover:bg-emerald-800 transition font-semibold">Randevu Al</a>
        </div>
    </div>
</header>

<!-- Arama Modalı -->
<div id="search-modal" role="dialog" aria-modal="true" aria-label="Arama" class="fixed inset-0 z-[9999] items-center justify-center" style="display:none;">
    <div id="search-modal-overlay" class="absolute inset-0 backdrop-blur-sm transition-colors duration-300" style="background:rgba(12,32,24,0);"></div>

    <div id="search-modal-content" class="relative z-10 w-full max-w-xl mx-4 bg-white rounded-3xl shadow-2xl overflow-hidden transition duration-300" style="opacity:0; transform:scale(0.94) translateY(-12px);">
        <div class="h-1 bg-gradient-to-r from-emerald-500 via-emerald-700 to-amber-400"></div>
        <div class="p-6 sm:p-8">
            <button id="search-modal-close" type="button" class="absolute top-5 right-5 w-10 h-10 flex items-center justify-center rounded-full border border-stone-200 bg-stone-50 text-stone-600 hover:bg-stone-100" aria-label="Kapat">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>

            <div class="mb-6 pr-12">
                <span class="eyebrow">Hızlı Arama</span>
                <h2 class="mt-2 text-2xl font-extrabold text-stone-900">Ne aramak istersiniz?</h2>
                <p class="text-sm text-stone-500 mt-1">Blog yazıları, beslenme önerileri ve daha fazlası</p>
            </div>

            <form id="search-modal-form" action="/blog-list" method="GET" class="relative flex items-center mb-5">
                <svg class="absolute left-4 w-5 h-5 text-stone-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <label for="search-modal-input" class="sr-only">Arama</label>
                <input type="text" id="search-modal-input" name="q" placeholder="Kilo verme, gebelikte beslenme, insülin direnci..." autocomplete="off"
                       class="w-full pl-12 pr-16 py-4 rounded-2xl border-2 border-stone-200 bg-stone-50 text-stone-800 focus:outline-none focus:border-emerald-600 focus:bg-white focus:ring-4 focus:ring-emerald-100 transition">
                <button type="submit" class="absolute right-2 w-12 h-12 flex items-center justify-center rounded-xl bg-emerald-700 text-white hover:bg-emerald-800 transition" aria-label="Ara">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </button>
            </form>

            <p class="text-xs font-bold text-stone-400 uppercase tracking-wider mb-2">Popüler Aramalar</p>
            <div class="flex flex-wrap gap-2">
                <?php foreach (['Kilo Verme', 'İnsülin Direnci', 'Gebelikte Beslenme', 'Çocuk Beslenmesi', 'Sporcu Beslenmesi', 'Aralıklı Oruç'] as $tag): ?>
                <a href="/blog-list?q=<?= urlencode($tag) ?>" class="px-3.5 py-1.5 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-100 text-sm font-medium hover:bg-emerald-100 transition"><?= e($tag) ?></a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
