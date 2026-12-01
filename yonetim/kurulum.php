<?php
/**
 * Tek seferlik ilk yönetici kurulumu.
 *
 * Yalnızca veritabanında HİÇ kullanıcı yokken çalışır. İlk yönetici hesabı
 * oluşturulduktan sonra bu sayfa kendini kapatır (yeni hesap açılamaz);
 * diğer kullanıcılar panelin "Kullanıcılar" sayfasından eklenir.
 */
require_once __DIR__ . '/../includes/helpers/csrf_helper.php';
require_once __DIR__ . '/../includes/Database.php';

$error = '';
$state = 'form'; // form | done | closed | dberror

try {
    $db = new Database();
    $userCount = (int)$db->fetch("SELECT COUNT(*) AS c FROM users")['c'];
    if ($userCount > 0) {
        $state = 'closed';
    }
} catch (Exception $e) {
    $state = 'dberror';
}

if ($state === 'form' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $password2 = $_POST['password_confirm'] ?? '';

    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $error = 'Oturum süresi doldu, lütfen sayfayı yenileyip tekrar deneyin.';
    } elseif (!preg_match('/^[a-zA-Z0-9._-]{3,50}$/', $username)) {
        $error = 'Kullanıcı adı 3-50 karakter olmalı; yalnızca harf, rakam, nokta, tire ve alt çizgi içerebilir.';
    } elseif (mb_strlen($password) < 8) {
        $error = 'Şifre en az 8 karakter olmalıdır.';
    } elseif ($password !== $password2) {
        $error = 'Şifreler birbiriyle eşleşmiyor.';
    } else {
        try {
            $pdo = $db->getConnection();
            $pdo->beginTransaction();
            // Aynı anda iki istek gelirse yalnızca ilki hesap açabilsin
            $count = (int)$pdo->query("SELECT COUNT(*) FROM users FOR UPDATE")->fetchColumn();
            if ($count > 0) {
                $pdo->rollBack();
                $state = 'closed';
            } else {
                $stmt = $pdo->prepare("INSERT INTO users (username, password, role, created_at) VALUES (:u, :p, 'admin', NOW())");
                $stmt->execute([':u' => $username, ':p' => password_hash($password, PASSWORD_DEFAULT)]);
                $userId = (int)$pdo->lastInsertId();
                $pdo->commit();

                session_regenerate_id(true);
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_user_id']   = $userId;
                $_SESSION['admin_username']  = $username;
                $_SESSION['admin_role']      = 'admin';
                $state = 'done';
            }
        } catch (Exception $e) {
            if (isset($pdo) && $pdo->inTransaction()) $pdo->rollBack();
            $error = 'Hesap oluşturulamadı. Veritabanı bağlantısını kontrol edin.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>İlk Kurulum - Yönetim Paneli</title>
    <link rel="icon" href="../images/icon-32.png" type="image/png">
    <link rel="stylesheet" href="../css/tailwind.css">
</head>
<body class="bg-stone-100 min-h-screen flex items-center justify-center p-4 font-sans">
<div class="bg-white p-8 rounded-2xl shadow-md w-full max-w-md">
    <img src="../images/logo-sm.webp" alt="Diyetisyen Kadriye Özsoy" class="h-20 w-auto mx-auto mb-4">

    <?php if ($state === 'done'): ?>
        <h1 class="text-2xl font-bold text-center text-stone-900">Kurulum tamamlandı 🎉</h1>
        <p class="mt-3 text-center text-stone-600">Yönetici hesabınız oluşturuldu ve giriş yaptınız. Bu kurulum sayfası artık kapalıdır.</p>
        <a href="index.php" class="mt-6 block text-center bg-emerald-700 hover:bg-emerald-800 text-white font-semibold py-3 rounded-xl transition">Yönetim Paneline Git</a>

    <?php elseif ($state === 'closed'): ?>
        <h1 class="text-2xl font-bold text-center text-stone-900">Kurulum zaten yapılmış</h1>
        <p class="mt-3 text-center text-stone-600">Yönetici hesabı mevcut. Yeni kullanıcılar panelin <strong>Kullanıcılar</strong> sayfasından eklenebilir.</p>
        <a href="login.php" class="mt-6 block text-center bg-emerald-700 hover:bg-emerald-800 text-white font-semibold py-3 rounded-xl transition">Giriş Sayfası</a>

    <?php elseif ($state === 'dberror'): ?>
        <h1 class="text-2xl font-bold text-center text-stone-900">Veritabanına bağlanılamadı</h1>
        <p class="mt-3 text-stone-600">Lütfen şunları kontrol edin:</p>
        <ul class="mt-2 list-disc pl-6 text-stone-600 text-sm space-y-1">
            <li><code>includes/config.php</code> dosyası var mı ve bilgiler doğru mu?</li>
            <li><code>database.sql</code> veritabanına içe aktarıldı mı (<code>users</code> tablosu var mı)?</li>
        </ul>

    <?php else: ?>
        <h1 class="text-2xl font-bold text-center text-stone-900">İlk Yönetici Hesabı</h1>
        <p class="mt-2 mb-6 text-center text-sm text-stone-600">Panele giriş için kullanacağınız hesabı oluşturun. Bu sayfa yalnızca bir kez kullanılabilir.</p>

        <?php if ($error): ?>
        <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl mb-4 text-sm" role="alert"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" class="space-y-4">
            <?= csrf_input() ?>
            <div>
                <label for="username" class="block text-sm font-semibold text-stone-700 mb-1.5">Kullanıcı Adı</label>
                <input id="username" name="username" type="text" required autocomplete="username" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
                       class="w-full px-4 py-3 border border-stone-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500" placeholder="ör. kadriye">
            </div>
            <div>
                <label for="password" class="block text-sm font-semibold text-stone-700 mb-1.5">Şifre</label>
                <input id="password" name="password" type="password" required minlength="8" autocomplete="new-password"
                       class="w-full px-4 py-3 border border-stone-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500" placeholder="En az 8 karakter">
            </div>
            <div>
                <label for="password_confirm" class="block text-sm font-semibold text-stone-700 mb-1.5">Şifre (tekrar)</label>
                <input id="password_confirm" name="password_confirm" type="password" required minlength="8" autocomplete="new-password"
                       class="w-full px-4 py-3 border border-stone-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500">
            </div>
            <button type="submit" class="w-full bg-emerald-700 hover:bg-emerald-800 text-white font-semibold py-3 rounded-xl transition">Hesabı Oluştur</button>
        </form>
    <?php endif; ?>
</div>
</body>
</html>
