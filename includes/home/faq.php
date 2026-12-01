<?php
$faqs = [
    ['İlk görüşmeye gelirken yanımda ne getirmeliyim?', 'Varsa son 3-6 ay içinde yaptırdığınız kan tahlili sonuçlarınızı, kullandığınız ilaçların listesini ve mümkünse birkaç günlük beslenme kaydınızı getirmeniz değerlendirmeyi kolaylaştırır.'],
    ['Online danışmanlık nasıl işliyor?', 'Görüşmeler görüntülü arama ile yapılır. Programınız size dijital olarak iletilir; ölçümlerinizi evde nasıl takip edeceğinizi birlikte planlarız. Kontroller arasında mesajla destek almaya devam edersiniz.'],
    ['Kontrollere ne sıklıkla gelmem gerekiyor?', 'Genellikle 1-2 haftada bir kontrol önerilir. Sıklık; hedefinize, sağlık durumunuza ve ilerlemenize göre birlikte belirlenir.'],
    ['Diyet sürecinde sevdiğim yiyecekleri yiyebilecek miyim?', 'Evet. Amaç yasaklar değil, dengedir. Sevdiğiniz yiyecekler doğru miktar ve zamanlamayla programınıza dâhil edilir; böylece süreç sürdürülebilir olur.'],
    ['Hastalığım var, diyet programı buna göre hazırlanır mı?', 'Elbette. Diyabet, insülin direnci, tiroid hastalıkları, yüksek kolesterol, PCOS gibi durumlarda tahlil sonuçlarınız ve hekiminizin önerileri doğrultusunda tıbbi beslenme tedavisi planlanır.'],
];
?>
<section id="sss" class="py-16 lg:py-24 bg-white">
    <div class="container mx-auto px-4 sm:px-8 lg:px-12 xl:px-16">
        <div class="grid lg:grid-cols-[minmax(0,4fr)_minmax(0,8fr)] gap-10 lg:gap-16">
            <div>
                <span class="eyebrow">Sıkça Sorulan Sorular</span>
                <h2 class="mt-3 text-3xl lg:text-4xl font-extrabold tracking-tight text-stone-900">Aklınıza takılanlar</h2>
                <p class="mt-4 text-stone-600">Burada yanıtını bulamadığınız sorular için bana her zaman <a href="/#contact" class="font-semibold text-emerald-700 hover:underline">ulaşabilirsiniz</a>.</p>
            </div>
            <div class="divide-y divide-stone-200 border-y border-stone-200">
                <?php foreach ($faqs as [$q, $a]): ?>
                <details class="group py-5">
                    <summary class="flex items-center justify-between gap-4 cursor-pointer list-none font-semibold text-stone-900 text-lg [&::-webkit-details-marker]:hidden">
                        <?= e($q) ?>
                        <span class="flex-shrink-0 flex items-center justify-center w-8 h-8 rounded-full bg-emerald-50 text-emerald-700 transition-transform group-open:rotate-45" aria-hidden="true">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                        </span>
                    </summary>
                    <p class="mt-3 pr-12 text-stone-600 leading-relaxed"><?= e($a) ?></p>
                </details>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<script type="application/ld+json">
<?= json_encode([
    '@context'   => 'https://schema.org',
    '@type'      => 'FAQPage',
    'mainEntity' => array_map(fn($f) => [
        '@type' => 'Question',
        'name'  => $f[0],
        'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]],
    ], $faqs),
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) ?>
</script>
