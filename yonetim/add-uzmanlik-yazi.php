<?php
require_once __DIR__ . '/../includes/helpers/auth_helper.php';
require_login();
require_once __DIR__ . '/../includes/Database.php';
require_once __DIR__ . '/image_helper.php';

$success_msg  = '';
$error_msg    = '';
$specialty_id = isset($_GET['specialty_id']) ? (int)$_GET['specialty_id'] : (isset($_POST['specialty_id']) ? (int)$_POST['specialty_id'] : 0);

if ($specialty_id === 0) {
    header('Location: uzmanliklar.php');
    exit;
}

function sp_make_slug(string $text): string {
    $search  = ['ş','ü','ğ','ç','ö','ı','Ş','Ü','Ğ','Ç','Ö','İ','I','\'','"'];
    $replace = ['s','u','g','c','o','i','s','u','g','c','o','i','i','',''];
    $text = str_replace($search, $replace, $text);
    return strtolower(trim(preg_replace('/[^A-Za-z0-9]+/', '-', $text), '-'));
}

try {
    $db       = new Database();
    $specialty = $db->fetch("SELECT * FROM specialties WHERE id = :id", [':id' => $specialty_id]);
    if (!$specialty) {
        header('Location: uzmanliklar.php');
        exit;
    }
} catch (Exception $e) {
    die('Veritabanı hatası');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title      = trim($_POST['title'] ?? '');
    $slug       = trim($_POST['slug'] ?? '');
    $content    = $_POST['content'] ?? '';
    $status     = in_array($_POST['status'] ?? '', ['draft','published']) ? $_POST['status'] : 'draft';
    $created_at = $_POST['created_at'] ?? '';

    if (!empty($created_at)) {
        $created_at = date('Y-m-d H:i:s', strtotime($created_at));
    } else {
        $created_at = date('Y-m-d H:i:s');
    }

    if (empty($slug) && !empty($title)) {
        $slug = sp_make_slug($title);
    }

    if (empty($title)) {
        $error_msg = 'Başlık alanı zorunludur.';
    } else {
        $main_image = '';

        if (isset($_FILES['main_image']) && $_FILES['main_image']['error'] === UPLOAD_ERR_OK) {
            $allowed_ext  = ['jpg','jpeg','png','gif','webp'];
            $file_ext     = strtolower(pathinfo($_FILES['main_image']['name'], PATHINFO_EXTENSION));
            $finfo        = finfo_open(FILEINFO_MIME_TYPE);
            $mime         = finfo_file($finfo, $_FILES['main_image']['tmp_name']);
            finfo_close($finfo);
            $allowed_mime = ['image/jpeg','image/png','image/gif','image/webp'];

            if (!in_array($file_ext, $allowed_ext) || !in_array($mime, $allowed_mime)) {
                $error_msg = 'Geçersiz dosya türü. Sadece JPG, PNG, GIF ve WEBP kabul edilir.';
            } else {
                $base_name   = time() . '_' . bin2hex(random_bytes(8));
                $upload_dir  = __DIR__ . '/../images/';
                $imageHelper = new ImageHelper();
                $processed   = $imageHelper->processBlogCover($_FILES['main_image']['tmp_name'], $upload_dir, $base_name);
                if ($processed) {
                    $main_image = $processed['main'];
                } else {
                    $error_msg = 'Görsel işlenirken hata oluştu.';
                }
            }
        }

        if (empty($error_msg)) {
            try {
                $db->query(
                    "INSERT INTO specialty_posts (specialty_id, title, slug, content, main_image, status, created_at, updated_at)
                     VALUES (:sid, :title, :slug, :content, :img, :status, :cat, :uat)",
                    [
                        ':sid'     => $specialty_id,
                        ':title'   => $title,
                        ':slug'    => $slug,
                        ':content' => $content,
                        ':img'     => $main_image,
                        ':status'  => $status,
                        ':cat'     => $created_at,
                        ':uat'     => $created_at,
                    ]
                );
                header("Location: uzmanlik-yazilari.php?id={$specialty_id}");
                exit;
            } catch (Exception $e) {
                $error_msg = 'Kayıt sırasında hata: ' . $e->getMessage();
            }
        }
    }
}

$admin_back_url  = "uzmanlik-yazilari.php?id={$specialty_id}";
$admin_back_text = htmlspecialchars($specialty['name'] ?? 'Yazılar');
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yeni Yazı Ekle - <?= htmlspecialchars($specialty['name'] ?? '') ?></title>
    <link rel="stylesheet" href="../css/tailwind.css">
    <style>.ck-editor__editable_inline { min-height: 400px; }</style>
</head>
<body class="bg-gray-100 min-h-screen">

<?php require_once __DIR__ . '/admin_nav.php'; ?>

<div class="container mx-auto px-4 py-8 max-w-4xl">
    <div class="mb-2">
        <p class="text-sm text-gray-500">Uzmanlık: <span class="font-semibold text-gray-700"><?= htmlspecialchars($specialty['name'] ?? '') ?></span></p>
    </div>
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Yeni Yazı Ekle</h1>

    <?php if (!empty($error_msg)): ?>
    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded">
        <?= htmlspecialchars($error_msg) ?>
    </div>
    <?php endif; ?>

    <div class="bg-white rounded-xl shadow-md p-6">
        <form method="POST" enctype="multipart/form-data" class="space-y-5">
            <input type="hidden" name="specialty_id" value="<?= $specialty_id ?>">

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1" for="title">Başlık *</label>
                <input type="text" id="title" name="title" required
                       value="<?= htmlspecialchars($_POST['title'] ?? '') ?>"
                       class="w-full border rounded-lg px-4 py-2.5 text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1" for="slug">Slug (URL)</label>
                <input type="text" id="slug" name="slug"
                       value="<?= htmlspecialchars($_POST['slug'] ?? '') ?>"
                       placeholder="Boş bırakılırsa başlıktan otomatik oluşturulur"
                       class="w-full border rounded-lg px-4 py-2.5 text-gray-700 font-mono text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1" for="status">Durum</label>
                    <select id="status" name="status"
                            class="w-full border rounded-lg px-4 py-2.5 text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                        <option value="draft" <?= (($_POST['status'] ?? '') === 'draft' || !isset($_POST['status'])) ? 'selected' : '' ?>>Taslak</option>
                        <option value="published" <?= (($_POST['status'] ?? '') === 'published') ? 'selected' : '' ?>>Yayında</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1" for="created_at">Tarih ve Saat</label>
                    <input type="datetime-local" id="created_at" name="created_at"
                           value="<?= date('Y-m-d\TH:i') ?>"
                           class="w-full border rounded-lg px-4 py-2.5 text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                </div>
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1" for="main_image">Kapak Resmi</label>
                <input type="file" id="main_image" name="main_image" accept="image/*"
                       class="w-full border rounded-lg px-4 py-2.5 text-gray-700 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1" for="content">İçerik</label>
                <textarea id="content" name="content" class="w-full"></textarea>
            </div>

            <div class="flex justify-end pt-2">
                <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 px-8 rounded-lg transition shadow">
                    Kaydet
                </button>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/_ckeditor.php'; ?>
</body>
</html>

