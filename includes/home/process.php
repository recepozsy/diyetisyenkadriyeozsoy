<section id="surec" class="relative py-16 lg:py-24 bg-emerald-900 text-white overflow-hidden">
    <div class="absolute -top-32 -right-32 w-[32rem] h-[32rem] rounded-full bg-emerald-600/30 blur-3xl pointer-events-none" aria-hidden="true"></div>
    <div class="absolute -bottom-40 -left-24 w-[28rem] h-[28rem] rounded-full bg-amber-400/10 blur-3xl pointer-events-none" aria-hidden="true"></div>

    <div class="container mx-auto px-4 sm:px-8 lg:px-12 xl:px-16 relative">
        <div class="max-w-2xl">
            <span class="text-xs font-semibold uppercase tracking-wider text-emerald-200">Danışmanlık Süreci</span>
            <h2 class="mt-3 text-3xl lg:text-4xl font-extrabold tracking-tight leading-tight">Adım adım, birlikte ilerliyoruz</h2>
            <p class="mt-5 font-serif text-lg leading-relaxed text-emerald-50/85">İlk görüşmeden hedefinize ulaştığınız güne kadar her aşamada yanınızdayım. Süreç, sizin ihtiyaçlarınıza ve temponuza göre şekillenir.</p>
        </div>

        <ol class="mt-12 grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <?php foreach ([
                ['01', 'Tanışma & Ön Görüşme', 'Sağlık geçmişiniz, beslenme alışkanlıklarınız, hedefleriniz ve günlük rutininiz hakkında detaylı bir görüşme yapıyoruz.'],
                ['02', 'Analiz', 'Vücut analizi ölçümleri ve varsa güncel kan tahlilleriniz değerlendirilerek ihtiyaçlarınız belirlenir.'],
                ['03', 'Kişiye Özel Program', 'Damak tadınıza, bütçenize ve yaşam tarzınıza uygun, uygulanabilir bir beslenme planı hazırlanır.'],
                ['04', 'Takip & Güncelleme', 'Düzenli kontrollerle ilerlemenizi izliyor, programı gerektiğinde güncelliyor ve motivasyonunuzu koruyoruz.'],
            ] as [$no, $title, $desc]): ?>
            <li class="relative p-6 rounded-3xl bg-white/5 border border-white/10 backdrop-blur-sm">
                <span class="text-4xl font-extrabold text-emerald-300/80"><?= $no ?></span>
                <h3 class="mt-4 text-lg font-bold"><?= $title ?></h3>
                <p class="mt-2 text-sm leading-relaxed text-emerald-50/75"><?= $desc ?></p>
            </li>
            <?php endforeach; ?>
        </ol>
    </div>
</section>
