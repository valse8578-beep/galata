<?php
header('Content-Type: text/plain; charset=UTF-8');
require_once __DIR__ . '/inc/config.php';
echo "User-agent: *
Disallow: /yonetim/
Disallow: /data/
Allow: /
";
echo "Sitemap: http://" . ($_SERVER['HTTP_HOST'] ?? 'localhost:8000') . base_url('sitemap.xml') . "
";
