<?php
header('Content-Type: application/xml; charset=UTF-8');
require_once __DIR__ . '/inc/config.php';
$host = 'http://' . ($_SERVER['HTTP_HOST'] ?? 'localhost:8000');
$urls = ['', 'hizmetler.php', 'sss.php', 'iletisim.php', 'sayfa.php?slug=hakkimizda', 'sayfa.php?slug=kvkk', 'sayfa.php?slug=gizlilik'];
echo '<?xml version="1.0" encoding="UTF-8"?>' . "
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
";
foreach ($urls as $u) { echo '  <url><loc>' . e($host . base_url($u)) . '</loc><lastmod>' . date('Y-m-d') . "</lastmod></url>
"; }
echo '</urlset>';
