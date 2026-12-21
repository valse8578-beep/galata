<?php
require_once dirname(__DIR__) . '/inc/config.php';
require_auth();
$clients = json_read('clients.json', []);
$centers = json_read('centers.json', []);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['toggle_center_id'])) {
    require_perm('center_manage');
    if (verify_csrf()) {
        $cid = (int)$_POST['toggle_center_id'];
        $order = ['open' => 'limited', 'limited' => 'closed', 'closed' => 'open'];
        foreach ($centers as $k => $c) {
            if ((int)$c['id'] === $cid) {
                $centers[$k]['status'] = $order[$c['status']] ?? 'open';
                $centers[$k]['updated_at'] = date('Y-m-d H:i');
            }
        }
        json_write('centers.json', $centers);
        flash('toast', 'Başvuru merkezi durumu güncellendi.', 'success');
    }
    redirect('yonetim/index.php');
}

$counts = ['randevu_bekliyor'=>0,'bekleme_listesinde'=>0,'evrak_bekleniyor'=>0,'dosya_hazirlaniyor'=>0,'sorunlu_randevu'=>0,'vize_sonucu_bekliyor'=>0];
$unassigned = 0;
foreach ($clients as $cl) {
    $st = $cl['stage'] ?? '';
    if (isset($counts[$st])) $counts[$st]++;
    if (empty($cl['assigned_to'])) $unassigned++;
}

$pageTitle = 'Genel bakış';
$activeNav = 'dashboard';
include __DIR__ . '/_layout_top.php';
?>
<div class="page-head">
    <div><h1>Operasyon merkezi</h1><p>Ülke, bölge ve başvuru merkezi bazında canlı randevu ve dosya takibi.</p></div>
    <a href="<?= e(base_url('yonetim/randevular.php?filter=free')) ?>" class="btn btn-outline"><i class="fa-solid fa-inbox"></i> Boşta bekleyenler (<?= $unassigned ?>)</a>
</div>

<div class="kpi-grid">
    <div class="kpi-card"><div class="kpi-icon kpi-amber"><i class="fa-solid fa-clock"></i></div><small>Randevu bekliyor</small><strong data-count="<?= $counts['randevu_bekliyor'] ?>">0</strong></div>
    <div class="kpi-card"><div class="kpi-icon kpi-blue"><i class="fa-solid fa-envelope"></i></div><small>Bekleme listesinde</small><strong data-count="<?= $counts['bekleme_listesinde'] ?>">0</strong></div>
    <div class="kpi-card"><div class="kpi-icon kpi-indigo"><i class="fa-solid fa-file-lines"></i></div><small>Evrak bekleniyor</small><strong data-count="<?= $counts['evrak_bekleniyor'] ?>">0</strong></div>
    <div class="kpi-card"><div class="kpi-icon kpi-emerald"><i class="fa-solid fa-folder-open"></i></div><small>Dosya hazırlanıyor</small><strong data-count="<?= $counts['dosya_hazirlaniyor'] ?>">0</strong></div>
    <div class="kpi-card"><div class="kpi-icon kpi-purple"><i class="fa-solid fa-hourglass-half"></i></div><small>Sonuç bekliyor</small><strong data-count="<?= $counts['vize_sonucu_bekliyor'] ?>">0</strong></div>
    <div class="kpi-card"><div class="kpi-icon kpi-red"><i class="fa-solid fa-triangle-exclamation"></i></div><small>Sorunlu randevu</small><strong data-count="<?= $counts['sorunlu_randevu'] ?>">0</strong></div>
</div>

<div class="panel">
    <div class="panel-head"><h3>Son Güncellenen Dosyalar</h3><a href="<?= e(base_url('yonetim/musteriler.php')) ?>" class="btn btn-outline btn-sm">Tümünü gör</a></div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Dosya Kodu</th><th>Müşteri</th><th>Ülke / Kurum</th><th>Atanan</th><th>Aşama</th><th></th></tr></thead>
            <tbody>
                <?php foreach (array_slice(array_reverse($clients), 0, 6) as $cl): ?>
                <tr>
                    <td><strong><?= e($cl['file_code']) ?></strong></td>
                    <td><?= e($cl['first_name'] . ' ' . $cl['last_name']) ?></td>
                    <td><?= e($cl['country'] . ' · ' . $cl['provider']) ?></td>
                    <td><?= e($cl['assigned_to'] ?: 'Boşta (Atanmadı)') ?></td>
                    <td><?= stage_badge($cl['stage']) ?></td>
                    <td><a href="<?= e(base_url('yonetim/musteri-detay.php?id=' . (int)$cl['id'])) ?>" class="btn btn-outline btn-sm">Detay</a></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include __DIR__ . '/_layout_bottom.php'; ?>
