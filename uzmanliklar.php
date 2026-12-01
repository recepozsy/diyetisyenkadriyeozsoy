<?php
require_once __DIR__ . '/includes/site.php';
require_once __DIR__ . '/includes/services.php';

$services = get_services();
$meta = [
    'title'       => 'Hizmetler | ' . site('full_name'),
    'description' => 'Sağlıklı kilo yönetimi, hastalıklarda beslenme, gebelik ve emzirme, çocuk beslenmesi, sporcu beslenmesi ve online diyet danışmanlığı hizmetleri.',
    'path'        => '/uzmanliklar',
];
?>
<!DOCTYPE html>
<html lang="tr">
<head>
<?php include __DIR__ . '/includes/head.php'; ?>
</head>
<body class="bg-stone-50 font-sans text-stone-800">
<?php include __DIR__ . '/includes/header.php'; ?>

<main id="main">
    <!-- Başlık -->
    <section class="relative overflow-hidden bg-emerald-900 text-white">
        <div class="absolute -top-32 -right-24 w-[30rem] h-[30rem] rounded-full bg-emerald-600/30 blur-3xl" aria-hidden="true"></div>
        <div class="container mx-auto px-4 sm:px-8 lg:px-12 xl:px-16 py-16 lg:py-24 relative">
            <nav class="flex items-center gap-2 text-sm text-emerald-100/70 mb-6" aria-label="Breadcrumb">
                <a href="/" class="hover:text-white">Ana Sayfa</a><span aria-hidden="true">/</span><span class="text-white">Hizmetler</span>
            </nav>
            <h1 class="text-4xl md:text-5xl font-extrabold tracking-tight max-w-3xl">Size özel beslenme danışmanlığı hizmetleri</h1>
            <p class="mt-5 max-w-2xl font-serif text-lg text-emerald-50/85 leading-relaxed">Her danışmanlık; sağlık geçmişiniz, tahlil sonuçlarınız, yaşam tarzınız ve hedefleriniz değerlendirilerek planlanır. Görüşmeler yüz yüze veya online yapılabilir.</p>
        </div>
    </section>

    <!-- Hizmet kartları -->
    <section class="py-16 lg:py-20">
        <div class="container mx-auto px-4 sm:px-8 lg:px-12 xl:px-16">
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach ($services as $service) include __DIR__ . '/includes/partials/service-card.php'; ?>
            </div>
        </div>
    </section>

    <?php include __DIR__ . '/includes/home/process.php'; ?>

    <!-- Çağrı -->
    <section class="py-16 lg:py-20">
        <div class="container mx-auto px-4 sm:px-8 lg:px-12 xl:px-16">
            <div class="rounded-[2rem] bg-gradient-to-br from-berry-50 to-emerald-50 border border-berry-100 p-8 md:p-12 flex flex-col md:flex-row gap-6 md:items-center md:justify-between">
                <div class="max-w-xl">
                    <h2 class="text-2xl md:text-3xl font-extrabold text-stone-900">Hangi hizmetin size uygun olduğundan emin değil misiniz?</h2>
                    <p class="mt-3 text-stone-600">Kısa bir ön görüşmeyle ihtiyaçlarınızı birlikte değerlendirelim.</p>
                </div>
                <a href="<?= e(appointment_href()) ?>" <?= appointment_attrs() ?> class="btn-primary shrink-0">Randevu Al</a>
            </div>
        </div>
    </section>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
<?php include __DIR__ . '/includes/whatsapp.php'; ?>
<?php include __DIR__ . '/includes/scripts.php'; ?>
</body>
</html>
