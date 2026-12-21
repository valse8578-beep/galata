<?php
require_once __DIR__ . '/inc/config.php';
$slug = $_GET['slug'] ?? 'hakkimizda';
$content = get_content();
$pages = $content['pages'] ?? [];
if (!isset($pages[$slug])) {
    http_response_code(404);
    require __DIR__ . '/404.php';
    exit;
}
$page = $pages[$slug];
$pageTitle = $page['title'] . ' | VizeGalata';
$activePage = $slug;
include __DIR__ . '/inc/header.php';
?>
<section class="page-hero">
    <div class="container">
        <h1><?= e($page['title']) ?></h1>
        <p><?= e($page['subtitle']) ?></p>
    </div>
</section>
<section class="section">
    <div class="container" style="max-width:820px;">
        <div class="card"><?= nl2br(e($page['body'])) ?></div>
    </div>
</section>
<?php include __DIR__ . '/inc/footer.php'; ?>
