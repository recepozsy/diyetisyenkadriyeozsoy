<?php
require_once __DIR__ . '/../includes/helpers/auth_helper.php';
require_login();
require_once __DIR__ . '/../includes/Database.php';
require_once __DIR__ . '/image_helper.php';

$success_msg = '';
$error_msg   = '';

function uz_make_slug(string $text): string {
    $search  = ['ş','ü','ğ','ç','ö','ı','Ş','Ü','Ğ','Ç','Ö','İ','I','\'','"'];
    $replace = ['s','u','g','c','o','i','s','u','g','c','o','i','i','',''];
    $text = str_replace($search, $replace, $text);
    return strtolower(trim(preg_replace('/[^A-Za-z0-9]+/', '-', $text), '-'));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name        = trim($_POST['name'] ?? '');
    $slug        = trim($_POST['slug'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $sort_order  = (int)($_POST['sort_order'] ?? 0);
    $status      = in_array($_POST['status'] ?? '', ['draft','published']) ? $_POST['status'] : 'draft';

    if (empty($slug) && !empty($name)) {
        $slug = uz_make_slug($name);
    }

    if (empty($name)) {
        $error_msg = 'Ad alanı zorunludur.';
    } else {
        $cover_image = '';

        if (isset($_FILES['cover_image']) && $_FILES['cover_image']['error'] === UPLOAD_ERR_OK) {
            $allowed_ext  = ['jpg','jpeg','png','gif','webp'];
            $file_ext     = strtolower(pathinfo($_FILES['cover_image']['name'], PATHINFO_EXTENSION));
            $finfo        = finfo_open(FILEINFO_MIME_TYPE);
            $mime         = finfo_file($finfo, $_FILES['cover_image']['tmp_name']);
            finfo_close($finfo);
            $allowed_mime = ['image/jpeg','image/png','image/gif','image/webp'];

            if (!in_array($file_ext, $allowed_ext) || !in_array($mime, $allowed_mime)) {
                $error_msg = 'Geçersiz dosya türü. Sadece JPG, PNG, GIF ve WEBP kabul edilir.';
            } else {
                $base_name   = time() . '_' . bin2hex(random_bytes(8));
                $upload_dir  = __DIR__ . '/../images/';
                $imageHelper = new ImageHelper();
                $processed   = $imageHelper->processBlogCover($_FILES['cover_image']['tmp_name'], $upload_dir, $base_name);
                if ($processed) {
                    $cover_image = $processed['main'];
                } else {
                    $error_msg = 'Görsel işlenirken bir hata oluştu.';
                }
            }
        }

        if (empty($error_msg)) {
            try {
                $db = new Database();
                $db->query(
                    "INSERT INTO specialties (name, slug, description, cover_image, sort_order, status)
                     VALUES (:name, :slug, :desc, :cover, :sort, :status)",
                    [
                        ':name'   => $name,
                        ':slug'   => $slug,
                        ':desc'   => $description,
                        ':cover'  => $cover_image,
                        ':sort'   => $sort_order,
                        ':status' => $status,
                    ]
                );
                header('Location: uzmanliklar.php');
                exit;
            } catch (Exception $e) {
                $error_msg = 'Kayıt sırasında hata: ' . $e->getMessage();
            }
        }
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
    <title>Yeni Uzmanlık Ekle - Admin Paneli</title>
    <link rel="stylesheet" href="../css/tailwind.css">
</head>
<body class="bg-gray-100 min-h-screen">

<?php require_once __DIR__ . '/admin_nav.php'; ?>

<div class="container mx-auto px-4 py-8 max-w-2xl">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Yeni Uzmanlık Ekle</h1>

    <?php if (!empty($error_msg)): ?>
    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded">
        <?= htmlspecialchars($error_msg) ?>
    </div>
    <?php endif; ?>

    <div class="bg-white rounded-xl shadow-md p-6">
        <form method="POST" enctype="multipart/form-data" class="space-y-5">

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1" for="name">Ad *</label>
                <input type="text" id="name" name="name" required
                       value="<?= htmlspecialchars($_POST['name'] ?? '') ?>"
                       placeholder="örn. Diz Tedavileri"
                       class="w-full border rounded-lg px-4 py-2.5 text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition">
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1" for="slug">Slug (URL)</label>
                <input type="text" id="slug" name="slug"
                       value="<?= htmlspecialchars($_POST['slug'] ?? '') ?>"
                       placeholder="Boş bırakılırsa addan otomatik oluşturulur"
                       class="w-full border rounded-lg px-4 py-2.5 text-gray-700 font-mono text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition">
                <p class="text-xs text-gray-400 mt-1">Örn: diz-tedavileri → /uzmanlik/diz-tedavileri</p>
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1" for="description">Açıklama</label>
                <textarea id="description" name="description" rows="4"
                          placeholder="Bu uzmanlık alanı hakkında kısa bir açıklama..."
                          class="w-full border rounded-lg px-4 py-2.5 text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition resize-y"><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1" for="cover_image">Kapak Görseli</label>
                <input type="file" id="cover_image" name="cover_image" accept="image/*"
                       class="w-full border rounded-lg px-4 py-2.5 text-gray-700 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                <p class="text-xs text-gray-400 mt-1">JPG, PNG, GIF veya WEBP. Ana sayfadaki kutucukta görünecek.</p>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1" for="sort_order">Sıralama</label>
                    <input type="number" id="sort_order" name="sort_order" min="0"
                           value="<?= (int)($_POST['sort_order'] ?? 0) ?>"
                           class="w-full border rounded-lg px-4 py-2.5 text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                    <p class="text-xs text-gray-400 mt-1">Küçük sayı önce gösterilir.</p>
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1" for="status">Durum</label>
                    <select id="status" name="status"
                            class="w-full border rounded-lg px-4 py-2.5 text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                        <option value="draft" <?= (($_POST['status'] ?? '') === 'draft') ? 'selected' : '' ?>>Taslak</option>
                        <option value="published" <?= (($_POST['status'] ?? '') === 'published') ? 'selected' : '' ?>>Yayında</option>
                    </select>
                </div>
            </div>

            <div class="flex justify-end pt-2">
                <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 px-8 rounded-lg focus:outline-none transition shadow">
                    Kaydet
                </button>
            </div>
        </form>
    </div>
</div>
</body>
</html>

