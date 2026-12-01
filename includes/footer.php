<?php
require_once __DIR__ . '/site.php';
require_once __DIR__ . '/Database.php';

try {
    $db = $db ?? new Database();
    $footer_categories = $db->fetchAll("SELECT id, category_name, category_slug FROM categories ORDER BY category_index ASC, category_name ASC LIMIT 6");
} catch (Exception $e) {
    $footer_categories = [];
}
?>
<footer class="bg-emerald-950 text-emerald-100/80 pt-16 pb-8">
    <div class="container mx-auto px-4 sm:px-8 lg:px-12 xl:px-16">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">

            <!-- Marka -->
            <div>
                <a href="/" class="flex items-center gap-3">
                    <span class="flex items-center justify-center w-11 h-11 rounded-2xl bg-emerald-600 text-white" aria-hidden="true">
                        <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/></svg>
                    </span>
                    <span class="text-lg font-extrabold text-white"><?= e(site('name')) ?></span>
                </a>
                <p class="mt-5 text-sm leading-relaxed">Bilimsel temelli, sürdürülebilir ve size özel beslenme planlarıyla sağlıklı yaşam yolculuğunuzda yanınızdayım.</p>
                <?php if (site('instagram')): ?>
                <a href="https://www.instagram.com/<?= e(site('instagram')) ?>/" target="_blank" rel="noopener" class="mt-5 inline-flex items-center gap-2 px-4 py-2 rounded-full border border-emerald-700 hover:border-emerald-400 hover:text-white transition text-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/></svg>
                    @<?= e(site('instagram')) ?>
                </a>
                <?php endif; ?>
                <?php if (site('facebook')): ?>
                <a href="https://www.facebook.com/<?= e(site('facebook')) ?>/" target="_blank" rel="noopener" class="mt-5 inline-flex items-center gap-2 px-4 py-2 rounded-full border border-emerald-700 hover:border-emerald-400 hover:text-white transition text-sm">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M9 8H6v4h3v12h5V12h3.64L18 8h-4V6.33C14 5.38 14.19 5 15.12 5H18V0h-3.81C10.6 0 9 1.58 9 4.62V8z"/></svg>
                    Facebook
                </a>
                <?php endif; ?>
            </div>

            <!-- Site haritası -->
            <div>
                <h2 class="text-sm font-bold text-white uppercase tracking-wider mb-5">Site Haritası</h2>
                <ul class="space-y-3 text-sm">
                    <li><a href="/#home" class="hover:text-white transition">Ana Sayfa</a></li>
                    <li><a href="/#about" class="hover:text-white transition">Hakkımda</a></li>
                    <li><a href="/uzmanliklar" class="hover:text-white transition">Hizmetler</a></li>
                    <li><a href="/blog-list" class="hover:text-white transition">Blog</a></li>
                    <li><a href="/#bki" class="hover:text-white transition">BKİ Hesaplama</a></li>
                    <li><a href="/#contact" class="hover:text-white transition">İletişim</a></li>
                </ul>
            </div>

            <!-- Kategoriler -->
            <div>
                <h2 class="text-sm font-bold text-white uppercase tracking-wider mb-5">Blog Kategorileri</h2>
                <ul class="space-y-3 text-sm">
                    <?php if (!empty($footer_categories)): ?>
                        <?php foreach ($footer_categories as $cat):
                            $catSlug = !empty($cat['category_slug']) ? $cat['category_slug'] : $cat['id']; ?>
                        <li><a href="/blog-list/category/<?= e($catSlug) ?>" class="hover:text-white transition"><?= e($cat['category_name']) ?></a></li>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <li><a href="/blog-list" class="hover:text-white transition">Tüm yazılar</a></li>
                    <?php endif; ?>
                </ul>
            </div>

            <!-- İletişim -->
            <div>
                <h2 class="text-sm font-bold text-white uppercase tracking-wider mb-5">İletişim</h2>
                <ul class="space-y-3 text-sm">
                    <?php if (site('phone')): ?>
                    <li><a href="tel:<?= e(site('phone_raw')) ?>" class="hover:text-white transition"><?= e(site('phone')) ?></a></li>
                    <?php endif; ?>
                    <?php if (site('email')): ?>
                    <li><a href="mailto:<?= e(site('email')) ?>" class="hover:text-white transition break-all"><?= e(site('email')) ?></a></li>
                    <?php endif; ?>
                    <?php if (site('address')): ?>
                    <li class="leading-relaxed"><?= e(site('address')) ?></li>
                    <?php endif; ?>
                    <?php if (site('maps_url')): ?>
                    <li><a href="<?= e(site('maps_url')) ?>" target="_blank" rel="noopener" class="text-emerald-300 hover:text-white transition font-semibold">Yol tarifi al →</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>

        <div class="mt-14 pt-6 border-t border-emerald-900 flex flex-col sm:flex-row gap-3 justify-between text-xs text-emerald-100/60">
            <p>&copy; <?= date('Y') ?> <?= e(site('full_name')) ?> · Tüm hakları saklıdır.</p>
            <p>Bu sitedeki bilgiler genel bilgilendirme amaçlıdır; kişisel değerlendirme ve tedavinin yerini tutmaz.</p>
        </div>
    </div>
</footer>
