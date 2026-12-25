<?php $hasPhoto = asset_exists(site('about_photo')); ?>
<section id="about" class="py-16 lg:py-24 bg-white">
    <div class="container mx-auto px-4 sm:px-8 lg:px-12 xl:px-16">
        <div class="grid grid-cols-1 lg:grid-cols-[minmax(0,5fr)_minmax(0,7fr)] gap-10 lg:gap-16 items-start">

            <!-- Görsel -->
            <div class="lg:sticky lg:top-32 w-full max-w-sm mx-auto lg:max-w-none">
                <div class="relative aspect-[4/5] rounded-3xl overflow-hidden bg-emerald-50 shadow-xl shadow-stone-900/10">
                    <?php if ($hasPhoto): ?>
                    <img src="<?= e(site('about_photo')) ?>"
                         <?php if (asset_exists(site('about_photo_sm'))): ?>
                         srcset="<?= e(site('about_photo_sm')) ?> 560w, <?= e(site('about_photo')) ?> 1120w"
                         sizes="(min-width: 1536px) 560px, (min-width: 1280px) 454px, (min-width: 1024px) 360px, (min-width: 416px) 384px, calc(100vw - 32px)"
                         <?php endif; ?>
                         width="1120" height="1400" alt="<?= e(site('full_name')) ?> ofisinde"
                         class="absolute inset-0 w-full h-full object-cover" loading="lazy">
                    <?php else: ?>
                    <div class="absolute inset-0 flex flex-col items-center justify-center gap-4 text-emerald-800 bg-[radial-gradient(circle_at_30%_20%,#d1fae5,transparent_60%),radial-gradient(circle_at_80%_90%,#fde68a,transparent_55%)]">
                        <img src="/images/logo.webp" alt="" width="800" height="784" class="w-3/5 h-auto drop-shadow-sm" loading="lazy">
                        <span class="font-serif italic text-lg">“Sağlık tabakta başlar.”</span>
                    </div>
                    <?php endif; ?>
                </div>
                <div class="mt-5 grid grid-cols-2 gap-3 text-center">
                    <div class="p-4 rounded-2xl bg-stone-50 border border-stone-100">
                        <p class="text-sm font-bold text-stone-900">Yüz yüze</p>
                        <p class="text-xs text-stone-500 mt-0.5"><?= e(site('city')) ?></p>
                    </div>
                    <div class="p-4 rounded-2xl bg-stone-50 border border-stone-100">
                        <p class="text-sm font-bold text-stone-900">Online</p>
                        <p class="text-xs text-stone-500 mt-0.5">Türkiye geneli</p>
                    </div>
                </div>
            </div>

            <!-- Metin -->
            <div class="max-w-prose min-w-0">
                <span class="eyebrow">Hakkımda</span>
                <h2 class="mt-3 text-3xl lg:text-4xl font-extrabold tracking-tight text-stone-900"><?= e(site('full_name')) ?> Kimdir?</h2>

                <p class="mt-6 text-lg sm:text-xl leading-relaxed text-stone-800">
                    İlk ve orta öğrenimini Aydın'da tamamlayan <?= e(site('name')) ?>, 2016 yılında <strong class="font-semibold">Ege Üniversitesi Sağlık Bilimleri Fakültesi Beslenme ve Diyetetik</strong> bölümünden diyetisyen olarak mezun oldu. Bugün Aydın Efeler'deki ofisinde ve online olarak danışanlarına hizmet vermektedir.
                </p>

                <p class="mt-8 p-6 border-l-4 border-berry-500 bg-berry-50/70 rounded-r-2xl text-base sm:text-lg leading-relaxed text-stone-700">
                    2022 yılında <strong class="font-semibold text-stone-900">Fonksiyonel Tıp Akademisi</strong>'nin Fonksiyonel Tıp Diyetisyenliği eğitimini tamamladı. Danışanlarını fonksiyonel beslenme bakış açısıyla, sorunun kökenine odaklanarak değerlendirmektedir.
                </p>

                <div class="mt-8 space-y-5 font-serif text-lg leading-relaxed text-stone-600">
                    <p>Üniversiteye 2012 yılında İzmir Şifa Üniversitesi Beslenme ve Diyetetik bölümünde burslu olarak başladı. Öğrenimi süresince İzmir Karabağlar Toplum Sağlığı Merkezi, Bornova Üniversite Hastanesi, Behçet Uz Çocuk Hastanesi ve bir toplu beslenme kuruluşunda stajlarını tamamladı.</p>
                    <p>Mezuniyetinin ardından üç yılı aşkın süre Reformfit Sağlıklı Yaşam Spor ve Diyet Merkezi'nde diyetisyen olarak çalıştı; ardından kendi ofisini açtı.</p>
                    <p>Zayıflama ve kilo alma diyetleri, diyabet (Tip 1 – Tip 2) ve karbonhidrat sayımı, insülin direnci, tiroid hastalıkları, gebelik ve menopoz dönemi, çocuk ve ergen beslenmesi, sporcu beslenmesi ve yeme bozuklukları başlıca çalışma alanları arasındadır. Her danışanı için tahlil sonuçları, yaşam tarzı ve beslenme alışkanlıklarını dikkate alarak kişiye özel programlar hazırlar.</p>
                </div>

                <ul class="mt-10 grid sm:grid-cols-2 gap-4">
                    <?php foreach ([
                        ['Bilimsel yaklaşım', 'Güncel kanıta dayalı beslenme önerileri'],
                        ['Sürdürülebilirlik', 'Yasaklar yerine dengeli ve uygulanabilir planlar'],
                        ['Bütüncül bakış', 'Uyku, stres ve fiziksel aktivite birlikte ele alınır'],
                        ['Yakın takip', 'Kontroller arasında mesajla destek'],
                    ] as [$t, $d]): ?>
                    <li class="flex gap-3">
                        <span class="mt-1 flex-shrink-0 flex items-center justify-center w-6 h-6 rounded-full bg-emerald-600 text-white" aria-hidden="true">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                        </span>
                        <span>
                            <span class="block font-bold text-stone-900"><?= $t ?></span>
                            <span class="block text-sm text-stone-600"><?= $d ?></span>
                        </span>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>
</section>
