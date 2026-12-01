<?php
require_once __DIR__ . '/../includes/helpers/auth_helper.php';
require_login();
require_once __DIR__ . '/../includes/Database.php';
require_once __DIR__ . '/image_helper.php';

$success_msg = '';
$error_msg   = '';
$post        = [];

function sp_make_slug_edit(string $text): string {
    $search  = ['ş','ü','ğ','ç','ö','ı','Ş','Ü','Ğ','Ç','Ö','İ','I','\'','"'];
    $replace = ['s','u','g','c','o','i','s','u','g','c','o','i','i','',''];
    $text = str_replace($search, $replace, $text);
    return strtolower(trim(preg_replace('/[^A-Za-z0-9]+/', '-', $text), '-'));
}

try {
    $db      = new Database();
    $post_id = isset($_GET['id']) ? (int)$_GET['id'] : (isset($_POST['id']) ? (int)$_POST['id'] : 0);

    if ($post_id === 0) {
        header('Location: uzmanliklar.php');
        exit;
    }

    $post = $db->fetch(
        "SELECT sp.*, s.name as specialty_name FROM specialty_posts sp
         JOIN specialties s ON s.id = sp.specialty_id
         WHERE sp.id = :id",
        [':id' => $post_id]
    );

    if (!$post) {
        header('Location: uzmanliklar.php');
        exit;
    }
} catch (Exception $e) {
    $error_msg = 'Veritabanı hatası: ' . $e->getMessage();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($error_msg)) {
    $title      = trim($_POST['title'] ?? '');
    $slug       = trim($_POST['slug'] ?? '');
    $content    = $_POST['content'] ?? '';
    $status     = in_array($_POST['status'] ?? '', ['draft','published']) ? $_POST['status'] : 'draft';
    $created_at = $_POST['created_at'] ?? '';

    if (!empty($created_at)) {
        $created_at = date('Y-m-d H:i:s', strtotime($created_at));
    } else {
        $created_at = $post['created_at'];
    }

    if (empty($slug) && !empty($title)) {
        $slug = sp_make_slug_edit($title);
    }

    if (empty($title)) {
        $error_msg = 'Başlık alanı zorunludur.';
    } else {
        $main_image = $post['main_image'];

        if (isset($_FILES['main_image']) && $_FILES['main_image']['error'] === UPLOAD_ERR_OK) {
            $allowed_ext  = ['jpg','jpeg','png','gif','webp'];
            $file_ext     = strtolower(pathinfo($_FILES['main_image']['name'], PATHINFO_EXTENSION));
            $finfo        = finfo_open(FILEINFO_MIME_TYPE);
            $mime         = finfo_file($finfo, $_FILES['main_image']['tmp_name']);
            finfo_close($finfo);
            $allowed_mime = ['image/jpeg','image/png','image/gif','image/webp'];

            if (!in_array($file_ext, $allowed_ext) || !in_array($mime, $allowed_mime)) {
                $error_msg = 'Geçersiz dosya türü.';
            } else {
                $base_name   = time() . '_' . bin2hex(random_bytes(8));
                $upload_dir  = __DIR__ . '/../images/';
                $imageHelper = new ImageHelper();
                $processed   = $imageHelper->processBlogCover($_FILES['main_image']['tmp_name'], $upload_dir, $base_name);
                if ($processed) {
                    if (!empty($post['main_image'])) {
                        $oldMain  = __DIR__ . '/../' . $post['main_image'];
                        $oldThumb = __DIR__ . '/../' . str_replace('images/', 'images/thumbnail/', $post['main_image']);
                        if (file_exists($oldMain))  @unlink($oldMain);
                        if (file_exists($oldThumb)) @unlink($oldThumb);
                    }
                    $main_image = $processed['main'];
                } else {
                    $error_msg = 'Görsel işlenirken hata oluştu.';
                }
            }
        }

        if (empty($error_msg)) {
            try {
                $db->query(
                    "UPDATE specialty_posts SET
                        title=:title, slug=:slug, content=:content,
                        main_image=:img, status=:status, created_at=:cat, updated_at=NOW()
                     WHERE id=:id",
                    [
                        ':title'   => $title,
                        ':slug'    => $slug,
                        ':content' => $content,
                        ':img'     => $main_image,
                        ':status'  => $status,
                        ':cat'     => $created_at,
                        ':id'      => $post_id,
                    ]
                );
                header("Location: uzmanlik-yazilari.php?id={$post['specialty_id']}");
                exit;
            } catch (Exception $e) {
                $error_msg = 'Güncelleme sırasında hata: ' . $e->getMessage();
            }
        }

        $post = array_merge($post, [
            'title'      => $title,
            'slug'       => $slug,
            'content'    => $content,
            'status'     => $status,
            'created_at' => $created_at,
        ]);
    }
}

$admin_back_url  = "uzmanlik-yazilari.php?id={$post['specialty_id']}";
$admin_back_text = htmlspecialchars($post['specialty_name'] ?? 'Yazılar');
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yazı Düzenle - Admin Paneli</title>
    <link rel="stylesheet" href="../css/tailwind.css">
    <style>.ck-editor__editable_inline { min-height: 400px; }</style>
</head>
<body class="bg-gray-100 min-h-screen">

<?php require_once __DIR__ . '/admin_nav.php'; ?>

<div class="container mx-auto px-4 py-8 max-w-4xl">
    <div class="mb-2">
        <p class="text-sm text-gray-500">Uzmanlık: <span class="font-semibold text-gray-700"><?= htmlspecialchars($post['specialty_name'] ?? '') ?></span></p>
    </div>
    <div class="mb-6 flex items-center justify-between gap-4 flex-wrap">
        <h1 class="text-2xl font-bold text-gray-800">Yazıyı Düzenle</h1>
        <?php if (!empty($post['slug'])): ?>
            <a href="<?= '/uzmanlik-yazi/' . htmlspecialchars($post['slug']) ?>" target="_blank" rel="noopener"
               class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-2 px-4 rounded-lg transition shadow">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M14 3h7v7m0-7L10 14m-7 7h7v-7" />
                </svg>
                Yazıya Git
            </a>
        <?php endif; ?>
    </div>

    <?php if (!empty($error_msg)): ?>
    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded">
        <?= htmlspecialchars($error_msg) ?>
    </div>
    <?php endif; ?>

    <div class="bg-white rounded-xl shadow-md p-6">
        <form method="POST" enctype="multipart/form-data" class="space-y-5">
            <input type="hidden" name="id" value="<?= (int)($post['id'] ?? 0) ?>">

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1" for="title">Başlık *</label>
                <input type="text" id="title" name="title" required
                       value="<?= htmlspecialchars($post['title'] ?? '') ?>"
                       class="w-full border rounded-lg px-4 py-2.5 text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1" for="slug">Slug (URL)</label>
                <input type="text" id="slug" name="slug"
                       value="<?= htmlspecialchars($post['slug'] ?? '') ?>"
                       class="w-full border rounded-lg px-4 py-2.5 text-gray-700 font-mono text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1" for="status">Durum</label>
                    <select id="status" name="status"
                            class="w-full border rounded-lg px-4 py-2.5 text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                        <option value="draft" <?= (($post['status'] ?? '') === 'draft') ? 'selected' : '' ?>>Taslak</option>
                        <option value="published" <?= (($post['status'] ?? '') === 'published') ? 'selected' : '' ?>>Yayında</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1" for="created_at">Tarih ve Saat</label>
                    <input type="datetime-local" id="created_at" name="created_at"
                           value="<?= isset($post['created_at']) ? date('Y-m-d\TH:i', strtotime($post['created_at'])) : date('Y-m-d\TH:i') ?>"
                           class="w-full border rounded-lg px-4 py-2.5 text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                </div>
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1" for="main_image">Kapak Resmi</label>
                <?php if (!empty($post['main_image'])): ?>
                <div class="mb-3">
                    <img src="../<?= htmlspecialchars($post['main_image']) ?>"
                         alt="Mevcut Kapak"
                         class="h-28 w-48 object-cover rounded-lg shadow">
                    <p class="text-xs text-gray-400 mt-1">Mevcut görsel. Değiştirmek için yeni dosya seçin.</p>
                </div>
                <?php endif; ?>
                <input type="file" id="main_image" name="main_image" accept="image/*"
                       class="w-full border rounded-lg px-4 py-2.5 text-gray-700 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1" for="content">İçerik</label>
                <textarea id="content" name="content" class="w-full"><?= htmlspecialchars($post['content'] ?? '') ?></textarea>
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

<?php require_once __DIR__ . '/_ckeditor.php'; ?>
</body>
</html>

