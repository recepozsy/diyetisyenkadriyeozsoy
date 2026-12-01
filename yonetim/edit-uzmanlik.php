<?php
require_once __DIR__ . '/../includes/helpers/auth_helper.php';
require_login();
require_once __DIR__ . '/../includes/Database.php';
require_once __DIR__ . '/image_helper.php';

$success_msg = '';
$error_msg   = '';
$spec        = [];

function uz_make_slug_edit(string $text): string {
    $search  = ['ş','ü','ğ','ç','ö','ı','Ş','Ü','Ğ','Ç','Ö','İ','I','\'','"'];
    $replace = ['s','u','g','c','o','i','s','u','g','c','o','i','i','',''];
    $text = str_replace($search, $replace, $text);
    return strtolower(trim(preg_replace('/[^A-Za-z0-9]+/', '-', $text), '-'));
}

try {
    $db     = new Database();
    $spec_id = isset($_GET['id']) ? (int)$_GET['id'] : (isset($_POST['id']) ? (int)$_POST['id'] : 0);

    if ($spec_id === 0) {
        header('Location: uzmanliklar.php');
        exit;
    }

    $spec = $db->fetch("SELECT * FROM specialties WHERE id = :id", [':id' => $spec_id]);
    if (!$spec) {
        header('Location: uzmanliklar.php');
        exit;
    }
} catch (Exception $e) {
    $error_msg = 'Veritabanı hatası: ' . $e->getMessage();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($error_msg)) {
    $name        = trim($_POST['name'] ?? '');
    $slug        = trim($_POST['slug'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $sort_order  = (int)($_POST['sort_order'] ?? 0);
    $status      = in_array($_POST['status'] ?? '', ['draft','published']) ? $_POST['status'] : 'draft';

    if (empty($slug) && !empty($name)) {
        $slug = uz_make_slug_edit($name);
    }

    if (empty($name)) {
        $error_msg = 'Ad alanı zorunludur.';
    } else {
        $cover_image = $spec['cover_image'];

        if (isset($_FILES['cover_image']) && $_FILES['cover_image']['error'] === UPLOAD_ERR_OK) {
            $allowed_ext  = ['jpg','jpeg','png','gif','webp'];
            $file_ext     = strtolower(pathinfo($_FILES['cover_image']['name'], PATHINFO_EXTENSION));
            $finfo        = finfo_open(FILEINFO_MIME_TYPE);
            $mime         = finfo_file($finfo, $_FILES['cover_image']['tmp_name']);
            finfo_close($finfo);
            $allowed_mime = ['image/jpeg','image/png','image/gif','image/webp'];

            if (!in_array($file_ext, $allowed_ext) || !in_array($mime, $allowed_mime)) {
                $error_msg = 'Geçersiz dosya türü.';
            } else {
                $base_name   = time() . '_' . bin2hex(random_bytes(8));
                $upload_dir  = __DIR__ . '/../images/';
                $imageHelper = new ImageHelper();
                $processed   = $imageHelper->processBlogCover($_FILES['cover_image']['tmp_name'], $upload_dir, $base_name);
                if ($processed) {
                    // Eski görseli sil
                    if (!empty($spec['cover_image'])) {
                        $oldMain  = __DIR__ . '/../' . $spec['cover_image'];
                        $oldThumb = __DIR__ . '/../' . str_replace('images/', 'images/thumbnail/', $spec['cover_image']);
                        if (file_exists($oldMain))  @unlink($oldMain);
                        if (file_exists($oldThumb)) @unlink($oldThumb);
                    }
                    $cover_image = $processed['main'];
                } else {
                    $error_msg = 'Görsel işlenirken hata oluştu.';
                }
            }
        }

        if (empty($error_msg)) {
            try {
                $db->query(
                    "UPDATE specialties SET name=:name, slug=:slug, description=:desc, cover_image=:cover, sort_order=:sort, status=:status WHERE id=:id",
                    [
                        ':name'   => $name,
                        ':slug'   => $slug,
                        ':desc'   => $description,
                        ':cover'  => $cover_image,
                        ':sort'   => $sort_order,
                        ':status' => $status,
                        ':id'     => $spec_id,
                    ]
                );
                header('Location: uzmanliklar.php');
                exit;
            } catch (Exception $e) {
                $error_msg = 'Güncelleme sırasında hata: ' . $e->getMessage();
            }
        }

        // Formu güncel değerlerle tekrar doldur
        $spec = array_merge($spec, [
            'name'        => $name,
            'slug'        => $slug,
            'description' => $description,
            'sort_order'  => $sort_order,
            'status'      => $status,
        ]);
    }
}

$admin_back_url  = 'uzmanliklar.php';
$admin_back_text = 'Uzmanlıklar';
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Uzmanlık Düzenle - Admin Paneli</title>
    <link rel="stylesheet" href="../css/tailwind.css">
</head>
<body class="bg-gray-100 min-h-screen">

<?php require_once __DIR__ . '/admin_nav.php'; ?>

<div class="container mx-auto px-4 py-8 max-w-2xl">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Uzmanlık Düzenle</h1>

    <?php if (!empty($error_msg)): ?>
    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded">
        <?= htmlspecialchars($error_msg) ?>
    </div>
    <?php endif; ?>

    <div class="bg-white rounded-xl shadow-md p-6">
        <form method="POST" enctype="multipart/form-data" class="space-y-5">
            <input type="hidden" name="id" value="<?= (int)($spec['id'] ?? 0) ?>">

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1" for="name">Ad *</label>
                <input type="text" id="name" name="name" required
                       value="<?= htmlspecialchars($spec['name'] ?? '') ?>"
                       class="w-full border rounded-lg px-4 py-2.5 text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1" for="slug">Slug (URL)</label>
                <input type="text" id="slug" name="slug"
                       value="<?= htmlspecialchars($spec['slug'] ?? '') ?>"
                       class="w-full border rounded-lg px-4 py-2.5 text-gray-700 font-mono text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1" for="description">Açıklama</label>
                <textarea id="description" name="description" rows="4"
                          class="w-full border rounded-lg px-4 py-2.5 text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500 transition resize-y"><?= htmlspecialchars($spec['description'] ?? '') ?></textarea>
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1" for="cover_image">Kapak Görseli</label>
                <?php if (!empty($spec['cover_image'])): ?>
                <div class="mb-3">
                    <img src="../<?= htmlspecialchars($spec['cover_image']) ?>"
                         alt="Mevcut Görsel"
                         class="h-28 w-48 object-cover rounded-lg shadow">
                    <p class="text-xs text-gray-400 mt-1">Mevcut görsel. Değiştirmek için yeni dosya seçin.</p>
                </div>
                <?php endif; ?>
                <input type="file" id="cover_image" name="cover_image" accept="image/*"
                       class="w-full border rounded-lg px-4 py-2.5 text-gray-700 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1" for="sort_order">Sıralama</label>
                    <input type="number" id="sort_order" name="sort_order" min="0"
                           value="<?= (int)($spec['sort_order'] ?? 0) ?>"
                           class="w-full border rounded-lg px-4 py-2.5 text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1" for="status">Durum</label>
                    <select id="status" name="status"
                            class="w-full border rounded-lg px-4 py-2.5 text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                        <option value="draft" <?= (($spec['status'] ?? '') === 'draft') ? 'selected' : '' ?>>Taslak</option>
                        <option value="published" <?= (($spec['status'] ?? '') === 'published') ? 'selected' : '' ?>>Yayında</option>
                    </select>
                </div>
            </div>

            <div class="flex justify-end pt-2">
                <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 px-8 rounded-lg transition shadow">
                    Güncelle
                </button>
            </div>
        </form>
    </div>
</div>
</body>
</html>

