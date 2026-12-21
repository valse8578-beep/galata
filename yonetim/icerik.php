<?php
require_once dirname(__DIR__) . '/inc/config.php';
require_perm('cms_manage');

$content = get_content();
$settings = get_settings();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf()) {
    $action = $_POST['action'] ?? '';
    if ($action === 'save_hero') {
        $settings['announcement'] = trim($_POST['announcement'] ?? '');
        $settings['hero_title'] = trim($_POST['hero_title'] ?? '');
        $settings['hero_highlight'] = trim($_POST['hero_highlight'] ?? '');
        $settings['hero_subtitle'] = trim($_POST['hero_subtitle'] ?? '');
        $settings['stat_acceptance'] = trim($_POST['stat_acceptance'] ?? '');
        $settings['stat_countries'] = trim($_POST['stat_countries'] ?? '');
        $settings['stat_check_time'] = trim($_POST['stat_check_time'] ?? '');
        $settings['stat_support'] = trim($_POST['stat_support'] ?? '');
        json_write('settings.json', $settings);
        flash('toast', 'Duyuru bandı ve Ana Sayfa Hero güncellendi!', 'success');
    } elseif ($action === 'add_service') {
        $content['services'][] = [
            'id' => next_id($content['services'] ?? []),
            'icon' => trim($_POST['icon'] ?? 'fa-globe'),
            'title' => trim($_POST['title'] ?? ''),
            'desc' => trim($_POST['desc'] ?? ''),
        ];
        json_write('content.json', $content);
        flash('toast', 'Yeni hizmet kartı eklendi.', 'success');
    } elseif ($action === 'delete_service') {
        $sid = (int)($_POST['service_id'] ?? 0);
        $content['services'] = array_values(array_filter($content['services'] ?? [], fn($s) => (int)$s['id'] !== $sid));
        json_write('content.json', $content);
        flash('toast', 'Hizmet kartı silindi.', 'success');
    } elseif ($action === 'save_pages') {
        foreach (['hakkimizda', 'kvkk', 'gizlilik'] as $slug) {
            $content['pages'][$slug] = [
                'title' => trim($_POST[$slug . '_title'] ?? ''),
                'subtitle' => trim($_POST[$slug . '_subtitle'] ?? ''),
                'body' => trim($_POST[$slug . '_body'] ?? ''),
            ];
        }
        json_write('content.json', $content);
        flash('toast', 'Kurumsal sayfalar (Hakkımızda, KVKK, Gizlilik) kaydedildi.', 'success');
    } elseif ($action === 'add_faq') {
        $content['faqs'][] = [
            'id' => next_id($content['faqs'] ?? []),
            'q' => trim($_POST['q'] ?? ''),
            'a' => trim($_POST['a'] ?? ''),
        ];
        json_write('content.json', $content);
        flash('toast', 'Yeni SSS maddesi eklendi.', 'success');
    } elseif ($action === 'delete_faq') {
        $fid = (int)($_POST['faq_id'] ?? 0);
        $content['faqs'] = array_values(array_filter($content['faqs'] ?? [], fn($f) => (int)$f['id'] !== $fid));
        json_write('content.json', $content);
        flash('toast', 'SSS maddesi silindi.', 'success');
    }
    redirect('yonetim/icerik.php');
}

$pageTitle = 'Site İçerik Yönetimi (CMS)';
$activeNav = 'icerik';
include __DIR__ . '/_layout_top.php';
?>
<div class="page-head">
    <div><h1>Site İçerik Yönetimi (CMS)</h1><p>Duyuru bandı, hizmet kartları, Hakkımızda ve SSS içeriklerini doğrudan buradan düzenleyin.</p></div>
    <a href="<?= e(base_url()) ?>" target="_blank" class="btn btn-outline"><i class="fa-solid fa-eye"></i> Canlı siteyi gör</a>
</div>

<div class="panel">
    <h3 style="margin-bottom:14px;"><i class="fa-solid fa-bullhorn" style="color:var(--primary);"></i> Üst Duyuru Bandı & Ana Sayfa Hero</h3>
    <form method="post">
        <?= csrf_field() ?><input type="hidden" name="action" value="save_hero">
        <div class="form-group"><label>Üst Duyuru Bandı Yazısı</label><input type="text" name="announcement" class="form-control" value="<?= e($settings['announcement'] ?? '') ?>"></div>
        <div class="form-grid">
            <div class="form-group"><label>Hero Başlık</label><input type="text" name="hero_title" class="form-control" value="<?= e($settings['hero_title'] ?? '') ?>"></div>
            <div class="form-group"><label>Renkli Vurgu Kelimesi</label><input type="text" name="hero_highlight" class="form-control" value="<?= e($settings['hero_highlight'] ?? '') ?>"></div>
        </div>
        <div class="form-group"><label>Hero Alt Açıklama</label><textarea name="hero_subtitle" rows="2" class="form-control"><?= e($settings['hero_subtitle'] ?? '') ?></textarea></div>
        <div class="form-grid">
            <div class="form-group"><label>Kabul Oranı</label><input type="text" name="stat_acceptance" class="form-control" value="<?= e($settings['stat_acceptance'] ?? '') ?>"></div>
            <div class="form-group"><label>Ülke Sayısı</label><input type="text" name="stat_countries" class="form-control" value="<?= e($settings['stat_countries'] ?? '') ?>"></div>
            <div class="form-group"><label>Kontrol Süresi</label><input type="text" name="stat_check_time" class="form-control" value="<?= e($settings['stat_check_time'] ?? '') ?>"></div>
            <div class="form-group"><label>Takip Süresi</label><input type="text" name="stat_support" class="form-control" value="<?= e($settings['stat_support'] ?? '') ?>"></div>
        </div>
        <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Hero & Duyuruyu Kaydet</button>
    </form>
</div>

<div class="panel">
    <h3 style="margin-bottom:14px;"><i class="fa-solid fa-layer-group" style="color:var(--primary);"></i> Hizmet Kartları</h3>
    <div class="table-wrap" style="margin-bottom:16px;">
        <table>
            <thead><tr><th>İkon</th><th>Başlık</th><th>Açıklama</th><th></th></tr></thead>
            <tbody>
                <?php foreach ($content['services'] ?? [] as $s): ?>
                <tr>
                    <td><i class="fa-solid <?= e($s['icon']) ?>"></i></td>
                    <td><strong><?= e($s['title']) ?></strong></td>
                    <td><?= e($s['desc']) ?></td>
                    <td>
                        <form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="delete_service"><input type="hidden" name="service_id" value="<?= (int)$s['id'] ?>"><button type="submit" class="btn btn-danger btn-sm"><i class="fa-solid fa-trash"></i></button></form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <form method="post" style="display:flex; gap:10px; flex-wrap:wrap;">
        <?= csrf_field() ?><input type="hidden" name="action" value="add_service">
        <input type="text" name="icon" class="form-control" style="max-width:160px;" placeholder="fa-globe" value="fa-globe">
        <input type="text" name="title" class="form-control" style="max-width:220px;" placeholder="Hizmet başlığı" required>
        <input type="text" name="desc" class="form-control" style="flex:1; min-width:220px;" placeholder="Açıklama" required>
        <button type="submit" class="btn btn-dark"><i class="fa-solid fa-plus"></i> Ekle</button>
    </form>
</div>

<div class="panel">
    <h3 style="margin-bottom:14px;"><i class="fa-solid fa-file-pen" style="color:var(--primary);"></i> Hakkımızda / KVKK / Gizlilik</h3>
    <form method="post">
        <?= csrf_field() ?><input type="hidden" name="action" value="save_pages">
        <?php foreach (['hakkimizda' => 'Hakkımızda', 'kvkk' => 'KVKK', 'gizlilik' => 'Gizlilik'] as $slug => $label):
            $pg = $content['pages'][$slug] ?? ['title'=>$label,'subtitle'=>'','body'=>'']; ?>
        <div style="padding:14px; border:1px solid var(--border); border-radius:12px; margin-bottom:14px;">
            <strong style="display:block; margin-bottom:8px;"><?= $label ?> Sayfası</strong>
            <div class="form-grid">
                <div class="form-group"><label>Başlık</label><input type="text" name="<?= $slug ?>_title" class="form-control" value="<?= e($pg['title']) ?>"></div>
                <div class="form-group"><label>Alt Başlık</label><input type="text" name="<?= $slug ?>_subtitle" class="form-control" value="<?= e($pg['subtitle']) ?>"></div>
            </div>
            <div class="form-group"><label>İçerik</label><textarea name="<?= $slug ?>_body" rows="3" class="form-control"><?= e($pg['body']) ?></textarea></div>
        </div>
        <?php endforeach; ?>
        <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Tüm Sayfaları Kaydet</button>
    </form>
</div>

<div class="panel">
    <h3 style="margin-bottom:14px;"><i class="fa-solid fa-circle-question" style="color:var(--primary);"></i> Sıkça Sorulan Sorular (SSS)</h3>
    <?php foreach ($content['faqs'] ?? [] as $f): ?>
    <div style="display:flex; justify-content:space-between; gap:12px; padding:10px; border-bottom:1px solid var(--border);">
        <div><strong><?= e($f['q']) ?></strong><br><small style="color:var(--muted);"><?= e($f['a']) ?></small></div>
        <form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="delete_faq"><input type="hidden" name="faq_id" value="<?= (int)$f['id'] ?>"><button type="submit" class="btn btn-danger btn-sm"><i class="fa-solid fa-trash"></i></button></form>
    </div>
    <?php endforeach; ?>
    <form method="post" style="margin-top:14px;">
        <?= csrf_field() ?><input type="hidden" name="action" value="add_faq">
        <div class="form-grid">
            <div class="form-group"><label>Yeni Soru</label><input type="text" name="q" class="form-control" required></div>
            <div class="form-group"><label>Cevap</label><input type="text" name="a" class="form-control" required></div>
        </div>
        <button type="submit" class="btn btn-dark"><i class="fa-solid fa-plus"></i> SSS Ekle</button>
    </form>
</div>

<div class="panel">
    <div class="panel-head"><h3><i class="fa-solid fa-sliders" style="color:var(--primary);"></i> Kayan Bant (Marquee) Yazıları</h3></div>
    <form method="post" style="padding:20px;">
        <?= csrf_field() ?>
        <div class="form-group">
            <label>Her satıra bir madde yazın (Ana sayfadaki kayan şerit)</label>
            <?php $mDefaults = $content['marquee_items'] ?? ['İtalya & Almanya (iDATA)', 'Fransa & Hollanda (VFS Global)', 'Yunanistan (Kosmos Vize)', 'İspanya (BLS International)', 'İngiltere (TLScontact)', 'ABD & Kanada Danışmanlığı']; ?>
            <textarea name="marquee_items_text" rows="6" class="form-control"><?= e(implode("\n", $mDefaults)) ?></textarea>
        </div>
        <button type="submit" name="save_marquee" value="1" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Kayan Bant Yazılarını Kaydet</button>
    </form>
</div>

<?php include __DIR__ . '/_layout_bottom.php'; ?>
