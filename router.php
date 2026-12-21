<?php
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri = rtrim($uri, '/');
if ($uri === '') {
    $uri = '/';
}

if (preg_match('#^/data(/|$)#', $uri)) {
    http_response_code(403);
    echo '403 Forbidden';
    exit;
}

if ($uri === '/robots.txt') {
    require __DIR__ . '/robots.php';
    exit;
}
if ($uri === '/sitemap.xml') {
    require __DIR__ . '/sitemap.php';
    exit;
}

$file = __DIR__ . $uri;
if ($uri !== '/' && is_file($file) && !preg_match('#\.php$#i', $file)) {
    return false;
}
if ($uri !== '/' && is_file($file) && preg_match('#\.php$#i', $file)) {
    require $file;
    exit;
}
if ($uri !== '/' && is_dir($file) && is_file($file . '/index.php')) {
    require $file . '/index.php';
    exit;
}

$routes = [
    '/' => '/index.php',
    '/hizmetler' => '/hizmetler.php',
    '/sss' => '/sss.php',
    '/iletisim' => '/iletisim.php',
    '/yonetim' => '/yonetim/index.php',
    '/giris' => '/yonetim/login.php',
];

if (isset($routes[$uri])) {
    require __DIR__ . $routes[$uri];
    exit;
}

if (in_array($uri, ['/hakkimizda', '/kvkk', '/gizlilik'], true)) {
    $_GET['slug'] = ltrim($uri, '/');
    require __DIR__ . '/sayfa.php';
    exit;
}

http_response_code(404);
require __DIR__ . '/404.php';
