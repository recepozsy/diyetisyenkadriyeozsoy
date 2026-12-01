<?php
/**
 * Yerel geliştirme için PHP yerleşik sunucu yönlendiricisi (.htaccess kurallarının karşılığı).
 * Kullanım: php -S localhost:8000 router.php
 * Canlı sunucuda (Apache) bu dosya kullanılmaz.
 */
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$file = __DIR__ . $path;

if ($path !== '/' && is_file($file)) {
    return false; // statik dosya veya doğrudan .php
}

$routes = [
    '#^/sitemap\.xml$#'                   => ['sitemap.php', null],
    '#^/blog-list/category/([^/]+)/?$#'   => ['blog-list.php', 'category_slug'],
    '#^/blog-list/?$#'                    => ['blog-list.php', null],
    '#^/uzmanliklar/?$#'                  => ['uzmanliklar.php', null],
    '#^/uzmanlik/([^/]+)/?$#'             => ['uzmanlik.php', 'slug'],
    '#^/uzmanlik-yazi/([^/]+)/?$#'        => ['uzmanlik-yazi.php', 'slug'],
];

foreach ($routes as $pattern => [$script, $param]) {
    if (preg_match($pattern, $path, $m)) {
        if ($param) $_GET[$param] = urldecode($m[1]);
        require __DIR__ . '/' . $script;
        return true;
    }
}

if ($path === '/' || $path === '/index.php') {
    require __DIR__ . '/index.php';
    return true;
}
if (is_dir($file) && is_file(rtrim($file, '/') . '/index.php')) {
    require rtrim($file, '/') . '/index.php';
    return true;
}
if (preg_match('#^/([^/]+)/?$#', $path, $m)) {
    $_GET['slug'] = urldecode($m[1]);
    require __DIR__ . '/blog.php';
    return true;
}

require __DIR__ . '/404.php';
