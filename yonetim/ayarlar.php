<?php
require_once dirname(__DIR__) . '/inc/config.php';
require_auth();
$me = current_user();
$settings = get_settings();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf()) {
    $action = $_POST['action'] ?? '';
    if ($action === 'change_password') {
        $currentPw = (string)($_POST['current_password'] ?? '');
        $newPw = (string)($_POST['new_password'] ?? '');
        $users = json_read('users.json', []);
        foreach ($users as $k => $u) {
            if ((int)$u['id'] === (int)$me['id']) {
                if (!password_verify($currentPw, $u['password_hash'])) flash('toast', 'Mevcut şifreniz hatalı.', 'error');
                elseif (strlen($newPw) < 6) flash('toast', 'Yeni şifre en az 6 karakter olmalıdır.', 'error');
                else {
                    $users[$k]['password_hash'] = password_hash($newPw, PASSWORD_DEFAULT);
                    json_write('users.json', $users);
                    flash('toast', 'Şifreniz güncellendi!', 'success');
                }
                break;
            }
        }
    } elseif ($action === 'save_site' && has_perm('settings_manage')) {
        foreach (['site_title','company_name','phone','email','whatsapp','address','working_hours'] as $f) {
            $settings[$f] = trim($_POST[$f] ?? '');
        }
        json_write('settings.json', $settings);
        flash('toast', 'Genel site ayarları kaydedildi.', 'success');
    }
    redirect('yonetim/ayarlar.php');
}
$pageTitle = 'Ayarlar & Şifre';
$activeNav = 'ayarlar';
include __DIR__ . '/_layout_top.php';
?>
<div class="page-head"><div><h1>Ayarlar & şifre yönetimi</h1><p>Hesap şifrenizi ve iletişim bilgilerini yönetin.</p></div></div>
<div class="grid-2">
    <div class="panel">
        <h3 style="margin-bottom:14px;">Şifremi Değiştir</h3>
        <form method="post">
            <?= csrf_field() ?><input type="hidden" name="action" value="change_password">
            <div class="form-group"><label>Mevcut Şifre</label><input type="password" name="current_password" class="form-control" required></div>
            <div class="form-group"><label>Yeni Şifre (en az 6 karakter)</label><input type="password" name="new_password" class="form-control" required minlength="6"></div>
            <button type="submit" class="btn btn-primary">Şifreyi Güncelle</button>
        </form>
    </div>
    <?php if (has_perm('settings_manage')): ?>
    <div class="panel">
        <h3 style="margin-bottom:14px;">Genel Site Ayarları</h3>
        <form method="post">
            <?= csrf_field() ?><input type="hidden" name="action" value="save_site">
            <div class="form-group"><label>Site Başlığı</label><input type="text" name="site_title" class="form-control" value="<?= e($settings['site_title'] ?? '') ?>"></div>
            <div class="form-group"><label>Firma Adı</label><input type="text" name="company_name" class="form-control" value="<?= e($settings['company_name'] ?? '') ?>"></div>
            <div class="form-group"><label>Telefon</label><input type="text" name="phone" class="form-control" value="<?= e($settings['phone'] ?? '') ?>"></div>
            <div class="form-group"><label>WhatsApp (905xxxxxxxxx)</label><input type="text" name="whatsapp" class="form-control" value="<?= e($settings['whatsapp'] ?? '') ?>"></div>
            <div class="form-group"><label>E-posta</label><input type="email" name="email" class="form-control" value="<?= e($settings['email'] ?? '') ?>"></div>
            <div class="form-group"><label>Adres</label><input type="text" name="address" class="form-control" value="<?= e($settings['address'] ?? '') ?>"></div>
            <div class="form-group"><label>Çalışma Saatleri</label><input type="text" name="working_hours" class="form-control" value="<?= e($settings['working_hours'] ?? '') ?>"></div>
            <button type="submit" class="btn btn-primary">Ayarları Kaydet</button>
        </form>
    </div>
    <?php endif; ?>
</div>
<?php include __DIR__ . '/_layout_bottom.php'; ?>
