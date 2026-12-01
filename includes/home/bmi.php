<section id="bki" class="py-16 lg:py-24 bg-white">
    <div class="container mx-auto px-4 sm:px-8 lg:px-12 xl:px-16">
        <div class="grid lg:grid-cols-2 gap-10 lg:gap-16 items-center">
            <div>
                <span class="eyebrow">Ücretsiz Araç</span>
                <h2 class="mt-3 text-3xl lg:text-4xl font-extrabold tracking-tight text-stone-900">Beden Kitle İndeksinizi hesaplayın</h2>
                <p class="mt-5 font-serif text-lg leading-relaxed text-stone-600">Beden Kitle İndeksi (BKİ), boy ve kilonuza göre genel bir değerlendirme sunar. Ancak kas kütlesi, yağ oranı ve yağ dağılımını göstermez; bu nedenle sağlığınız hakkında tek başına yeterli bir ölçüt değildir.</p>
                <p class="mt-4 text-stone-600">Size özel ve doğru bir değerlendirme için vücut analizi ve detaylı görüşme öneriyorum.</p>

                <dl class="mt-8 grid grid-cols-2 sm:grid-cols-4 gap-3 text-center text-sm">
                    <div class="p-3 rounded-xl bg-sky-50 text-sky-900"><dt class="font-bold">&lt; 18,5</dt><dd class="text-xs mt-0.5">Zayıf</dd></div>
                    <div class="p-3 rounded-xl bg-emerald-50 text-emerald-900"><dt class="font-bold">18,5 – 24,9</dt><dd class="text-xs mt-0.5">Normal</dd></div>
                    <div class="p-3 rounded-xl bg-amber-50 text-amber-900"><dt class="font-bold">25 – 29,9</dt><dd class="text-xs mt-0.5">Fazla kilolu</dd></div>
                    <div class="p-3 rounded-xl bg-rose-50 text-rose-900"><dt class="font-bold">≥ 30</dt><dd class="text-xs mt-0.5">Obez</dd></div>
                </dl>
            </div>

            <div class="p-6 sm:p-8 rounded-3xl bg-stone-50 border border-stone-200">
                <form id="bmi-form" class="grid sm:grid-cols-2 gap-5" novalidate>
                    <div>
                        <label for="bmi-height" class="block text-sm font-semibold text-stone-700 mb-2">Boy (cm)</label>
                        <input id="bmi-height" type="number" inputmode="decimal" min="100" max="250" required placeholder="ör. 165" class="w-full px-4 py-3 bg-white border border-stone-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent">
                    </div>
                    <div>
                        <label for="bmi-weight" class="block text-sm font-semibold text-stone-700 mb-2">Kilo (kg)</label>
                        <input id="bmi-weight" type="number" inputmode="decimal" min="25" max="350" step="0.1" required placeholder="ör. 62" class="w-full px-4 py-3 bg-white border border-stone-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent">
                    </div>
                    <button type="submit" class="sm:col-span-2 btn-primary w-full">Hesapla</button>
                </form>

                <div id="bmi-result" class="hidden mt-6 p-6 rounded-2xl bg-white border border-stone-200 text-center" role="status" aria-live="polite">
                    <p class="text-sm text-stone-500">Beden Kitle İndeksiniz</p>
                    <p id="bmi-value" class="mt-1 text-5xl font-extrabold text-stone-900">–</p>
                    <p id="bmi-label" class="mt-2 inline-block px-3 py-1 rounded-full text-sm font-semibold"></p>
                    <div class="relative mt-6 h-3 rounded-full overflow-hidden flex" aria-hidden="true">
                        <span class="flex-[18.5] bg-sky-300"></span>
                        <span class="flex-[6.5] bg-emerald-400"></span>
                        <span class="flex-[5] bg-amber-300"></span>
                        <span class="flex-[10] bg-rose-300"></span>
                    </div>
                    <div class="relative h-4" aria-hidden="true">
                        <span id="bmi-marker" class="absolute -top-1 w-0 h-0 border-x-[7px] border-x-transparent border-b-[9px] border-b-stone-800 -translate-x-1/2 transition-all duration-500" style="left:0"></span>
                    </div>
                    <p class="mt-3 text-sm text-stone-600">Sonucunuzu birlikte değerlendirmek ister misiniz? <a href="/#contact" class="font-semibold text-emerald-700 hover:underline">Randevu alın →</a></p>
                </div>
            </div>
        </div>
    </div>
</section>
