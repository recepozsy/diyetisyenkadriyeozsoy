<?php
// Admin paneli ortak navigasyon bileşeni
// Kullanım: require_once __DIR__ . '/admin_nav.php';
// Opsiyonel değişkenler:
//   $admin_back_url  — "Geri Dön" butonu için URL (tanımlıysa gösterilir)
//   $admin_back_text — Geri butonunun metni (varsayılan: "Geri Dön")
$admin_back_text = $admin_back_text ?? 'Geri Dön';
?>
<nav class="bg-white shadow-md px-6 py-4">
    <div class="flex flex-wrap justify-between items-center gap-3">
        <!-- Logo / Başlık -->
        <div class="flex items-center gap-4">
            <div class="text-xl font-bold text-gray-800">Admin Paneli</div>
            <?php if (!empty($admin_back_url)): ?>
            <a href="<?= htmlspecialchars($admin_back_url) ?>"
               class="text-gray-500 hover:text-gray-800 font-medium text-sm flex items-center gap-1 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16l-4-4m0 0l4-4m-4 4h18"/></svg>
                <?= htmlspecialchars($admin_back_text) ?>
            </a>
            <?php endif; ?>
        </div>

        <!-- Navigasyon Linkleri -->
        <div class="flex flex-wrap items-center gap-3">
            <a href="index.php"
               class="text-gray-600 hover:text-blue-700 font-semibold transition text-sm px-3 py-1.5 rounded-lg hover:bg-blue-50">
                Blog Yazıları
            </a>
            <a href="uzmanliklar.php"
               class="text-gray-600 hover:text-blue-700 font-semibold transition text-sm px-3 py-1.5 rounded-lg hover:bg-blue-50">
                Uzmanlıklar
            </a>
            <?php if (function_exists('is_admin') && is_admin()): ?>
            <a href="users.php"
               class="text-gray-600 hover:text-gray-900 font-semibold transition text-sm px-3 py-1.5 rounded-lg hover:bg-gray-100">
                Kullanıcılar
            </a>
            <?php endif; ?>
            <a href="logout.php"
               class="bg-red-500 hover:bg-red-600 text-white font-semibold py-1.5 px-4 rounded-lg transition text-sm">
                Çıkış Yap
            </a>
        </div>
    </div>
</nav>

