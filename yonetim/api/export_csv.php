<?php
require_once dirname(__DIR__, 2) . '/inc/config.php';
require_admin();

$clients = json_read('clients.json', []);
$payments = json_read('payments.json', []);
$paidByClient = [];
foreach ($payments as $p) {
    $cid = (int)($p['client_id'] ?? 0);
    $paidByClient[$cid] = ($paidByClient[$cid] ?? 0.0) + (float)($p['amount'] ?? 0);
}

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="vizegalata_musteriler_' . date('Y-m-d') . '.csv"');

$out = fopen('php://output', 'w');
fwrite($out, "\xEF\xBB\xBF");
fputcsv($out, ['Dosya Kodu', 'Ad Soyad', 'Telefon', 'E-posta', 'Ülke', 'Kurum', 'Aşama', 'Atanan', 'Toplam Ücret', 'Ödenen', 'Kalan'], ';');

foreach ($clients as $c) {
    $cid = (int)($c['id'] ?? 0);
    $fee = (float)($c['total_fee'] ?? 0);
    $paid = $paidByClient[$cid] ?? 0.0;
    fputcsv($out, [
        $c['file_code'] ?? '',
        trim(($c['first_name'] ?? '') . ' ' . ($c['last_name'] ?? '')),
        $c['phone'] ?? '',
        $c['email'] ?? '',
        $c['country'] ?? '',
        $c['provider'] ?? '',
        $c['stage'] ?? '',
        $c['assigned_to'] ?? '',
        number_format($fee, 2, '.', ''),
        number_format($paid, 2, '.', ''),
        number_format(max(0.0, $fee - $paid), 2, '.', ''),
    ], ';');
}
fclose($out);
vg_log_action('csv_indirdi', 'clients', null, ['count' => count($clients)]);
