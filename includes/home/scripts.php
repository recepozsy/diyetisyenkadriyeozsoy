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

    // ── İletişim formu ────────────────────────────────────────
    var contactForm = document.getElementById('contact-form');
    if (!contactForm) return;

    contactForm.addEventListener('submit', async function (e) {
        e.preventDefault();
        var form = this;
        var button = document.getElementById('contact-submit-btn');
        var box = document.getElementById('contact-response-message');
        var originalText = button.textContent;

        var payload = {};
        ['name', 'phone', 'email', 'subject', 'message', 'website'].forEach(function (k) {
            var el = form.querySelector('[name="' + k + '"]');
            payload[k] = el ? el.value : '';
        });

        button.disabled = true;
        button.textContent = 'Gönderiliyor...';
        box.className = 'hidden rounded-xl p-4 text-sm';

        try {
            var response = await fetch('/contact-api.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload)
            });
            var result = await response.json().catch(function () { return {}; });
            if (!response.ok || result.status !== 'success') {
                throw new Error(result.message || 'Bir hata oluştu.');
            }
            box.className = 'rounded-xl p-4 text-sm bg-emerald-50 text-emerald-900 border border-emerald-200';
            box.textContent = result.message || 'Mesajınız başarıyla gönderildi.';
            form.reset();
        } catch (err) {
            box.className = 'rounded-xl p-4 text-sm bg-rose-50 text-rose-900 border border-rose-200';
            box.textContent = (err && err.message) || 'Bir hata oluştu. Lütfen daha sonra tekrar deneyin.';
        } finally {
            button.disabled = false;
            button.textContent = originalText;
        }
    });
}());
</script>
