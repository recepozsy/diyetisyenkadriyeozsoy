<?php
require_once __DIR__ . '/../includes/helpers/auth_helper.php';
require_login();
require_once __DIR__ . '/../includes/Database.php';

$spec_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($spec_id === 0) {
    header('Location: uzmanliklar.php');
    exit;
}

// Silme işlemi
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    try {
        $db     = new Database();
        $del_id = (int)$_POST['delete_id'];
        $post   = $db->fetch("SELECT main_image FROM specialty_posts WHERE id = :id AND specialty_id = :sid", [':id' => $del_id, ':sid' => $spec_id]);
        if ($post && !empty($post['main_image'])) {
            $imgPath  = __DIR__ . '/../' . $post['main_image'];
            $thumbPath = __DIR__ . '/../' . str_replace('images/', 'images/thumbnail/', $post['main_image']);
            if (file_exists($imgPath))   @unlink($imgPath);
            if (file_exists($thumbPath)) @unlink($thumbPath);
        }
        $db->query("DELETE FROM specialty_posts WHERE id = :id AND specialty_id = :sid", [':id' => $del_id, ':sid' => $spec_id]);
        header("Location: uzmanlik-yazilari.php?id={$spec_id}&deleted=1");
        exit;
    } catch (Exception $e) {
        $error_msg = 'Silme işlemi başarısız: ' . $e->getMessage();
    }
}

try {
    $db       = new Database();
    $specialty = $db->fetch("SELECT * FROM specialties WHERE id = :id", [':id' => $spec_id]);
    if (!$specialty) {
        header('Location: uzmanliklar.php');
        exit;
    }
    $posts = $db->fetchAll(
        "SELECT * FROM specialty_posts WHERE specialty_id = :sid ORDER BY created_at DESC",
        [':sid' => $spec_id]
    );
} catch (Exception $e) {
    $posts        = [];
    $error_msg    = 'Veritabanı hatası: ' . $e->getMessage();
    $specialty    = ['name' => '?'];
}

$admin_back_url  = 'uzmanliklar.php';
$admin_back_text = 'Uzmanlıklar';
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($specialty['name'] ?? '') ?> - Yazılar - Admin</title>
    <link rel="stylesheet" href="../css/tailwind.css">
</head>
<body class="bg-gray-100 min-h-screen">

<?php require_once __DIR__ . '/admin_nav.php'; ?>

<div class="container mx-auto px-4 py-8">
    <div class="flex flex-wrap justify-between items-center mb-6 gap-4">
        <div>
            <p class="text-sm text-gray-500 mb-0.5">Uzmanlık</p>
            <h1 class="text-2xl font-bold text-gray-800"><?= htmlspecialchars($specialty['name'] ?? '') ?></h1>
        </div>
        <a href="add-uzmanlik-yazi.php?specialty_id=<?= $spec_id ?>"
           class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-5 rounded-lg shadow transition text-sm">
            + Yeni Yazı Ekle
        </a>
    </div>

    <?php if (isset($_GET['deleted'])): ?>
    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded">Yazı başarıyla silindi.</div>
    <?php endif; ?>
    <?php if (!empty($error_msg)): ?>
    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded"><?= htmlspecialchars($error_msg) ?></div>
    <?php endif; ?>

    <div class="bg-white rounded-xl shadow overflow-x-auto">
        <table class="min-w-full leading-normal">
            <thead>
                <tr class="bg-gray-50">
                    <th class="px-5 py-3 border-b-2 border-gray-200 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">ID</th>
                    <th class="px-5 py-3 border-b-2 border-gray-200 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Görsel</th>
                    <th class="px-5 py-3 border-b-2 border-gray-200 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Başlık</th>
                    <th class="px-5 py-3 border-b-2 border-gray-200 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Durum</th>
                    <th class="px-5 py-3 border-b-2 border-gray-200 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Tarih</th>
                    <th class="px-5 py-3 border-b-2 border-gray-200 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">İşlemler</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($posts)): ?>
                <?php foreach ($posts as $post): ?>
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-5 py-4 border-b border-gray-200 text-sm text-gray-600"><?= (int)$post['id'] ?></td>
                    <td class="px-5 py-4 border-b border-gray-200">
                        <?php if (!empty($post['main_image'])): ?>
                        <img src="../<?= htmlspecialchars($post['main_image']) ?>"
                             alt="<?= htmlspecialchars($post['title']) ?>"
                             class="object-cover rounded-lg"
                             style="width:80px;height:48px;min-width:80px;min-height:48px;max-width:80px;max-height:48px;">
                        <?php else: ?>
                        <div style="width:80px;height:48px;" class="bg-gray-200 rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        </div>
                        <?php endif; ?>
                    </td>
                    <td class="px-5 py-4 border-b border-gray-200 text-sm font-medium text-gray-900">
                        <?= htmlspecialchars($post['title']) ?>
                    </td>
                    <td class="px-5 py-4 border-b border-gray-200 text-sm">
                        <?php if ($post['status'] === 'published'): ?>
                        <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-800">Yayında</span>
                        <?php else: ?>
                        <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-800">Taslak</span>
                        <?php endif; ?>
                    </td>
                    <td class="px-5 py-4 border-b border-gray-200 text-sm text-gray-500">
                        <?= date('d.m.Y H:i', strtotime($post['created_at'])) ?>
                    </td>
                    <td class="px-5 py-4 border-b border-gray-200 text-sm text-center">
                        <div class="flex items-center justify-center gap-3">
                            <a href="edit-uzmanlik-yazi.php?id=<?= (int)$post['id'] ?>"
                               class="text-blue-600 hover:text-blue-900 font-semibold transition">Düzenle</a>
                            <form method="POST" class="inline" onsubmit="return confirm('Bu yazıyı silmek istediğinize emin misiniz?')">
                                <input type="hidden" name="delete_id" value="<?= (int)$post['id'] ?>">
                                <button type="submit" class="text-red-500 hover:text-red-800 font-semibold transition">Sil</button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php else: ?>
                <tr>
                    <td colspan="6" class="px-5 py-10 text-center text-gray-500">
                        Bu uzmanlık alanına henüz yazı eklenmemiş.
                        <a href="add-uzmanlik-yazi.php?specialty_id=<?= $spec_id ?>" class="text-blue-600 font-semibold hover:underline ml-1">İlk yazıyı ekle →</a>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>

