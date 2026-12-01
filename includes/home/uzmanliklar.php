<?php
require_once __DIR__ . '/../services.php';
$home_services = get_services(6);
?>
<section id="hizmetler" class="py-16 lg:py-24 bg-stone-50">
    <div class="container mx-auto px-4 sm:px-8 lg:px-12 xl:px-16">
        <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-6 mb-12">
            <div class="max-w-2xl">
                <span class="eyebrow">Hizmetler</span>
                <h2 class="mt-3 text-3xl lg:text-4xl font-extrabold tracking-tight text-stone-900">Size nasıl yardımcı olabilirim?</h2>
                <p class="mt-4 text-lg text-stone-600">Her yaş ve ihtiyaca uygun, bilimsel temelli beslenme danışmanlığı hizmetleri.</p>
            </div>
            <a href="/uzmanliklar" class="btn-secondary self-start md:self-auto">Tüm Hizmetler</a>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($home_services as $service) include __DIR__ . '/../partials/service-card.php'; ?>
        </div>
    </div>
</section>
