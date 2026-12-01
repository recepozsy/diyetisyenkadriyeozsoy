<?php
/** Dinamik sitemap: /sitemap.xml adresinden sunulur (.htaccess). */
require_once __DIR__ . '/includes/site.php';
require_once __DIR__ . '/includes/Database.php';

header('Content-Type: application/xml; charset=utf-8');

$urls = [
    ['loc' => site_url('/'),            'priority' => '1.0'],
    ['loc' => site_url('/uzmanliklar'), 'priority' => '0.9'],
    ['loc' => site_url('/blog-list'),   'priority' => '0.8'],
];

try {
    $db = new Database();
    foreach ($db->fetchAll("SELECT slug FROM specialties WHERE status = 'published'") as $r) {
        $urls[] = ['loc' => site_url('/uzmanlik/' . rawurlencode($r['slug'])), 'priority' => '0.8'];
    }
    foreach ($db->fetchAll("SELECT slug, updated_at FROM specialty_posts WHERE status = 'published'") as $r) {
        $urls[] = ['loc' => site_url('/uzmanlik-yazi/' . rawurlencode($r['slug'])), 'lastmod' => $r['updated_at'], 'priority' => '0.7'];
    }
    foreach ($db->fetchAll("SELECT category_slug FROM categories WHERE category_slug IS NOT NULL AND category_slug != ''") as $r) {
        $urls[] = ['loc' => site_url('/blog-list/category/' . rawurlencode($r['category_slug'])), 'priority' => '0.6'];
    }
    foreach ($db->fetchAll("SELECT slug, updated_at FROM blogs WHERE status = 'published' ORDER BY created_at DESC") as $r) {
        $urls[] = ['loc' => site_url('/' . rawurlencode($r['slug'])), 'lastmod' => $r['updated_at'], 'priority' => '0.7'];
    }
} catch (Exception $e) {
    // Veritabanı yoksa yalnızca sabit sayfalar listelenir
}

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($urls as $u) {
    echo "  <url>\n    <loc>" . htmlspecialchars($u['loc'], ENT_XML1) . "</loc>\n";
    if (!empty($u['lastmod'])) echo '    <lastmod>' . date('Y-m-d', strtotime($u['lastmod'])) . "</lastmod>\n";
    echo '    <priority>' . $u['priority'] . "</priority>\n  </url>\n";
}
echo "</urlset>\n";
