<?php
require_once __DIR__ . '/inc/config.php';
$content = get_content();
$pageTitle = 'Hizmetlerimiz | VizeGalata';
$activePage = 'hizmetler';
include __DIR__ . '/inc/header.php';
?>
<section class="page-hero">
    <div class="container">
        <h1>Vize Danışmanlık Hizmetlerimiz</h1>
        <p>Turistik, ticari, eğitim ve aile birleşimi başvurularında uçtan uca çözüm.</p>
    </div>
</section>
<section class="section">
    <div class="container grid-3">
        <?php foreach ($content['services'] ?? [] as $s): ?>
        <div class="card reveal">
            <div class="icon-box"><i class="fa-solid <?= e($s['icon'] ?? 'fa-globe') ?>"></i></div>
            <h3><?= e($s['title']) ?></h3>
            <p><?= e($s['desc']) ?></p>
        </div>
        <?php endforeach; ?>
    </div>
</section>
<?php include __DIR__ . '/inc/footer.php'; ?>
