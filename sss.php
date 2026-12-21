<?php
require_once __DIR__ . '/inc/config.php';
$content = get_content();
$faqs = $content['faqs'] ?? [];
$pageTitle = 'Sıkça Sorulan Sorular | VizeGalata';
$activePage = 'sss';
include __DIR__ . '/inc/header.php';
?>
<section class="page-hero">
    <div class="container">
        <h1>Sıkça Sorulan Sorular</h1>
        <p>Vize süreci, evraklar ve randevu takibi hakkında en çok merak edilenler.</p>
    </div>
</section>
<section class="section">
    <div class="container" style="max-width:820px;">
        <?php foreach ($faqs as $i => $f): ?>
        <div class="faq-item <?= $i === 0 ? 'open' : '' ?>">
            <button type="button" class="faq-q">
                <span><?= e($f['q']) ?></span>
                <i class="fa-solid fa-chevron-down"></i>
            </button>
            <div class="faq-a"><p><?= e($f['a']) ?></p></div>
        </div>
        <?php endforeach; ?>
    </div>
</section>
<?php include __DIR__ . '/inc/footer.php'; ?>
