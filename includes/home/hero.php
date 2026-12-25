<?php $hasPhoto = asset_exists(site('photo')); ?>
<section id="home" class="relative overflow-hidden bg-gradient-to-b from-emerald-50/70 via-stone-50 to-stone-50">
    <!-- Dekoratif arka plan -->
    <div class="absolute -top-40 -left-40 w-[36rem] h-[36rem] rounded-full bg-emerald-200/30 blur-3xl pointer-events-none" aria-hidden="true"></div>
    <div class="absolute top-1/3 -right-32 w-[28rem] h-[28rem] rounded-full bg-berry-200/30 blur-3xl pointer-events-none" aria-hidden="true"></div>

    <div class="container mx-auto px-4 sm:px-8 lg:px-12 xl:px-16 relative">
        <div class="grid lg:grid-cols-[minmax(0,1.1fr)_minmax(0,0.9fr)] gap-12 lg:gap-16 items-center pt-12 pb-16 lg:pt-20 lg:pb-24">

            <!-- Metin -->
            <div class="text-center lg:text-left">
                <span class="inline-flex items-center gap-2 px-4 py-1.5 bg-white text-emerald-800 border border-emerald-100 rounded-full text-xs font-semibold uppercase tracking-wider shadow-sm animate-fade-in-up">
                    <span class="w-2 h-2 rounded-full bg-berry-500" aria-hidden="true"></span>
                    <?= e(site('title')) ?> · Yüz yüze &amp; Online
                </span>

                <h1 class="hero-headline text-stone-900 mt-6 animate-fade-in-up delay-100">
                    Sağlıklı beslenme,<br class="hidden sm:block">
                    <span class="text-emerald-700 underline decoration-berry-500 decoration-[0.12em] underline-offset-[0.18em]">size özel</span> bir yolculuk.
                </h1>

                <p class="hero-description text-stone-600 font-serif mt-6 max-w-xl mx-auto lg:mx-0 animate-fade-in-up delay-200">
                    Merhaba, ben <strong class="font-semibold text-stone-800"><?= e(site('full_name')) ?></strong>.
                    Yasaklarla dolu listeler yerine; yaşam tarzınıza, damak tadınıza ve sağlık ihtiyaçlarınıza göre hazırlanan,
                    sürdürülebilir beslenme programlarıyla hedeflerinize ulaşmanız için yanınızdayım.
                </p>

                <div class="flex flex-col sm:flex-row gap-3 justify-center lg:justify-start mt-8 animate-fade-in-up delay-300">
                    <a href="<?= e(appointment_href()) ?>" <?= appointment_attrs() ?> class="btn-primary">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        Randevu Al
                    </a>
                    <a href="/uzmanliklar" class="btn-secondary group">
                        Hizmetleri İncele
                        <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </a>
                </div>

                <!-- Öne çıkanlar -->
                <ul class="mt-10 grid grid-cols-1 sm:grid-cols-3 gap-3 text-left animate-fade-in-up delay-400">
                    <li class="flex items-center gap-3 p-4 bg-white/80 backdrop-blur rounded-2xl border border-stone-200/70">
                        <span class="flex-shrink-0 flex items-center justify-center w-10 h-10 rounded-full bg-emerald-100 text-emerald-700" aria-hidden="true">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                        </span>
                        <span class="text-sm font-semibold text-stone-800 leading-snug">Kişiye özel program</span>
                    </li>
                    <li class="flex items-center gap-3 p-4 bg-white/80 backdrop-blur rounded-2xl border border-stone-200/70">
                        <span class="flex-shrink-0 flex items-center justify-center w-10 h-10 rounded-full bg-berry-50 text-berry-700" aria-hidden="true">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                        </span>
                        <span class="text-sm font-semibold text-stone-800 leading-snug">Online görüşme imkânı</span>
                    </li>
                    <li class="flex items-center gap-3 p-4 bg-white/80 backdrop-blur rounded-2xl border border-stone-200/70">
                        <span class="flex-shrink-0 flex items-center justify-center w-10 h-10 rounded-full bg-rose-100 text-rose-700" aria-hidden="true">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                        </span>
                        <span class="text-sm font-semibold text-stone-800 leading-snug">Düzenli takip &amp; destek</span>
                    </li>
                </ul>
            </div>

            <!-- Görsel -->
            <div class="relative w-full max-w-md mx-auto lg:max-w-none animate-fade-in-up delay-200">
                <div class="relative aspect-[4/5] rounded-[2.5rem] overflow-hidden shadow-2xl shadow-emerald-900/15 <?= $hasPhoto ? 'bg-stone-100' : 'bg-gradient-to-br from-emerald-600 via-emerald-700 to-emerald-900' ?>">
                    <?php if ($hasPhoto): ?>
                    <img src="<?= e(site('photo')) ?>"
                         <?php if (asset_exists(site('photo_sm'))): ?>
                         srcset="<?= e(site('photo_sm')) ?> 560w, <?= e(site('photo')) ?> 1120w"
                         sizes="(min-width: 1536px) 605px, (min-width: 1280px) 490px, (min-width: 1024px) 389px, (min-width: 480px) 448px, calc(100vw - 32px)"
                         <?php endif; ?>
                         width="1120" height="1400" alt="<?= e(site('full_name')) ?>"
                         class="absolute inset-0 w-full h-full object-cover" loading="eager" fetchpriority="high">
                    <?php else: ?>
                    <!-- Fotoğraf eklenene kadar gösterilen dekoratif görsel. images/ klasörüne site.php'deki 'photo' adıyla fotoğraf yükleyin. -->
                    <svg class="absolute inset-0 w-full h-full" viewBox="0 0 400 500" fill="none" aria-hidden="true" preserveAspectRatio="xMidYMid slice">
                        <circle cx="330" cy="80" r="120" fill="#fff" fill-opacity=".06"/>
                        <circle cx="60" cy="440" r="150" fill="#fff" fill-opacity=".05"/>
                        <g transform="translate(200 230)" stroke="#d1fae5" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                            <circle r="96" fill="#fff" fill-opacity=".08"/>
                            <circle r="70" stroke-opacity=".5"/>
                            <path d="M-8 52A50 50 0 0 1-16-46C24-54 34-58 48-74c7 14 14 30 14 57 0 39-34 70-70 70Z" fill="#34d399" fill-opacity=".35"/>
                            <path d="M-62 70c0-21 13-38 36-42 17-3 35-14 42-21"/>
                        </g>
                        <text x="200" y="400" text-anchor="middle" fill="#ecfdf5" font-family="Lora, Georgia, serif" font-size="26" font-style="italic">Dengeli · Lezzetli · Sürdürülebilir</text>
                    </svg>
                    <?php endif; ?>
                </div>

                <!-- Yüzen kartlar -->
                <div class="absolute -left-4 sm:-left-8 bottom-10 flex items-center gap-3 px-4 py-3 bg-white rounded-2xl shadow-xl shadow-stone-900/10 border border-stone-100">
                    <span class="flex items-center justify-center w-10 h-10 rounded-xl bg-emerald-100 text-xl" aria-hidden="true">🥗</span>
                    <span class="text-left leading-tight">
                        <span class="block text-sm font-bold text-stone-900">Yasak yok,</span>
                        <span class="block text-xs text-stone-500">denge var</span>
                    </span>
                </div>
                <div style="top:-2rem" class="absolute -right-3 sm:-right-6 flex items-center gap-3 px-4 py-3 bg-white rounded-2xl shadow-xl shadow-stone-900/10 border border-stone-100">
                    <span class="flex items-center justify-center w-10 h-10 rounded-xl bg-amber-100 text-xl" aria-hidden="true">📈</span>
                    <span class="text-left leading-tight">
                        <span class="block text-sm font-bold text-stone-900">Ölçülebilir</span>
                        <span class="block text-xs text-stone-500">ilerleme takibi</span>
                    </span>
                </div>
            </div>
        </div>
    </div>
</section>
