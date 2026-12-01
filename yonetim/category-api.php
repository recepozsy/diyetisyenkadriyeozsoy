<?php
require_once __DIR__ . '/../includes/helpers/auth_helper.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Content-Type: application/json; charset=utf-8');
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Yetkisiz erişim.']);
    exit;
}

require_once __DIR__ . '/../includes/Database.php';

header('Content-Type: application/json; charset=utf-8');

function categoryMetaColumnsAvailable($db): bool
{
    try {
        $result = $db->fetch("SHOW COLUMNS FROM categories LIKE 'meta_title'");
        if ($result) {
            return true;
        }
        return (bool)$db->fetch("SHOW COLUMNS FROM categories LIKE 'meta_description'");
    } catch (Exception $e) {
        return false;
    }
}

try {
    $db = new Database();
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Veritabanı bağlantı hatası.']);
    exit;
}

$categoryMetaFieldsAvailable = categoryMetaColumnsAvailable($db);
$action = $_GET['action'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if ($action === 'list') {
        try {
            $selectFields = "id, category_name, category_index";
            if ($categoryMetaFieldsAvailable) {
                $selectFields .= ", meta_title, meta_description";
            }
            $sql = "SELECT {$selectFields} FROM categories ORDER BY category_index ASC, category_name ASC";
            $categories = $db->fetchAll($sql);
            echo json_encode(['success' => true, 'data' => $categories]);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Kategoriler yüklenirken bir hata oluştu.']);
        }
        exit;
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Read JSON input
    $input = json_decode(file_get_contents('php://input'), true);
    if (!$input) {
        $input = $_POST;
    }

    $action = $input['action'] ?? '';

    if ($action === 'add') {
        $category_name = trim($input['category_name'] ?? '');
        $category_index = isset($input['category_index']) ? (int)$input['category_index'] : 0;
        $meta_title = trim((string)($input['meta_title'] ?? ''));
        $meta_description = trim((string)($input['meta_description'] ?? ''));

        if (empty($category_name)) {
            echo json_encode(['success' => false, 'message' => 'Kategori adı boş olamaz.']);
            exit;
        }

        if (!$categoryMetaFieldsAvailable) {
            echo json_encode(['success' => false, 'message' => 'Kategori meta alanları için veritabanı güncellemesi gerekiyor. database_migration.sql dosyasını çalıştırın.']);
            exit;
        }

        if ($meta_title === '') {
            $meta_title = $category_name;
        }

        if ($meta_description === '') {
            $meta_description = $category_name . ' ile ilgili güncel yazılar, bilgiler ve uzman görüşleri.';
        }

        $category_slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $category_name), '-'));

        try {
            $sql = "INSERT INTO categories (category_name, category_slug, category_index, meta_title, meta_description) VALUES (:name, :slug, :idx, :meta_title, :meta_description)";
            $db->query($sql, [':name' => $category_name, ':slug' => $category_slug, ':idx' => $category_index, ':meta_title' => $meta_title, ':meta_description' => $meta_description]);

            $newId = $db->getConnection()->lastInsertId();

            echo json_encode([
                'success' => true,
                'message' => 'Kategori başarıyla eklendi.',
                'data' => [
                    'id' => $newId,
                    'category_name' => $category_name,
                    'category_index' => $category_index,
                    'meta_title' => $meta_title,
                    'meta_description' => $meta_description
                ]
            ]);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Kategori eklenirken hata oluştu.']);
        }
        exit;
    }

    if ($action === 'update') {
        $id = (int)($input['id'] ?? 0);
        $category_name = trim($input['category_name'] ?? '');
        $category_index = isset($input['category_index']) ? (int)$input['category_index'] : null;
        $meta_title = trim((string)($input['meta_title'] ?? ''));
        $meta_description = trim((string)($input['meta_description'] ?? ''));

        if ($id <= 0 || empty($category_name)) {
            echo json_encode(['success' => false, 'message' => 'Geçersiz veri.']);
            exit;
        }

        if (!$categoryMetaFieldsAvailable) {
            echo json_encode(['success' => false, 'message' => 'Kategori meta alanları için veritabanı güncellemesi gerekiyor. database_migration.sql dosyasını çalıştırın.']);
            exit;
        }

        if ($meta_title === '') {
            $meta_title = $category_name;
        }

        if ($meta_description === '') {
            $meta_description = $category_name . ' ile ilgili güncel yazılar, bilgiler ve uzman görüşleri.';
        }

        $category_slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $category_name), '-'));

        try {
            if ($category_index !== null) {
                $sql = "UPDATE categories SET category_name = :name, category_slug = :slug, category_index = :idx, meta_title = :meta_title, meta_description = :meta_description WHERE id = :id";
                $db->query($sql, [':name' => $category_name, ':slug' => $category_slug, ':idx' => $category_index, ':meta_title' => $meta_title, ':meta_description' => $meta_description, ':id' => $id]);
            } else {
                $sql = "UPDATE categories SET category_name = :name, category_slug = :slug, meta_title = :meta_title, meta_description = :meta_description WHERE id = :id";
                $db->query($sql, [':name' => $category_name, ':slug' => $category_slug, ':meta_title' => $meta_title, ':meta_description' => $meta_description, ':id' => $id]);
            }
            echo json_encode(['success' => true, 'message' => 'Kategori güncellendi.']);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Kategori güncellenirken hata oluştu.']);
        }
        exit;
    }

    if ($action === 'delete') {
        $id = (int)($input['id'] ?? 0);

        if ($id <= 0) {
            echo json_encode(['success' => false, 'message' => 'Geçersiz kategori ID.']);
            exit;
        }

        try {
            // Check if there are blogs under this category
            $checkSql = "SELECT COUNT(*) as count FROM blogs WHERE category_id = :id";
            $result = $db->fetch($checkSql, [':id' => $id]);

            if ($result['count'] > 0) {
                echo json_encode([
                    'success' => false,
                    'message' => 'Bu kategoriye ait yazılar olduğu için silinemez. Lütfen önce o yazıları başka bir kategoriye taşıyın.'
                ]);
                exit;
            }

            // Delete the category
            $deleteSql = "DELETE FROM categories WHERE id = :id";
            $db->query($deleteSql, [':id' => $id]);

            echo json_encode(['success' => true, 'message' => 'Kategori başarıyla silindi.']);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Kategori silinirken hata oluştu.']);
        }
        exit;
    }
}

// Invalid request
http_response_code(400);
echo json_encode(['success' => false, 'message' => 'Geçersiz istek.']);
