<?php
require_once dirname(__DIR__) . '/inc/config.php';
require_auth();
$id = (int)($_GET['id'] ?? 0);
$clients = json_read('clients.json', []);
$idx = null;
foreach ($clients as $k => $c) { if ((int)$c['id'] === $id) { $idx = $k; break; } }
if ($idx === null) { flash('toast', 'Müşteri dosyası bulunamadı.', 'error'); redirect('yonetim/musteriler.php'); }

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf()) {
    require_perm('client_edit');
    $clients[$idx]['stage'] = $_POST['stage'] ?? $clients[$idx]['stage'];
    $clients[$idx]['appointment_date'] = trim($_POST['appointment_date'] ?? '');
    $clients[$idx]['priority'] = $_POST['priority'] ?? 'Normal';
    $clients[$idx]['notes'] = trim($_POST['notes'] ?? '');
    $checked = $_POST['docs'] ?? [];
    foreach (($clients[$idx]['docs'] ?? []) as $docName => $val) {
        $clients[$idx]['docs'][$docName] = in_array($docName, $checked, true);
    }

    if (has_perm('doc_upload') && !empty($_FILES['doc_file']['name']) && $_FILES['doc_file']['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($_FILES['doc_file']['name'], PATHINFO_EXTENSION));
        $allowed = ['pdf', 'jpg', 'jpeg', 'png', 'doc', 'docx'];
        if (in_array($ext, $allowed, true) && $_FILES['doc_file']['size'] <= 5 * 1024 * 1024) {
            $safeName = $clients[$idx]['file_code'] . '_' . time() . '.' . $ext;
            if (move_uploaded_file($_FILES['doc_file']['tmp_name'], UPLOAD_DIR . '/' . $safeName)) {
                $clients[$idx]['uploads'][] = ['orig' => basename($_FILES['doc_file']['name']), 'file' => $safeName, 'date' => date('Y-m-d H:i')];
            }
        }
    }
    $clients[$idx]['updated_at'] = date('Y-m-d H:i');
    json_write('clients.json', $clients);
    flash('toast', 'Dosya bilgileri güncellendi.', 'success');
    redirect('yonetim/musteri-detay.php?id=' . $id);
}

$cl = $clients[$idx];
$pageTitle = $cl['file_code'] . ' · ' . $cl['first_name'] . ' ' . $cl['last_name'];
$activeNav = 'musteriler';
include __DIR__ . '/_layout_top.php';
?>
<div class="page-head">
    <div>
        <h1><?= e($cl['first_name'] . ' ' . $cl['last_name']) ?> <small style="color:var(--muted); font-size:16px;">(<?= e($cl['file_code']) ?>)</small></h1>
        <p><?= e($cl['country'] . ' · ' . $cl['provider'] . ' · ' . $cl['center']) ?> · Oluşturan: <?= e($cl['created_by'] ?? '-') ?> · Atanan: <strong><?= e($cl['assigned_to'] ?: 'Boşta') ?></strong></p>
    </div>
    <a href="<?= e(base_url('yonetim/musteriler.php')) ?>" class="btn btn-outline"><i class="fa-solid fa-arrow-left"></i> Listeye dön</a>
</div>

<form method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <div class="grid-2">
        <div class="panel">
            <h3 style="margin-bottom:14px;">Dosya Durumu</h3>
            <div class="form-group"><label>Aşama</label><select name="stage" class="form-control"><?php foreach (stage_labels() as $k => $meta): ?><option value="<?= e($k) ?>" <?= $cl['stage'] === $k ? 'selected' : '' ?>><?= e($meta['label']) ?></option><?php endforeach; ?></select></div>
            <div class="form-group"><label>Randevu Tarihi / Saati</label><input type="text" name="appointment_date" class="form-control" value="<?= e($cl['appointment_date']) ?>"></div>
            <div class="form-group"><label>Öncelik</label><select name="priority" class="form-control"><?php foreach (['Normal','Yüksek','Acil'] as $p): ?><option <?= ($cl['priority'] ?? '') === $p ? 'selected' : '' ?>><?= $p ?></option><?php endforeach; ?></select></div>
            <div class="form-group"><label>Danışman Notları</label><textarea name="notes" rows="4" class="form-control"><?= e($cl['notes']) ?></textarea></div>
        </div>
        <div class="panel">
            <h3 style="margin-bottom:14px;">Evrak Kontrol Listesi</h3>
            <?php foreach (($cl['docs'] ?? []) as $docName => $done): ?>
                <label style="display:flex; align-items:center; gap:10px; padding:10px; border:1px solid var(--border); border-radius:10px; margin-bottom:8px; cursor:pointer;">
                    <input type="checkbox" name="docs[]" value="<?= e($docName) ?>" <?= $done ? 'checked' : '' ?> style="width:17px; height:17px;">
                    <span><?= e($docName) ?></span>
                </label>
            <?php endforeach; ?>
            <?php if (has_perm('doc_upload')): ?>
            <div class="form-group" style="margin-top:16px;"><label>Belge Yükle (PDF, JPG, PNG, DOCX - maks. 5MB)</label><input type="file" name="doc_file" class="form-control"></div>
            <?php endif; ?>
            <?php if (!empty($cl['uploads'])): ?>
                <ul style="margin-top:10px; padding-left:18px; font-size:13px;">
                    <?php foreach ($cl['uploads'] as $up): ?>
                        <li><a href="<?= e(base_url('uploads/' . $up['file'])) ?>" target="_blank" style="color:var(--primary);"><?= e($up['orig']) ?></a> <small style="color:var(--muted);">(<?= e($up['date']) ?>)</small></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
    </div>
    <?php if (has_perm('client_edit')): ?>
    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Değişiklikleri Kaydet</button>
    <?php endif; ?>
</form>
<?php include __DIR__ . '/_layout_bottom.php'; ?>
