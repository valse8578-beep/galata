<?php
require_once dirname(__DIR__) . '/inc/config.php';
require_auth();

$clients = json_read('clients.json', []);
$tasks = json_read('bot_tasks.json', []);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf()) {
    $action = $_POST['action'] ?? '';
    if ($action === 'add_task') {
        $cid = (int)($_POST['client_id'] ?? 0);
        $clientName = '';
        foreach ($clients as $c) {
            if ((int)$c['id'] === $cid) {
                $clientName = trim(($c['first_name'] ?? '') . ' ' . ($c['last_name'] ?? ''));
                break;
            }
        }
        $task = [
            'id' => time() . random_int(10, 99),
            'client_id' => $cid ?: null,
            'client_name' => $clientName ?: trim((string)($_POST['client_name_manual'] ?? 'Genel Takip')),
            'provider' => trim((string)($_POST['provider'] ?? 'VFS Global')),
            'country' => trim((string)($_POST['country'] ?? '')),
            'city_center' => trim((string)($_POST['city_center'] ?? '')),
            'visa_category' => trim((string)($_POST['visa_category'] ?? 'Turistik')),
            'date_from' => trim((string)($_POST['date_from'] ?? '')),
            'date_to' => trim((string)($_POST['date_to'] ?? '')),
            'assigned_proxy' => trim((string)($_POST['assigned_proxy'] ?? '')),
            'status' => 'aktif',
            'created_at' => date('Y-m-d H:i:s'),
        ];
        array_unshift($tasks, $task);
        json_write('bot_tasks.json', $tasks);

        $pdo = vg_db();
        if ($pdo) {
            try {
                $pdo->prepare("INSERT INTO bot_tasks (client_id, client_name, provider, country, city_center, visa_category, date_from, date_to, assigned_proxy, status, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'aktif', ?)")
                    ->execute([$task['client_id'], $task['client_name'], $task['provider'], $task['country'], $task['city_center'], $task['visa_category'], $task['date_from'] ?: null, $task['date_to'] ?: null, $task['assigned_proxy'] ?: null, $task['created_at']]);
            } catch (Throwable $e) {}
        }

        vg_log_action('gorev_ekledi', 'bot_tasks', $cid ?: null, ['provider' => $task['provider'], 'country' => $task['country']]);
        flash('toast', 'Otomatik takip görevi eklendi.', 'success');
        redirect('yonetim/bot_gorevleri.php');
    }

    if ($action === 'set_status') {
        $tid = (string)($_POST['task_id'] ?? '');
        $allowed = ['aktif', 'duraklatildi', 'slot_bulundu', 'tamamlandi', 'hata'];
        $newStatus = in_array($_POST['status'] ?? '', $allowed, true) ? $_POST['status'] : 'aktif';
        foreach ($tasks as $k => $t) {
            if ((string)$t['id'] === $tid) {
                $tasks[$k]['status'] = $newStatus;
                break;
            }
        }
        json_write('bot_tasks.json', $tasks);
        vg_log_action('gorev_durum', 'bot_tasks', null, ['task_id' => $tid, 'status' => $newStatus]);
        flash('toast', 'Görev durumu güncellendi.', 'success');
        redirect('yonetim/bot_gorevleri.php');
    }

    if ($action === 'delete_task') {
        $tid = (string)($_POST['task_id'] ?? '');
        $tasks = array_values(array_filter($tasks, fn($t) => (string)$t['id'] !== $tid));
        json_write('bot_tasks.json', $tasks);
        vg_log_action('gorev_sildi', 'bot_tasks', null, ['task_id' => $tid]);
        flash('toast', 'Görev silindi.', 'success');
        redirect('yonetim/bot_gorevleri.php');
    }
}

$pageTitle = 'Otomatik Takip';
$activeNav = 'bot';
include __DIR__ . '/_layout_top.php';
?>
<div class="page-head">
    <div><h1>Otomatik Takip Görevleri</h1><p>VFS, iDATA, Kosmos ve diğer aracı kurumlar için randevu takip kuyruğu ve sabit proxy eşleşmeleri.</p></div>
</div>

<div class="panel">
    <div class="panel-head"><h3><i class="fa-solid fa-plus" style="color:var(--primary);"></i> Yeni Takip Görevi Ekle</h3></div>
    <div style="padding:18px;">
        <form method="post" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(190px,1fr));gap:12px;align-items:end;">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="add_task">
            <div>
                <label style="display:block;font-size:12px;color:var(--muted);margin-bottom:4px;">Müşteri</label>
                <select name="client_id" style="width:100%;height:38px;border-radius:8px;border:1px solid var(--border);background:var(--surface);color:var(--text);padding:0 10px;">
                    <option value="">-- Genel / Seçimsiz --</option>
                    <?php foreach ($clients as $c): ?>
                    <option value="<?= (int)$c['id'] ?>"><?= e(($c['file_code'] ?? '') . ' - ' . ($c['first_name'] ?? '') . ' ' . ($c['last_name'] ?? '')) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label style="display:block;font-size:12px;color:var(--muted);margin-bottom:4px;">Aracı Kurum</label>
                <select name="provider" style="width:100%;height:38px;border-radius:8px;border:1px solid var(--border);background:var(--surface);color:var(--text);padding:0 10px;">
                    <option>VFS Global</option>
                    <option>iDATA</option>
                    <option>Kosmos Vize</option>
                    <option>BLS International</option>
                    <option>TLScontact</option>
                    <option>AS Visa</option>
                </select>
            </div>
            <div>
                <label style="display:block;font-size:12px;color:var(--muted);margin-bottom:4px;">Ülke</label>
                <input type="text" name="country" placeholder="Örn: Fransa" required style="width:100%;height:38px;border-radius:8px;border:1px solid var(--border);background:var(--surface);color:var(--text);padding:0 10px;">
            </div>
            <div>
                <label style="display:block;font-size:12px;color:var(--muted);margin-bottom:4px;">Merkez / Şehir</label>
                <input type="text" name="city_center" placeholder="İstanbul / Ankara" required style="width:100%;height:38px;border-radius:8px;border:1px solid var(--border);background:var(--surface);color:var(--text);padding:0 10px;">
            </div>
            <div>
                <label style="display:block;font-size:12px;color:var(--muted);margin-bottom:4px;">Kategori</label>
                <input type="text" name="visa_category" value="Turistik" required style="width:100%;height:38px;border-radius:8px;border:1px solid var(--border);background:var(--surface);color:var(--text);padding:0 10px;">
            </div>
            <div>
                <label style="display:block;font-size:12px;color:var(--muted);margin-bottom:4px;">Başlangıç Tarihi</label>
                <input type="date" name="date_from" style="width:100%;height:38px;border-radius:8px;border:1px solid var(--border);background:var(--surface);color:var(--text);padding:0 10px;">
            </div>
            <div>
                <label style="display:block;font-size:12px;color:var(--muted);margin-bottom:4px;">Bitiş Tarihi</label>
                <input type="date" name="date_to" style="width:100%;height:38px;border-radius:8px;border:1px solid var(--border);background:var(--surface);color:var(--text);padding:0 10px;">
            </div>
            <div>
                <label style="display:block;font-size:12px;color:var(--muted);margin-bottom:4px;">Sabit Proxy (opsiyonel)</label>
                <input type="text" name="assigned_proxy" placeholder="ip:port:user:pass" style="width:100%;height:38px;border-radius:8px;border:1px solid var(--border);background:var(--surface);color:var(--text);padding:0 10px;">
            </div>
            <div>
                <button type="submit" class="btn btn-primary" style="width:100%;height:38px;"><i class="fa-solid fa-plus"></i> Görevi Ekle</button>
            </div>
        </form>
    </div>
</div>

<div class="panel">
    <div class="panel-head"><h3><i class="fa-solid fa-robot" style="color:var(--primary);"></i> Takip Kuyruğu (<?= count($tasks) ?>)</h3></div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Müşteri</th><th>Kurum</th><th>Ülke / Merkez</th><th>Kategori</th><th>Tarih Aralığı</th><th>Proxy</th><th>Durum</th><th>İşlem</th></tr></thead>
            <tbody>
            <?php if (!$tasks): ?>
                <tr><td colspan="8" style="color:var(--muted);">Henüz takip görevi eklenmedi.</td></tr>
            <?php endif; ?>
            <?php foreach ($tasks as $t): ?>
                <tr>
                    <td><strong><?= e($t['client_name'] ?? '-') ?></strong></td>
                    <td><?= e($t['provider'] ?? '-') ?></td>
                    <td><?= e(($t['country'] ?? '') . ' · ' . ($t['city_center'] ?? '')) ?></td>
                    <td><?= e($t['visa_category'] ?? '-') ?></td>
                    <td style="color:var(--muted);"><?= e(($t['date_from'] ?: '-') . ' / ' . ($t['date_to'] ?: '-')) ?></td>
                    <td style="color:var(--muted);font-size:12px;"><?= e($t['assigned_proxy'] ?: 'Atanmadı') ?></td>
                    <td>
                        <form method="post" style="display:inline;">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="set_status">
                            <input type="hidden" name="task_id" value="<?= e((string)$t['id']) ?>">
                            <select name="status" onchange="this.form.submit()" style="height:30px;border-radius:6px;border:1px solid var(--border);background:var(--surface);color:var(--text);padding:0 6px;font-size:12px;">
                                <?php foreach (['aktif'=>'Aktif','duraklatildi'=>'Duraklatıldı','slot_bulundu'=>'Slot Bulundu','tamamlandi'=>'Tamamlandı','hata'=>'Hata'] as $sk => $sl): ?>
                                <option value="<?= $sk ?>" <?= ($t['status'] ?? '') === $sk ? 'selected' : '' ?>><?= $sl ?></option>
                                <?php endforeach; ?>
                            </select>
                        </form>
                    </td>
                    <td>
                        <form method="post" onsubmit="return confirm('Görev silinsin mi?');">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="delete_task">
                            <input type="hidden" name="task_id" value="<?= e((string)$t['id']) ?>">
                            <button type="submit" class="btn btn-outline btn-sm"><i class="fa-solid fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include __DIR__ . '/_layout_bottom.php'; ?>
