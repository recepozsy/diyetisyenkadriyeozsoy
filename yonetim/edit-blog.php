<?php
require_once __DIR__ . '/../includes/helpers/auth_helper.php';
require_login();

require_once __DIR__ . '/../includes/Database.php';
require_once __DIR__ . '/image_helper.php';

$success_msg = '';
$error_msg = '';
$categories = [];
$blog = [];

try {
    $db = new Database();

    // Fetch categories for the dropdown
    $sql = "SELECT id, category_name FROM categories ORDER BY category_name ASC";
    $categories = $db->fetchAll($sql);

    $blog_id = isset($_GET['id']) ? (int)$_GET['id'] : (isset($_POST['id']) ? (int)$_POST['id'] : 0);

    if ($blog_id === 0) {
        header("Location: index.php");
        exit;
    }

    $sql = "SELECT * FROM blogs WHERE id = :id";
    $blog = $db->fetch($sql, [':id' => $blog_id]);

    if (!$blog) {
        header("Location: index.php");
        exit;
    }

} catch (Exception $e) {
    $error_msg = "Veritabanı hatası oluştu: " . $e->getMessage();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $slug = trim($_POST['slug'] ?? '');
    $category_id = (int)($_POST['category_id'] ?? 0);
    $status = $_POST['status'] ?? 'draft';
    $content = $_POST['content'] ?? '';
    $meta_description = trim($_POST['meta_description'] ?? '');
    $created_at = $_POST['created_at'] ?? '';

    // Convert datetime-local format (Y-m-d\TH:i) to MySQL format (Y-m-d H:i:s)
    if (!empty($created_at)) {
        $created_at = date('Y-m-d H:i:s', strtotime($created_at));
    } else {
        $created_at = date('Y-m-d H:i:s');
    }

    // Generate slug if empty
    if (empty($slug) && !empty($title)) {
        // A simple slug generator (in a real app, you might want a more robust one)
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title), '-'));
    }

    if (empty($title)) {
        $error_msg = 'Başlık alanı zorunludur.';
    } else {
        $main_image = '';
        // Handle file upload
        if (isset($_FILES['main_image']) && $_FILES['main_image']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = __DIR__ . '/../images/';

            // Validate file extension and MIME type
            $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            $file_extension = strtolower(pathinfo($_FILES['main_image']['name'], PATHINFO_EXTENSION));

            // Use finfo to check real MIME type
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime_type = finfo_file($finfo, $_FILES['main_image']['tmp_name']);
            finfo_close($finfo);

            $allowed_mime_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];

            if (!in_array($file_extension, $allowed_extensions) || !in_array($mime_type, $allowed_mime_types)) {
                $error_msg = 'Geçersiz dosya türü. Sadece JPG, PNG, GIF ve WEBP resim dosyaları kabul edilir.';
            } else {
                // Generate a unique file name
                $base_name = time() . '_' . bin2hex(random_bytes(8));

                $imageHelper = new ImageHelper();
                $processedImages = $imageHelper->processBlogCover($_FILES['main_image']['tmp_name'], $upload_dir, $base_name, 1920, 1080);

                if ($processedImages) {
                    $main_image = $processedImages['main'];

                    // Optional: remove old images if they exist
                    if (!empty($blog['main_image'])) {
                        $oldMain = __DIR__ . '/../' . $blog['main_image'];
                        $oldThumb = __DIR__ . '/../' . str_replace('images/', '/images/thumbnail/', $blog['main_image']);
                        if (file_exists($oldMain)) @unlink($oldMain);
                        if (file_exists($oldThumb)) @unlink($oldThumb);
                    }
                } else {
                    $error_msg = 'Dosya yüklenirken veya işlenirken bir hata oluştu.';
                }
            }
        } else {
            // Keep existing image if no new image uploaded
            $main_image = $blog['main_image'];
        }

        if (empty($error_msg)) {
            try {
                if (isset($db)) {
                    $update_sql = "UPDATE blogs SET
                                    category_id = :category_id,
                                    title = :title,
                                    slug = :slug,
                                    content = :content,
                                    meta_description = :meta_description,
                                    main_image = :main_image,
                                    status = :status,
                                    created_at = :created_at,
                                    updated_at = NOW()
                                   WHERE id = :id";
                    $db->query($update_sql, [
                        ':category_id' => $category_id,
                        ':title' => $title,
                        ':slug' => $slug,
                        ':content' => $content,
                        ':meta_description' => $meta_description ?: null,
                        ':main_image' => $main_image,
                        ':status' => $status,
                        ':created_at' => $created_at,
                        ':id' => $blog_id
                    ]);

                    header("Location: index.php");
                    exit;
                } else {
                    $error_msg = "Veritabanı bağlantısı yok.";
                }
            } catch (Exception $e) {
                $error_msg = 'Blog güncellenirken bir hata oluştu: ' . $e->getMessage();
            }
        }

        // Populate the form with user's inputted values so they don't lose changes on error
        $blog['title'] = $title;
        $blog['slug'] = $slug;
        $blog['category_id'] = $category_id;
        $blog['status'] = $status;
        $blog['content'] = $content;
        $blog['meta_description'] = $meta_description;
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yönetim Paneli - Blog Düzenle</title>
    <link rel="stylesheet" href="../css/tailwind.css">
    <style>
        .ck-editor__editable_inline {
            min-height: 400px;
        }
    </style>
</head>
<body class="bg-gray-100 min-h-screen">

<!-- Navbar -->
<nav class="bg-white shadow-md px-6 py-4 flex justify-between items-center">
    <div class="text-xl font-bold text-gray-800">Admin Paneli</div>
    <div>
        <a href="index.php" class="text-gray-600 hover:text-gray-900 mr-4 font-semibold transition">Geri Dön</a>
        <?php if (is_admin()): ?>
            <a href="users.php" class="text-gray-600 hover:text-gray-900 mr-4 font-semibold transition">Kullanıcılar</a>
        <?php endif; ?>
        <a href="logout.php" class="bg-red-500 hover:bg-red-600 text-white font-semibold py-2 px-4 rounded transition">
            Çıkış Yap
        </a>
    </div>
</nav>

<!-- Content -->
<div class="container mx-auto px-4 py-8 max-w-4xl">
    <div class="mb-6 flex items-center justify-between gap-4 flex-wrap">
        <h1 class="text-2xl font-bold text-gray-800">Blog Düzenle</h1>
        <?php if (!empty($blog['slug'])): ?>
            <a href="<?php echo '/' . htmlspecialchars($blog['slug']); ?>" target="_blank" rel="noopener"
               class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-2 px-4 rounded transition shadow">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M14 3h7v7m0-7L10 14m-7 7h7v-7" />
                </svg>
                Yazıya Git
            </a>
        <?php endif; ?>
    </div>

    <?php if (!empty($error_msg)): ?>
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6" role="alert">
            <p><?php echo htmlspecialchars($error_msg); ?></p>
        </div>
    <?php endif; ?>

    <div class="bg-white rounded-lg shadow-md p-6">
        <form action="edit-blog.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?php echo htmlspecialchars($blog['id'] ?? ''); ?>">

            <div class="mb-4">
                <label for="title" class="block text-gray-700 font-bold mb-2">Başlık *</label>
                <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($blog['title'] ?? ''); ?>" required class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
            </div>

            <div class="mb-4">
                <label for="slug" class="block text-gray-700 font-bold mb-2">Slug (URL)</label>
                <input type="text" id="slug" name="slug" value="<?php echo htmlspecialchars($blog['slug'] ?? ''); ?>" placeholder="Boş bırakılırsa başlıktan otomatik oluşturulur" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
            </div>

            <div class="mb-4">
                <label for="category_id" class="block text-gray-700 font-bold mb-2">Kategori</label>
                <div class="flex items-center gap-2">
                    <select id="category_id" name="category_id" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                        <option value="0">Kategori Seçin...</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?php echo htmlspecialchars($category['id']); ?>" <?php echo (isset($blog['category_id']) && $blog['category_id'] == $category['id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($category['category_name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <button type="button" onclick="openCategoryModal()" class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-semibold py-2 px-4 border border-gray-400 rounded shadow whitespace-nowrap transition">
                        Kategorileri Yönet
                    </button>
                </div>
            </div>

            <div class="mb-4">
                <label for="status" class="block text-gray-700 font-bold mb-2">Durum</label>
                <select id="status" name="status" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                    <option value="draft" <?php echo (isset($blog['status']) && $blog['status'] == 'draft') ? 'selected' : ''; ?>>Taslak</option>
                    <option value="published" <?php echo (isset($blog['status']) && $blog['status'] == 'published') ? 'selected' : ''; ?>>Yayında</option>
                </select>
            </div>

            <div class="mb-4">
                <label for="created_at" class="block text-gray-700 font-bold mb-2">Tarih ve Saat</label>
                <input type="datetime-local" id="created_at" name="created_at" value="<?php echo isset($blog['created_at']) ? date('Y-m-d\TH:i', strtotime($blog['created_at'])) : date('Y-m-d\TH:i'); ?>" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
            </div>

            <div class="mb-4">
                <label for="main_image" class="block text-gray-700 font-bold mb-2">Kapak Resmi</label>
                <?php if (!empty($blog['main_image'])): ?>
                    <div class="mb-2">
                        <img src="../<?php echo htmlspecialchars($blog['main_image']); ?>" alt="Mevcut Kapak Resmi" class="h-32 object-cover rounded shadow">
                        <p class="text-sm text-gray-500 mt-1">Mevcut Resim. Değiştirmek istemiyorsanız yeni resim seçmeyin.</p>
                    </div>
                <?php endif; ?>
                <input type="file" id="main_image" name="main_image" accept="image/*" aria-describedby="main_image_hint" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                <p id="main_image_hint" class="text-sm text-gray-500 mt-1">Önerilen çözünürlük: <strong>1920×1080 px</strong> (16:9 yatay). Farklı oranlı resimler ortadan kırpılarak 16:9'a getirilir; önemli içeriği resmin ortasına yerleştirin. JPG, PNG, GIF veya WEBP.</p>
            </div>

            <div class="mb-4">
                <label for="meta_description" class="block text-gray-700 font-bold mb-2">Meta Description <span class="font-normal text-gray-500">(SEO — opsiyonel, max 160 karakter)</span></label>
                <textarea id="meta_description" name="meta_description" maxlength="160" rows="3" placeholder="Boş bırakılırsa içerikten otomatik oluşturulur" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline resize-none"><?php echo htmlspecialchars($blog['meta_description'] ?? ''); ?></textarea>
                <p class="text-xs text-gray-400 mt-1"><span id="meta_desc_count"><?php echo mb_strlen($blog['meta_description'] ?? ''); ?></span>/160</p>
            </div>

            <div class="mb-6">
                <label for="content" class="block text-gray-700 font-bold mb-2">İçerik</label>
                <textarea id="content" name="content" class="w-full"><?php echo htmlspecialchars($blog['content'] ?? ''); ?></textarea>
            </div>

            <div class="flex items-center justify-end">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded focus:outline-none focus:shadow-outline transition">
                    Kaydet
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    (function () {
        const ta = document.getElementById('meta_description');
        const counter = document.getElementById('meta_desc_count');
        if (ta && counter) {
            ta.addEventListener('input', function () {
                counter.textContent = ta.value.length;
            });
        }
    })();
</script>

<?php require_once __DIR__ . '/_ckeditor.php'; ?>
<?php require_once __DIR__ . '/category-modal.php'; ?>
</body>
</html>
