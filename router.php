<?php
// Only for PHP's local development server (php -S 127.0.0.1:8000 router.php); Apache uses .htaccess.
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if (preg_match('~^/(config|includes|database|data|tools)(/|$)~', $path)
    || preg_match('~/(?:\.[^/]+|README\.md|router\.php)$~i', $path)
    || preg_match('~\.(sqlite|sqlite-wal|sqlite-shm|sql|log)$~i', $path)
    || preg_match('~^/uploads/.*\.(php[0-9]?|phtml|phar)$~i', $path)) { http_response_code(403); exit('Forbidden'); }
if ($path === '/sitemap.xml') { $_GET['xml'] = 1; require __DIR__ . '/sitemap.php'; return true; }
if (preg_match('~^/blog/([a-z0-9-]+)/?$~', $path, $m)) { $_GET['slug'] = $m[1]; require __DIR__ . '/blog/post.php'; return true; }
return false;
