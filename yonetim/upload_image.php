<?php
require_once __DIR__ . '/../includes/helpers/auth_helper.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Content-Type: application/json; charset=utf-8');
    header('HTTP/1.1 403 Forbidden');
    echo json_encode(['error' => ['message' => 'Yetkisiz erişim.']]);
    exit;
}

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['error' => ['message' => 'Geçersiz istek.']]);
    exit;
}

if (!isset($_FILES['upload']) || $_FILES['upload']['error'] !== UPLOAD_ERR_OK) {
    $error_msg = 'Dosya yüklenemedi. Hata kodu: ' . ($_FILES['upload']['error'] ?? 'Bilinmiyor');
    echo json_encode(['error' => ['message' => $error_msg]]);
    exit;
}

$upload_dir = __DIR__ . '/../public/images/';
if (!is_dir($upload_dir)) {
    if (!mkdir($upload_dir, 0777, true)) {
        echo json_encode(['error' => ['message' => 'Yükleme klasörü oluşturulamadı.']]);
        exit;
    }
}

// Validate file extension and MIME type
$allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
$file_extension = strtolower(pathinfo($_FILES['upload']['name'], PATHINFO_EXTENSION));

// Use finfo to check real MIME type
$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mime_type = finfo_file($finfo, $_FILES['upload']['tmp_name']);
finfo_close($finfo);

$allowed_mime_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];

if (!in_array($file_extension, $allowed_extensions) || !in_array($mime_type, $allowed_mime_types)) {
    echo json_encode(['error' => ['message' => 'Geçersiz dosya türü. Sadece JPG, PNG, GIF ve WEBP resim dosyaları kabul edilir.']]);
    exit;
}

// Generate a unique file name
try {
    $file_name = time() . '_' . bin2hex(random_bytes(8)) . '.' . $file_extension;
} catch (Exception $e) {
    $file_name = time() . '_' . uniqid() . '.' . $file_extension;
}

require_once __DIR__ . '/image_helper.php';

try {
    $base_name = time() . '_' . bin2hex(random_bytes(8));
} catch (Exception $e) {
    $base_name = time() . '_' . uniqid();
}

$imageHelper = new ImageHelper();
$url = $imageHelper->processInlineImage($_FILES['upload']['tmp_name'], $upload_dir, $base_name);

if ($url) {
    echo json_encode([
        'uploaded' => 1,
        'fileName' => basename($url),
        'url' => $url
    ]);
} else {
    echo json_encode(['error' => ['message' => 'Resim işlenirken veya kaydedilirken bir hata oluştu.']]);
}
