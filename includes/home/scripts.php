<script>
(function () {
    // ── BKİ hesaplayıcı ───────────────────────────────────────
    var bmiForm = document.getElementById('bmi-form');
    if (bmiForm) {
        var categories = [
            { max: 18.5,     label: 'Zayıf',        cls: 'bg-sky-100 text-sky-900' },
            { max: 25,       label: 'Normal',       cls: 'bg-emerald-100 text-emerald-900' },
            { max: 30,       label: 'Fazla kilolu', cls: 'bg-amber-100 text-amber-900' },
            { max: Infinity, label: 'Obez',         cls: 'bg-rose-100 text-rose-900' }
        ];
        bmiForm.addEventListener('submit', function (e) {
            e.preventDefault();
            var h = parseFloat(document.getElementById('bmi-height').value.replace(',', '.'));
            var w = parseFloat(document.getElementById('bmi-weight').value.replace(',', '.'));
            var result = document.getElementById('bmi-result');
            var valueEl = document.getElementById('bmi-value');
            var labelEl = document.getElementById('bmi-label');
            result.classList.remove('hidden');

            if (!(h >= 100 && h <= 250) || !(w >= 25 && w <= 350)) {
                valueEl.textContent = '–';
                labelEl.className = 'mt-2 inline-block px-3 py-1 rounded-full text-sm font-semibold bg-stone-100 text-stone-700';
                labelEl.textContent = 'Lütfen geçerli bir boy (cm) ve kilo (kg) girin.';
                return;
            }
            var bmi = w / Math.pow(h / 100, 2);
            var cat = categories.find(function (c) { return bmi < c.max; });
            valueEl.textContent = bmi.toFixed(1).replace('.', ',');
            labelEl.className = 'mt-2 inline-block px-3 py-1 rounded-full text-sm font-semibold ' + cat.cls;
            labelEl.textContent = cat.label;
            // Ölçek 0–40 arası
            document.getElementById('bmi-marker').style.left = Math.min(100, Math.max(0, bmi / 40 * 100)) + '%';
        });
    }

    // ── Gömülü randevu ekranı (DiyetTakip) ─────────────────────
    // Widget, içerik yüksekliğini postMessage ile bildirir; iframe buna göre büyür.
    var frame = document.getElementById('appointment-frame');
    if (frame) {
        var allowedOrigin;
        try { allowedOrigin = new URL(frame.src).origin; } catch (err) { allowedOrigin = null; }
        window.addEventListener('message', function (event) {
            if (!allowedOrigin || event.origin !== allowedOrigin || event.source !== frame.contentWindow) return;
            var data = event.data || {};
            if (data.type === 'diyetakip:resize' && typeof data.height === 'number' && data.height > 0) {
                frame.style.height = Math.min(Math.ceil(data.height), 4000) + 'px';
                frame.style.minHeight = '0'; // ilk ölçümden sonra gerçek yüksekliği kullan
            } else if (data.type === 'diyetakip:booked' && typeof window.gtag === 'function') {
                window.gtag('event', 'randevu_olusturuldu', { method: 'diyetakip' });
            }
        });
    }
}());
</script>
