<?php
/**
 * Hizmet (uzmanlık) verisini getirir.
 *
 * Yönetim panelinden "Uzmanlıklar" bölümüne kayıt eklendiğinde veritabanındaki
 * kayıtlar kullanılır. Henüz kayıt yoksa (veya veritabanı bağlantısı yoksa)
 * aşağıdaki varsayılan liste gösterilir; böylece site ilk günden dolu görünür.
 */
require_once __DIR__ . '/Database.php';

function default_services(): array
{
    return [
        ['icon' => '⚖️', 'name' => 'Sağlıklı Kilo Yönetimi',     'description' => 'Kilo verme, kilo alma ve kilo korumada; aç kalmadan, sevdiğiniz yiyecekleri dışlamadan sürdürülebilir programlar.'],
        ['icon' => '🩺', 'name' => 'Hastalıklarda Beslenme',      'description' => 'İnsülin direnci, diyabet, tiroid, kolesterol, hipertansiyon ve PCOS gibi durumlarda tıbbi beslenme tedavisi.'],
        ['icon' => '🤰', 'name' => 'Gebelik ve Emzirme',          'description' => 'Gebelik öncesi, gebelik ve emzirme dönemlerinde anne ve bebek sağlığını destekleyen dengeli beslenme.'],
        ['icon' => '🧒', 'name' => 'Çocuk ve Ergen Beslenmesi',   'description' => 'Büyüme-gelişmeyi destekleyen, seçici yeme ve kilo sorunlarına yönelik aile odaklı beslenme danışmanlığı.'],
        ['icon' => '🏃‍♀️', 'name' => 'Sporcu Beslenmesi',          'description' => 'Performansı artırmaya, toparlanmayı hızlandırmaya ve vücut kompozisyonunu iyileştirmeye yönelik planlar.'],
        ['icon' => '💻', 'name' => 'Online Diyet Danışmanlığı',   'description' => 'Bulunduğunuz yerden görüntülü görüşmelerle; yüz yüze danışmanlıkla aynı kapsamda takip ve destek.'],
    ];
}

/** Yayındaki hizmetleri döndürür; yoksa varsayılanları. $limit = 0 → sınırsız */
function get_services(int $limit = 0): array
{
    try {
        $db  = new Database();
        $sql = "SELECT * FROM specialties WHERE status = 'published' ORDER BY sort_order ASC, id ASC";
        if ($limit > 0) $sql .= " LIMIT " . (int)$limit;
        $rows = $db->fetchAll($sql);
        if (!empty($rows)) return $rows;
    } catch (Exception $e) {
        // Veritabanı yoksa varsayılanlara düş
    }
    $defaults = default_services();
    return $limit > 0 ? array_slice($defaults, 0, $limit) : $defaults;
}
