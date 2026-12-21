<?php
require_once dirname(__DIR__) . '/inc/config.php';
require_auth();
$me = current_user();
$clients = json_read('clients.json', []);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    require_perm('queue_claim');
    if (verify_csrf()) {
        $cid = (int)($_POST['client_id'] ?? 0);
        if ($_POST['action'] === 'claim_next') {
            foreach ($clients as $k => $cl) {
                if (empty($cl['assigned_to']) && in_array($cl['stage'] ?? '', ['randevu_bekliyor','evrak_bekleniyor','bekleme_listesinde'], true)) {
                    $clients[$k]['assigned_to'] = $me['full_name'];
                    $clients[$k]['updated_at'] = date('Y-m-d H:i');
                    json_write('clients.json', $clients);
                    flash('toast', $cl['file_code'] . ' dosyası üzerinize alındı.', 'success');
                    redirect('yonetim/randevular.php');
                }
            }
            flash('toast', 'Boşta bekleyen dosya bulunamadı.', 'error');
        } elseif ($_POST['action'] === 'claim' && $cid > 0) {
            foreach ($clients as $k => $cl) {
                if ((int)$cl['id'] === $cid) {
                    $clients[$k]['assigned_to'] = $me['full_name'];
                    $clients[$k]['updated_at'] = date('Y-m-d H:i');
                }
            }
            json_write('clients.json', $clients);
            flash('toast', 'Dosya üzerinize atandı.', 'success');
        } elseif ($_POST['action'] === 'release' && $cid > 0) {
            foreach ($clients as $k => $cl) {
                if ((int)$cl['id'] === $cid && (is_admin() || ($cl['assigned_to'] ?? '') === $me['full_name'])) {
                    $clients[$k]['assigned_to'] = '';
                    $clients[$k]['updated_at'] = date('Y-m-d H:i');
                }
            }
            json_write('clients.json', $clients);
            flash('toast', 'Dosya tekrar boşa (kuyruğa) bırakıldı.', 'success');
        }
    }
    redirect('yonetim/randevular.php');
}

$filter = $_GET['filter'] ?? 'all';
$filtered = array_filter($clients, function ($cl) use ($filter, $me) {
    return match ($filter) {
        'free' => empty($cl['assigned_to']),
        'mine' => ($cl['assigned_to'] ?? '') === $me['full_name'],
        'waiting' => ($cl['stage'] ?? '') === 'bekleme_listesinde',
        'problem' => ($cl['stage'] ?? '') === 'sorunlu_randevu',
        default => true,
    };
});

$pageTitle = 'Randevu masası';
$activeNav = 'randevular';
include __DIR__ . '/_layout_top.php';
?>
<div class="page-head">
    <div><h1>Randevu kuyruğu</h1><p>Yeni eklenen tüm dosyalar önce Boşta düşer; "Üzerime al" yapan danışmana atanır.</p></div>
    <?php if (has_perm('queue_claim')): ?>
    <form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="claim_next"><button type="submit" class="btn btn-dark"><i class="fa-solid fa-hand-pointer"></i> Sıradaki hazır dosyayı al</button></form>
    <?php endif; ?>
</div>

<div class="tabs">
    <a href="?filter=all" class="tab-btn <?= $filter === 'all' ? 'active' : '' ?>">Tümü</a>
    <a href="?filter=free" class="tab-btn <?= $filter === 'free' ? 'active' : '' ?>">Boşta</a>
    <a href="?filter=mine" class="tab-btn <?= $filter === 'mine' ? 'active' : '' ?>">Benim üzerimde</a>
    <a href="?filter=waiting" class="tab-btn <?= $filter === 'waiting' ? 'active' : '' ?>">Bekleme listesi</a>
    <a href="?filter=problem" class="tab-btn <?= $filter === 'problem' ? 'active' : '' ?>">Sorunlu</a>
</div>

<div class="panel">
    <div class="table-wrap">
        <table>
            <thead><tr><th>Kod</th><th>Müşteri</th><th>Ülke / Kurum</th><th>Öncelik</th><th>Aşama</th><th>Atanan</th><th>İşlem</th></tr></thead>
            <tbody>
                <?php if (empty($filtered)): ?>
                    <tr><td colspan="7" style="text-align:center; padding:32px; color:var(--muted);">Eşleşen kayıt bulunamadı.</td></tr>
                <?php else: foreach (array_reverse($filtered) as $cl): ?>
                <tr>
                    <td><strong><?= e($cl['file_code']) ?></strong></td>
                    <td><?= e($cl['first_name'] . ' ' . $cl['last_name']) ?></td>
                    <td><strong><?= e($cl['country']) ?></strong><br><small style="color:var(--muted);"><?= e($cl['provider'] . ' - ' . $cl['center']) ?></small></td>
                    <td><strong><?= e($cl['priority']) ?></strong></td>
                    <td><?= stage_badge($cl['stage']) ?></td>
                    <td>
                        <?php if (empty($cl['assigned_to'])): ?>
                            <span class="badge badge-slate">Boşta</span>
                        <?php else: ?>
                            <strong><?= e($cl['assigned_to']) ?></strong>
                        <?php endif; ?>
                    </td>
                    <td style="white-space:nowrap;">
                        <?php if (empty($cl['assigned_to']) && has_perm('queue_claim')): ?>
                        <form method="post" style="display:inline;"><?= csrf_field() ?><input type="hidden" name="action" value="claim"><input type="hidden" name="client_id" value="<?= (int)$cl['id'] ?>"><button type="submit" class="btn btn-primary btn-sm">Üzerime al</button></form>
                        <?php elseif (!empty($cl['assigned_to']) && (is_admin() || $cl['assigned_to'] === $me['full_name']) && has_perm('queue_claim')): ?>
                        <form method="post" style="display:inline;"><?= csrf_field() ?><input type="hidden" name="action" value="release"><input type="hidden" name="client_id" value="<?= (int)$cl['id'] ?>"><button type="submit" class="btn btn-outline btn-sm">Boşa bırak</button></form>
                        <?php endif; ?>
                        <a href="<?= e(base_url('yonetim/musteri-detay.php?id=' . (int)$cl['id'])) ?>" class="btn btn-outline btn-sm">Aç</a>
                    </td>
                </tr>
                <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include __DIR__ . '/_layout_bottom.php'; ?>
