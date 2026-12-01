<?php
require_once __DIR__ . '/../includes/helpers/auth_helper.php';
require_login();

require_once __DIR__ . '/../includes/Database.php';

try {
    $db = new Database();

    // Fetch blogs with category names
    $sql = "SELECT b.id, b.title, b.status, b.created_at, c.category_name
            FROM blogs b
            LEFT JOIN categories c ON b.category_id = c.id
            ORDER BY b.created_at DESC";
    $blogs = $db->fetchAll($sql);
} catch (Exception $e) {
    // If table doesn't exist yet or connection fails, we create an empty array to show the table structure gracefully.
    $blogs = [];
    $error_msg = "Veritabanına bağlanırken bir hata oluştu veya tablo bulunamadı.";
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yönetim Paneli - Bloglar</title>
    <link rel="stylesheet" href="../css/tailwind.css">
</head>
<body class="bg-gray-100 min-h-screen">

<!-- Navbar -->
<nav class="bg-white shadow-md px-6 py-4 flex justify-between items-center">
    <div class="text-xl font-bold text-gray-800">Admin Paneli</div>
    <div class="flex items-center gap-4">
        <a href="uzmanliklar.php" class="text-gray-600 hover:text-gray-900 font-semibold transition">Uzmanlıklar</a>
        <button type="button" onclick="openCategoryModal()" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded shadow transition">
            Kategoriler
        </button>
        <?php if (is_admin()): ?>
            <a href="users.php" class="text-gray-600 hover:text-gray-900 font-semibold transition">Kullanıcılar</a>
        <?php endif; ?>
        <a href="logout.php" class="bg-red-500 hover:bg-red-600 text-white font-semibold py-2 px-4 rounded transition">
            Çıkış Yap
        </a>
    </div>
</nav>

<!-- Content -->
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Blog Yazıları</h1>
        <a href="add-blog.php" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded shadow transition">
            Yeni Blog Ekle
        </a>
    </div>

    <?php if (isset($error_msg)): ?>
        <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-4 mb-6" role="alert">
            <p><?php echo htmlspecialchars($error_msg); ?></p>
        </div>
    <?php endif; ?>

    <div class="bg-white rounded-lg shadow-md overflow-x-auto">
        <table class="min-w-full leading-normal">
            <thead>
                <tr>
                    <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-50 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                        ID
                    </th>
                    <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-50 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                        Başlık
                    </th>
                    <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-50 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                        Kategori
                    </th>
                    <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-50 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                        Durum
                    </th>
                    <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-50 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                        Tarih
                    </th>
                    <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-50 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">
                        İşlemler
                    </th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($blogs)): ?>
                    <?php foreach ($blogs as $blog): ?>
                        <tr>
                            <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                                <p class="text-gray-900 whitespace-no-wrap"><?php echo htmlspecialchars($blog['id']); ?></p>
                            </td>
                            <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                                <p class="text-gray-900 whitespace-no-wrap font-medium"><?php echo htmlspecialchars($blog['title']); ?></p>
                            </td>
                            <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                                <p class="text-gray-900 whitespace-no-wrap"><?php echo htmlspecialchars($blog['category_name'] ?? 'Kategori Yok'); ?></p>
                            </td>
                            <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                                <?php if ($blog['status'] == 'published'): ?>
                                    <span class="relative inline-block px-3 py-1 font-semibold text-green-900 leading-tight">
                                        <span aria-hidden class="absolute inset-0 bg-green-200 opacity-50 rounded-full"></span>
                                        <span class="relative">Yayında</span>
                                    </span>
                                <?php else: ?>
                                    <span class="relative inline-block px-3 py-1 font-semibold text-yellow-900 leading-tight">
                                        <span aria-hidden class="absolute inset-0 bg-yellow-200 opacity-50 rounded-full"></span>
                                        <span class="relative">Taslak</span>
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                                <p class="text-gray-900 whitespace-no-wrap"><?php echo date('d.m.Y H:i', strtotime($blog['created_at'])); ?></p>
                            </td>
                            <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm text-center">
                                <!-- TODO: Implement Delete Features in a future commit -->
                                <a href="edit-blog.php?id=<?php echo htmlspecialchars($blog['id']); ?>" class="text-blue-500 hover:text-blue-800 mx-2 font-semibold">Düzenle</a>
                                <button onclick="alert('Silme özelliği daha sonra eklenecektir. (TODO)')" class="text-red-500 hover:text-red-800 mx-2 font-semibold">Sil</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="px-5 py-5 border-b border-gray-200 bg-white text-sm text-center text-gray-500">
                            Henüz hiç blog yazısı bulunmuyor.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/category-modal.php'; ?>

</body>
</html>
