<?php
require_once __DIR__ . '/includes/site.php';

header('Content-Type: application/json; charset=utf-8');

function respond(int $code, string $status, string $message): void
{
    http_response_code($code);
    echo json_encode(['status' => $status, 'message' => $message], JSON_UNESCAPED_UNICODE);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(405, 'error', 'Geçersiz istek.');
}

$configFile = __DIR__ . '/includes/config.php';
$config = is_file($configFile) ? require $configFile : [];

if (empty($config['resend_api_key']) || !is_file(__DIR__ . '/vendor/autoload.php')) {
    respond(500, 'error', 'İletişim formu henüz yapılandırılmadı. Lütfen telefon veya e-posta ile ulaşın.');
}
require_once __DIR__ . '/vendor/autoload.php';

$input = json_decode(file_get_contents('php://input'), true) ?: [];

// Bot tuzağı (honeypot): doluysa sessizce başarılı dön
if (!empty($input['website'])) {
    respond(200, 'success', 'Mesajınız başarıyla gönderildi.');
}

// Basit oturum tabanlı hız sınırı: 60 saniyede 1 mesaj
session_start();
if (!empty($_SESSION['last_contact_at']) && time() - $_SESSION['last_contact_at'] < 60) {
    respond(429, 'error', 'Lütfen yeni bir mesaj göndermeden önce biraz bekleyin.');
}

$name    = trim((string)($input['name'] ?? ''));
$phone   = trim((string)($input['phone'] ?? ''));
$email   = trim((string)($input['email'] ?? ''));
$subject = trim((string)($input['subject'] ?? 'Genel'));
$message = trim((string)($input['message'] ?? ''));

if ($name === '' || $email === '' || $message === '') {
    respond(400, 'error', 'Ad soyad, e-posta ve mesaj alanları zorunludur.');
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    respond(400, 'error', 'Lütfen geçerli bir e-posta adresi girin.');
}
if (mb_strlen($name) > 100 || mb_strlen($subject) > 100 || mb_strlen($phone) > 30 || mb_strlen($message) > 5000) {
    respond(400, 'error', 'Girilen bilgiler çok uzun.');
}

$html = '<h2>Yeni İletişim Formu Mesajı</h2>'
      . '<p><strong>Ad Soyad:</strong> ' . e($name) . '</p>'
      . '<p><strong>Telefon:</strong> ' . e($phone) . '</p>'
      . '<p><strong>E-posta:</strong> ' . e($email) . '</p>'
      . '<p><strong>Konu:</strong> ' . e($subject) . '</p>'
      . '<h3>Mesaj:</h3><p>' . nl2br(e($message)) . '</p>'
      . '<hr><p>Bu e-posta ' . e(parse_url(site('url'), PHP_URL_HOST)) . ' iletişim formu üzerinden gönderilmiştir.</p>';

try {
    $resend = Resend::client($config['resend_api_key']);
    $resend->emails->send([
        'from'     => site('full_name') . ' <' . site('mail_from') . '>',
        'to'       => [site('mail_to')],
        'reply_to' => $email,
        'subject'  => "Yeni İletişim Formu: {$subject} - {$name}",
        'html'     => $html,
    ]);
    $_SESSION['last_contact_at'] = time();
    respond(200, 'success', 'Mesajınız başarıyla gönderildi. En kısa sürede dönüş yapacağım.');
} catch (\Throwable $e) {
    error_log('contact-api: ' . $e->getMessage());
    respond(500, 'error', 'Mesaj gönderilemedi. Lütfen daha sonra tekrar deneyin veya telefonla ulaşın.');
}
