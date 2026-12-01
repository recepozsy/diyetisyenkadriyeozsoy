<?php
$contactCard = 'flex items-center gap-4 bg-white border border-stone-200 rounded-2xl p-5 shadow-sm';
$iconBox     = 'w-11 h-11 shrink-0 rounded-xl flex items-center justify-center';
$labelCls    = 'text-xs font-semibold tracking-widest uppercase text-stone-500 mb-0.5';
?>
<section id="contact" class="py-16 lg:py-24 bg-stone-50">
    <div class="container mx-auto px-4 sm:px-8 lg:px-12 xl:px-16">
        <div class="grid lg:grid-cols-2 gap-10 lg:gap-14 items-start">

            <!-- Sol: bilgiler -->
            <div>
                <span class="eyebrow">İletişim</span>
                <h2 class="mt-3 text-3xl lg:text-4xl font-extrabold tracking-tight text-stone-900">Randevu ve bilgi için ulaşın</h2>
                <p class="mt-4 text-lg text-stone-600 leading-relaxed mb-8">Randevu oluşturmak, danışmanlık süreci hakkında bilgi almak ya da aklınıza takılan bir soruyu sormak için online randevu sistemini kullanabilir ya da telefon, WhatsApp veya e-posta ile bana ulaşabilirsiniz.</p>

                <div class="space-y-3">
                    <?php if (site('phone')): ?>
                    <a href="tel:<?= e(site('phone_raw')) ?>" class="<?= $contactCard ?> hover:border-emerald-300 hover:shadow-md transition">
                        <span class="<?= $iconBox ?> bg-emerald-50 text-emerald-700"><svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.95.68l1.5 4.49a1 1 0 01-.5 1.21l-2.26 1.13a11.04 11.04 0 005.52 5.52l1.13-2.26a1 1 0 011.21-.5l4.49 1.5a1 1 0 01.68.95V19a2 2 0 01-2 2h-1C9.72 21 3 14.28 3 6V5z"/></svg></span>
                        <span><span class="block <?= $labelCls ?>">Telefon</span><span class="block text-xl font-bold text-stone-900"><?= e(site('phone')) ?></span></span>
                    </a>
                    <?php endif; ?>

                    <?php if (site('whatsapp')): ?>
                    <a href="https://wa.me/<?= e(site('whatsapp')) ?>" target="_blank" rel="noopener" class="<?= $contactCard ?> hover:border-green-300 hover:shadow-md transition">
                        <span class="<?= $iconBox ?> bg-green-50 text-green-600"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M17.47 14.38c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.77-1.66-2.07-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.03-.52-.07-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.8.37-.27.3-1.04 1.02-1.04 2.48 0 1.46 1.07 2.88 1.21 3.08.15.2 2.1 3.2 5.08 4.49.71.31 1.26.49 1.7.63.71.22 1.36.19 1.87.12.57-.09 1.76-.72 2.01-1.41.25-.69.25-1.29.17-1.41-.07-.12-.27-.2-.57-.35zM12.05 21.5h-.01a9.45 9.45 0 01-4.82-1.32l-.35-.21-3.58.94.96-3.49-.23-.36a9.43 9.43 0 01-1.45-5.03c0-5.22 4.25-9.47 9.48-9.47 2.53 0 4.91.99 6.7 2.78a9.41 9.41 0 012.77 6.7c0 5.22-4.25 9.46-9.47 9.46zm8.06-17.53A11.32 11.32 0 0012.05.63C5.77.63.66 5.74.66 12.02c0 2.01.52 3.97 1.52 5.69L.57 23.37l5.79-1.52a11.37 11.37 0 005.68 1.45h.01c6.28 0 11.39-5.11 11.39-11.39 0-3.04-1.19-5.9-3.33-8.05z"/></svg></span>
                        <span><span class="block <?= $labelCls ?>">WhatsApp</span><span class="block text-xl font-bold text-stone-900">Mesaj gönderin</span></span>
                    </a>
                    <?php endif; ?>

                    <?php if (site('email')): ?>
                    <a href="mailto:<?= e(site('email')) ?>" class="<?= $contactCard ?> hover:border-emerald-300 hover:shadow-md transition">
                        <span class="<?= $iconBox ?> bg-berry-50 text-berry-700"><svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path stroke-linecap="round" stroke-linejoin="round" d="M3 7l9 6 9-6"/></svg></span>
                        <span class="min-w-0"><span class="block <?= $labelCls ?>">E-posta</span><span class="block text-lg font-semibold text-stone-900 break-all"><?= e(site('email')) ?></span></span>
                    </a>
                    <?php endif; ?>

                    <?php if (site('instagram')): ?>
                    <a href="https://www.instagram.com/<?= e(site('instagram')) ?>/" target="_blank" rel="noopener" class="<?= $contactCard ?> hover:border-pink-300 hover:shadow-md transition">
                        <span class="<?= $iconBox ?> bg-pink-50 text-pink-600"><svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/></svg></span>
                        <span class="min-w-0"><span class="block <?= $labelCls ?>">Instagram</span><span class="block text-lg font-semibold text-stone-900 break-all">@<?= e(site('instagram')) ?></span></span>
                    </a>
                    <?php endif; ?>

                    <?php if (site('facebook')): ?>
                    <a href="https://www.facebook.com/<?= e(site('facebook')) ?>/" target="_blank" rel="noopener" class="<?= $contactCard ?> hover:border-sky-300 hover:shadow-md transition">
                        <span class="<?= $iconBox ?> bg-sky-50 text-sky-700"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M9 8H6v4h3v12h5V12h3.64L18 8h-4V6.33C14 5.38 14.19 5 15.12 5H18V0h-3.81C10.6 0 9 1.58 9 4.62V8z"/></svg></span>
                        <span class="min-w-0"><span class="block <?= $labelCls ?>">Facebook</span><span class="block text-lg font-semibold text-stone-900 break-all"><?= e(site('full_name')) ?></span></span>
                    </a>
                    <?php endif; ?>

                    <div class="grid sm:grid-cols-2 gap-3">
                        <?php if (site('address')): ?>
                        <div class="flex items-start gap-4 bg-white border border-stone-200 rounded-2xl p-5 shadow-sm">
                            <span class="<?= $iconBox ?> bg-amber-50 text-amber-600"><svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-7-6.2-7-11a7 7 0 1114 0c0 4.8-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/></svg></span>
                            <span>
                                <span class="block <?= $labelCls ?>">Adres</span>
                                <span class="block text-stone-800 leading-relaxed"><?= e(site('address')) ?></span>
                                <?php if (site('maps_url')): ?><a href="<?= e(site('maps_url')) ?>" target="_blank" rel="noopener" class="mt-1 inline-block text-sm font-semibold text-emerald-700 hover:underline">Yol tarifi al →</a><?php endif; ?>
                            </span>
                        </div>
                        <?php endif; ?>
                        <div class="flex items-start gap-4 bg-white border border-stone-200 rounded-2xl p-5 shadow-sm">
                            <span class="<?= $iconBox ?> bg-sky-50 text-sky-600"><svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 2"/></svg></span>
                            <span>
                                <span class="block <?= $labelCls ?>">Çalışma Saatleri</span>
                                <ul class="text-sm text-stone-800 leading-relaxed">
                                    <?php foreach (site('working_hours') as $day => $hours): ?>
                                    <li><?= e($day) ?>: <?= e($hours) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sağ: randevu + harita -->
            <div class="space-y-6">
                <?php if (site('appointment_embed')): ?>
                <!-- DiyetTakip gömülü randevu ekranı -->
                <div id="randevu" class="scroll-mt-32 bg-white border border-stone-200 rounded-3xl shadow-sm overflow-hidden">
                    <div class="h-1 bg-gradient-to-r from-emerald-500 via-emerald-600 to-berry-500" aria-hidden="true"></div>
                    <div class="px-6 pt-6 md:px-8 md:pt-8">
                        <h3 class="text-xl font-bold text-stone-900">Online Randevu</h3>
                        <p class="text-sm text-stone-600 mt-1">Size uygun gün ve saati seçerek randevunuzu hemen oluşturun.</p>
                    </div>
                    <iframe id="appointment-frame" title="Online randevu - <?= e(site('full_name')) ?>" src="<?= e(site('appointment_embed')) ?>"
                            class="block w-full border-0 mt-2" style="min-height:640px" loading="lazy"></iframe>
                    <p class="px-6 pb-5 md:px-8 text-xs text-stone-500">Randevu ekranı açılmıyor mu?
                        <a href="<?= e(site('appointment_url') ?: site('appointment_embed')) ?>" target="_blank" rel="noopener" class="font-semibold text-emerald-700 hover:underline">Yeni sekmede açın →</a></p>
                </div>
                <?php else: ?>
                <!-- Randevu kartı (gömülü ekran tanımlanana kadar) -->
                <div id="randevu" class="scroll-mt-32 relative bg-white border border-stone-200 rounded-3xl shadow-sm overflow-hidden">
                    <div class="h-1 bg-gradient-to-r from-emerald-500 via-emerald-600 to-berry-500" aria-hidden="true"></div>
                    <div class="absolute -top-20 -right-20 w-56 h-56 rounded-full bg-emerald-100/60 blur-2xl pointer-events-none" aria-hidden="true"></div>
                    <div class="relative p-6 md:p-8">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <span class="eyebrow">Hızlı Randevu</span>
                                <h3 class="mt-2 text-2xl font-extrabold text-stone-900">Randevunuzu birkaç adımda oluşturun</h3>
                            </div>
                            <img src="/images/apple-mark.png" alt="" width="160" height="160" class="hidden sm:block w-14 h-14 shrink-0">
                        </div>
                        <p class="mt-3 text-stone-600">Takvimden size uygun gün ve saati seçin, randevunuz anında oluşturulsun.</p>

                        <div class="mt-5 flex flex-wrap gap-2">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-emerald-50 text-emerald-800 text-sm font-semibold">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-7-6.2-7-11a7 7 0 1114 0c0 4.8-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/></svg>
                                Yüz yüze · <?= e(site('city')) ?>
                            </span>
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-berry-50 text-berry-700 text-sm font-semibold">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                                Online görüşme
                            </span>
                        </div>

                        <ol class="mt-6 space-y-3">
                            <?php foreach ([
                                ['Gün ve saati seçin', 'Takvimde boş olan saatlerden size uygun olanı seçin.'],
                                ['Bilgilerinizi girin', 'Ad, telefon ve görüşme türü bilgilerinizi ekleyin.'],
                                ['Onayınızı alın', 'Randevu bilgileriniz size iletilir; görüşmede buluşalım.'],
                            ] as $i => [$t, $d]): ?>
                            <li class="flex gap-4 p-4 rounded-2xl bg-stone-50 border border-stone-100">
                                <span class="flex-shrink-0 flex items-center justify-center w-9 h-9 rounded-full bg-emerald-700 text-white font-bold"><?= $i + 1 ?></span>
                                <span>
                                    <span class="block font-bold text-stone-900"><?= $t ?></span>
                                    <span class="block text-sm text-stone-600"><?= $d ?></span>
                                </span>
                            </li>
                            <?php endforeach; ?>
                        </ol>

                        <a href="<?= e(appointment_href()) ?>" <?= appointment_attrs() ?> class="btn-primary w-full mt-6 text-lg">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            Randevu Al
                        </a>
                        <?php if (site('whatsapp')): ?>
                        <p class="mt-4 text-center text-sm text-stone-600">Sorunuz mu var?
                            <a href="https://wa.me/<?= e(site('whatsapp')) ?>" target="_blank" rel="noopener" class="font-semibold text-emerald-700 hover:underline">WhatsApp'tan yazın →</a></p>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>

                <?php if (site('maps_embed')): ?>
                <div class="rounded-2xl overflow-hidden border border-stone-200 shadow-sm bg-white">
                    <iframe title="Ofis konumu" src="<?= e(site('maps_embed')) ?>" class="block w-full h-72" style="border:0;" allowfullscreen loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
