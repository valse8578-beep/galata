<?php
require_once dirname(__DIR__) . '/inc/config.php';
require_auth();
$clients = json_read('clients.json', []);
$tab = $_GET['tab'] ?? 'all';
$filtered = array_filter($clients, function ($cl) use ($tab) {
    return match ($tab) {
        'prep' => ($cl['stage'] ?? '') === 'dosya_hazirlaniyor',
        'waiting_docs' => in_array($cl['stage'] ?? '', ['evrak_bekleniyor', 'evrak_listesi_bekliyor'], true),
        'result' => ($cl['stage'] ?? '') === 'vize_sonucu_bekliyor',
        'problem' => ($cl['stage'] ?? '') === 'sorunlu_randevu',
        default => true,
    };
});
$pageTitle = 'Evrak / dosya işleri';
$activeNav = 'dosyalar';
include __DIR__ . '/_layout_top.php';
?>
<div class="page-head"><div><h1>Evrak / dosya işleri</h1><p>Evrak tamamlama yüzdesi, randevu tarihi ve dosya hazırlama aşamaları.</p></div></div>
<div class="tabs">
    <a href="?tab=all" class="tab-btn <?= $tab === 'all' ? 'active' : '' ?>">Tüm dosyalar</a>
    <a href="?tab=waiting_docs" class="tab-btn <?= $tab === 'waiting_docs' ? 'active' : '' ?>">Evrak bekleniyor</a>
    <a href="?tab=prep" class="tab-btn <?= $tab === 'prep' ? 'active' : '' ?>">Dosya hazırlanıyor</a>
    <a href="?tab=result" class="tab-btn <?= $tab === 'result' ? 'active' : '' ?>">Vize sonucu bekliyor</a>
    <a href="?tab=problem" class="tab-btn <?= $tab === 'problem' ? 'active' : '' ?>">Sorun kayıtları</a>
</div>
<div class="panel">
    <div class="table-wrap">
        <table>
            <thead><tr><th>Kod</th><th>Müşteri</th><th>Ülke</th><th>Evrak Durumu</th><th>Randevu Tarihi</th><th>Aşama</th><th></th></tr></thead>
            <tbody>
                <?php foreach ($filtered as $cl):
                    $docs = $cl['docs'] ?? []; $total = count($docs); $done = count(array_filter($docs)); $pct = $total > 0 ? round(($done/$total)*100) : 0; ?>
                <tr>
                    <td><strong><?= e($cl['file_code']) ?></strong></td>
                    <td><?= e($cl['first_name'] . ' ' . $cl['last_name']) ?></td>
                    <td><?= e($cl['country']) ?></td>
                    <td><div style="display:flex; align-items:center; gap:8px;"><div style="width:90px; height:8px; background:var(--border); border-radius:99px; overflow:hidden;"><div style="width:<?= $pct ?>%; height:100%; background:#2563eb;"></div></div><small><strong><?= $done ?>/<?= $total ?></strong> (%<?= $pct ?>)</small></div></td>
                    <td><?= e($cl['appointment_date'] ?: 'Henüz yok') ?></td>
                    <td><?= stage_badge($cl['stage']) ?></td>
                    <td><a href="<?= e(base_url('yonetim/musteri-detay.php?id=' . (int)$cl['id'])) ?>" class="btn btn-outline btn-sm">Yönet</a></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include __DIR__ . '/_layout_bottom.php'; ?>
