<?php
require_once dirname(__DIR__) . '/inc/config.php';
require_admin();

$clients = json_read('clients.json', []);
$payments = json_read('payments.json', []);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf()) {
    $action = $_POST['action'] ?? '';
    if ($action === 'set_fee') {
        $cid = (int)($_POST['client_id'] ?? 0);
        $fee = max(0.0, (float)str_replace(',', '.', (string)($_POST['total_fee'] ?? '0')));
        foreach ($clients as $k => $c) {
            if ((int)$c['id'] === $cid) {
                $clients[$k]['total_fee'] = $fee;
                json_write('clients.json', $clients);
                vg_log_action('ucret_guncelledi', 'clients', $cid, ['total_fee' => $fee]);
                flash('toast', 'Müşteri ücreti güncellendi.', 'success');
                break;
            }
        }
        redirect('yonetim/finans.php');
    }

    if ($action === 'add_payment') {
        $cid = (int)($_POST['client_id'] ?? 0);
        $amount = max(0.0, (float)str_replace(',', '.', (string)($_POST['amount'] ?? '0')));
        $method = in_array($_POST['method'] ?? '', ['havale', 'nakit', 'kart'], true) ? $_POST['method'] : 'havale';
        $note = trim((string)($_POST['note'] ?? ''));

        $clientName = '';
        foreach ($clients as $c) {
            if ((int)$c['id'] === $cid) {
                $clientName = trim(($c['first_name'] ?? '') . ' ' . ($c['last_name'] ?? ''));
                break;
            }
        }

        if ($cid > 0 && $amount > 0) {
            $me = current_user();
            $newPay = [
                'id' => time() . random_int(10, 99),
                'client_id' => $cid,
                'client_name' => $clientName,
                'amount' => $amount,
                'method' => $method,
                'note' => $note,
                'created_by' => $me['full_name'] ?? ($me['username'] ?? 'admin'),
                'paid_at' => date('Y-m-d H:i:s'),
            ];
            array_unshift($payments, $newPay);
            json_write('payments.json', $payments);

            $pdo = vg_db();
            if ($pdo) {
                try {
                    $pdo->prepare("INSERT INTO payments (client_id, client_name, amount, method, note, created_by, paid_at) VALUES (?, ?, ?, ?, ?, ?, ?)")
                        ->execute([$cid, $clientName, $amount, $method, $note, $newPay['created_by'], $newPay['paid_at']]);
                } catch (Throwable $e) {}
            }

            vg_log_action('odeme_ekledi', 'payments', $cid, ['amount' => $amount, 'method' => $method]);
            flash('toast', 'Ödeme kaydedildi: ' . vg_money($amount), 'success');
        }
        redirect('yonetim/finans.php');
    }

    if ($action === 'delete_payment') {
        $pid = (string)($_POST['payment_id'] ?? '');
        $payments = array_values(array_filter($payments, fn($p) => (string)$p['id'] !== $pid));
        json_write('payments.json', $payments);
        vg_log_action('odeme_sildi', 'payments', null, ['payment_id' => $pid]);
        flash('toast', 'Ödeme kaydı silindi.', 'success');
        redirect('yonetim/finans.php');
    }
}

$summary = vg_finance_summary();
$paidByClient = [];
foreach ($payments as $p) {
    $cid = (int)($p['client_id'] ?? 0);
    $paidByClient[$cid] = ($paidByClient[$cid] ?? 0.0) + (float)($p['amount'] ?? 0);
}

$pageTitle = 'Finans & Ödemeler';
$activeNav = 'finans';
include __DIR__ . '/_layout_top.php';
?>
<div class="page-head">
    <div><h1>Finans & Ödemeler</h1><p>Toplam ciro, kapora/taksit tahsilatları ve müşteri bakiyeleri.</p></div>
    <div style="display:flex;gap:8px;flex-wrap:wrap;">
        <a href="<?= e(base_url('yonetim/api/export_csv.php')) ?>" class="btn btn-outline btn-sm"><i class="fa-solid fa-file-csv"></i> CSV İndir</a>
        <a href="<?= e(base_url('yonetim/api/backup_json.php')) ?>" class="btn btn-outline btn-sm"><i class="fa-solid fa-download"></i> JSON Yedek</a>
    </div>
</div>

<div class="kpi-grid">
    <div class="kpi-card"><div class="kpi-icon kpi-blue"><i class="fa-solid fa-coins"></i></div><small>Toplam Ciro</small><strong><?= e(vg_money($summary['total_fee'])) ?></strong></div>
    <div class="kpi-card"><div class="kpi-icon kpi-emerald"><i class="fa-solid fa-circle-check"></i></div><small>Alınan Ödeme</small><strong><?= e(vg_money($summary['total_paid'])) ?></strong></div>
    <div class="kpi-card"><div class="kpi-icon kpi-amber"><i class="fa-solid fa-hourglass-half"></i></div><small>Bekleyen Bakiye</small><strong><?= e(vg_money($summary['remaining'])) ?></strong></div>
    <div class="kpi-card"><div class="kpi-icon kpi-indigo"><i class="fa-solid fa-receipt"></i></div><small>Ödeme Adedi</small><strong><?= (int)$summary['payment_count'] ?></strong></div>
</div>

<div class="panel">
    <div class="panel-head"><h3><i class="fa-solid fa-plus" style="color:var(--primary);"></i> Ödeme / Kapora Ekle</h3></div>
    <div style="padding:18px;">
        <form method="post" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(190px,1fr));gap:12px;align-items:end;">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="add_payment">
            <div>
                <label style="display:block;font-size:12px;color:var(--muted);margin-bottom:4px;">Müşteri</label>
                <select name="client_id" required style="width:100%;height:38px;border-radius:8px;border:1px solid var(--border);background:var(--surface);color:var(--text);padding:0 10px;">
                    <?php foreach ($clients as $c): ?>
                    <option value="<?= (int)$c['id'] ?>"><?= e(($c['file_code'] ?? '') . ' - ' . ($c['first_name'] ?? '') . ' ' . ($c['last_name'] ?? '')) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label style="display:block;font-size:12px;color:var(--muted);margin-bottom:4px;">Tutar (₺)</label>
                <input type="number" step="0.01" min="0.01" name="amount" required style="width:100%;height:38px;border-radius:8px;border:1px solid var(--border);background:var(--surface);color:var(--text);padding:0 10px;">
            </div>
            <div>
                <label style="display:block;font-size:12px;color:var(--muted);margin-bottom:4px;">Yöntem</label>
                <select name="method" style="width:100%;height:38px;border-radius:8px;border:1px solid var(--border);background:var(--surface);color:var(--text);padding:0 10px;">
                    <option value="havale">Havale / EFT</option>
                    <option value="nakit">Nakit</option>
                    <option value="kart">Kart</option>
                </select>
            </div>
            <div>
                <label style="display:block;font-size:12px;color:var(--muted);margin-bottom:4px;">Not</label>
                <input type="text" name="note" placeholder="Kapora / 1. Taksit" style="width:100%;height:38px;border-radius:8px;border:1px solid var(--border);background:var(--surface);color:var(--text);padding:0 10px;">
            </div>
            <div>
                <button type="submit" class="btn btn-primary" style="width:100%;height:38px;"><i class="fa-solid fa-check"></i> Kaydet</button>
            </div>
        </form>
    </div>
</div>

<div class="panel">
    <div class="panel-head"><h3><i class="fa-solid fa-users" style="color:var(--primary);"></i> Müşteri Bakiye Özeti</h3></div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Dosya</th><th>Müşteri</th><th>Anlaşılan Ücret</th><th>Ödenen</th><th>Kalan</th><th>Ücret Güncelle</th></tr></thead>
            <tbody>
            <?php foreach ($clients as $c):
                $cid = (int)$c['id'];
                $fee = (float)($c['total_fee'] ?? 0);
                $paid = $paidByClient[$cid] ?? 0.0;
                $rem = max(0.0, $fee - $paid);
            ?>
                <tr>
                    <td><strong><?= e($c['file_code'] ?? '-') ?></strong></td>
                    <td><?= e(($c['first_name'] ?? '') . ' ' . ($c['last_name'] ?? '')) ?></td>
                    <td><?= e(vg_money($fee)) ?></td>
                    <td style="color:#10b981;font-weight:600;"><?= e(vg_money($paid)) ?></td>
                    <td style="color:<?= $rem > 0 ? '#f59e0b' : 'var(--muted)' ?>;font-weight:600;"><?= e(vg_money($rem)) ?></td>
                    <td>
                        <form method="post" style="display:flex;gap:6px;align-items:center;">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="set_fee">
                            <input type="hidden" name="client_id" value="<?= $cid ?>">
                            <input type="number" step="0.01" min="0" name="total_fee" value="<?= e((string)$fee) ?>" style="width:110px;height:32px;border-radius:6px;border:1px solid var(--border);background:var(--surface);color:var(--text);padding:0 8px;">
                            <button type="submit" class="btn btn-outline btn-sm">Güncelle</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="panel">
    <div class="panel-head"><h3><i class="fa-solid fa-clock-rotate-left" style="color:var(--primary);"></i> Son Ödemeler</h3></div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Müşteri</th><th>Tutar</th><th>Yöntem</th><th>Not</th><th>Ekleyen</th><th>Tarih</th><th></th></tr></thead>
            <tbody>
            <?php if (!$payments): ?>
                <tr><td colspan="7" style="color:var(--muted);">Henüz ödeme kaydı yok.</td></tr>
            <?php endif; ?>
            <?php foreach (array_slice($payments, 0, 30) as $p): ?>
                <tr>
                    <td><strong><?= e($p['client_name'] ?? '-') ?></strong></td>
                    <td style="color:#10b981;font-weight:600;"><?= e(vg_money((float)($p['amount'] ?? 0))) ?></td>
                    <td><?= e($p['method'] ?? '-') ?></td>
                    <td style="color:var(--muted);"><?= e($p['note'] ?? '') ?></td>
                    <td><?= e($p['created_by'] ?? '-') ?></td>
                    <td style="color:var(--muted);"><?= e($p['paid_at'] ?? '-') ?></td>
                    <td>
                        <form method="post" onsubmit="return confirm('Bu ödeme kaydı silinsin mi?');">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="delete_payment">
                            <input type="hidden" name="payment_id" value="<?= e((string)$p['id']) ?>">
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
