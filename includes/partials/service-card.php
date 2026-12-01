<?php
/** Tek bir hizmet kartı. Beklenen değişken: $service (array) */
$sName  = $service['name'] ?? '';
$sSlug  = $service['slug'] ?? '';
$sDesc  = trim(strip_tags($service['description'] ?? ''));
$sCover = $service['cover_image'] ?? '';
$sHref  = $sSlug ? '/uzmanlik/' . rawurlencode($sSlug) : '/#contact';
?>
<article class="group bg-white rounded-3xl overflow-hidden border border-stone-200/80 hover-lift flex flex-col">
    <a href="<?= e($sHref) ?>" class="flex flex-col h-full">
        <?php if ($sCover): ?>
        <div class="h-48 overflow-hidden bg-stone-100">
            <img src="/<?= e(ltrim($sCover, '/')) ?>" alt="<?= e($sName) ?>" loading="lazy" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
        </div>
        <?php endif; ?>
        <div class="p-7 flex flex-col flex-1">
            <?php if (!$sCover): ?>
            <span class="flex items-center justify-center w-14 h-14 rounded-2xl bg-emerald-50 text-3xl mb-5 group-hover:bg-emerald-100 transition" aria-hidden="true"><?= $service['icon'] ?? '🌿' ?></span>
            <?php endif; ?>
            <h3 class="text-xl font-bold text-stone-900 leading-snug"><?= e($sName) ?></h3>
            <?php if ($sDesc): ?>
            <p class="mt-3 text-stone-600 text-[15px] leading-relaxed line-clamp-3"><?= e(mb_strimwidth($sDesc, 0, 180, '…')) ?></p>
            <?php endif; ?>
            <span class="mt-auto pt-5 inline-flex items-center text-sm font-semibold text-emerald-700 group-hover:text-emerald-900">
                <?= $sSlug ? 'Detaylı Bilgi' : 'Bilgi Al' ?>
                <svg class="w-4 h-4 ml-1 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </span>
        </div>
    </a>
</article>
