<?php
require_once dirname(__DIR__) . '/inc/config.php';
require_admin();

$logs = json_read('audit_logs.json', []);
$pageTitle = 'İşlem Geçmişi';
$activeNav = 'audit';
include __DIR__ . '/_layout_top.php';
?>
<div class="page-head">
    <div><h1>İşlem Geçmişi (Audit Log)</h1><p>Panelde yapılan ücret, ödeme, görev ve yedekleme hareketlerinin kronolojik kaydı.</p></div>
</div>
<div class="panel">
    <div class="panel-head"><h3><i class="fa-solid fa-clock-rotate-left" style="color:var(--primary);"></i> Son Kayıtlar (<?= count($logs) ?>)</h3></div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Kullanıcı</th><th>İşlem</th><th>Bölüm</th><th>Detay</th><th>Tarih</th></tr></thead>
            <tbody>
            <?php if (!$logs): ?>
                <tr><td colspan="5" style="color:var(--muted);">Henüz işlem kaydı bulunmuyor.</td></tr>
            <?php endif; ?>
            <?php foreach (array_slice($logs, 0, 100) as $l): ?>
                <tr>
                    <td><strong><?= e($l['username'] ?? '-') ?></strong></td>
                    <td><span class="badge badge-blue"><?= e($l['action'] ?? '-') ?></span></td>
                    <td><?= e($l['target_table'] ?? '-') ?></td>
                    <td style="color:var(--muted);font-size:12px;"><?= e($l['details'] ?? '') ?></td>
                    <td style="color:var(--muted);"><?= e($l['created_at'] ?? '-') ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include __DIR__ . '/_layout_bottom.php'; ?>
