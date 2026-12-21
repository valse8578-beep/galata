<?php
require_once dirname(__DIR__) . '/inc/config.php';
if (is_logged_in()) { redirect('yonetim/index.php'); }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) { $error = 'Güvenlik belirteci geçersiz.'; }
    elseif (attempt_login(trim($_POST['username'] ?? ''), (string)($_POST['password'] ?? ''))) {
        flash('toast', 'Hoş geldiniz! Oturum açıldı.', 'success');
        redirect('yonetim/index.php');
    } else {
        $error = 'Kullanıcı adı veya şifre hatalı (ya da hesap pasif).';
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giriş Yap | VizeGalata</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="<?= e(base_url('assets/css/admin.css')) ?>">
</head>
<body class="login-page">
    <div class="login-orb orb-1"></div><div class="login-orb orb-2"></div><div class="login-orb orb-3"></div>
    <div class="login-grid-pattern"></div>
    <div class="login-card <?= $error ? 'shake' : '' ?>">
        <div class="login-logo-box">
            <img src="<?= e(base_url('assets/img/logo.png')) ?>" alt="VizeGalata">
            <div><h1>Vize<span>Galata</span></h1><small>OPERASYON MERKEZİ</small></div>
        </div>
        <p class="login-subtitle">Yetkili personel ve yönetici girişi</p>
        <?php if ($error): ?><div class="login-error"><i class="fa-solid fa-circle-exclamation"></i> <?= e($error) ?></div><?php endif; ?>
        <form method="post" autocomplete="off">
            <?= csrf_field() ?>
            <div class="input-icon-wrap">
                <i class="fa-solid fa-user left-ic"></i>
                <input type="text" name="username" placeholder="Kullanıcı adı veya e-posta" required autofocus>
            </div>
            <div class="input-icon-wrap">
                <i class="fa-solid fa-lock left-ic"></i>
                <input type="password" name="password" id="loginPassword" placeholder="Şifreniz" required>
                <button type="button" class="toggle-pw" id="togglePw"><i class="fa-solid fa-eye"></i></button>
            </div>
            <button type="submit" class="btn-login"><i class="fa-solid fa-right-to-bracket"></i> Panele Giriş Yap</button>
        </form>
        <div class="login-hint">
            <strong>Demo Hesaplar:</strong><br>
            Admin: <code>admin</code> / <code>VizeGalata2026!</code><br>
            Personel: <code>mehmet</code> / <code>Mehmet2026!</code>
        </div>
        <a href="<?= e(base_url()) ?>" class="login-back"><i class="fa-solid fa-arrow-left"></i> Web sitesine dön</a>
    </div>
    <script>
        document.getElementById('togglePw').addEventListener('click', function() {
            const p = document.getElementById('loginPassword');
            p.type = p.type === 'password' ? 'text' : 'password';
            this.innerHTML = p.type === 'password' ? '<i class="fa-solid fa-eye"></i>' : '<i class="fa-solid fa-eye-slash"></i>';
        });
    </script>
</body>
</html>
