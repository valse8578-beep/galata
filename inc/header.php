<?php
$settings = get_settings();
$pageTitle = $pageTitle ?? ($settings['site_title'] ?? 'VizeGalata');
$activePage = $activePage ?? 'home';
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="<?= e(base_url('assets/css/style.css')) ?>">
</head>
<body>
<?php if (!empty($settings['announcement'])): ?>
<div class="top-banner">
    <div class="container">
        <span class="pulse-dot"></span>
        <span><?= e($settings['announcement']) ?></span>
    </div>
</div>
<?php endif; ?>

<header class="site-header">
    <div class="container nav-wrap">
        <a href="<?= e(base_url()) ?>" class="brand">
            <img src="<?= e(base_url('assets/img/logo.png')) ?>" alt="VizeGalata Logo" class="brand-logo">
            <div class="brand-text">
                <strong>Vize<span>Galata</span></strong>
                <small>OPERASYON & DANIŞMANLIK</small>
            </div>
        </a>

        <nav class="main-nav" id="mainNav">
            <a href="<?= e(base_url()) ?>" class="<?= $activePage === 'home' ? 'active' : '' ?>">Ana Sayfa</a>
            <a href="<?= e(base_url('hizmetler.php')) ?>" class="<?= $activePage === 'hizmetler' ? 'active' : '' ?>">Hizmetler</a>
            <a href="<?= e(base_url('sss.php')) ?>" class="<?= $activePage === 'sss' ? 'active' : '' ?>">SSS</a>
            <a href="<?= e(base_url('sayfa.php?slug=hakkimizda')) ?>" class="<?= $activePage === 'hakkimizda' ? 'active' : '' ?>">Hakkımızda</a>
            <a href="<?= e(base_url('iletisim.php')) ?>" class="<?= $activePage === 'iletisim' ? 'active' : '' ?>">İletişim</a>

        </nav>

        <button class="mobile-toggle" id="mobileToggle" aria-label="Menü">
            <i class="fa-solid fa-bars"></i>
        </button>
    </div>
</header>
<main>
