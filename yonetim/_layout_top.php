<?php
require_auth();
$me = current_user();
$activeNav = $activeNav ?? 'dashboard';
$pageTitle = $pageTitle ?? 'Operasyon Merkezi';
$unreadMessages = count(array_filter(json_read('messages.json', []), fn($m) => empty($m['is_read'])));
$toast = flash('toast');
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> | VizeGalata</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="<?= e(base_url('assets/css/admin.css')) ?>">
</head>
<body>
<div class="admin-shell">
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <img src="<?= e(base_url('assets/img/logo.png')) ?>" alt="VizeGalata">
            <div><strong>VizeGalata</strong><small>OPERASYON MERKEZİ</small></div>
        </div>
        <nav class="sidebar-nav">
            <div class="nav-label">OPERASYON</div>
            <a href="<?= e(base_url('yonetim/index.php')) ?>" class="nav-item <?= $activeNav === 'dashboard' ? 'active' : '' ?>"><i class="fa-solid fa-gauge-high"></i> Genel bakış</a>
            <a href="<?= e(base_url('yonetim/randevular.php')) ?>" class="nav-item <?= $activeNav === 'randevular' ? 'active' : '' ?>"><i class="fa-solid fa-calendar-check"></i> Randevu masası</a>
            <a href="<?= e(base_url('yonetim/dosyalar.php')) ?>" class="nav-item <?= $activeNav === 'dosyalar' ? 'active' : '' ?>"><i class="fa-solid fa-folder-open"></i> Dosya işleri</a>
            <a href="<?= e(base_url('yonetim/musteriler.php')) ?>" class="nav-item <?= $activeNav === 'musteriler' ? 'active' : '' ?>"><i class="fa-solid fa-users"></i> Müşteriler</a>

                        <div class="nav-label">FİNANS & OTOMASYON</div>
            <?php if (is_admin()): ?>
            <a href="<?= e(base_url('yonetim/finans.php')) ?>" class="nav-item <?= $activeNav === 'finans' ? 'active' : '' ?>"><i class="fa-solid fa-wallet"></i> Finans & Ödemeler</a>
            <?php endif; ?>
            <?php if (is_admin()): ?>
            <a href="<?= e(base_url('yonetim/audit_log.php')) ?>" class="nav-item <?= $activeNav === 'audit' ? 'active' : '' ?>"><i class="fa-solid fa-clock-rotate-left"></i> İşlem Geçmişi</a>
            <a href="<?= e(base_url('yonetim/api/export_csv.php')) ?>" class="nav-item"><i class="fa-solid fa-file-csv"></i> CSV Dışa Aktar</a>
            <a href="<?= e(base_url('yonetim/api/backup_json.php')) ?>" class="nav-item"><i class="fa-solid fa-download"></i> JSON Yedek Al</a>
            <?php endif; ?>

            <div class="nav-label">SİTE & YÖNETİM</div>
            <?php if (has_perm('cms_manage')): ?>
            <a href="<?= e(base_url('yonetim/icerik.php')) ?>" class="nav-item <?= $activeNav === 'icerik' ? 'active' : '' ?>"><i class="fa-solid fa-pen-ruler"></i> Site İçerik Yönetimi</a>
            <?php endif; ?>
            <?php if (has_perm('messages_manage')): ?>
            <a href="<?= e(base_url('yonetim/mesajlar.php')) ?>" class="nav-item <?= $activeNav === 'mesajlar' ? 'active' : '' ?>">
                <i class="fa-solid fa-inbox"></i> Gelen mesajlar
                <?php if ($unreadMessages > 0): ?><span class="nav-badge"><?= $unreadMessages ?></span><?php endif; ?>
            </a>
            <?php endif; ?>
            <?php if (has_perm('users_manage')): ?>
            <a href="<?= e(base_url('yonetim/kullanicilar.php')) ?>" class="nav-item <?= $activeNav === 'kullanicilar' ? 'active' : '' ?>"><i class="fa-solid fa-user-shield"></i> Kullanıcılar & Yetki</a>
            <?php endif; ?>
            <a href="<?= e(base_url('yonetim/ayarlar.php')) ?>" class="nav-item <?= $activeNav === 'ayarlar' ? 'active' : '' ?>"><i class="fa-solid fa-gear"></i> Ayarlar & Şifre</a>
            <a href="<?= e(base_url()) ?>" target="_blank" class="nav-item"><i class="fa-solid fa-arrow-up-right-from-square"></i> Siteyi gör</a>
        </nav>
        <div class="sidebar-footer">
            <div class="user-box">
                <div class="user-avatar"><?= e(strtoupper(substr($me['full_name'] ?? 'U', 0, 1))) ?></div>
                <div style="min-width:0; flex:1;">
                    <strong><?= e($me['full_name']) ?></strong>
                    <small><?= e($me['role']) ?></small>
                </div>
                <a href="<?= e(base_url('yonetim/logout.php')) ?>" title="Çıkış Yap" style="color:#94a3b8;"><i class="fa-solid fa-right-from-bracket"></i></a>
            </div>
        </div>
    </aside>

    <div class="main-area">
        <header class="topbar">
            <div class="topbar-left">
                <button type="button" class="icon-btn mobile-menu-btn" id="mobileSidebarBtn"><i class="fa-solid fa-bars"></i></button>
                <strong>VizeGalata</strong> <span style="color:var(--muted);">›</span> <span><?= e($pageTitle) ?></span>
            </div>
            <div class="topbar-right">
                                <span class="live-pill" id="notifBadge" title="Bildirimler" style="cursor:pointer;"><i class="fa-solid fa-bell"></i> 0</span>
                <select id="refreshInterval" title="Otomatik Yenileme" style="height:34px;border-radius:8px;border:1px solid var(--border);background:var(--surface);color:var(--text);padding:0 8px;font-size:12px;">
                    <option value="0">Yenileme: Kapalı</option>
                    <option value="900000">15 dk</option>
                    <option value="1800000">30 dk</option>
                    <option value="3600000" selected>1 Saat</option>
                </select>
                <button type="button" class="icon-btn" id="themeToggle" title="Tema Değiştir"><i class="fa-solid fa-moon"></i></button>
                <?php if (has_perm('client_create')): ?>
                <a href="<?= e(base_url('yonetim/musteriler.php?new=1')) ?>" class="btn btn-primary btn-sm"><i class="fa-solid fa-plus"></i> Yeni müşteri</a>
                <?php endif; ?>
            </div>
        </header>
        <div class="content">
<?php if ($toast): ?>
    <div id="toastMsg" class="toast toast-<?= e($toast['type']) ?>">
        <i class="fa-solid <?= $toast['type'] === 'error' ? 'fa-circle-exclamation' : 'fa-circle-check' ?>"></i>
        <?= e($toast['message']) ?>
    </div>
<?php endif; ?>
