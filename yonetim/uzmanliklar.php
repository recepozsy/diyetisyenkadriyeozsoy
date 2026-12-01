<?php
require_once __DIR__ . '/../includes/helpers/auth_helper.php';
require_login();
require_once __DIR__ . '/../includes/Database.php';

// Silme işlemi
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    try {
        $db = new Database();
        $del_id = (int)$_POST['delete_id'];
        // Kapak görselini sil
        $spec = $db->fetch("SELECT cover_image FROM specialties WHERE id = :id", [':id' => $del_id]);
        if ($spec && !empty($spec['cover_image'])) {
            $imgPath  = __DIR__ . '/../' . $spec['cover_image'];
            $thumbPath = __DIR__ . '/../' . str_replace('images/', 'images/thumbnail/', $spec['cover_image']);
            if (file_exists($imgPath))   @unlink($imgPath);
            if (file_exists($thumbPath)) @unlink($thumbPath);
        }
        $db->query("DELETE FROM specialties WHERE id = :id", [':id' => $del_id]);
        header('Location: uzmanliklar.php?deleted=1');
        exit;
    } catch (Exception $e) {
        $error_msg = 'Silme işlemi başarısız: ' . $e->getMessage();
    }
}

try {
    $db = new Database();
    $specialties = $db->fetchAll(
        "SELECT s.*,
                (SELECT COUNT(*) FROM specialty_posts sp WHERE sp.specialty_id = s.id) as post_count
         FROM specialties s
         ORDER BY s.sort_order ASC, s.id ASC"
    );
} catch (Exception $e) {
    $specialties = [];
    $error_msg = 'Veritabanı hatası: ' . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Uzmanlıklar - Admin Paneli</title>
    <link rel="stylesheet" href="../css/tailwind.css">
</head>
<body class="bg-gray-100 min-h-screen">

<?php require_once __DIR__ . '/admin_nav.php'; ?>

<div class="container mx-auto px-4 py-8">
    <div class="flex flex-wrap justify-between items-center mb-6 gap-4">
        <h1 class="text-2xl font-bold text-gray-800">Uzmanlık Alanları</h1>
        <a href="add-uzmanlik.php"
           class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-5 rounded-lg shadow transition text-sm">
            + Yeni Uzmanlık Ekle
        </a>
    </div>

    <?php if (isset($_GET['deleted'])): ?>
    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded">
        Uzmanlık başarıyla silindi.
    </div>
    <?php endif; ?>
    <?php if (!empty($error_msg)): ?>
    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded">
        <?= htmlspecialchars($error_msg) ?>
    </div>
    <?php endif; ?>

    <div class="bg-white rounded-xl shadow overflow-x-auto">
        <table class="min-w-full leading-normal">
            <thead>
                <tr class="bg-gray-50">
                    <th class="px-5 py-3 border-b-2 border-gray-200 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Sıra</th>
                    <th class="px-5 py-3 border-b-2 border-gray-200 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Görsel</th>
                    <th class="px-5 py-3 border-b-2 border-gray-200 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Ad</th>
                    <th class="px-5 py-3 border-b-2 border-gray-200 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Slug</th>
                    <th class="px-5 py-3 border-b-2 border-gray-200 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Durum</th>
                    <th class="px-5 py-3 border-b-2 border-gray-200 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Yazı</th>
                    <th class="px-5 py-3 border-b-2 border-gray-200 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">İşlemler</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($specialties)): ?>
                    <?php foreach ($specialties as $spec): ?>
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-5 py-4 border-b border-gray-200 text-sm text-gray-600"><?= (int)$spec['sort_order'] ?></td>
                        <td class="px-5 py-4 border-b border-gray-200">
                            <?php if (!empty($spec['cover_image'])): ?>
                            <img src="../<?= htmlspecialchars($spec['cover_image']) ?>"
                                 alt="<?= htmlspecialchars($spec['name']) ?>"
                                 class="object-cover rounded-lg"
                                 style="width:80px;height:48px;min-width:80px;min-height:48px;max-width:80px;max-height:48px;">
                            <?php else: ?>
                            <div style="width:80px;height:48px;" class="bg-gray-200 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                            <?php endif; ?>
                        </td>
                        <td class="px-5 py-4 border-b border-gray-200 text-sm font-semibold text-gray-900">
                            <?= htmlspecialchars($spec['name']) ?>
                        </td>
                        <td class="px-5 py-4 border-b border-gray-200 text-sm text-gray-500 font-mono">
                            <?= htmlspecialchars($spec['slug']) ?>
                        </td>
                        <td class="px-5 py-4 border-b border-gray-200 text-sm">
                            <?php if ($spec['status'] === 'published'): ?>
                            <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-800">Yayında</span>
                            <?php else: ?>
                            <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-800">Taslak</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-5 py-4 border-b border-gray-200 text-sm text-gray-600">
                            <a href="uzmanlik-yazilari.php?id=<?= (int)$spec['id'] ?>"
                               class="text-blue-600 hover:underline font-medium">
                                <?= (int)$spec['post_count'] ?> yazı
                            </a>
                        </td>
                        <td class="px-5 py-4 border-b border-gray-200 text-sm text-center">
                            <div class="flex items-center justify-center gap-3">
                                <a href="uzmanlik-yazilari.php?id=<?= (int)$spec['id'] ?>"
                                   class="text-indigo-600 hover:text-indigo-900 font-semibold transition">Yazılar</a>
                                <a href="edit-uzmanlik.php?id=<?= (int)$spec['id'] ?>"
                                   class="text-blue-600 hover:text-blue-900 font-semibold transition">Düzenle</a>
                                <form method="POST" class="inline" onsubmit="return confirm('Bu uzmanlığı ve tüm yazılarını silmek istediğinize emin misiniz?')">
                                    <input type="hidden" name="delete_id" value="<?= (int)$spec['id'] ?>">
                                    <button type="submit" class="text-red-500 hover:text-red-800 font-semibold transition">Sil</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                <tr>
                    <td colspan="7" class="px-5 py-10 text-center text-gray-500">
                        Henüz uzmanlık alanı eklenmemiş. <a href="add-uzmanlik.php" class="text-blue-600 font-semibold hover:underline">İlk uzmanlığı ekle →</a>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>

