<?php
// yonetim/user-api.php
require_once __DIR__ . '/../includes/helpers/auth_helper.php';

// Only admins can access this API
require_admin(true);

require_once __DIR__ . '/../includes/Database.php';
require_once __DIR__ . '/../includes/helpers/csrf_helper.php';

header('Content-Type: application/json; charset=utf-8');

try {
    $db = new Database();
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Veritabanı bağlantı hatası.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Read JSON input
    $input = json_decode(file_get_contents('php://input'), true);
    if (!$input) {
        $input = $_POST;
    }

    $action = $input['action'] ?? '';

    // Verify CSRF token for all POST requests
    $csrf_token = $input['csrf_token'] ?? '';
    if (!verify_csrf_token($csrf_token)) {
        http_response_code(403);
        echo json_encode(['success' => false, 'message' => 'Geçersiz güvenlik belirteci (CSRF).']);
        exit;
    }

    if ($action === 'add') {
        $username = trim($input['username'] ?? '');
        $password = $input['password'] ?? '';
        $role = $input['role'] ?? 'editor';

        if (empty($username) || empty($password)) {
            echo json_encode(['success' => false, 'message' => 'Kullanıcı adı ve şifre zorunludur.']);
            exit;
        }

        if (!in_array($role, ['admin', 'editor'])) {
            $role = 'editor';
        }

        try {
            // Check if username already exists
            $checkSql = "SELECT COUNT(*) as count FROM users WHERE username = :username";
            $result = $db->fetch($checkSql, [':username' => $username]);
            if ($result['count'] > 0) {
                echo json_encode(['success' => false, 'message' => 'Bu kullanıcı adı zaten kullanılıyor.']);
                exit;
            }

            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $sql = "INSERT INTO users (username, password, role, created_at) VALUES (:username, :password, :role, NOW())";
            $db->query($sql, [
                ':username' => $username,
                ':password' => $hashedPassword,
                ':role' => $role
            ]);

            $newId = $db->getConnection()->lastInsertId();

            echo json_encode([
                'success' => true,
                'message' => 'Kullanıcı başarıyla eklendi.',
                'data' => [
                    'id' => $newId,
                    'username' => $username,
                    'role' => $role
                ]
            ]);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Kullanıcı eklenirken hata oluştu: ' . $e->getMessage()]);
        }
        exit;
    }

    if ($action === 'update') {
        $id = (int)($input['id'] ?? 0);
        $username = trim($input['username'] ?? '');
        $password = $input['password'] ?? '';
        $role = $input['role'] ?? 'editor';

        if ($id <= 0 || empty($username)) {
            echo json_encode(['success' => false, 'message' => 'Geçersiz veri.']);
            exit;
        }

        if (!in_array($role, ['admin', 'editor'])) {
            $role = 'editor';
        }

        try {
            // Check if another user has this username
            $checkSql = "SELECT COUNT(*) as count FROM users WHERE username = :username AND id != :id";
            $result = $db->fetch($checkSql, [':username' => $username, ':id' => $id]);
            if ($result['count'] > 0) {
                echo json_encode(['success' => false, 'message' => 'Bu kullanıcı adı zaten başka bir hesap tarafından kullanılıyor.']);
                exit;
            }

            if (!empty($password)) {
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                $sql = "UPDATE users SET username = :username, password = :password, role = :role WHERE id = :id";
                $db->query($sql, [
                    ':username' => $username,
                    ':password' => $hashedPassword,
                    ':role' => $role,
                    ':id' => $id
                ]);
            } else {
                $sql = "UPDATE users SET username = :username, role = :role WHERE id = :id";
                $db->query($sql, [
                    ':username' => $username,
                    ':role' => $role,
                    ':id' => $id
                ]);
            }

            echo json_encode(['success' => true, 'message' => 'Kullanıcı güncellendi.']);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Kullanıcı güncellenirken hata oluştu: ' . $e->getMessage()]);
        }
        exit;
    }

    if ($action === 'delete') {
        $id = (int)($input['id'] ?? 0);

        if ($id <= 0) {
            echo json_encode(['success' => false, 'message' => 'Geçersiz kullanıcı ID.']);
            exit;
        }

        if ($id === (int)$_SESSION['admin_user_id']) {
            echo json_encode(['success' => false, 'message' => 'Kendi hesabınızı silemezsiniz.']);
            exit;
        }

        try {
            $deleteSql = "DELETE FROM users WHERE id = :id";
            $db->query($deleteSql, [':id' => $id]);

            echo json_encode(['success' => true, 'message' => 'Kullanıcı başarıyla silindi.']);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Kullanıcı silinirken hata oluştu.']);
        }
        exit;
    }
}

// Invalid request
http_response_code(400);
echo json_encode(['success' => false, 'message' => 'Geçersiz istek.']);