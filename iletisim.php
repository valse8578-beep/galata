<?php
require_once __DIR__ . '/inc/config.php';
$pageTitle = 'İletişim | VizeGalata';
$activePage = 'iletisim';
$settings = get_settings();
$notice = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $notice = ['type' => 'error', 'text' => 'Güvenlik doğrulaması başarısız oldu.'];
    } else {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $subject = trim($_POST['subject'] ?? '');
        $message = trim($_POST['message'] ?? '');
        if ($name === '' || $email === '' || $message === '') {
            $notice = ['type' => 'error', 'text' => 'Lütfen zorunlu alanları doldurun.'];
        } else {
            $messages = json_read('messages.json', []);
            $messages[] = [
                'id' => next_id($messages), 'name' => $name, 'email' => $email, 'phone' => $phone,
                'subject' => $subject !== '' ? $subject : 'Genel Danışmanlık', 'message' => $message,
                'is_read' => false, 'created_at' => date('Y-m-d H:i'),
            ];
            json_write('messages.json', $messages);
            $notice = ['type' => 'success', 'text' => 'Mesajınız başarıyla iletildi! Ekibimiz en kısa sürede dönüş yapacaktır.'];
        }
    }
}
include __DIR__ . '/inc/header.php';
?>
<section class="page-hero">
    <div class="container"><h1>Bize Ulaşın</h1><p>Ücretsiz ön değerlendirme ve vize danışmanlığı için formu doldurun.</p></div>
</section>
<section class="section">
    <div class="container grid-2">
        <div class="card">
            <h3 style="margin-bottom:14px;">İletişim Bilgileri</h3>
            <p style="margin-bottom:12px;"><i class="fa-solid fa-location-dot" style="color:var(--primary); width:22px;"></i> <?= e($settings['address'] ?? '') ?></p>
            <p style="margin-bottom:12px;"><i class="fa-solid fa-phone" style="color:var(--primary); width:22px;"></i> <?= e($settings['phone'] ?? '') ?></p>
            <p style="margin-bottom:12px;"><i class="fa-solid fa-envelope" style="color:var(--primary); width:22px;"></i> <?= e($settings['email'] ?? '') ?></p>
            <p><i class="fa-solid fa-clock" style="color:var(--primary); width:22px;"></i> <?= e($settings['working_hours'] ?? '') ?></p>
        </div>
        <div class="card">
            <h3 style="margin-bottom:16px;">Mesaj Gönderin</h3>
            <?php if ($notice): ?><div class="alert alert-<?= e($notice['type']) ?>"><?= e($notice['text']) ?></div><?php endif; ?>
            <form method="post">
                <?= csrf_field() ?>
                <div class="form-group"><label>Ad Soyad *</label><input type="text" name="name" class="form-control" required></div>
                <div class="form-group"><label>E-posta *</label><input type="email" name="email" class="form-control" required></div>
                <div class="form-group"><label>Telefon</label><input type="text" name="phone" class="form-control"></div>
                <div class="form-group"><label>Konu / Ülke</label><input type="text" name="subject" class="form-control"></div>
                <div class="form-group"><label>Mesajınız *</label><textarea name="message" rows="4" class="form-control" required></textarea></div>
                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-paper-plane"></i> Mesajı Gönder</button>
            </form>
        </div>
    </div>
</section>
<?php include __DIR__ . '/inc/footer.php'; ?>
