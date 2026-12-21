<?php
require_once __DIR__ . '/inc/config.php';
http_response_code(404);
$pageTitle = '404 - Sayfa Bulunamadı | VizeGalata';
include __DIR__ . '/inc/header.php';
?>
<section class="section" style="text-align:center; padding:110px 24px;">
    <h1 style="font-size:84px; font-weight:800; color:var(--primary); line-height:1;">404</h1>
    <h2 style="margin:14px 0 10px;">Aradığınız sayfa bulunamadı</h2>
    <p style="color:var(--muted); margin-bottom:26px;">Sayfa taşınmış veya silinmiş olabilir.</p>
    <a href="<?= e(base_url()) ?>" class="btn btn-primary"><i class="fa-solid fa-house"></i> Ana Sayfaya Dön</a>
</section>
<?php include __DIR__ . '/inc/footer.php'; ?>
